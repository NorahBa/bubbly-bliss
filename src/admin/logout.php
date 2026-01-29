<?php
// TEMPORARY FIX: Set session save path manually
//session_save_path('/tmp');
session_start();

// Unset all session variables
$_SESSION = [];

// Destroy the session
session_destroy();

// Redirect to admin login page
header("Location: admin-login.php");
exit();
?>
