<?php
// ============================================================
// FILE: emergency/fulfill.php
// ============================================================
require_once '../includes/auth_check.php';
require_once '../config/db.php';

// Only admin can fulfill
if ($_SESSION['role'] !== 'admin') {
    $_SESSION['message']      = 'Access denied.';
    $_SESSION['message_type'] = 'error';
    header('Location: ' . $base . '/emergency/list.php');
    exit();
}

$request_id = intval($_GET['request_id'] ?? $_POST['request_id'] ?? 0);

// Fetch request details
$stmt = mysqli_prepare($conn,
    "SELECT er.*, h.name AS hospital_name FROM EmergencyRequest er
     LEFT JOIN Hospital h ON h.hospital_id = er.hospital_id
     WHERE er.request_id = ?"
);
mysqli_stmt_bind_param($stmt, 'i', $request_id);
mysqli_stmt_execute($stmt);
$result  = mysqli_stmt_get_result($stmt);
$request = mysqli_fetch_assoc($result);

if (!$request) {
    $_SESSION['message']      = 'Request not found.';
    $_SESSION['message_type'] = 'error';
    header('Location: ' . $base . '/emergency/list.php');
    exit();
}

// Fetch matching available donors for this blood group
$bg       = $request['blood_group'];
$dstmt    = mysqli_prepare($conn,
    "SELECT donor_id, name, blood_group, city, phone FROM Donor
     WHERE blood_group = ? AND is_available = 1
     ORDER BY last_donation_date ASC"
);
mysqli_stmt_bind_param($dstmt, 's', $bg);
mysqli_stmt_execute($dstmt);
$dresult = mysqli_stmt_get_result($dstmt);
$donors  = [];
while ($row = mysqli_fetch_assoc($dresult)) {
    $donors[] = $row;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $donor_id = intval($_POST['donor_id'] ?? 0);
    if ($donor_id < 1) {
        $_SESSION['message']      = 'Please select a donor.';
        $_SESSION['message_type'] = 'error';
    } else {
        // Call stored procedure
        $rid = mysqli_real_escape_string($conn, $request_id);
        $did = mysqli_real_escape_string($conn, $donor_id);
        $res = mysqli_query($conn, "CALL FulfillRequest($rid, $did)");

        if ($res) {
            while (mysqli_more_results($conn)) { mysqli_next_result($conn); }
            $_SESSION['message']      = "Request #$request_id fulfilled successfully!";
            $_SESSION['message_type'] = 'success';
        } else {
            $_SESSION['message']      = 'Failed to fulfill: ' . mysqli_error($conn);
            $_SESSION['message_type'] = 'error';
        }
        header('Location: ' . $base . '/emergency/list.php');
        exit();
    }
}

include '../includes/header.php';
?>

<div class="page-container">
    <div class="page-header">
        <h1>Fulfill Emergency Request #<?= $request_id ?></h1>
        <p class="text-muted">Select a donor to fulfill this blood request</p>
    </div>

    <div class="card form-card">
        <h3>Request Details</h3>
        <div class="detail-grid">
            <div><strong>Patient:</strong> <?= htmlspecialchars($request['patient_name']) ?></div>
            <div><strong>Blood Group:</strong> <span class="badge badge-blood"><?= htmlspecialchars($request['blood_group']) ?></span></div>
            <div><strong>Units Needed:</strong> <?= htmlspecialchars($request['units_needed']) ?></div>
            <div><strong>Hospital:</strong> <?= htmlspecialchars($request['hospital_name'] ?? '—') ?></div>
            <div><strong>Contact:</strong> <?= htmlspecialchars($request['contact']) ?></div>
            <div><strong>Urgency:</strong>
                <span class="badge badge-urgency-<?= strtolower($request['urgency_level']) ?>">
                    <?= htmlspecialchars($request['urgency_level']) ?>
                </span>
            </div>
        </div>
    </div>

    <div class="card form-card">
        <h3>Select a Donor (<?= count($donors) ?> available for <?= htmlspecialchars($bg) ?>)</h3>

        <?php if (empty($donors)): ?>
            <p class="text-muted">No available donors for this blood group.</p>
        <?php else: ?>
            <form method="POST" action="">
                <input type="hidden" name="request_id" value="<?= $request_id ?>">
                <div class="donor-select-list">
                    <?php foreach ($donors as $d): ?>
                        <label class="donor-select-item">
                            <input type="radio" name="donor_id" value="<?= $d['donor_id'] ?>" required>
                            <div class="donor-select-info">
                                <span class="donor-select-name"><?= htmlspecialchars($d['name']) ?></span>
                                <span class="badge badge-blood"><?= htmlspecialchars($d['blood_group']) ?></span>
                                <span class="text-muted">📍 <?= htmlspecialchars($d['city']) ?></span>
                                <span class="text-muted">📞 <?= htmlspecialchars($d['phone']) ?></span>
                            </div>
                        </label>
                    <?php endforeach; ?>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">✅ Confirm Fulfillment</button>
                    <a href="<?= $base ?>/emergency/list.php" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
