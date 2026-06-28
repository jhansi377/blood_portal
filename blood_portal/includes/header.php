<?php
// ============================================================
// FILE: includes/header.php
// ============================================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🩸 BloodConnect — Save Lives</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $base ?>/assets/style.css">
</head>
<body>

<nav class="navbar">
    <div class="nav-container">
        <a href="<?= $base ?>/index.php" class="nav-logo">
            🩸 BloodConnect 
            <span style="background: #ef4444; color: white; font-size: 10px; padding: 2px 6px; border-radius: 10px; margin-left: 5px; vertical-align: middle; animation: pulse 2s infinite;">LIVE</span>
        </a>
        <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">☰</button>
        <ul class="nav-links" id="navLinks">
            <li><a href="<?= $base ?>/index.php">Home</a></li>
            <li><a href="<?= $base ?>/donor/search.php">Find Donor</a></li>
            <li><a href="<?= $base ?>/emergency/request.php">Request Blood</a></li>
            <li><a href="<?= $base ?>/blood/availability.php">Availability</a></li>
            <li><a href="<?= $base ?>/hospital/inventory.php">Hospitals</a></li>
            <?php if (isset($_SESSION['user_id'])): ?>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <li><a href="<?= $base ?>/admin/dashboard.php">Dashboard</a></li>
                <?php endif; ?>
                <li><a href="<?= $base ?>/auth/logout.php" class="btn-nav-logout">Logout</a></li>
            <?php else: ?>
                <li><a href="<?= $base ?>/auth/login.php" class="btn-nav-login">Login</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>

<?php
// Flash message display
if (isset($_SESSION['message'])): ?>
    <div class="flash-message flash-<?= htmlspecialchars($_SESSION['message_type'] ?? 'success') ?>">
        <?= htmlspecialchars($_SESSION['message']) ?>
        <button class="flash-close" onclick="this.parentElement.remove()">✕</button>
    </div>
<?php
    unset($_SESSION['message']);
    unset($_SESSION['message_type']);
endif;
?>
