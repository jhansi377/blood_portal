<?php
// ============================================================
// FILE: hospital/manage.php
// ============================================================
require_once '../includes/auth_check.php';
require_once '../config/db.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $city    = trim($_POST['city'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $email   = trim($_POST['email'] ?? '');

    if (empty($name)) $errors[] = 'Hospital name is required.';
    if (empty($city)) $errors[] = 'City is required.';

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO Hospital (name, city, address, phone, email) VALUES (?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, 'sssss', $name, $city, $address, $phone, $email);
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['message']      = 'Hospital added successfully!';
            $_SESSION['message_type'] = 'success';
            header('Location: ' . $base . '/hospital/manage.php');
            exit();
        } else {
            $errors[] = 'Failed to add hospital: ' . mysqli_error($conn);
        }
    }
}

$result    = mysqli_query($conn, "SELECT * FROM Hospital ORDER BY city, name");
$hospitals = [];
while ($row = mysqli_fetch_assoc($result)) {
    $hospitals[] = $row;
}

include '../includes/header.php';
$cities = ['Bagalkot', 'Ballari', 'Belagavi', 'Bengaluru Rural', 'Bengaluru Urban', 'Bidar', 'Chamarajanagar', 'Chikkaballapur', 'Chikkamagaluru', 'Chitradurga', 'Dakshina Kannada', 'Davangere', 'Dharwad', 'Gadag', 'Hassan', 'Haveri', 'Kalaburagi', 'Kodagu', 'Kolar', 'Koppal', 'Mandya', 'Mysuru', 'Raichur', 'Ramanagara', 'Shivamogga', 'Tumakuru', 'Udupi', 'Uttara Kannada', 'Vijayapura', 'Yadgir', 'Vijayanagara'];
?>

<div class="page-container">
    <div class="page-header">
        <h1>Manage Hospitals</h1>
        <p class="text-muted">Add and view registered hospitals</p>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $e): ?><p><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="card form-card">
        <h3>Add New Hospital</h3>
        <form method="POST" action="">
            <div class="form-grid">
                <div class="form-group">
                    <label>Hospital Name *</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" placeholder="Full hospital name" required>
                </div>
                <div class="form-group">
                    <label>City *</label>
                    <select name="city" required>
                        <option value="">— Select City —</option>
                        <?php foreach ($cities as $c): ?>
                            <option value="<?= $c ?>" <?= ($_POST['city'] ?? '') === $c ? 'selected' : '' ?>><?= $c ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group form-group-full">
                    <label>Address</label>
                    <textarea name="address" placeholder="Full address"><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" placeholder="Phone number">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" placeholder="hospital@email.com">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Add Hospital</button>
        </form>
    </div>

    <div class="card table-card">
        <h3>Registered Hospitals (<?= count($hospitals) ?>)</h3>
        <table class="table">
            <thead>
                <tr><th>ID</th><th>Name</th><th>City</th><th>Phone</th><th>Email</th></tr>
            </thead>
            <tbody>
                <?php foreach ($hospitals as $h): ?>
                    <tr>
                        <td><?= $h['hospital_id'] ?></td>
                        <td><?= htmlspecialchars($h['name']) ?></td>
                        <td><?= htmlspecialchars($h['city']) ?></td>
                        <td><?= htmlspecialchars($h['phone']) ?></td>
                        <td><?= htmlspecialchars($h['email']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
