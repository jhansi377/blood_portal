<?php
// ============================================================
// FILE: admin/reports.php
// ============================================================
require_once '../includes/auth_check.php';
require_once '../config/db.php';

if ($_SESSION['role'] !== 'admin') {
    header('Location: ' . $base . '/index.php'); exit();
}

// Blood group donation summary
$bg_summary = mysqli_query($conn,
    "SELECT d.blood_group, COUNT(dh.donation_id) AS total_donations, SUM(dh.units_donated) AS total_units
     FROM DonationHistory dh
     JOIN Donor d ON d.donor_id = dh.donor_id
     GROUP BY d.blood_group ORDER BY total_donations DESC"
);

// Request status summary
$req_summary = mysqli_query($conn,
    "SELECT status, urgency_level, COUNT(*) AS cnt FROM EmergencyRequest GROUP BY status, urgency_level ORDER BY status"
);

// Top cities by donor count
$city_summary = mysqli_query($conn,
    "SELECT city, COUNT(*) AS donor_count FROM Donor GROUP BY city ORDER BY donor_count DESC"
);

// Recent critical logs
$logs = mysqli_query($conn,
    "SELECT rl.*, er.patient_name, er.blood_group FROM RequestLog rl
     JOIN EmergencyRequest er ON er.request_id = rl.request_id
     ORDER BY rl.logged_at DESC LIMIT 10"
);

include '../includes/header.php';
?>

<div class="page-container">
    <div class="page-header">
        <h1>📊 Reports & Analytics</h1>
        <p class="text-muted">Summary statistics for blood donation activity</p>
    </div>

    <div class="reports-grid">
        <!-- Blood Group Donation Summary -->
        <div class="card">
            <h3>Donations by Blood Group</h3>
            <table class="table">
                <thead><tr><th>Blood Group</th><th>Total Donations</th><th>Units Donated</th></tr></thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($bg_summary)): ?>
                        <tr>
                            <td><span class="badge badge-blood"><?= htmlspecialchars($row['blood_group']) ?></span></td>
                            <td><?= $row['total_donations'] ?></td>
                            <td><?= $row['total_units'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Request Status Summary -->
        <div class="card">
            <h3>Requests by Status & Urgency</h3>
            <table class="table">
                <thead><tr><th>Status</th><th>Urgency</th><th>Count</th></tr></thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($req_summary)): ?>
                        <tr>
                            <td><span class="badge badge-status-<?= strtolower($row['status']) ?>"><?= htmlspecialchars($row['status']) ?></span></td>
                            <td><span class="badge badge-urgency-<?= strtolower($row['urgency_level']) ?>"><?= htmlspecialchars($row['urgency_level']) ?></span></td>
                            <td><?= $row['cnt'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- City-wise Donor Count -->
        <div class="card">
            <h3>Donors by City</h3>
            <table class="table">
                <thead><tr><th>City</th><th>Donor Count</th></tr></thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($city_summary)): ?>
                        <tr>
                            <td>📍 <?= htmlspecialchars($row['city']) ?></td>
                            <td><?= $row['donor_count'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Critical Request Logs -->
        <div class="card">
            <h3>Recent Critical Request Logs</h3>
            <?php if (!mysqli_num_rows($logs)): ?>
                <p class="text-muted">No critical logs found.</p>
            <?php else: ?>
                <table class="table">
                    <thead><tr><th>Time</th><th>Patient</th><th>Blood</th><th>Log Message</th></tr></thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($logs)): ?>
                            <tr>
                                <td><?= date('d M, h:i A', strtotime($row['logged_at'])) ?></td>
                                <td><?= htmlspecialchars($row['patient_name']) ?></td>
                                <td><span class="badge badge-blood"><?= htmlspecialchars($row['blood_group']) ?></span></td>
                                <td style="font-size:0.85rem;"><?= htmlspecialchars($row['log_message']) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
