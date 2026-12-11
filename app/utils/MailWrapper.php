<?php

namespace app\utils;

class MailWrapper {
    public string $toEmail;
    public string $toName;
    public string $subject = 'Lien de réinitialisation de mot de passe';
    public string $html;
    public string $alt = '';
    public array $attachements = [];

    public function buildPasswordResetBody(string $resetUrl, int $expiresInMinutes = 10): string {

        $safeName = htmlspecialchars($this->toName, ENT_QUOTES, 'UTF-8');
        $safeResetUrl = htmlspecialchars($resetUrl, ENT_QUOTES, 'UTF-8');
        $safeMinutes = (int) $expiresInMinutes;
        $year = date('Y');

        $greetingHtml = $safeName !== '' ? "Bonjour {$safeName}," : 'Bonjour,';
        $greetingText = $this->toName !== '' ? "Bonjour {$this->toName}," : 'Bonjour,';

        $this->alt = "{$greetingText}\n\n"
            . "Pour choisir un nouveau mot de passe, ouvrez ce lien : {$resetUrl}\n"
            . "Ce lien expire dans {$safeMinutes} minutes.";

        $this->html = <<<HTML
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Réinitialisation du mot de passe — SHOP IT</title>
</head>
<body style="margin:0; padding:0; background-color:#F1F5F9; font-family:Arial, Helvetica, sans-serif; color:#0F172A;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#F1F5F9; padding:32px 16px;">
    <tr>
      <td align="center">
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:480px; background-color:#FFFFFF; border:1px solid #E2E8F0; border-radius:12px; overflow:hidden;">
          <tr>
            <td style="background-color:#0B1221; padding:20px 24px;">
              <span style="font-size:18px; font-weight:700; letter-spacing:1px; color:#FFFFFF;">
                SHOP <span style="color:#FBBF24;">IT</span>
              </span>
            </td>
          </tr>

          <tr>
            <td style="padding:28px 24px;">
              <p style="margin:0 0 14px; font-size:15px; line-height:1.5; color:#0F172A;">
                {$greetingHtml}
              </p>
              <p style="margin:0 0 20px; font-size:14px; line-height:1.6; color:#38485D;">
                Cliquez sur le lien ci-dessous pour choisir un nouveau mot de passe :
              </p>

              <p style="margin:0 0 22px; text-align:center;">
                <a href="{$safeResetUrl}" style="display:inline-block; padding:14px 22px; background-color:#0B1221; color:#FFFFFF; text-decoration:none; border-radius:8px; font-weight:700;">
                  Réinitialiser mon mot de passe
                </a>
              </p>

              <p style="margin:0 0 10px; font-size:13px; line-height:1.5; color:#64748B;">
                Ce lien expire dans <strong>{$safeMinutes} minutes</strong>. Ne le partagez avec personne.
              </p>
              <p style="margin:0; font-size:13px; line-height:1.5; color:#64748B;">
                Si vous n'êtes pas à l'origine de cette demande, vous pouvez ignorer cet e-mail.
              </p>
            </td>
          </tr>

          <tr>
            <td style="padding:16px 24px; background-color:#F8FAFC; border-top:1px solid #E2E8F0; font-size:12px; color:#64748B; text-align:center;">
              © {$year} SHOP IT — Message automatique, merci de ne pas répondre.
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
HTML;

        return $this->html;
    }

    public function buildEmailVerificationBody(string $verificationUrl, int $expiresInHours = 24): string {
        $safeName = htmlspecialchars($this->toName, ENT_QUOTES, 'UTF-8');
        $safeVerificationUrl = htmlspecialchars($verificationUrl, ENT_QUOTES, 'UTF-8');
        $safeHours = (int) $expiresInHours;
        $year = date('Y');

        $greetingHtml = $safeName !== '' ? "Bonjour {$safeName}," : 'Bonjour,';
        $greetingText = $this->toName !== '' ? "Bonjour {$this->toName}," : 'Bonjour,';
        $this->subject = 'Vérifiez votre adresse e-mail — SHOP IT';
        $this->alt = "{$greetingText}\n\n"
            . "Pour vérifier votre adresse e-mail, ouvrez ce lien : {$verificationUrl}\n"
            . "Ce lien expire dans {$safeHours} heures.";
        $this->html = <<<HTML
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Vérification de l'adresse e-mail — SHOP IT</title>
</head>
<body style="margin:0; padding:0; background-color:#F1F5F9; font-family:Arial, Helvetica, sans-serif; color:#0F172A;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#F1F5F9; padding:32px 16px;">
    <tr>
      <td align="center">
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:480px; background-color:#FFFFFF; border:1px solid #E2E8F0; border-radius:12px; overflow:hidden;">
          <tr>
            <td style="background-color:#0B1221; padding:20px 24px;">
              <span style="font-size:18px; font-weight:700; letter-spacing:1px; color:#FFFFFF;">
                SHOP <span style="color:#FBBF24;">IT</span>
              </span>
            </td>
          </tr>
          <tr>
            <td style="padding:28px 24px;">
              <p style="margin:0 0 14px; font-size:15px; line-height:1.5; color:#0F172A;">{$greetingHtml}</p>
              <p style="margin:0 0 20px; font-size:14px; line-height:1.6; color:#38485D;">
                Confirmez votre adresse e-mail pour terminer cette étape de création du compte :
              </p>
              <p style="margin:0 0 22px; text-align:center;">
                <a href="{$safeVerificationUrl}" style="display:inline-block; padding:14px 22px; background-color:#0B1221; color:#FFFFFF; text-decoration:none; border-radius:8px; font-weight:700;">
                  Vérifier mon adresse e-mail
                </a>
              </p>
              <p style="margin:0 0 10px; font-size:13px; line-height:1.5; color:#64748B;">
                Ce lien expire dans <strong>{$safeHours} heures</strong>. Ne le partagez avec personne.
              </p>
              <p style="margin:0; font-size:13px; line-height:1.5; color:#64748B;">
                Si vous n'êtes pas à l'origine de cette demande, vous pouvez ignorer cet e-mail.
              </p>
            </td>
          </tr>
          <tr>
            <td style="padding:16px 24px; background-color:#F8FAFC; border-top:1px solid #E2E8F0; font-size:12px; color:#64748B; text-align:center;">
              © {$year} SHOP IT — Message automatique, merci de ne pas répondre.
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
HTML;

        return $this->html;
    }
}
