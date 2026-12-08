<?php

declare(strict_types=1);

namespace app\middlewares;

use app\models\Session;
use app\models\User;
use Flight;

class AuthMiddleware {
    public const COOKIE_NAME = 'shopify_session_id';
    private const TOUCH_INTERVAL = 60;

    public static function currentUser(): ?array {
        $sessionId = (int) ($_COOKIE[self::COOKIE_NAME] ?? 0);
        if ($sessionId <= 0) {
            return null;
        }

        $sessionModel = new Session();
        $session = $sessionModel->findValid($sessionId);
        if (!$session) {
            return null;
        }

        $nowTs = time();
        $lastActiveTs = strtotime((string) ($session['last_active_at'] ?? $session['created_at'] ?? ''));
        if ($lastActiveTs === false || ($nowTs - $lastActiveTs) >= self::TOUCH_INTERVAL) {
            $sessionModel->touch([
                'id'             => $sessionId,
                'last_active_at' => date('Y-m-d H:i:s', $nowTs),
            ]);
        }

        $userModel = new User();
        $user = $userModel->findActiveById((int) $session['user_id']);
        if (!$user) {
            return null;
        }

        return $user;
    }

    public static function handle(array $allowedRoles = []): callable {
        return function () use ($allowedRoles): bool {
            $user = self::currentUser();

            if ($user === null) {
                Flight::redirect('/login');
                return false;
            }

            if ($allowedRoles !== []) {
                $roleLabel = (string) ($user['role_label'] ?? '');
                if (!in_array($roleLabel, $allowedRoles, true)) {
                    Flight::response()->status(403);
                    Flight::redirect('/error/403');
                    return false;
                }
            }

            Flight::set('current_user', $user);
            return true;
        };
    }
}
