<?php
// ============================================================
// FILE: emergency/request.php
// ============================================================
session_start();
require_once '../config/db.php';

$errors = [];

// Fetch hospitals for dropdown
$hosp_res  = mysqli_query($conn, "SELECT hospital_id, name, city FROM Hospital ORDER BY city, name");
$hospitals = [];
while ($row = mysqli_fetch_assoc($hosp_res)) {
    $hospitals[] = $row;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_name  = trim($_POST['patient_name'] ?? '');
    $blood_group   = $_POST['blood_group'] ?? '';
    $units_needed  = intval($_POST['units_needed'] ?? 0);
    $hospital_id   = intval($_POST['hospital_id'] ?? 0);
    $contact       = trim($_POST['contact'] ?? '');
    $urgency_level = $_POST['urgency_level'] ?? 'Normal';

    if (empty($patient_name))  $errors[] = 'Patient name is required.';
    if (empty($blood_group))   $errors[] = 'Blood group is required.';
    if ($units_needed < 1)     $errors[] = 'Units needed must be at least 1.';
    if ($hospital_id < 1)      $errors[] = 'Please select a hospital.';
    if (!preg_match('/^\d{10}$/', $contact)) $errors[] = 'Contact must be a valid 10-digit number.';

    $valid_urgency = ['Critical','Urgent','Normal'];
    if (!in_array($urgency_level, $valid_urgency)) $errors[] = 'Invalid urgency level.';

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO EmergencyRequest (patient_name, blood_group, units_needed, hospital_id, contact, urgency_level)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, 'ssiiss',
            $patient_name, $blood_group, $units_needed, $hospital_id, $contact, $urgency_level
        );

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['message']      = 'Emergency request submitted successfully! We are finding donors.';
            $_SESSION['message_type'] = 'success';
            header('Location: ' . $base . '/emergency/list.php');
            exit();
        } else {
            $errors[] = 'Failed to submit request: ' . mysqli_error($conn);
        }
    }
}

include '../includes/header.php';
$blood_groups = ['A+','A-','B+','B-','AB+','AB-','O+','O-'];
?>

<div class="page-container">
    <div class="page-header">
        <h1>🚨 Emergency Blood Request</h1>
        <p class="text-muted">Submit an urgent request — we'll match you with available donors immediately</p>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $e): ?><p><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="card form-card">
        <form method="POST" action="" id="emergencyRequestForm" novalidate>
            <div class="form-grid">
                <div class="form-group">
                    <label for="patient_name">Patient Name *</label>
                    <input type="text" id="patient_name" name="patient_name"
                           value="<?= htmlspecialchars($_POST['patient_name'] ?? '') ?>"
                           placeholder="Full name of patient" required>
                </div>
                <div class="form-group">
                    <label for="contact">Contact Number *</label>
                    <input type="tel" id="contact" name="contact"
                           value="<?= htmlspecialchars($_POST['contact'] ?? '') ?>"
                           placeholder="10-digit mobile" maxlength="10" required>
                </div>
                <div class="form-group">
                    <label for="blood_group">Blood Group Required *</label>
                    <select id="blood_group" name="blood_group" required>
                        <option value="">— Select Blood Group —</option>
                        <?php foreach ($blood_groups as $bg): ?>
                            <option value="<?= $bg ?>" <?= ($_POST['blood_group'] ?? '') === $bg ? 'selected' : '' ?>>
                                <?= $bg ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="units_needed">Units Needed *</label>
                    <input type="number" id="units_needed" name="units_needed" min="1" max="20"
                           value="<?= htmlspecialchars($_POST['units_needed'] ?? '') ?>"
                           placeholder="Number of units" required>
                </div>
                <div class="form-group form-group-full">
                    <label for="hospital_id">Hospital *</label>
                    <select id="hospital_id" name="hospital_id" required>
                        <option value="">— Select Hospital —</option>
                        <?php foreach ($hospitals as $h): ?>
                            <option value="<?= $h['hospital_id'] ?>"
                                <?= intval($_POST['hospital_id'] ?? 0) === $h['hospital_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($h['name']) ?> — <?= htmlspecialchars($h['city']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group form-group-full">
                    <label>Urgency Level *</label>
                    <div class="radio-group">
                        <?php foreach (['Critical','Urgent','Normal'] as $u):
                            $checked = ($_POST['urgency_level'] ?? 'Normal') === $u ? 'checked' : '';
                        ?>
                            <label class="radio-label urgency-<?= strtolower($u) ?>">
                                <input type="radio" name="urgency_level" value="<?= $u ?>" <?= $checked ?>>
                                <?= $u === 'Critical' ? '🔴' : ($u === 'Urgent' ? '🟡' : '🟢') ?> <?= $u ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-danger btn-full" id="submitRequestBtn">
                Submit Emergency Request 🚨
            </button>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
