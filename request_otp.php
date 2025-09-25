<?php
require 'mailer.php';

$name  = trim($_POST['name'] ?? '');
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
if (!$email) { http_response_code(400); echo "Invalid email"; exit; }


$now  = time();
$last = $_SESSION['otp_last_sent'] ?? 0;
if ($now - $last < 60) { http_response_code(429); echo "Please wait a minute before requesting again"; exit; }


$otp = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);


$_SESSION['otp_email']   = $email;
$_SESSION['otp_name']    = $name;
$_SESSION['otp_code']    = $otp;
$_SESSION['otp_expires'] = $now + 5*60; 
$_SESSION['otp_last_sent'] = $now;

if (sendOTP($email, $otp, $name)) {
    echo "OTP sent to $email";
} else {
    http_response_code(500);
    echo "Failed to send OTP";
}
