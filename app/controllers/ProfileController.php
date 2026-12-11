<?php

declare(strict_types=1);

namespace app\controllers;

use app\middlewares\AuthMiddleware;
use app\models\Session;
use app\models\User;
use flight\Engine;

class ProfileController {
    protected Engine $app;

    public function __construct(Engine $app) {
        $this->app = $app;
    }

    public function show(): void {
        $user = AuthMiddleware::currentUser();
        if ($user === null) {
            $this->app->redirect('/login');
            return;
        }

        if (empty($_SESSION['profile_csrf_token'])) {
            $_SESSION['profile_csrf_token'] = bin2hex(random_bytes(32));
        }
        $profile = (new User())->findProfile((int) $user['id']);
        if ($profile === null) {
            $this->app->redirect('/login');
            return;
        }
        unset($profile['password_hash']);

        $this->app->render('profile/show.twig', [
            'user' => $user,
            'profile' => $profile,
        ]);
    }

    public function editIdentity(): void {
        $this->renderEditPage('identite');
    }

    public function editEmail(): void {
        $this->renderEditPage('email');
    }

    public function editPassword(): void {
        $this->renderEditPage('mot-de-passe');
    }

    private function renderEditPage(string $section): void {
        $user = AuthMiddleware::currentUser();
        if ($user === null) {
            $this->app->redirect('/login');
            return;
        }
        if (empty($_SESSION['profile_csrf_token'])) {
            $_SESSION['profile_csrf_token'] = bin2hex(random_bytes(32));
        }

        $profile = (new User())->findProfile((int) $user['id']);
        if ($profile === null) {
            $this->app->redirect('/login');
            return;
        }
        unset($profile['password_hash']);
        $feedback = $_SESSION['profile_feedback'] ?? [];
        unset($_SESSION['profile_feedback']);

        $templates = [
            'identite' => 'profile/edit_identity.twig',
            'email' => 'profile/edit_email.twig',
            'mot-de-passe' => 'profile/edit_password.twig',
        ];
        $this->app->render($templates[$section], [
            'user' => $user,
            'profile' => $profile,
            'csrf_token' => $_SESSION['profile_csrf_token'],
            'feedback' => $feedback,
        ]);
    }

    public function updatePersonalInfo(): void {
        $this->updateProfileData(false);
    }

    public function updateEmail(): void {
        $this->updateProfileData(true);
    }

    private function updateProfileData(bool $emailOnly): void {
        $user = AuthMiddleware::currentUser();
        if ($user === null) {
            $this->app->redirect('/login');
            return;
        }

        $data = $this->requestData();
        $section = $emailOnly ? 'email' : 'identite';
        $feedbackKey = $emailOnly ? 'email' : 'info';
        if (!$this->validCsrfToken((string) ($data['csrf_token'] ?? ''))) {
            $this->finish([$feedbackKey . '_error' => 'La requête a expiré. Rechargez la page et réessayez.'], $section);
            return;
        }

        $userModel = new User();
        $account = $userModel->findProfile((int) $user['id']);
        if ($account === null) {
            $this->finish([$feedbackKey . '_error' => 'Compte introuvable.'], $section);
            return;
        }
        $currentPassword = (string) ($data['current_password'] ?? '');
        $nom = $emailOnly ? (string) $account['nom'] : trim((string) ($data['nom'] ?? ''));
        $prenom = $emailOnly ? (string) $account['prenom'] : trim((string) ($data['prenom'] ?? ''));
        $email = $emailOnly
            ? mb_strtolower(trim((string) ($data['email'] ?? '')))
            : (string) $account['email'];

        if (!password_verify($currentPassword, (string) $account['password_hash'])) {
            $this->finish([$feedbackKey . '_error' => 'Le mot de passe actuel est incorrect.'], $section);
            return;
        }
        if (!$emailOnly && ($nom === '' || $prenom === '' || strlen($nom) > 255 || strlen($prenom) > 255)) {
            $this->finish(['info_error' => 'Le nom et le prénom sont obligatoires et ne doivent pas dépasser 255 caractères.'], $section);
            return;
        }
        if ($emailOnly && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->finish(['email_error' => 'Saisissez une adresse e-mail valide.'], $section);
            return;
        }
        if ($emailOnly && $userModel->emailExistsForAnotherUser($email, (int) $user['id'])) {
            $this->finish(['email_error' => 'Cette adresse e-mail est déjà utilisée.'], $section);
            return;
        }

        try {
            $userModel->updatePersonalInfo((int) $user['id'], $nom, $prenom, $email);
        } catch (\PDOException $exception) {
            $this->finish([$feedbackKey . '_error' => 'Cette adresse e-mail est déjà utilisée.'], $section);
            return;
        }
        $successKey = $emailOnly ? 'email_success' : 'info_success';
        $successMessage = $emailOnly ? 'Votre adresse e-mail a été mise à jour.' : 'Votre nom et prénom ont été mis à jour.';
        $this->finish([$successKey => $successMessage], $section);
    }

    public function updatePassword(): void {
        $user = AuthMiddleware::currentUser();
        if ($user === null) {
            $this->app->redirect('/login');
            return;
        }

        $data = $this->requestData();
        if (!$this->validCsrfToken((string) ($data['csrf_token'] ?? ''))) {
            $this->finish(['password_error' => 'La requête a expiré. Rechargez la page et réessayez.'], 'mot-de-passe');
            return;
        }

        $userModel = new User();
        $account = $userModel->findProfile((int) $user['id']);
        $currentPassword = (string) ($data['current_password'] ?? '');
        $newPassword = (string) ($data['new_password'] ?? '');
        $confirmation = (string) ($data['password_confirmation'] ?? '');

        if ($account === null || !password_verify($currentPassword, (string) $account['password_hash'])) {
            $this->finish(['password_error' => 'Le mot de passe actuel est incorrect.'], 'mot-de-passe');
            return;
        }
        if (strlen($newPassword) < 8) {
            $this->finish(['password_error' => 'Le nouveau mot de passe doit contenir au moins 8 caractères.'], 'mot-de-passe');
            return;
        }
        if (!hash_equals($newPassword, $confirmation)) {
            $this->finish(['password_error' => 'La confirmation ne correspond pas au nouveau mot de passe.'], 'mot-de-passe');
            return;
        }
        if (password_verify($newPassword, (string) $account['password_hash'])) {
            $this->finish(['password_error' => 'Choisissez un mot de passe différent de l’actuel.'], 'mot-de-passe');
            return;
        }

        $updated = $userModel->updatePassword([
            'id' => (int) $user['id'],
            'password_hash' => password_hash($newPassword, PASSWORD_DEFAULT),
        ]);
        if (!$updated) {
            $this->finish(['password_error' => 'Impossible de modifier le mot de passe. Réessayez.'], 'mot-de-passe');
            return;
        }

        $sessionId = (int) ($_COOKIE[AuthMiddleware::COOKIE_NAME] ?? 0);
        (new Session())->deleteOtherSessions((int) $user['id'], $sessionId);
        $this->finish(['password_success' => 'Votre mot de passe a été modifié. Les autres sessions ont été déconnectées.'], 'mot-de-passe');
    }

    private function requestData(): array {
        $data = $this->app->request()->data;
        return is_object($data) ? get_object_vars($data) : (array) $data;
    }

    private function validCsrfToken(string $token): bool {
        $stored = (string) ($_SESSION['profile_csrf_token'] ?? '');
        return $stored !== '' && $token !== '' && hash_equals($stored, $token);
    }

    private function finish(array $feedback, string $section = ''): void {
        $_SESSION['profile_feedback'] = $feedback;
        $paths = [
            'identite' => '/profil/modifier-identite',
            'email' => '/profil/modifier-email',
            'mot-de-passe' => '/profil/modifier-mot-de-passe',
        ];
        $this->app->redirect($paths[$section] ?? '/profil');
    }
}
