<?php

declare(strict_types=1);

namespace app\controllers;

use app\helpers\ListHelper;
use app\middlewares\AuthMiddleware;
use app\models\Client;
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

        $this->app->render('client/list.twig', [
            'user' => $user,
            'title' => 'Clients | SHOP IT',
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

    public function store(): void {
        $clientModel = new Client();
        $currentUser = AuthMiddleware::currentUser();
        $data = $this->app->request()->data;

        $input = [
            'nom'    => trim((string) ($data->nom ?? '')),
            'prenom' => trim((string) ($data->prenom ?? '')),
            'email'  => mb_strtolower(trim((string) ($data->email ?? ''))),
        ];

        $errors = [];

        if ($input['nom'] === '') {
            $errors['nom'] = 'Le nom est obligatoire.';
        } elseif (mb_strlen($input['nom']) > 100) {
            $errors['nom'] = 'Le nom ne doit pas dépasser 100 caractères.';
        }

        if ($input['prenom'] === '') {
            $errors['prenom'] = 'Le prénom est obligatoire.';
        } elseif (mb_strlen($input['prenom']) > 100) {
            $errors['prenom'] = 'Le prénom ne doit pas dépasser 100 caractères.';
        }

        if ($input['email'] === '') {
            $errors['email'] = 'L\'adresse e-mail est obligatoire.';
        } elseif (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Le format de l\'adresse e-mail est invalide.';
        } elseif ($clientModel->findByEmail($input['email']) !== null) {
            $errors['email'] = 'Un client avec cette adresse e-mail existe déjà.';
        }

        if ($errors !== []) {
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
        $this->app->redirect('/client');
    }
}
