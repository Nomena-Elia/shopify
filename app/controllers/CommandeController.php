<?php

declare(strict_types=1);

namespace app\controllers;

use app\helpers\ListHelper;
use app\middlewares\AuthMiddleware;
use app\models\Client;
use app\models\Commande;
use app\models\CommandeDetails;
use app\models\CommandeStatut;
use app\models\FormSubmission;
use app\models\Produit;
use app\models\Statut;
use DateTimeImmutable;
use flight\Engine;
use flight\util\Collection;

class CommandeController {
    protected Engine $app;

    public function __construct(Engine $app) {
        $this->app = $app;
    }

    private function currentUser(): ?array {
        $user = AuthMiddleware::currentUser();
        if ($user === null) {
            $this->app->redirect('/login');
        }
        return $user;
    }

    private function requireManager(?array $user): bool {
        if ($user === null) return false;
        if (($user['role_label'] ?? '') === 'Gestionnaire') return true;
        $this->app->response()->status(403);
        $this->app->render('errors/403.twig', ['user' => $user]);
        return false;
    }

    private function canEdit(?array $user, array $commande): bool {
        if ($user === null) return false;
        if (($user['role_label'] ?? '') === 'Gestionnaire') return true;
        return $commande['statut'] !== 'cancelled'
            && (int) ($commande['user_id'] ?? 0) === (int) $user['id'];
    }

    private function forbidEdit(array $user): void {
        $this->app->response()->status(403);
        $this->app->render('errors/403.twig', ['user' => $user]);
    }

    private function requestData(): array {
        $data = $this->app->request()->data;
        if ($data instanceof Collection) {
            return $data->getData();
        }
        return is_object($data) ? get_object_vars($data) : (array) $data;
    }

    private function renderForm(array $user, array $input, array $errors = [], bool $editing = false, array $existingLines = []): void {
        $products = (new Produit())->all();
        if ($editing) {
            $existingPrices = [];
            foreach ($existingLines as $line) {
                $existingPrices[(int) $line['produit_id']] = (float) $line['prix'];
            }
            foreach ($products as &$product) {
                $productId = (int) $product['id'];
                if (isset($existingPrices[$productId])) {
                    $product['prix'] = $existingPrices[$productId];
                }
            }
            unset($product);
        }
        $productsById = [];
        foreach ($products as $product) {
            $productsById[(int) $product['id']] = $product;
        }
        foreach (($input['lignes'] ?? []) as &$line) {
            $productId = (int) ($line['produit_id'] ?? 0);
            $line['produit_label'] = $productsById[$productId]['label'] ?? '';
        }
        unset($line);
        $this->app->render('commande/form.twig', [
            'user' => $user,
            'input' => $input,
            'errors' => $errors,
            'editing' => $editing,
            'clients' => (new Client())->all(),
            'produits' => $products,
        ]);
    }

    private function normalizeLines($rawLines, array $products, array $existingLines, array &$errors): array {
        if (is_object($rawLines)) $rawLines = get_object_vars($rawLines);
        if (!is_array($rawLines)) $rawLines = [];

        $productsById = [];
        foreach ($products as $product) $productsById[(int) $product['id']] = $product;
        $existingPrices = [];
        foreach ($existingLines as $line) $existingPrices[(int) $line['produit_id']] = (float) $line['prix'];

        $linesByProduct = [];
        foreach ($rawLines as $index => $row) {
            if (is_object($row)) $row = get_object_vars($row);
            if (!is_array($row)) continue;
            $productValue = trim((string) ($row['produit_id'] ?? ''));
            $quantityValue = trim((string) ($row['quantite'] ?? ''));
            if ($productValue === '' && $quantityValue === '') continue;

            $productId = filter_var($productValue, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $quantity = filter_var($quantityValue, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 999]]);
            if ($productId === false || !isset($productsById[$productId])) {
                $errors['lignes'] = 'Le produit saisi n’existe pas ou n’est plus disponible.';
                continue;
            }
            if ($quantity === false) {
                $errors['lignes'] = 'Chaque quantité doit être comprise entre 1 et 999.';
                continue;
            }

            $price = $existingPrices[$productId] ?? (float) $productsById[$productId]['prix'];
            if (isset($linesByProduct[$productId])) {
                $linesByProduct[$productId]['quantite'] += $quantity;
            } else {
                $linesByProduct[$productId] = [
                    'produit_id' => (int) $productId,
                    'quantite' => (int) $quantity,
                    'prix' => $price,
                ];
            }
        }

        if ($linesByProduct === [] && !isset($errors['lignes'])) {
            $errors['lignes'] = 'Ajoutez au moins un produit à la commande.';
        }
        foreach ($linesByProduct as $line) {
            if ($line['quantite'] > 999) {
                $errors['lignes'] = 'La quantité totale d’un produit ne peut pas dépasser 999.';
            }
        }
        return array_values($linesByProduct);
    }

    private function validateHeader(array $input, array &$errors): void {
        $clientId = filter_var($input['client_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($clientId === false || (new Client())->find((int) $clientId) === null) {
            $errors['client_id'] = 'Sélectionnez un client valide.';
        }

        $date = (string) ($input['date_commande'] ?? '');
        $parsedDate = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        if ($parsedDate === false || $parsedDate->format('Y-m-d') !== $date) {
            $errors['date_commande'] = 'Saisissez une date valide.';
        }
    }

    public function list(): void {
        $user = $this->currentUser();
        if ($user === null) return;

        $clients = (new Client())->all();
        $params = ListHelper::parse($this->app->request()->query->getData(), ['client_id', 'date_min', 'date_max', 'statut', 'retard'], 'date_commande', 'desc', 15, 100);
        // var_dump($params);
        $filters = $params['filters'];
        if ((string) ($filters['retard'] ?? '') === '1') {
            $filters['retard'] = '1';
        } else {
            unset($filters['retard']);
        }
        $clientIds = array_map(static function (array $client): int {
            return (int) $client['id'];
        }, $clients);
        if (isset($filters['client_id'])) {
            $selectedClient = filter_var($filters['client_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if ($selectedClient === false || !in_array($selectedClient, $clientIds, true)) {
                unset($filters['client_id']);
            } else {
                $filters['client_id'] = $selectedClient;
            }
        }
        foreach (['date_min', 'date_max'] as $dateFilter) {
            $date = (string) ($filters[$dateFilter] ?? '');
            $parsedDate = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
            if ($date !== '' && ($parsedDate === false || $parsedDate->format('Y-m-d') !== $date)) {
                unset($filters[$dateFilter]);
            }
        }
        if (isset($filters['date_min'], $filters['date_max']) && $filters['date_min'] > $filters['date_max']) {
            [$filters['date_min'], $filters['date_max']] = [$filters['date_max'], $filters['date_min']];
        }
        $params['filters'] = $filters;
        if (!in_array($params['sort'], ['id', 'date_commande', 'client', 'total'], true)) {
            $params['sort'] = 'date_commande';
        }

        $commandeModel = new Commande();
        $result = $commandeModel->listPaginated($params);
        $total = (int) $result['total'];
        $pageCount = max(1, (int) ceil($total / $params['per_page']));
        if ($params['page'] > $pageCount) {
            $params['page'] = $pageCount;
            $params['offset'] = ($pageCount - 1) * $params['per_page'];
            $result = $commandeModel->listPaginated($params);
        }
        $message = $_SESSION['commande_message'] ?? null;
        unset($_SESSION['commande_message']);
        $statutModel = new Statut();
        $this->app->render('commande/list.twig', [
            'user' => $user,
            'commandes' => $result['items'],
            'clients' => $clients,
            'filters' => $filters,
            'q' => $params['q'],
            'sort' => $params['sort'],
            'dir' => $params['dir'],
            'per_page' => $params['per_page'],
            'page' => $params['page'],
            'page_count' => $pageCount,
            'total' => $total,
            'sum_total' => $result['sum_total'],
            'first_item' => $total === 0 ? 0 : $params['offset'] + 1,
            'last_item' => min($params['offset'] + $params['per_page'], $total),
            'can_manage' => ($user['role_label'] ?? '') === 'Gestionnaire',
            'message' => $message,
            'statuts' => $statutModel->all()
        ]);
    }

    public function show(int $id): void {
        $user = $this->currentUser();
        if ($user === null) return;
        $commandeModel = new Commande();
        $commande = $commandeModel->find($id);
        if ($commande === null) {
            $this->app->response()->status(404);
            $this->app->render('errors/404.twig', ['user' => $user, 'message' => 'Commande introuvable.']);
            return;
        }
        $lines = (new CommandeDetails())->byCommande($id);
        $total = 0.0;
        foreach ($lines as $line) $total += (float) $line['prix'] * (int) $line['quantite'];
        $message = $_SESSION['commande_message'] ?? null;
        unset($_SESSION['commande_message']);

        $this->app->render('commande/show.twig', [
            'user' => $user,
            'commande' => $commande,
            'lignes' => $lines,
            'statuts' => (new Statut())->all(),
            'historique_statuts' => (new CommandeStatut())->byCommande($id),
            'total' => $total,
            'can_manage' => ($user['role_label'] ?? '') === 'Gestionnaire',
            'can_edit' => $this->canEdit($user, $commande),
            'can_cancel' => ($user['role_label'] ?? '') === 'Gestionnaire'
                && !in_array($commande['statut'], ['cancelled', 'delivered'], true),
            'message' => $message,
        ]);
        unset($_SESSION['commande_message']);
    }

    public function createForm(): void {
        $user = $this->currentUser();
        if ($user === null) return;
        $this->renderForm($user, [
            'client_id' => '',
            'date_commande' => date('Y-m-d'),
            'statut' => 'draft',
            'lignes' => [['produit_id' => '', 'quantite' => 1]],
        ]);
    }

    public function store(): void {
        $user = $this->currentUser();
        if ($user === null) return;
        $data = $this->requestData();
        $submissionToken = trim((string) ($data['submission_token'] ?? ''));
        $previousResult = (new FormSubmission())->findResult($submissionToken, (int) $user['id']);
        if ($previousResult !== null) {
            $this->app->redirect($previousResult);
            return;
        }
        $input = [
            'client_id' => trim((string) ($data['client_id'] ?? '')),
            'user_id' => (int) $user['id'],
            'date_commande' => trim((string) ($data['date_commande'] ?? '')),
            'statut' => 'draft',
            'lignes' => $data['lignes'] ?? [],
            'user_id' => (int) $user['id'],
        ];
        $errors = [];
        $this->validateHeader($input, $errors);
        $products = (new Produit())->all();
        $lines = $this->normalizeLines($input['lignes'], $products, [], $errors);
        if ($errors !== []) {
            $this->renderForm($user, $input, $errors);
            return;
        }
        $id = (new Commande())->createWithDetails($input, $lines, $submissionToken);
        $this->app->redirect('/commandes/' . $id);
    }

    public function updateStatus(int $id): void {
        $user = $this->currentUser();
        if (!$this->requireManager($user)) return;

        $data = $this->requestData();
        $statusId = filter_var($data['statut_id'] ?? null, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);
        if ($statusId === false || $statusId === null) {
            $_SESSION['commande_message'] = 'Sélectionnez un statut valide.';
            $this->app->redirect('/commandes/' . $id);
            return;
        }

        $result = (new Commande())->changeStatus($id, (int) $statusId, (int) $user['id']);
        $messages = [
            'updated' => 'Le statut de la commande a été mis à jour.',
            'unchanged' => 'La commande possède déjà ce statut.',
            'not_found' => 'Commande introuvable.',
            'invalid' => 'Le statut sélectionné est introuvable.',
            'delivered_cannot_cancel' => 'Une commande livrée ne peut pas être annulée.',
        ];
        if ($result === 'not_found') {
            $this->app->response()->status(404);
        }
        $_SESSION['commande_message'] = $messages[$result];
        $this->app->redirect('/commandes/' . $id);
    }

    public function editForm(int $id): void {
        $user = $this->currentUser();
        if ($user === null) return;
        $commande = (new Commande())->find($id);
        if ($commande === null) {
            $this->app->response()->status(404);
            $this->app->render('errors/404.twig', ['user' => $user, 'message' => 'Commande introuvable.']);
            return;
        }
        if (!$this->canEdit($user, $commande)) {
            $this->forbidEdit($user);
            return;
        }
        $commandeDetails = new CommandeDetails();
        $existingLines = $commandeDetails->byCommande($id);
        $this->renderForm($user, [
            'id' => $id,
            'client_id' => $commande['client_id'],
            'date_commande' => $commande['date_commande'],
            'statut' => $commande['statut'],
            'lignes' => $existingLines,
        ], [], true, $existingLines);
    }

    public function update(int $id): void {
        $user = $this->currentUser();
        if ($user === null) return;
        $commandeModel = new Commande();
        $commande = $commandeModel->find($id);
        if ($commande === null) {
            $this->app->response()->status(404);
            $this->app->render('errors/404.twig', ['user' => $user, 'message' => 'Commande introuvable.']);
            return;
        }
        if (!$this->canEdit($user, $commande)) {
            $this->forbidEdit($user);
            return;
        }
        $data = $this->requestData();
        $input = [
            'id' => $id,
            'user_id' => (int) $user['id'],
            'client_id' => trim((string) ($data['client_id'] ?? '')),
            'date_commande' => trim((string) ($data['date_commande'] ?? '')),
            'statut' => ($user['role_label'] ?? '') === 'Gestionnaire'
                ? trim((string) ($data['statut'] ?? $commande['statut']))
                : $commande['statut'],
            'lignes' => $data['lignes'] ?? [],
        ];
        $errors = [];
        $this->validateHeader($input, $errors);
        if (($user['role_label'] ?? '') === 'Gestionnaire' && !in_array($input['statut'], ['draft', 'validated', 'delivered', 'cancelled'], true)) {
            $errors['statut'] = 'Sélectionnez un statut valide.';
        }
        if ($commande['statut'] === 'delivered' && $input['statut'] === 'cancelled') {
            $errors['statut'] = 'Une commande livrée ne peut pas être annulée.';
            $input['statut'] = 'delivered';
        }
        $products = (new Produit())->all();
        $existingLines = (new CommandeDetails())->byCommande($id);
        $lines = $this->normalizeLines($input['lignes'], $products, $existingLines, $errors);
        if ($errors !== []) {
            $this->renderForm($user, $input, $errors, true, $existingLines);
            return;
        }
        $commandeModel->updateWithDetails($input, $lines);
        $this->app->redirect('/commandes/' . $id);
    }

    public function delete(int $id): void {
        $user = $this->currentUser();
        if (!$this->requireManager($user)) return;
        if (!(new Commande())->delete($id)) {
            $this->app->response()->status(404);
            $this->app->render('errors/404.twig', ['user' => $user, 'message' => 'Commande introuvable.']);
            return;
        }
        $_SESSION['commande_message'] = 'La commande a été supprimée.';
        $this->app->redirect('/commandes');
    }

    public function cancel(int $id): void {
        $user = $this->currentUser();
        if (!$this->requireManager($user)) return;
        $commandeModel = new Commande();
        $commande = $commandeModel->find($id);
        if ($commande === null) {
            $this->app->response()->status(404);
            $this->app->render('errors/404.twig', ['user' => $user, 'message' => 'Commande introuvable.']);
            return;
        }
        if ($commande['statut'] === 'delivered') {
            $_SESSION['commande_message'] = 'Une commande livrée ne peut pas être annulée.';
            $this->app->redirect('/commandes/' . $id);
            return;
        }
        $cancelled = $commandeModel->cancel($id, (int) $user['id']);
        $_SESSION['commande_message'] = $cancelled
            ? 'La commande a été annulée.'
            : 'La commande n’a pas pu être annulée.';
        $this->app->redirect('/commandes/' . $id);
    }
}
