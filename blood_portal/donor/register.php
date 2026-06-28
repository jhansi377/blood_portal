<?php
// ============================================================
// FILE: donor/register.php
// ============================================================
require_once '../includes/auth_check.php';
require_once '../config/db.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name               = trim($_POST['name'] ?? '');
    $age                = intval($_POST['age'] ?? 0);
    $blood_group        = $_POST['blood_group'] ?? '';
    $city               = trim($_POST['city'] ?? '');
    $phone              = trim($_POST['phone'] ?? '');
    $email              = trim($_POST['email'] ?? '');
    $last_donation_date = trim($_POST['last_donation_date'] ?? '') ?: null;
    $is_available       = isset($_POST['is_available']) ? 1 : 0;

    // Server-side validation
    if (empty($name))         $errors[] = 'Name is required.';
    if ($age < 18)            $errors[] = 'Donor must be at least 18 years old.';
    if (empty($blood_group))  $errors[] = 'Blood group is required.';
    if (empty($city))         $errors[] = 'City is required.';
    if (!preg_match('/^\d{10}$/', $phone)) $errors[] = 'Phone must be exactly 10 digits.';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';

    $valid_groups = ['A+','A-','B+','B-','AB+','AB-','O+','O-'];
    if (!in_array($blood_group, $valid_groups)) $errors[] = 'Invalid blood group.';

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO Donor (name, age, blood_group, city, phone, email, last_donation_date, is_available)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, 'sisssssi',
            $name, $age, $blood_group, $city, $phone, $email, $last_donation_date, $is_available
        );

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['message']      = 'Donor registered successfully!';
            $_SESSION['message_type'] = 'success';
            header('Location: ' . $base . '/donor/search.php');
            exit();
        } else {
            $errors[] = 'Registration failed: ' . mysqli_error($conn);
        }
    }
}

include '../includes/header.php';
$blood_groups = ['A+','A-','B+','B-','AB+','AB-','O+','O-'];
$cities       = ['Bagalkot', 'Ballari', 'Belagavi', 'Bengaluru Rural', 'Bengaluru Urban', 'Bidar', 'Chamarajanagar', 'Chikkaballapur', 'Chikkamagaluru', 'Chitradurga', 'Dakshina Kannada', 'Davangere', 'Dharwad', 'Gadag', 'Hassan', 'Haveri', 'Kalaburagi', 'Kodagu', 'Kolar', 'Koppal', 'Mandya', 'Mysuru', 'Raichur', 'Ramanagara', 'Shivamogga', 'Tumakuru', 'Udupi', 'Uttara Kannada', 'Vijayapura', 'Yadgir', 'Vijayanagara'];
?>

<div class="page-container">
    <div class="page-header">
        <h1>Register as Donor</h1>
        <p class="text-muted">Your donation can save up to 3 lives</p>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $e): ?><p><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="card form-card">
        <form method="POST" action="" id="donorRegisterForm" novalidate>
            <div class="form-grid">
                <div class="form-group">
                    <label for="name">Full Name *</label>
                    <input type="text" id="name" name="name"
                           value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                           placeholder="Your full name" required>
                    <span class="field-error" id="name-error"></span>
                </div>
                <div class="form-group">
                    <label for="age">Age *</label>
                    <input type="number" id="age" name="age" min="18" max="65"
                           value="<?= htmlspecialchars($_POST['age'] ?? '') ?>"
                           placeholder="18–65" required>
                    <span class="field-error" id="age-error"></span>
                </div>
                <div class="form-group">
                    <label for="blood_group">Blood Group *</label>
                    <select id="blood_group" name="blood_group" required>
                        <option value="">— Select —</option>
                        <?php foreach ($blood_groups as $bg): ?>
                            <option value="<?= $bg ?>" <?= ($_POST['blood_group'] ?? '') === $bg ? 'selected' : '' ?>>
                                <?= $bg ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="city">City *</label>
                    <select id="city" name="city" required>
                        <option value="">— Select City —</option>
                        <?php foreach ($cities as $c): ?>
                            <option value="<?= $c ?>" <?= ($_POST['city'] ?? '') === $c ? 'selected' : '' ?>>
                                <?= $c ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="phone">Phone Number *</label>
                    <input type="tel" id="phone" name="phone"
                           value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>"
                           placeholder="10-digit mobile" maxlength="10" required>
                    <span class="field-error" id="phone-error"></span>
                </div>
                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                           placeholder="you@example.com" required>
                </div>
                <div class="form-group">
                    <label for="last_donation_date">Last Donation Date</label>
                    <input type="date" id="last_donation_date" name="last_donation_date"
                           value="<?= htmlspecialchars($_POST['last_donation_date'] ?? '') ?>">
                </div>
                <div class="form-group form-checkbox">
                    <label>
                        <input type="checkbox" name="is_available"
                               <?= isset($_POST['is_available']) ? 'checked' : 'checked' ?>>
                        I am available to donate
                    </label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Register as Donor 🩸</button>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
