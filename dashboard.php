<?php
require 'config.php';
if (!isset($_SESSION['user'])) {
    header('Location: login.html');
    exit;
}
?>
<h2>Welcome!</h2>
<a href="logout.php">Logout</a>
