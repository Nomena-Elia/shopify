<?php

namespace app\controllers;

use app\models\Session;
use app\models\User;

use flight\Engine;

class AuthController {
    protected Engine $app;

    public function __construct(Engine $app) {
        $this->app = $app;
    }

    public function showLogin() {
        // echo password_hash("test", PASSWORD_DEFAULT);
        // return;
        $this->app->render('auth/login.twig', [
            'input' => null,
            'error' => null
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

    public function login() {
        $email = $this->app->request()->data->email;
        $password = $this->app->request()->data->password;
        $input['email'] = $email;
        $input['password'] = $password;
        $userModel = new User();
        $user = $userModel->findByEmail($email);
        if (!$user || !password_verify($password, (string) $user['password_hash'])) {
            $this->app->render('login.twig', [
                'input' => $input,
                'error' => 'Email ou mot de passe invalide'
            ]);
            return;
        }
        if($user['actif'] == 0) {
            $this->app->render('login.twig', [
                'input' => $input,
                'error' => 'Compte inactif'
            ]);
            return;
        }
        $this->createSession($user['id']);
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
        $inserted = $userModel->create($input);
        // $this->createSession($inserted);
    }

    private function createSession(int $userId) {
        $session = new Session();
        $id = $session->create([
            'user_id' => $userId,
            'duration' => $session->duration(),
            'last_active_at' => date('Y-m-d H:i:s')
        ]);
        setcookie('shopify_session_id', (string) $id, [
            'expires'  => time() + $session->duration(),
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        return $id;
    }
}
