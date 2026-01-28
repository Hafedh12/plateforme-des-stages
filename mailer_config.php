<?php
// mailer_config.php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Assurez-vous que ce chemin est correct pour votre installation PHPMailer
// mailer_config.php, Ligne 9
require __DIR__ . '/vendor/autoload.php';
/**
 * Configure et envoie un e-mail à un candidat.
 *
 * @param string $recipient_email L'adresse e-mail du destinataire.
 * @param string $recipient_name Le nom du destinataire.
 * @param string $subject Le sujet de l'e-mail.
 * @param string $body_html Le corps du message en HTML.
 * @param string $body_alt Le corps du message en texte brut.
 * @return bool True si l'envoi a réussi, false sinon.
 */
function envoyerEmailCandidat(string $recipient_email, string $recipient_name, string $subject, string $body_html, string $body_alt): bool
{
    $mail = new PHPMailer(true);

    try {
        // --- Paramètres SMTP (À MODIFIER PAR VOS INFOS) ---
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com'; // EX: 'smtp.gmail.com'
        $mail->SMTPAuth   = true;
        $mail->Username   = 'hrichihafedh21@gmail.com'; // Votre adresse e-mail SMTP
        $mail->Password   = 'ghfu zfej itnj otoj'; // Votre mot de passe ou clé d'application
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // Utilisez ENCRYPTION_SMTPS (port 465) ou ENCRYPTION_STARTTLS (port 587)
        $mail->Port       = 465; // Port 465 si SMTPS, 587 si STARTTLS
        // $mail->SMTPDebug = SMTP::DEBUG_SERVER; // Décommenter pour debug
        // ----------------------------------------------------

        // Charset et format
        $mail->CharSet = 'UTF-8';
        $mail->isHTML(true);

        // Expéditeur
        $mail->setFrom('no-reply@tanitstage.com', 'Tanit Stage - Recrutement');
        $mail->addReplyTo('contact@tanitstage.com', 'Contact Tanit Stage');

        // Destinataire
        $mail->addAddress($recipient_email, $recipient_name);

        // Contenu
        $mail->Subject = $subject;
        $mail->Body    = $body_html;
        $mail->AltBody = $body_alt;

        $mail->send();
        return true;
    } catch (Exception $e) {
        // Optionnel : enregistrer l'erreur dans un fichier log ou la console
        // error_log("Erreur d'envoi d'email à {$recipient_email}: {$mail->ErrorInfo}");
        return false;
    }
}
?>