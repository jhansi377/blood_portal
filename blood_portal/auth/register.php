<?php
// ============================================================
// FILE: auth/register.php
// ============================================================
session_start();
require_once '../config/db.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm  = trim($_POST['confirm_password'] ?? '');
    $role     = $_POST['role'] ?? 'donor';

    if (empty($name))     $errors[] = 'Full name is required.';
    if (empty($email))    $errors[] = 'Email is required.';
    if (empty($password)) $errors[] = 'Password is required.';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';
    if (!in_array($role, ['donor','hospital','admin'])) $errors[] = 'Invalid role selected.';

    if (empty($errors)) {
        // Check for duplicate email
        $chk = mysqli_prepare($conn, "SELECT user_id FROM Users WHERE email = ?");
        mysqli_stmt_bind_param($chk, 's', $email);
        mysqli_stmt_execute($chk);
        mysqli_stmt_store_result($chk);

        if (mysqli_stmt_num_rows($chk) > 0) {
            $errors[] = 'An account with this email already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = mysqli_prepare($conn, "INSERT INTO Users (name, email, password, role) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, 'ssss', $name, $email, $hash, $role);

            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['message']      = 'Account created successfully! Please login.';
                $_SESSION['message_type'] = 'success';
                header('Location: ' . $base . '/auth/login.php');
                exit();
            } else {
                $errors[] = 'Registration failed. Please try again.';
            }
        }
    }
}

include '../includes/header.php';
?>

<div class="page-container">
    <div class="auth-card">
        <div class="auth-icon">❤️</div>
        <h2>Create Account</h2>
        <p class="text-muted">Join BloodConnect and help save lives</p>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $e): ?>
                    <p><?= htmlspecialchars($e) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name"
                       value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                       placeholder="Your full name" required>
            </div>
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                       placeholder="you@example.com" required>
            </div>
            <div class="form-group">
                <label for="role">Register As</label>
                <select id="role" name="role">
                    <option value="donor"    <?= ($_POST['role'] ?? '') === 'donor'    ? 'selected' : '' ?>>Donor</option>
                    <option value="hospital" <?= ($_POST['role'] ?? '') === 'hospital' ? 'selected' : '' ?>>Hospital Staff</option>
                </select>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                       placeholder="Min. 6 characters" required>
            </div>
            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password"
                       placeholder="Repeat your password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-full">Create Account →</button>
        </form>

        <p class="auth-footer-text">
            Already have an account?
            <a href="<?= $base ?>/auth/login.php">Login here</a>
        </p>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
