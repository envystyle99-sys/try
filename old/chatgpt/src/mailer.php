<?php
// src/mailer.php
// Simple wrapper placeholder. In production, use PHPMailer (composer require phpmailer/phpmailer).
// This file demonstrates a function interface to send email; replace internals with PHPMailer.

function send_email_placeholder($to_email, $to_name, $subject, $htmlBody) {
    // Replace with real SMTP sending via PHPMailer and the SMTP settings in src/config.php
    // For now, we use PHP mail(); many servers don't allow it — prefer PHPMailer + SMTP provider.
    $headers = 'From: noreply@opendreams.org' . "\r\n" .
               'Reply-To: noreply@opendreams.org' . "\r\n" .
               'X-Mailer: PHP/' . phpversion();
    return mail($to_email, $subject, $htmlBody, $headers);
}
