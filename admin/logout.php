<?php
session_start();

// Unset admin session
unset($_SESSION['admin_logged_in']);

// Redirect to admin login
header("Location: index.php");
exit();
?>
