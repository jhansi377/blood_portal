<?php
// ============================================================
// FILE: config/db.php
// PROJECT: Blood Donor & Emergency Request Portal
// ============================================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'blood_portal_db');

// Determine base path for the project dynamically
$base = (strpos($_SERVER['SCRIPT_NAME'], '/blood_portal/') !== false) ? '/blood_portal' : '';


$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die('<div style="font-family:sans-serif;padding:2rem;color:#DC2626;">
        <h2>❌ Database Connection Failed</h2>
        <p><strong>Error:</strong> ' . mysqli_connect_error() . '</p>
        <p>Please ensure XAMPP MySQL is running and the database <code>blood_portal_db</code> exists.</p>
    </div>');
}

mysqli_set_charset($conn, 'utf8mb4');
mysqli_query($conn, "SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");
?>
