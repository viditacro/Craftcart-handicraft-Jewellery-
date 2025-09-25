<?php
require 'mailer.php';
echo sendOTP('you@example.com', '123456', 'Test User') ? 'OK' : 'FAIL';
