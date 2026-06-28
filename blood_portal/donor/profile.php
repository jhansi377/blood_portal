<?php
// ============================================================
// FILE: donor/profile.php
// ============================================================
require_once '../includes/auth_check.php';
require_once '../config/db.php';

$user_id = $_SESSION['user_id'];

// Fetch donor linked to current user email
$stmt = mysqli_prepare($conn,
    "SELECT d.* FROM Donor d
     JOIN Users u ON u.email = d.email
     WHERE u.user_id = ?"
);
mysqli_stmt_bind_param($stmt, 'i', $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$donor  = mysqli_fetch_assoc($result);

// Fetch donation history if donor exists
$history = [];
if ($donor) {
    $hstmt = mysqli_prepare($conn,
        "SELECT dh.*, bb.name AS bank_name, bb.city AS bank_city
         FROM DonationHistory dh
         JOIN BloodBank bb ON bb.bank_id = dh.bank_id
         WHERE dh.donor_id = ?
         ORDER BY dh.donation_date DESC"
    );
    mysqli_stmt_bind_param($hstmt, 'i', $donor['donor_id']);
    mysqli_stmt_execute($hstmt);
    $hresult = mysqli_stmt_get_result($hstmt);
    while ($row = mysqli_fetch_assoc($hresult)) {
        $history[] = $row;
    }
}

include '../includes/header.php';
?>

<div class="page-container">
    <div class="page-header">
        <h1>My Donor Profile</h1>
        <p class="text-muted">Your blood donation profile and history</p>
    </div>

    <?php if (!$donor): ?>
        <div class="empty-state">
            <div class="empty-icon">🩸</div>
            <h3>No donor profile found</h3>
            <p>You haven't registered as a donor yet. Register now to get matched with patients!</p>
            <a href="<?= $base ?>/donor/register.php" class="btn btn-primary">Register as Donor</a>
        </div>
    <?php else: ?>
        <div class="profile-grid">
            <div class="card profile-card">
                <div class="profile-avatar-large"><?= strtoupper(substr($donor['name'], 0, 1)) ?></div>
                <h2><?= htmlspecialchars($donor['name']) ?></h2>
                <span class="badge badge-blood badge-lg"><?= htmlspecialchars($donor['blood_group']) ?></span>

                <div class="profile-details">
                    <div class="profile-detail-row">
                        <span class="detail-label">Age</span>
                        <span><?= htmlspecialchars($donor['age']) ?> years</span>
                    </div>
                    <div class="profile-detail-row">
                        <span class="detail-label">City</span>
                        <span><?= htmlspecialchars($donor['city']) ?></span>
                    </div>
                    <div class="profile-detail-row">
                        <span class="detail-label">Phone</span>
                        <span><?= htmlspecialchars($donor['phone']) ?></span>
                    </div>
                    <div class="profile-detail-row">
                        <span class="detail-label">Email</span>
                        <span><?= htmlspecialchars($donor['email']) ?></span>
                    </div>
                    <div class="profile-detail-row">
                        <span class="detail-label">Last Donation</span>
                        <span><?= $donor['last_donation_date'] ? date('d M Y', strtotime($donor['last_donation_date'])) : 'Never' ?></span>
                    </div>
                    <div class="profile-detail-row">
                        <span class="detail-label">Status</span>
                        <span class="badge <?= $donor['is_available'] ? 'badge-success' : 'badge-muted' ?>">
                            <?= $donor['is_available'] ? 'Available' : 'Unavailable' ?>
                        </span>
                    </div>
                </div>
            </div>

            <div class="card">
                <h3>Donation History (<?= count($history) ?> donations)</h3>
                <?php if (empty($history)): ?>
                    <p class="text-muted">No donations recorded yet.</p>
                <?php else: ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Blood Bank</th>
                                <th>City</th>
                                <th>Units</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($history as $h): ?>
                                <tr>
                                    <td><?= date('d M Y', strtotime($h['donation_date'])) ?></td>
                                    <td><?= htmlspecialchars($h['bank_name']) ?></td>
                                    <td><?= htmlspecialchars($h['bank_city']) ?></td>
                                    <td><?= htmlspecialchars($h['units_donated']) ?></td>
                                    <td><span class="badge badge-success"><?= htmlspecialchars($h['status']) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
