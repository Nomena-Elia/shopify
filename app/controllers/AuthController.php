<?php

    namespace app\controllers;
    use app\models\User;

    use flight\Engine;

    class AuthController {
        protected Engine $app;

        public function __construct($app) {
            $this->app = $app;
        }

        public function showLogin() {
            $this->app->render('login', [
                'input' => null,
                'error' => null
            ]);
        }

        public function login() {
            $email = $this->app->request()->data->email;
            $password = $this->app->request()->data->password;
            $input['email'] = $email;
            $input['password'] = $password;
            $userModel = new User();
            $user = $userModel->findByEmail($email);
            if(!$user || !password_verify($password, (string) $user['password_hash'])) {
                $this->app->render('login', [
                    'input' => $input,
                    'error' => 'Invalid email or password'
                ]);
                return;
            }
        }
    }

?>