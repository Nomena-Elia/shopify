<?php

declare(strict_types=1);

namespace app\controllers;

use app\helpers\ListHelper;
use app\middlewares\AuthMiddleware;
use app\models\Client;
use app\models\FormSubmission;
use app\models\Commande;
use app\models\AuditLog;
use DateTimeImmutable;
use flight\Engine;
use flight\util\Collection;

class ClientController {
    protected Engine $app;

    public function __construct(Engine $app) {
        $this->app = $app;
    }

    private function requireAdmin(?array $user): bool {
        if ($user !== null && ($user['role_label'] ?? '') === 'Admin') {
            return true;
        }
        if ($user !== null) {
            $this->app->response()->status(403);
            $this->app->render('errors/403.twig', ['user' => $user]);
        } else {
            $this->app->redirect('/login');
        }
        return false;
    }

    public function list(): void {
        $user = AuthMiddleware::currentUser();
        if ($user === null) {
            $this->app->redirect('/login');
            return;
        }

        $params = ListHelper::parse($_GET, [], 'id', 'desc');
        $sortableColumns = ['id', 'nom', 'prenom', 'email'];
        if (!in_array($params['sort'], $sortableColumns, true)) {
            $params['sort'] = 'id';
        }

        $clientModel = new Client();
        $result = $clientModel->listPaginated($params);
        $total = (int) $result['total'];
        $pageCount = max(1, (int) ceil($total / $params['per_page']));
        if ($params['page'] > $pageCount) {
            $params['page'] = $pageCount;
            $params['offset'] = ($pageCount - 1) * $params['per_page'];
            $result = $clientModel->listPaginated($params);
        }

        $message = $_SESSION['client_message'] ?? null;
        unset($_SESSION['client_message']);

        $this->app->render('client/list.twig', [
            'user' => $user,
            'title' => 'Clients | SHOP IT',
            'message' => $message,
            'csrf_token' => $this->csrfToken(),
            'clients' => $result['items'],
            'q' => $params['q'],
            'page' => $params['page'],
            'per_page' => $params['per_page'],
            'sort' => $params['sort'],
            'dir' => $params['dir'],
            'total' => $total,
            'page_count' => $pageCount,
            'first_item' => $total === 0 ? 0 : $params['offset'] + 1,
            'last_item' => min($params['offset'] + $params['per_page'], $total),
        ]);
    }

    public function trash(): void {
        $user = AuthMiddleware::currentUser();
        if ($user === null) {
            $this->app->redirect('/login');
            return;
        }

        $params = ListHelper::parse($_GET, [], 'deleted_at', 'desc', 15, 100);
        $result = (new Client())->listTrashPaginated($params);
        $total = (int) $result['total'];
        $pageCount = max(1, (int) ceil($total / $params['per_page']));
        if ($params['page'] > $pageCount) {
            $params['page'] = $pageCount;
            $params['offset'] = ($pageCount - 1) * $params['per_page'];
            $result = (new Client())->listTrashPaginated($params);
        }
        foreach ($result['items'] as &$client) {
            $purgeAt = (new DateTimeImmutable((string) $client['deleted_at']))->modify('+30 days');
            $secondsRemaining = max(0, $purgeAt->getTimestamp() - time());
            $client['days_remaining'] = (int) ceil($secondsRemaining / 86400);
        }
        unset($client);

        $this->app->render('client/trash.twig', [
            'user' => $user,
            'clients' => $result['items'],
            'q' => $params['q'],
            'page' => $params['page'],
            'per_page' => $params['per_page'],
            'total' => $total,
            'page_count' => $pageCount,
            'first_item' => $total === 0 ? 0 : $params['offset'] + 1,
            'last_item' => min($params['offset'] + $params['per_page'], $total),
            'message' => $_SESSION['client_trash_message'] ?? null,
            'message_type' => $_SESSION['client_trash_message_type'] ?? 'success',
            'csrf_token' => $this->csrfToken(),
            'can_force_delete' => ($user['role_label'] ?? '') === 'Admin',
        ]);
        unset($_SESSION['client_trash_message'], $_SESSION['client_trash_message_type']);
    }

    public function createForm(): void {
        $currentUser = AuthMiddleware::currentUser();

        $payload = [
            'user'   => $currentUser,
            // 'menus'  => $this->menuModel->menuTreeByRole((int) $currentUser['role_id']),
            'input'  => [],
            'errors' => [],
        ];

        $this->app->render('client/create.twig', $payload);
    }

    public function showEdit(int $id): void {
        $currentUser = AuthMiddleware::currentUser();

        $client = new Client();
        $data = $client->find($id);

        $payload = [
            'user'   => $currentUser,
            // 'menus'  => $this->menuModel->menuTreeByRole((int) $currentUser['role_id']),
            'input'  => $data,
            'errors' => [],
            'edit' => true
        ];

        $this->app->render('client/create.twig', $payload);
    }

    public function store(): void {
        $clientModel = new Client();
        $currentUser = AuthMiddleware::currentUser();
        $data = $this->app->request()->data;
        $submissionToken = trim((string) ($data->submission_token ?? ''));
        $previousResult = (new FormSubmission())->findResult($submissionToken, $currentUser ? (int) $currentUser['id'] : null);
        if ($previousResult !== null) {
            $this->app->redirect($previousResult);
            return;
        }

        $input = [
            'nom'    => trim((string) ($data->nom ?? '')),
            'prenom' => trim((string) ($data->prenom ?? '')),
            'email'  => mb_strtolower(trim((string) ($data->email ?? ''))),
        ];

        $errors = $clientModel->validateInput($input);

        if ($errors !== null) {
            $payload = [
                'user'   => $currentUser,
                // 'menus'  => $this->menuModel->menuTreeByRole((int) $currentUser['role_id']),
                'input'  => $input,
                'errors' => $errors,
            ];

            $this->app->render('client/create.twig', $payload);
            return;
        }

        $clientModel->create($input, $submissionToken, $currentUser ? (int) $currentUser['id'] : null);
        $this->app->redirect('/clients');
    }

    public function update(): void {
        $clientModel = new Client();
        $currentUser = AuthMiddleware::currentUser();
        $data = $this->app->request()->data;

        $input = [
            'id' => $data->id,
            'nom'    => trim((string) ($data->nom ?? '')),
            'prenom' => trim((string) ($data->prenom ?? '')),
            'email'  => mb_strtolower(trim((string) ($data->email ?? ''))),
        ];

        $store = [
            'id' => $data->id,
            'nom'    => trim((string) ($data->nom ?? '')),
            'prenom' => trim((string) ($data->prenom ?? '')),
            'email'  => mb_strtolower(trim((string) ($data->email ?? ''))),
        ];

        $errors = $clientModel->validateInput($input);

        $client = $clientModel->find((int) $data->id);
        
        if($client['email'] === $store['email']) {
            unset($store['email']);
        }

        if ($errors !== null) {
            $payload = [
                'user'   => $currentUser,
                // 'menus'  => $this->menuModel->menuTreeByRole((int) $currentUser['role_id']),
                'input'  => $input,
                'errors' => $errors,
            ];

            $this->app->render('client/create.twig', $payload);
            return;
        }

        $clientModel->update($input);
        $this->app->redirect('/clients');
    }

    public function show(int $id): void {
        $clientModel = new Client();
        $currentUser = AuthMiddleware::currentUser();
        $client = $clientModel->find($id);
        $commande = new Commande();

        if ($client === null) {
            $this->app->response()->status(404);
            $this->app->render('errors/404.twig', [
                'user'    => $currentUser,
                // 'menus'   => $menuModel->menuTreeByRole((int) $currentUser['role_id']),
                'message' => 'Client introuvable.',
            ]);
            return;
        }

        $params = ListHelper::parse($_GET, [], 'date_commande', 'desc', 15, 100);
        $params['filters'] = ['client_id' => $id];
        $result = $commande->listPaginated($params);
        $total = (int) $result['total'];
        $pageCount = max(1, (int) ceil($total / $params['per_page']));
        if ($params['page'] > $pageCount) {
            $params['page'] = $pageCount;
            $params['offset'] = ($pageCount - 1) * $params['per_page'];
            $result = $commande->listPaginated($params);
        }

        $payload = [
            'user'      => $currentUser,
            // 'menus'     => $this->menuModel->menuTreeByRole((int) $currentUser['role_id']),
            'client'    => $client,
            'commandes' => $result['items'],
            'total' => $total,
            'page' => $params['page'],
            'per_page' => $params['per_page'],
            'page_count' => $pageCount,
            'first_item' => $total === 0 ? 0 : $params['offset'] + 1,
            'last_item' => min($params['offset'] + $params['per_page'], $total),
        ];

        $this->app->render('client/show.twig', $payload);
    }

    public function delete(int $id): void {
        $currentUser = AuthMiddleware::currentUser();
        if ($currentUser === null) {
            $this->app->redirect('/login');
            return;
        }

        $data = $this->requestData();
        if (!$this->validCsrfToken((string) ($data['csrf_token'] ?? ''))) {
            $_SESSION['client_message'] = 'La requête a expiré. Rechargez la page et réessayez.';
            $this->app->redirect('/clients');
            return;
        }

        $clientModel = new Client();
        if (!$clientModel->softDelete($id, (int) $currentUser['id'])) {
            $this->app->response()->status(404);
            $this->app->render('errors/404.twig', [
                'user' => $currentUser,
                'message' => 'Client introuvable ou déjà supprimé.',
            ]);
            return;
        }
        (new AuditLog())->record(
            'client_soft_deleted',
            $currentUser,
            true,
            'client',
            $id,
            'Client placé dans la corbeille.'
        );

        $query = [
            'page' => max(1, (int) ($data['page'] ?? 1)),
            'per_page' => max(1, (int) ($data['per_page'] ?? 15)),
            'sort' => (string) ($data['sort'] ?? 'id'),
            'dir' => (string) ($data['dir'] ?? 'desc'),
            'q' => trim((string) ($data['q'] ?? '')),
        ];

        $_SESSION['client_message'] = 'Le client a été supprimé avec succès.';
        $this->app->redirect('/clients/?' . http_build_query($query));
    }

    public function restore(int $id): void {
        $user = AuthMiddleware::currentUser();
        if ($user === null) {
            $this->app->redirect('/login');
            return;
        }
        if (!$this->validCsrfToken((string) ($this->requestData()['csrf_token'] ?? ''))) {
            $this->setTrashMessage('La requête a expiré. Rechargez la page et réessayez.', 'error');
            $this->app->redirect('/clients/corbeille');
            return;
        }

        try {
            $restored = (new Client())->restore($id);
            if ($restored) {
                (new AuditLog())->record(
                    'client_restored',
                    $user,
                    true,
                    'client',
                    $id,
                    'Client restauré depuis la corbeille.'
                );
            }
            $message = $restored ? 'Le client a été restauré.' : 'Ce client n’est pas dans la corbeille.';
            $type = $restored ? 'success' : 'error';
        } catch (\PDOException $exception) {
            $message = 'Impossible de restaurer ce client : son adresse e-mail est déjà utilisée.';
            $type = 'error';
        }
        $this->setTrashMessage($message, $type);
        $this->app->redirect('/clients/corbeille');
    }

    public function forceDelete(int $id): void {
        $user = AuthMiddleware::currentUser();
        if (!$this->requireAdmin($user)) return;
        if (!$this->validCsrfToken((string) ($this->requestData()['csrf_token'] ?? ''))) {
            $this->setTrashMessage('La requête a expiré. Rechargez la page et réessayez.', 'error');
            $this->app->redirect('/clients/corbeille');
            return;
        }

        try {
            $deleted = (new Client())->forceDelete($id);
            $message = $deleted ? 'Le client a été supprimé définitivement.' : 'Ce client n’est pas dans la corbeille.';
            $type = $deleted ? 'success' : 'error';
            (new AuditLog())->record(
                'client_force_deleted',
                $user,
                $deleted,
                'client',
                $id,
                $deleted ? 'Client supprimé définitivement.' : 'Suppression refusée : client non éligible.'
            );
        } catch (\PDOException|\RuntimeException $exception) {
            (new AuditLog())->record(
                'client_force_deleted',
                $user,
                false,
                'client',
                $id,
                'Suppression définitive refusée : client lié à une commande.'
            );
            $message = 'Suppression définitive impossible : ce client est lié à une ou plusieurs commandes.';
            $type = 'error';
        }
        $this->setTrashMessage($message, $type);
        $this->app->redirect('/clients/corbeille');
    }

    public function emptyTrash(): void {
        $user = AuthMiddleware::currentUser();
        if (!$this->requireAdmin($user)) return;
        if (!$this->validCsrfToken((string) ($this->requestData()['csrf_token'] ?? ''))) {
            $this->setTrashMessage('La requête a expiré. Rechargez la page et réessayez.', 'error');
            $this->app->redirect('/clients/corbeille');
            return;
        }

        try {
            $count = (new Client())->emptyTrash();
            if ($count > 0) {
                (new AuditLog())->record(
                    'client_trash_emptied',
                    $user,
                    true,
                    'client_trash',
                    null,
                    'Corbeille vidée : ' . $count . ' client(s) supprimé(s) définitivement.'
                );
            }
            $message = $count > 0 ? "La corbeille a été vidée ({$count} client(s))." : 'La corbeille est déjà vide.';
            $type = 'success';
        } catch (\PDOException|\RuntimeException $exception) {
            (new AuditLog())->record(
                'client_trash_emptied',
                $user,
                false,
                'client_trash',
                null,
                'Vidage de la corbeille refusé : au moins un client est lié à une commande.'
            );
            $message = 'Impossible de vider la corbeille : certains clients sont liés à des commandes.';
            $type = 'error';
        }
        $this->setTrashMessage($message, $type);
        $this->app->redirect('/clients/corbeille');
    }

    private function csrfToken(): string {
        if (empty($_SESSION['client_csrf_token'])) {
            $_SESSION['client_csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['client_csrf_token'];
    }

    private function validCsrfToken(string $token): bool {
        $stored = (string) ($_SESSION['client_csrf_token'] ?? '');
        return $stored !== '' && $token !== '' && hash_equals($stored, $token);
    }

    private function requestData(): array {
        $data = $this->app->request()->data;
        if ($data instanceof Collection) {
            return $data->getData();
        }
        return is_object($data) ? get_object_vars($data) : (array) $data;
    }

    private function setTrashMessage(string $message, string $type): void {
        $_SESSION['client_trash_message'] = $message;
        $_SESSION['client_trash_message_type'] = $type;
    }
}
