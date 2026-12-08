<?php

namespace app\controllers;

use App\Middlewares\AuthMiddleware;
use app\models\MenuRole;
use app\models\User;
use flight\Engine;

class HomeController {
    protected Engine $app;

    public function __construct(Engine $app) {
        $this->app = $app;
    }

    public function home() {
        $userId = (int) AuthMiddleware::currentUser()['id'];
        if ($userId < 1) {
            $this->app->redirect('/login');
            return;
        }

        $userModel = new User();
        $currentUser = $userModel->find($userId);
        if (!$currentUser || (int) $currentUser['actif'] !== 1) {
            // unset($_SESSION['user_id']);
            $this->app->redirect('/login');
            return;
        }

        $this->app->render('layout/main.twig', [
            'user' => $currentUser,
            'title' => 'Tableau de bord | SHOP IT',
        ]);
    }

    public function sidebar() {
        $userId = (int) AuthMiddleware::currentUser()['id'];
        if ($userId < 1) {
            $this->app->json(['error' => 'Authentification requise'], 401, true, 'utf-8');
            return;
        }

        $userModel = new User();
        $currentUser = $userModel->find($userId);
        if (!$currentUser || (int) $currentUser['actif'] !== 1) {
            // unset($_SESSION['user_id']);
            $this->app->json(['error' => 'Authentification requise'], 401, true, 'utf-8');
            return;
        }

        $menuRole = new MenuRole();
        $this->app->json(
            $menuRole->menusByRole((int) $currentUser['role_id']),
            200,
            true,
            'utf-8',
            JSON_PRETTY_PRINT
        );
    }
}
