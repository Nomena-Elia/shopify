<?php

declare(strict_types=1);

namespace app\controllers;

use app\helpers\ListHelper;
use app\middlewares\AuthMiddleware;
use app\models\Commande;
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

        $this->app->render('admin/dashboard.twig', [
            'user' => $user,
            'title' => 'Tableau de bord | SHOP IT',
            'date' => $date,
            'summary' => $summary,
            'date_error' => $dateError,
            'date1' => $date1,
            'date2' => $date2,
            'evolution' => $evolution,
            'chart' => $chart,
            'period_error' => $periodError,
        ]);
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
        $plotLeft = 56;
        $plotTop = 20;
        $plotWidth = 810;
        $plotHeight = 200;
        $plotBottom = $plotTop + $plotHeight;
        $rangeDays = (int) $date1->diff($date2)->days + 1;
        $maxOrders = 0;
        foreach ($evolution as $day) {
            $maxOrders = max($maxOrders, (int) $day['order_count']);
        }

        $barWidth = min(16, max(1, ($plotWidth / $rangeDays) * 0.7));
        $bars = [];
        foreach ($evolution as $day) {
            $dayDate = $this->parseDate((string) $day['date']);
            if ($dayDate === null) {
                continue;
            }
            $dayOffset = (int) $date1->diff($dayDate)->days;
            $x = $rangeDays === 1
                ? $plotLeft + ($plotWidth / 2)
                : $plotLeft + ($dayOffset / ($rangeDays - 1)) * $plotWidth;
            $count = (int) $day['order_count'];
            $height = $maxOrders > 0 ? ($count / $maxOrders) * $plotHeight : 0;
            $bars[] = [
                'x' => round($x - ($barWidth / 2), 2),
                'y' => round($plotBottom - $height, 2),
                'width' => round($barWidth, 2),
                'height' => round($height, 2),
                'count' => $count,
                'date' => $dayDate->format('d/m/Y'),
            ];
        }

        $ticks = [];
        $tickCount = min(5, $rangeDays);
        for ($index = 0; $index < $tickCount; $index++) {
            $dayOffset = $tickCount === 1
                ? 0
                : (int) round(($rangeDays - 1) * $index / ($tickCount - 1));
            $tickDate = $date1->modify('+' . $dayOffset . ' days');
            $ticks[] = [
                'x' => round($rangeDays === 1
                    ? $plotLeft + ($plotWidth / 2)
                    : $plotLeft + ($dayOffset / ($rangeDays - 1)) * $plotWidth, 2),
                'label' => $tickDate->format('d/m/Y'),
            ];
        }

        return [
            'bars' => $bars,
            'ticks' => $ticks,
            'max_orders' => max(1, $maxOrders),
            'order_count' => array_sum(array_map(static function (array $day): int {
                return (int) $day['order_count'];
            }, $evolution)),
            'has_orders' => $evolution !== [],
            'left' => $plotLeft,
            'top' => $plotTop,
            'width' => $plotWidth,
            'height' => $plotHeight,
            'bottom' => $plotBottom,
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
