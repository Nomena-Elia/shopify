<?php

declare(strict_types=1);

namespace app\controllers;

use app\helpers\ListHelper;
use app\middlewares\AuthMiddleware;
use app\models\Client;
use app\models\Commande;
use flight\Engine;

class ClientController {
    protected Engine $app;

    public function __construct(Engine $app) {
        $this->app = $app;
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

        $clientModel->create($input);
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

        $clientModel = new Client();
        if (!$clientModel->softDelete($id)) {
            $this->app->response()->status(404);
            $this->app->render('errors/404.twig', [
                'user' => $currentUser,
                'message' => 'Client introuvable ou déjà supprimé.',
            ]);
            return;
        }

        $data = $this->app->request()->data;
        $query = [
            'page' => max(1, (int) ($data->page ?? 1)),
            'per_page' => max(1, (int) ($data->per_page ?? 15)),
            'sort' => (string) ($data->sort ?? 'id'),
            'dir' => (string) ($data->dir ?? 'desc'),
            'q' => trim((string) ($data->q ?? '')),
        ];

        $_SESSION['client_message'] = 'Le client a été supprimé avec succès.';
        $this->app->redirect('/clients/?' . http_build_query($query));
    }
}
