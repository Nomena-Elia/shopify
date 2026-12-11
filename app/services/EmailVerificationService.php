<?php

declare(strict_types=1);

namespace app\services;

use app\models\EmailVerificationToken;
use app\utils\MailWrapper;
use DateTimeImmutable;
use Flight;

class EmailVerificationService {

    public function send(int $userId, string $email, string $name): bool {
        $tokens = new EmailVerificationToken();
        $tokens->invalidateAll($userId);

        $token = bin2hex(random_bytes(32));
        $expiresAt = (new DateTimeImmutable())
            ->modify('+' . EmailVerificationToken::EXPIRATION_HOURS . ' hours')
            ->format('Y-m-d H:i:s');

        if (!$tokens->create($userId, $email, hash('sha256', $token), $expiresAt)) {
            throw new \RuntimeException('Impossible d’enregistrer le jeton de vérification de l’adresse e-mail.');
        }

        $baseUrl = rtrim((string) Flight::get('app_url'), '/');
        $verificationUrl = $baseUrl . '/verify-email?token=' . rawurlencode($token);
        $mail = new MailWrapper();
        $mail->toEmail = $email;
        $mail->toName = $name;
        $mail->buildEmailVerificationBody($verificationUrl, EmailVerificationToken::EXPIRATION_HOURS);

        try {
            if (Flight::mailer()->send($mail)) {
                return true;
            }
        } catch (\PHPMailer\PHPMailer\Exception $exception) {
            $tokens->invalidateAll($userId);
            error_log('Email verification message could not be sent for user ID ' . $userId . ': ' . $exception->getMessage());
            return false;
        }

        $tokens->invalidateAll($userId);
        error_log('Email verification message could not be sent for user ID ' . $userId);
        return false;
    }
}
