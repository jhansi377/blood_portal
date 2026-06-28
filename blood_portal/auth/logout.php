<?php
// ============================================================
// FILE: auth/logout.php
// ============================================================
session_start();
require_once '../config/db.php';
session_destroy();
header('Location: ' . $base . '/index.php');
exit();
?>
