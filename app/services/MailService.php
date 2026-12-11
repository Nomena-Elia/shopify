<?php

namespace app\services;

use app\utils\MailConfig;
use app\utils\MailWrapper;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class MailService {

    public PHPMailer $mailer;

    public function __construct(MailConfig $conf) {
        $this->mailer = new PHPMailer(true);
        $this->mailer->isSMTP();
        $this->mailer->Host = $conf->host;
        $this->mailer->SMTPAuth = true;
        $this->mailer->Username = $conf->username;
        $this->mailer->Password = $conf->password;
        $this->mailer->Port = $conf->port;
        $this->mailer->CharSet = 'UTF-8';
        $this->mailer->SMTPSecure = ($conf->port === 465)
            ? PHPMailer::ENCRYPTION_SMTPS
            : PHPMailer::ENCRYPTION_STARTTLS;
        $this->mailer->setFrom($conf->email, $conf->name);
    }

    public function send(MailWrapper $wrapper): bool {
        try {
            $this->mailer->clearAddresses();
            $this->mailer->clearAttachments();
            $this->mailer->addAddress($wrapper->toEmail, $wrapper->toName);
            $this->mailer->isHTML(true);
            $this->mailer->Subject = $wrapper->subject;
            $this->mailer->Body = $wrapper->html;
            $this->mailer->AltBody = $wrapper->alt ?: strip_tags($wrapper->html);
            foreach($wrapper->attachements as $a) {
                if(file_exists($a)) {
                    $this->mailer->addAttachment($a);
                }
            }
            return $this->mailer->send();

        } catch (\Throwable $th) {
            error_log('MailService Error: ' . $this->mailer->ErrorInfo);
            // return false;
            throw $th;
        }
    }

    public static function generateOTP() {
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        return $code;
    }
}
