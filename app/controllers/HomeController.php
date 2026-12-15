<?php

namespace app\controllers;

use app\helpers\ListHelper;
use App\Middlewares\AuthMiddleware;
use app\models\Categorie;
use app\models\MenuRole;
use app\models\Parametre;
use app\models\Produit;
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

    public function homeNotAuth() {

        $categories = (new Categorie())->all();
        $params = ListHelper::parse($_GET, ['categorie_id', 'prix_min', 'prix_max'], 'id', 'desc', 9, 45);
        $filters = $params['filters'];
        $categoryIds = array_map(static function (array $category): int {
            return (int) $category['id'];
        }, $categories);
        if (isset($filters['categorie_id'])) {
            $selectedCategory = filter_var($filters['categorie_id'], FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 1],
            ]);
            if ($selectedCategory === false || !in_array($selectedCategory, $categoryIds, true)) {
                unset($filters['categorie_id']);
            } else {
                $filters['categorie_id'] = $selectedCategory;
            }
        }
        foreach (['prix_min', 'prix_max'] as $priceFilter) {
            if (isset($filters[$priceFilter]) && (!is_numeric($filters[$priceFilter]) || !is_finite((float) $filters[$priceFilter]) || (float) $filters[$priceFilter] < 0)) {
                unset($filters[$priceFilter]);
            }
        }
        if (isset($filters['prix_min'], $filters['prix_max']) && (float) $filters['prix_min'] > (float) $filters['prix_max']) {
            [$filters['prix_min'], $filters['prix_max']] = [$filters['prix_max'], $filters['prix_min']];
        }
        $params['filters'] = $filters;
        $params['stock_threshold'] = (new Parametre())->getInt('seuil_stock_bas', 5);
        if (!in_array($params['sort'], ['id', 'label', 'prix'], true)) {
            $params['sort'] = 'id';
        }

        $produitModel = new Produit();
        $result = $produitModel->listPaginated($params);
        $total = (int) $result['total'];
        $pageCount = max(1, (int) ceil($total / $params['per_page']));
        if ($params['page'] > $pageCount) {
            $params['page'] = $pageCount;
            $params['offset'] = ($pageCount - 1) * $params['per_page'];
            $result = $produitModel->listPaginated($params);
        }

        $mostSold = $produitModel->mostSold();

        $this->app->render('home/home.twig', [
            'most_sold' => $mostSold,
            'produits' => $result['items'],
            'categories' => $categories,
            'filters' => $filters,
            'q' => $params['q'],
            'sort' => $params['sort'],
            'dir' => $params['dir'],
            'per_page' => $params['per_page'],
            'page' => $params['page'],
            'page_count' => $pageCount,
            'total' => $total,
            'first_item' => $total === 0 ? 0 : $params['offset'] + 1,
            'last_item' => min($params['offset'] + $params['per_page'], $total),
        ]);
    }

    public function sidebar() {
        $authenticatedUser = AuthMiddleware::currentUser();
        if ($authenticatedUser === null) {
            $this->app->json(['error' => 'Authentification requise'], 401, true, 'utf-8');
            return;
        }
        $userId = (int) $authenticatedUser['id'];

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
