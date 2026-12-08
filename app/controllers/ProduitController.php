<?php

declare(strict_types=1);

namespace app\controllers;

use app\middlewares\AuthMiddleware;
use app\models\Produit;
use flight\Engine;
use PDOException;
use RuntimeException;

class ProduitController {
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
        if ($user === null) {
            return false;
        }
        if (($user['role_label'] ?? '') === 'Gestionnaire') {
            return true;
        }
        $this->app->response()->status(403);
        $this->app->render('errors/403.twig', ['user' => $user]);
        return false;
    }

    private function form(array $user, array $input = [], array $errors = [], bool $editing = false): void {
        $this->app->render('produit/form.twig', [
            'user' => $user,
            'input' => $input,
            'errors' => $errors,
            'editing' => $editing,
        ]);
    }

    public function list(): void {
        $user = $this->currentUser();
        if ($user === null) return;

        $produitModel = new Produit();
        $this->app->render('produit/list.twig', [
            'user' => $user,
            'produits' => $produitModel->all(),
            'can_manage' => ($user['role_label'] ?? '') === 'Gestionnaire',
            'message' => $_SESSION['produit_message'] ?? null,
            'error' => $_SESSION['produit_error'] ?? null,
        ]);
        unset($_SESSION['produit_message'], $_SESSION['produit_error']);
    }

    public function show(int $id): void {
        $user = $this->currentUser();
        if ($user === null) return;
        $produitModel = new Produit();
        $produit = $produitModel->find($id);
        if ($produit === null) {
            $this->app->response()->status(404);
            $this->app->render('errors/404.twig', ['user' => $user, 'message' => 'Produit introuvable.']);
            return;
        }
        $this->app->render('produit/show.twig', [
            'user' => $user,
            'produit' => $produit,
            'categories' => $produitModel->getCategories($id),
            'historique' => $produitModel->getPriceHistory($id),
            'can_manage' => ($user['role_label'] ?? '') === 'Gestionnaire',
        ]);
    }

    public function createForm(): void {
        $user = $this->currentUser();
        if (!$this->requireManager($user)) return;
        $this->form($user);
    }

    public function store(): void {
        $user = $this->currentUser();
        if (!$this->requireManager($user)) return;
        $input = Produit::normalizeInput($this->app->request()->data);
        $produitModel = new Produit();
        $errors = $produitModel->validateInput($input);
        if ($errors !== []) {
            $this->form($user, $input, $errors);
            return;
        }
        $id = $produitModel->create($input);
        $this->app->redirect('/produits/' . $id);
    }

    public function editForm(int $id): void {
        $user = $this->currentUser();
        if (!$this->requireManager($user)) return;
        $produit = (new Produit())->find($id);
        if ($produit === null) {
            $this->app->response()->status(404);
            $this->app->render('errors/404.twig', ['user' => $user, 'message' => 'Produit introuvable.']);
            return;
        }
        $this->form($user, $produit, [], true);
    }

    public function update(int $id): void {
        $user = $this->currentUser();
        if (!$this->requireManager($user)) return;
        $produitModel = new Produit();
        $existing = $produitModel->find($id);
        if ($existing === null) {
            $this->app->response()->status(404);
            $this->app->render('errors/404.twig', ['user' => $user, 'message' => 'Produit introuvable.']);
            return;
        }
        $input = Produit::normalizeInput($this->app->request()->data);
        $input['id'] = $id;
        $errors = $produitModel->validateInput($input);
        if ($errors !== []) {
            $this->form($user, $input, $errors, true);
            return;
        }
        $produitModel->update($input);
        $this->app->redirect('/produits/' . $id);
    }

    public function delete(int $id): void {
        $user = $this->currentUser();
        if (!$this->requireManager($user)) return;
        try {
            if (!(new Produit())->delete($id)) {
                $_SESSION['produit_error'] = 'Ce produit est introuvable.';
            } else {
                $_SESSION['produit_message'] = 'Le produit a été supprimé.';
            }
        } catch (PDOException | RuntimeException $exception) {
            $_SESSION['produit_error'] = 'Ce produit est utilisé dans une commande et ne peut pas être supprimé.';
        }
        $this->app->redirect('/produits');
    }
}
