<?php
// ============================================================
// FILE: auth/login.php
// ============================================================
session_start();
require_once '../config/db.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($email))    $errors[] = 'Email is required.';
    if (empty($password)) $errors[] = 'Password is required.';

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn, "SELECT user_id, name, password, role FROM Users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user   = mysqli_fetch_assoc($result);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['user_id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role']      = $user['role'];

            $_SESSION['message']      = 'Welcome back, ' . htmlspecialchars($user['name']) . '!';
            $_SESSION['message_type'] = 'success';

            switch ($user['role']) {
                case 'admin':    header('Location: ' . $base . '/admin/dashboard.php'); break;
                case 'hospital': header('Location: ' . $base . '/hospital/inventory.php'); break;
                default:         header('Location: ' . $base . '/donor/search.php');
            }
            exit();
        } else {
            $errors[] = 'Invalid email or password.';
        }
    }
}

include '../includes/header.php';
?>

<div class="page-container">
    <div class="auth-card">
        <div class="auth-icon">🩸</div>
        <h2>Welcome Back</h2>
        <p class="text-muted">Login to access BloodConnect</p>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $e): ?>
                    <p><?= htmlspecialchars($e) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                       placeholder="you@example.com" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                       placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary btn-full">Login →</button>
        </form>

        <p class="auth-footer-text">
            Don't have an account?
            <a href="<?= $base ?>/auth/register.php">Register here</a>
        </p>
        <div class="demo-credentials">
            <strong>Demo Credentials:</strong><br>
            Admin: admin@bloodportal.com / password123<br>
            Donor: ramesh@gmail.com / password123
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
