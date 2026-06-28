<?php
// ============================================================
// FILE: includes/auth_check.php
// ============================================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    $_SESSION['message']      = 'Please login to access this page.';
    $_SESSION['message_type'] = 'error';
    header('Location: ' . $base . '/auth/login.php');
    exit();
}
?>
