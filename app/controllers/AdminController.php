<?php

declare(strict_types=1);

namespace app\controllers;

use app\helpers\ListHelper;
use app\middlewares\AuthMiddleware;
use app\models\Commande;
use app\models\Parametre;
use app\models\Produit;
use app\models\AuditLog;
use app\models\User;
use app\models\UserRole;
use flight\Engine;

class AdminController {
    protected Engine $app;

    public function __construct(Engine $app) {
        $this->app = $app;
    }

    public function comptes(): void {
        $user = AuthMiddleware::currentUser();
        if ($user === null) {
            $this->app->redirect('/login');
            return;
        }

        $params = ListHelper::parse($_GET, ['status', 'role_id'], 'id', 'desc');
        $sortableColumns = ['id', 'nom', 'prenom', 'email', 'role', 'actif'];
        if (!in_array($params['sort'], $sortableColumns, true)) {
            $params['sort'] = 'id';
        }
        if (!in_array($params['filters']['status'] ?? null, ['active', 'inactive'], true)) {
            unset($params['filters']['status']);
        }

        $roles = (new UserRole())->all();
        $roleIds = array_map(static function (array $role): int {
            return (int) $role['id'];
        }, $roles);
        $roleId = (int) ($params['filters']['role_id'] ?? 0);
        if (!in_array($roleId, $roleIds, true)) {
            unset($params['filters']['role_id']);
            $roleId = 0;
        }

        $userModel = new User();
        $result = $userModel->listPaginated($params);
        $total = (int) $result['total'];
        $pageCount = max(1, (int) ceil($total / $params['per_page']));
        if ($params['page'] > $pageCount) {
            $params['page'] = $pageCount;
            $params['offset'] = ($pageCount - 1) * $params['per_page'];
            $result = $userModel->listPaginated($params);
        }

        $flash = $_SESSION['admin_account_flash'] ?? null;
        unset($_SESSION['admin_account_flash']);
        if (empty($_SESSION['admin_csrf_token'])) {
            $_SESSION['admin_csrf_token'] = bin2hex(random_bytes(32));
        }

        $this->app->render('admin/compte.twig', [
            'user' => $user,
            'title' => 'Comptes | SHOP IT',
            'accounts' => $result['items'],
            'roles' => $roles,
            'q' => $params['q'],
            'page' => $params['page'],
            'per_page' => $params['per_page'],
            'sort' => $params['sort'],
            'dir' => $params['dir'],
            'status' => $params['filters']['status'] ?? '',
            'role_id' => $roleId,
            'total' => $total,
            'page_count' => $pageCount,
            'first_item' => $total === 0 ? 0 : $params['offset'] + 1,
            'last_item' => min($params['offset'] + $params['per_page'], $total),
            'message' => $flash['message'] ?? null,
            'message_type' => $flash['type'] ?? 'success',
            'csrf_token' => $_SESSION['admin_csrf_token'],
        ]);
    }

    public function dashboard(): void {
        $user = AuthMiddleware::currentUser();
        if ($user === null) {
            $this->app->redirect('/login');
            return;
        }

        $today = new \DateTimeImmutable('today');
        $dateInput = $_GET['date'] ?? date('Y-m-d');
        $date = is_string($dateInput) ? trim($dateInput) : '';
        $dateIsValid = $this->isValidDate($date);

        $summary = null;
        $dateError = null;
        if ($dateIsValid) {
            $summary = (new Commande())->dashboardSummary($date);
        } else {
            $this->app->response()->status(400);
            $dateError = 'Sélectionnez une date valide.';
        }

        $date1Input = $_GET['date1'] ?? $today->modify('-6 days')->format('Y-m-d');
        $date2Input = $_GET['date2'] ?? $today->format('Y-m-d');
        $date1 = is_string($date1Input) ? trim($date1Input) : '';
        $date2 = is_string($date2Input) ? trim($date2Input) : '';
        $parsedDate1 = $this->parseDate($date1);
        $parsedDate2 = $this->parseDate($date2);
        $evolution = null;
        $periodError = null;
        $chart = null;

        if ($parsedDate1 === null || $parsedDate2 === null) {
            $periodError = 'Sélectionnez deux dates valides pour la période.';
        } elseif ($parsedDate1 > $parsedDate2) {
            $periodError = 'La date de début doit être antérieure ou égale à la date de fin.';
        } else {
            $evolution = (new Commande())->dashboardOrderEvolution($date1, $date2);
            $chart = $this->buildOrderChart($parsedDate1, $parsedDate2, $evolution);
        }

        if ($dateError !== null || $periodError !== null) {
            $this->app->response()->status(400);
        }

        $threshold = (new Parametre())->getInt('seuil_stock_bas', 5);
        $this->app->render('admin/dashboard.twig', [
            'user' => $user,
            'title' => 'Tableau de bord | SHOP IT',
            'date' => $date,
            'summary' => $summary,
            'date_error' => $dateError,
            'date1' => $date1,
            'date2' => $date2,
            'chart' => $chart,
            'period_error' => $periodError,
            'stock_threshold' => $threshold,
            'low_stock_count' => (new Produit())->lowStockCount($threshold),
            'overdue_count' => (new Commande())->overdueCount(7),
            'alert_csrf_token' => $this->alertCsrfToken(),
            'alert_message' => $_SESSION['dashboard_alert_message'] ?? null,
            'alert_message_type' => $_SESSION['dashboard_alert_message_type'] ?? 'success',
        ]);
        unset($_SESSION['dashboard_alert_message'], $_SESSION['dashboard_alert_message_type']);
    }

    public function updateStockThreshold(): void {
        $user = AuthMiddleware::currentUser();
        if ($user === null) {
            $this->app->redirect('/login');
            return;
        }
        $data = $this->app->request()->data;
        $token = (string) ($data->csrf_token ?? '');
        if (!$this->validAlertCsrfToken($token)) {
            $_SESSION['dashboard_alert_message'] = 'La requête a expiré. Rechargez la page puis réessayez.';
            $_SESSION['dashboard_alert_message_type'] = 'error';
            $this->app->redirect('/admin/dashboard');
            return;
        }
        $threshold = filter_var($data->seuil_stock_bas ?? null, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 0, 'max_range' => 1000000000],
        ]);
        if ($threshold === false || $threshold === null) {
            $_SESSION['dashboard_alert_message'] = 'Le seuil doit être un entier entre 0 et 1 000 000 000.';
            $_SESSION['dashboard_alert_message_type'] = 'error';
        } else {
            (new Parametre())->setInt('seuil_stock_bas', $threshold);
            $_SESSION['dashboard_alert_message'] = 'Le seuil de stock bas a été mis à jour.';
            $_SESSION['dashboard_alert_message_type'] = 'success';
        }
        $this->app->redirect('/admin/dashboard');
    }

    private function alertCsrfToken(): string {
        if (empty($_SESSION['dashboard_alert_csrf_token'])) {
            $_SESSION['dashboard_alert_csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['dashboard_alert_csrf_token'];
    }

    private function validAlertCsrfToken(string $token): bool {
        $stored = (string) ($_SESSION['dashboard_alert_csrf_token'] ?? '');
        return $stored !== '' && $token !== '' && hash_equals($stored, $token);
    }

    private function parseDate(string $date): ?\DateTimeImmutable {
        $parsed = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        $errors = \DateTimeImmutable::getLastErrors();
        if (
            $parsed === false
            || $parsed->format('Y-m-d') !== $date
            || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))
        ) {
            return null;
        }

        return $parsed;
    }

    private function isValidDate(string $date): bool {
        return $this->parseDate($date) !== null;
    }

    private function buildOrderChart(
        \DateTimeImmutable $date1,
        \DateTimeImmutable $date2,
        array $evolution
    ): array {
        $rangeDays = (int) $date1->diff($date2)->days + 1;
        $ordersByDate = [];
        foreach ($evolution as $day) {
            $ordersByDate[$day['date']] = (int) $day['order_count'];
        }

        $days = [];
        for ($dayDate = $date1; $dayDate <= $date2; $dayDate = $dayDate->modify('+1 day')) {
            $date = $dayDate->format('Y-m-d');
            $days[] = [
                'label' => $dayDate->format('d/m/Y'),
                'order_count' => $ordersByDate[$date] ?? 0,
            ];
        }

        $orderCount = array_sum($ordersByDate);
        return [
            'days' => $days,
            'order_count' => $orderCount,
            'has_orders' => $orderCount > 0,
            'range_days' => $rangeDays,
        ];
    }

    public function updateAccountState(int $id): void {
        $currentUser = AuthMiddleware::currentUser();
        if ($currentUser === null) {
            $this->app->redirect('/login');
            return;
        }

        $data = $this->app->request()->data;
        if (!$this->validAdminCsrf((string) ($data->csrf_token ?? ''))) {
            $_SESSION['admin_account_flash'] = [
                'message' => 'La requête a expiré. Rechargez la page et réessayez.',
                'type' => 'error',
            ];
            $this->app->redirect('/admin/comptes/');
            return;
        }
        $activeValue = (string) ($data->active ?? '');
        if (!in_array($activeValue, ['0', '1'], true)) {
            $_SESSION['admin_account_flash'] = [
                'message' => 'La demande de changement de statut est invalide.',
                'type' => 'error',
            ];
        } elseif ($id === (int) $currentUser['id'] && $activeValue === '0') {
            $_SESSION['admin_account_flash'] = [
                'message' => 'Vous ne pouvez pas désactiver votre propre compte.',
                'type' => 'error',
            ];
        } else {
            $result = (new User())->setActiveState($id, $activeValue === '1');
            if ($result === 'updated') {
                (new AuditLog())->record(
                    'account_status_changed',
                    $currentUser,
                    true,
                    'user',
                    $id,
                    'Compte ' . ($activeValue === '1' ? 'activé.' : 'désactivé.')
                );
            }
            $messages = [
                'updated' => [
                    'message' => $activeValue === '1'
                        ? 'Le compte a été activé.'
                        : 'Le compte a été désactivé.',
                    'type' => 'success',
                ],
                'unchanged' => [
                    'message' => 'Le compte avait déjà ce statut.',
                    'type' => 'success',
                ],
                'not_found' => [
                    'message' => 'Compte introuvable.',
                    'type' => 'error',
                ],
                'last_admin' => [
                    'message' => 'Impossible de désactiver le dernier compte administrateur actif.',
                    'type' => 'error',
                ],
            ];
            $_SESSION['admin_account_flash'] = $messages[$result];
        }

        $query = $this->listQuery($data);
        $this->app->redirect('/admin/comptes/?' . http_build_query($query));
    }

    public function updateAccountRole(int $id): void {
        $currentUser = AuthMiddleware::currentUser();
        if ($currentUser === null) {
            $this->app->redirect('/login');
            return;
        }

        $data = $this->app->request()->data;
        if (!$this->validAdminCsrf((string) ($data->csrf_token ?? ''))) {
            $_SESSION['admin_account_flash'] = [
                'message' => 'La requête a expiré. Rechargez la page et réessayez.',
                'type' => 'error',
            ];
            $this->app->redirect('/admin/comptes/');
            return;
        }

        $result = (new User())->setRole($id, (int) ($data->role_id ?? 0));
        if ($result['status'] === 'updated') {
            (new AuditLog())->record(
                'user_role_changed',
                $currentUser,
                true,
                'user',
                $id,
                'Rôle modifié de ' . $result['old_role'] . ' vers ' . $result['new_role'] . '.'
            );
        }

        $messages = [
            'updated' => ['message' => 'Le rôle du compte a été modifié.', 'type' => 'success'],
            'unchanged' => ['message' => 'Le compte possède déjà ce rôle.', 'type' => 'success'],
            'not_found' => ['message' => 'Compte introuvable.', 'type' => 'error'],
            'invalid_role' => ['message' => 'Le rôle sélectionné est invalide.', 'type' => 'error'],
            'last_admin' => ['message' => 'Impossible de retirer le rôle au dernier administrateur actif.', 'type' => 'error'],
        ];
        $_SESSION['admin_account_flash'] = $messages[$result['status']];
        $this->app->redirect('/admin/comptes/?' . http_build_query($this->listQuery($data)));
    }

    private function validAdminCsrf(string $token): bool {
        $expected = $_SESSION['admin_csrf_token'] ?? '';
        return is_string($expected) && $expected !== '' && hash_equals($expected, $token);
    }

    private function listQuery(object $data): array {
        $sort = (string) ($data->sort ?? 'id');
        if (!in_array($sort, ['id', 'nom', 'prenom', 'email', 'role', 'actif'], true)) {
            $sort = 'id';
        }

        $dir = strtolower((string) ($data->dir ?? 'desc'));
        if (!in_array($dir, ['asc', 'desc'], true)) {
            $dir = 'desc';
        }

        $status = (string) ($data->status ?? '');
        if (!in_array($status, ['active', 'inactive'], true)) {
            $status = '';
        }

        return [
            'page' => max(1, (int) ($data->page ?? 1)),
            'per_page' => min(100, max(1, (int) ($data->per_page ?? 15))),
            'sort' => $sort,
            'dir' => $dir,
            'q' => trim((string) ($data->q ?? '')),
            'status' => $status,
            'role_id' => max(0, (int) ($data->role_id ?? 0)),
        ];
    }
}
