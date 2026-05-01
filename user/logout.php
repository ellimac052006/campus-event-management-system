<?php
session_start();

// Capture the role before destroying the session so we know where to redirect
$role = isset($_SESSION['role']) ? $_SESSION['role'] : '';

// Completely clear and destroy the session data
session_unset();
session_destroy();

// Smart Redirect: Send admins back to admin login and students back to user login
if ($role === 'admin') {
    // Redirect for Administrative accounts
    header("Location: admin/admin_login.php"); 
} else {
    // Default redirect for Students or guests
    header("Location: user/login.php");
}
exit;
?>