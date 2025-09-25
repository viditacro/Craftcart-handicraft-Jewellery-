<?php
// C:\xampp\htdocs\Craftcart\mailer.php
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function sendOTP($toEmail, $otp, $toName = '') {
    global $MAIL_HOST, $MAIL_USER, $MAIL_PASS, $MAIL_PORT, $MAIL_FROM, $MAIL_FROM_NAME;

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();

        // Debug -> write to smtp_debug.log (turn to 0 later)
        $mail->SMTPDebug = 2;
        $logFile = __DIR__ . '/smtp_debug.log';
        $mail->Debugoutput = function($str) use ($logFile) {
            file_put_contents($logFile, "SMTP: " . trim($str) . PHP_EOL, FILE_APPEND);
        };

        // ✅ Use the hostname exactly (no gethostbyname here)
        $mail->Host = $MAIL_HOST;

        $mail->SMTPAuth = true;
        $mail->Username = $MAIL_USER;
        $mail->Password = $MAIL_PASS;

        // Encryption by port
        if ((int)$MAIL_PORT === 465) {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // SSL
        } else {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // TLS
        }
        $mail->Port = (int)$MAIL_PORT;
        $mail->SMTPAutoTLS = true;

        // Optional: if your local cert store is messy and only for local DEV,
        // you can temporarily bypass verification. Comment out if not needed.
        // $mail->SMTPOptions = ['ssl' => [
        //   'verify_peer' => false,
        //   'verify_peer_name' => false,
        //   'allow_self_signed' => true
        // ]];

        $mail->setFrom($MAIL_FROM ?: $MAIL_USER, $MAIL_FROM_NAME ?: 'CraftCart');
        $mail->addAddress($toEmail, $toName ?: '');

        $mail->isHTML(true);
        $mail->Subject = 'Your CraftCart OTP';
        $mail->Body = "<div style='font-family:Inter,Arial,sans-serif'>
            <p>Hi ".htmlspecialchars($toName ?: 'there').",</p>
            <p>Your one-time password is:</p>
            <div style='font-size:28px;font-weight:700;letter-spacing:3px;padding:10px 14px;border:1px dashed #c6a15b;display:inline-block;border-radius:8px;'>"
            . htmlspecialchars($otp) .
            "</div>
            <p style='color:#6b5e52'>Valid for 5 minutes.</p>
        </div>";
        $mail->AltBody = "Your CraftCart OTP is: $otp (valid 5 minutes)";

        return $mail->send();
    } catch (Exception $e) {
        file_put_contents(__DIR__ . '/smtp_debug.log', "Exception: ".$e->getMessage().PHP_EOL, FILE_APPEND);
        return false;
    }
}
