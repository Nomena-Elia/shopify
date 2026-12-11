<?php

namespace app\controllers;

use app\models\Session;
use app\models\User;
use app\models\UserRole;
use app\middlewares\AuthMiddleware;
use app\models\Jeton;
use app\utils\MailWrapper;
use DateTimeImmutable;
use Flight;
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
        if ($user['actif'] == 0) {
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

    public function forgotPasswordForm() {
        $message = $_SESSION['forgot_message'] ?? null;
        unset($_SESSION['forgot_message']);
        $this->app->render('auth/forgot.twig', [
            'input' => [],
            'error' => $message
        ]);
    }

    public function resetPasswordForm(): void {
        $token = trim((string) ($this->app->request()->query->token ?? ''));
        $jetonModel = new Jeton();
        $valid = $token !== '' && $jetonModel->findValidToken($token) !== null;

        $this->app->render('auth/newpassword.twig', [
            'token' => $token,
            'valid_token' => $valid,
            'error' => $valid ? null : 'Ce lien est invalide ou a expiré. Demandez-en un nouveau.',
            'errors' => [],
        ]);
    }

    public function resetPassword(): void {
        $requestData = $this->app->request()->data;
        $token = trim((string) ($requestData->token ?? ''));
        $payload = [
            'password' => (string) ($requestData->password ?? ''),
            'confirm' => (string) ($requestData->confirm ?? ''),
        ];
        $userModel = new User();
        $jetonModel = new Jeton();

        if ($token === '' || $jetonModel->findValidToken($token) === null) {
            $this->renderResetPasswordForm($token, $payload, [], false);
            return;
        }

        $errors = $userModel->validateInput($payload, true);
        if ($errors !== null) {
            $this->renderResetPasswordForm($token, $payload, $errors, true);
            return;
        }

        $passwordHash = password_hash($payload['password'], PASSWORD_DEFAULT);
        if (!$jetonModel->resetPassword($token, $passwordHash)) {
            $this->renderResetPasswordForm(
                $token,
                [],
                [],
                false,
                'Ce lien est invalide, a expiré ou a déjà été utilisé. Demandez-en un nouveau.'
            );
            return;
        }

        $_SESSION['auth_message'] = 'Votre mot de passe a ete reinitialise';
        $this->app->redirect('/login');
    }

    private function renderResetPasswordForm(
        string $token,
        array $input,
        array $errors,
        bool $validToken,
        ?string $error = null
    ): void {
        $this->app->render('auth/newpassword.twig', [
            'token' => $token,
            'valid_token' => $validToken,
            'input' => $input,
            'errors' => $errors,
            'error' => $error ?? ($validToken ? null : 'Ce lien est invalide ou a expiré. Demandez-en un nouveau.'),
        ]);
    }

    public function forgotPasswordSendEmail(): void {
        $email = trim((string) ($this->app->request()->data->email ?? ''));
        $model = new User();
        $user = $model->findByEmail($email);

        if ($user !== null) {
            $jetonModel = new Jeton();
            $jetonModel->invalidateAll((int) $user['id']);
            $token = bin2hex(random_bytes(32));
            $expiresAt = (new DateTimeImmutable())
                ->modify('+' . Jeton::$EXPIRATION_DURATION . ' minutes')
                ->format('Y-m-d H:i:s');

            if (!$jetonModel->create([
                'token_hash' => hash('sha256', $token),
                'expires_at' => $expiresAt,
                'user_id' => (int) $user['id'],
            ])) {
                throw new \RuntimeException('Impossible d’enregistrer le jeton de réinitialisation.');
            }

            $baseUrl = rtrim((string) Flight::get('app_url'), '/');
            $resetUrl = $baseUrl . '/reset-password?token=' . rawurlencode($token);
            $mail = new MailWrapper();
            $mail->toEmail = $user['email'];
            $mail->toName = trim($user['prenom'] . ' ' . $user['nom']);
            $mail->buildPasswordResetBody($resetUrl, Jeton::$EXPIRATION_DURATION);

            if (!Flight::mailer()->send($mail)) {
                $jetonModel->invalidateAll((int) $user['id']);
                error_log('Password reset email could not be sent for user ID ' . (int) $user['id']);
            }
        }

        $this->app->render('auth/forgot.twig', [
            'input' => [],
            'message' => 'Si un compte correspond à cette adresse, un lien de réinitialisation vous sera envoyé.',
        ]);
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
