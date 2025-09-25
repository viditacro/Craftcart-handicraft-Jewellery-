<?php
session_start();

$otp = trim($_POST['otp'] ?? '');
if (!preg_match('/^\d{6}$/', $otp)) { http_response_code(400); echo "Enter a valid 6-digit OTP"; exit; }

$sessionEmail = $_SESSION['otp_email']   ?? null;
$sessionCode  = $_SESSION['otp_code']    ?? null;
$expiresAt    = $_SESSION['otp_expires'] ?? 0;

if (!$sessionEmail || !$sessionCode) { http_response_code(400); echo "Request an OTP first"; exit; }
if (time() > $expiresAt)             { http_response_code(400); echo "OTP expired"; exit; }

if (hash_equals($sessionCode, $otp)) {
    $_SESSION['user'] = ['email' => $sessionEmail, 'name' => ($_SESSION['otp_name'] ?? '')];
    
    unset($_SESSION['otp_email'], $_SESSION['otp_name'], $_SESSION['otp_code'], $_SESSION['otp_expires']);
    echo "Login successful";
} else {
    http_response_code(401);
    echo "Invalid OTP";
}
