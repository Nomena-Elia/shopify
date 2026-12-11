<?php

declare(strict_types=1);

namespace app\controllers;

use app\helpers\ListHelper;
use app\middlewares\AuthMiddleware;
use app\models\AuditLog;
use DateTimeImmutable;
use flight\Engine;

class AuditLogController {
    protected Engine $app;

    public function __construct(Engine $app) {
        $this->app = $app;
    }

    public function index(): void {
        $user = AuthMiddleware::currentUser();
        if ($user === null) {
            $this->app->redirect('/login');
            return;
        }

        $params = ListHelper::parse($_GET, ['action_id', 'user', 'date_from', 'date_to'], 'id', 'desc', 25, 100);
        $dateFrom = $this->validDate((string) ($params['filters']['date_from'] ?? ''));
        $dateTo = $this->validDate((string) ($params['filters']['date_to'] ?? ''));
        $dateError = (
            (($params['filters']['date_from'] ?? '') !== '' && $dateFrom === null)
            || (($params['filters']['date_to'] ?? '') !== '' && $dateTo === null)
            || ($dateFrom !== null && $dateTo !== null && $dateFrom > $dateTo)
        );
        if ($dateError) {
            $this->app->response()->status(400);
        }

        $auditLog = new AuditLog();
        $filters = [
            'action_id' => (int) ($params['filters']['action_id'] ?? 0),
            'user' => mb_substr((string) ($params['filters']['user'] ?? ''), 0, 255),
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
            'per_page' => $params['per_page'],
            'offset' => $params['offset'],
        ];
        if ($dateFrom === null) {
            $filters['date_from'] = '';
        }
        if ($dateTo === null) {
            $filters['date_to'] = '';
        }

        $result = $dateError
            ? ['items' => [], 'total' => 0]
            : $auditLog->listPaginated($filters);
        $total = (int) $result['total'];
        $pageCount = max(1, (int) ceil($total / $params['per_page']));
        if ($params['page'] > $pageCount) {
            $params['page'] = $pageCount;
            $params['offset'] = ($pageCount - 1) * $params['per_page'];
            $filters['offset'] = $params['offset'];
            $result = $auditLog->listPaginated($filters);
        }

        $this->app->render('admin/journal.twig', [
            'user' => $user,
            'title' => 'Journal des actions | SHOP IT',
            'logs' => $result['items'],
            'actions' => $auditLog->actionOptions(),
            'action_id' => $filters['action_id'],
            'actor' => $filters['user'],
            'date_from' => $filters['date_from'],
            'date_to' => $filters['date_to'],
            'per_page' => $params['per_page'],
            'page' => $params['page'],
            'page_count' => $pageCount,
            'total' => $total,
            'first_item' => $total === 0 ? 0 : $params['offset'] + 1,
            'last_item' => min($params['offset'] + $params['per_page'], $total),
            'date_error' => $dateError ? 'La période renseignée est invalide.' : null,
            'pagination_query' => http_build_query([
                'action_id' => $filters['action_id'] ?: '',
                'user' => $filters['user'],
                'date_from' => $filters['date_from'],
                'date_to' => $filters['date_to'],
                'per_page' => $params['per_page'],
            ]),
        ]);
    }

    private function validDate(string $date): ?string {
        if ($date === '') {
            return null;
        }

        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        $errors = DateTimeImmutable::getLastErrors();
        if (
            $parsed === false
            || $parsed->format('Y-m-d') !== $date
            || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))
        ) {
            return null;
        }

        return $date;
    }
}
