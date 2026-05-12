<?php
/**
 * SMTP mail configuration – Asianet India
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../vendor/autoload.php';

function sendTestMail() {

    $mail = new PHPMailer(true);

    try {
        // SMTP settings (Asianet India)
        $mail->isSMTP();
        $mail->Host       = 'mail.asianetindia.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'info@xtechcode.com';
        $mail->Password   = 'iNF@DAt9078$$#we';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // TLS
        $mail->Port       = 587;

        // Recommended settings
        $mail->SMTPAutoTLS = true;
        $mail->CharSet = 'UTF-8';

        // Mail headers
        $mail->setFrom('info@xtechcode.com', 'XTech Code Technologies');
        $mail->addAddress('info@xtechcode.com'); // test to same mailbox

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'SMTP Test Mail – XTech Code';
        $mail->Body    = '
            <b>SMTP configuration successful.</b><br>
            This test mail confirms Asianet SMTP (587 TLS) is working.
        ';

        $mail->send();
        return true;

    } catch (Exception $e) {
        return $mail->ErrorInfo;
    }
}
?>