<?php

namespace app\controllers;

use app\models\Session;
use app\models\User;
use app\models\UserRole;
use app\middlewares\AuthMiddleware;
use flight\Engine;

class AuthController {
    protected Engine $app;

    public function __construct(Engine $app) {
        $this->app = $app;
    }

    public function showLogin() {
        $message = $_SESSION['auth_message'] ?? null;
        unset($_SESSION['auth_message']);

        $this->app->render('auth/login.twig', [
            'input' => null,
            'error' => null,
            'message' => $message,
        ]);
    }

    public function showRegister() {
        // echo password_hash("test", PASSWORD_DEFAULT);
        // return;
        $this->app->render('auth/signup.twig', [
            'input' => [],
            'errors' => [],
            'error' => null,
            'success' => null,
        ]);
    }

    public function logout(): void {
        $sessionId = (int) ($_COOKIE[AuthMiddleware::COOKIE_NAME] ?? 0);
        if ($sessionId > 0) {
            (new Session())->delete($sessionId);
        }

        setcookie(AuthMiddleware::COOKIE_NAME, '', [
            'expires'  => time() - 3600,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = [];
            $sessionCookie = session_get_cookie_params();
            if (ini_get('session.use_cookies')) {
                setcookie(session_name(), '', [
                    'expires'  => time() - 3600,
                    'path'     => $sessionCookie['path'],
                    'domain'   => $sessionCookie['domain'],
                    'secure'   => $sessionCookie['secure'],
                    'httponly' => $sessionCookie['httponly'],
                    'samesite' => $sessionCookie['samesite'] ?? 'Lax',
                ]);
            }
            session_destroy();
        }

        $this->app->redirect('/login');
    }

    public function login() {
        $email = $this->app->request()->data->email;
        $password = $this->app->request()->data->password;
        $input['email'] = $email;
        $input['password'] = $password;
        $userModel = new User();
        $user = $userModel->findByEmail($email);
        if (!$user || !password_verify($password, (string) $user['password_hash'])) {
            $this->app->render('auth/login.twig', [
                'input' => $input,
                'error' => 'Email ou mot de passe invalide'
            ]);
            return;
        }
        if($user['actif'] == 0) {
            $this->app->render('auth/login.twig', [
                'input' => $input,
                'error' => 'Compte inactif'
            ]);
            return;
        }

        session_regenerate_id(true);
        $this->createSession((int) $user['id']);
        $_SESSION['user_id'] = (int) $user['id'];
        $this->app->redirect('/home');
    }

    public function register() {
        $userModel = new User();
        $requestData = $this->app->request()->data;
        $input = [
            'nom' => trim((string) ($requestData->nom ?? '')),
            'prenom' => trim((string) ($requestData->prenom ?? '')),
            'email' => trim((string) ($requestData->email ?? '')),
            'password' => (string) ($requestData->password ?? ''),
            'confirm' => (string) ($requestData->confirm ?? ''),
        ];
        $errors = $userModel->validateInput($input);

        if ($errors !== null) {
            $this->app->render('auth/signup.twig', [
                'input' => $input,
                'errors' => $errors,
                'error' => null,
                'success' => null,
            ]);
            return;
        }
        unset($input['confirm']);
        $input['password_hash'] = password_hash($input['password'], PASSWORD_DEFAULT);
        $userModel->create($input);

        $_SESSION['auth_message'] = 'Votre inscription a bien été prise en compte. Attendez l’activation de votre compte par un administrateur avant de vous connecter.';
        $this->app->redirect('/login');
    }

    private function createSession(int $userId) {
        $session = new Session();
        $duration = 3600;
        $id = $session->create([
            'user_id' => $userId,
            'expired_at' => date('Y-m-d H:i:s', time() + $duration),
            'last_active_at' => date('Y-m-d H:i:s')
        ]);
        setcookie('shopify_session_id', (string) $id, [
            'expires'  => time() + $duration,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        return $id;
    }
}
