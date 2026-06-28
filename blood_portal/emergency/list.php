<?php
// ============================================================
// FILE: emergency/list.php
// ============================================================
require_once '../includes/auth_check.php';
require_once '../config/db.php';

$status_filter = $_GET['status'] ?? 'all';
$valid_statuses = ['all','Pending','Fulfilled','Cancelled'];
if (!in_array($status_filter, $valid_statuses)) $status_filter = 'all';

$where = $status_filter !== 'all'
    ? "WHERE er.status = '" . mysqli_real_escape_string($conn, $status_filter) . "'"
    : '';

$sql = "SELECT er.*, h.name AS hospital_name, h.city AS hospital_city
        FROM EmergencyRequest er
        LEFT JOIN Hospital h ON h.hospital_id = er.hospital_id
        $where
        ORDER BY er.created_at DESC";

$result   = mysqli_query($conn, $sql);
$requests = [];
while ($row = mysqli_fetch_assoc($result)) {
    $requests[] = $row;
}

include '../includes/header.php';
?>

<div class="page-container">
    <div class="page-header-row">
        <div>
            <h1>Emergency Requests</h1>
            <p class="text-muted"><?= count($requests) ?> request<?= count($requests) !== 1 ? 's' : '' ?> found</p>
        </div>
        <a href="<?= $base ?>/emergency/request.php" class="btn btn-danger">+ New Request</a>
    </div>

    <!-- Filter Tabs -->
    <div class="filter-tabs">
        <?php foreach (['all'=>'All','Pending'=>'Pending','Fulfilled'=>'Fulfilled','Cancelled'=>'Cancelled'] as $val => $label): ?>
            <a href="?status=<?= $val ?>"
               class="filter-tab <?= $status_filter === $val ? 'active' : '' ?>">
                <?= $label ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (empty($requests)): ?>
        <div class="empty-state">
            <div class="empty-icon">✅</div>
            <h3>No requests found</h3>
            <p>There are no emergency requests matching this filter.</p>
        </div>
    <?php else: ?>
        <div class="card table-card">
            <table class="table" id="requestsTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Patient</th>
                        <th>Blood</th>
                        <th>Units</th>
                        <th>Hospital</th>
                        <th>Contact</th>
                        <th>Urgency</th>
                        <th>Status</th>
                        <th>Date</th>
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                            <th>Action</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($requests as $r): ?>
                        <tr data-status="<?= htmlspecialchars($r['status']) ?>">
                            <td><?= $r['request_id'] ?></td>
                            <td><?= htmlspecialchars($r['patient_name']) ?></td>
                            <td><span class="badge badge-blood"><?= htmlspecialchars($r['blood_group']) ?></span></td>
                            <td><?= htmlspecialchars($r['units_needed']) ?></td>
                            <td><?= htmlspecialchars($r['hospital_name'] ?? '—') ?>, <?= htmlspecialchars($r['hospital_city'] ?? '') ?></td>
                            <td><?= htmlspecialchars($r['contact']) ?></td>
                            <td>
                                <span class="badge badge-urgency-<?= strtolower(htmlspecialchars($r['urgency_level'])) ?>">
                                    <?= htmlspecialchars($r['urgency_level']) ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-status-<?= strtolower(htmlspecialchars($r['status'])) ?>">
                                    <?= htmlspecialchars($r['status']) ?>
                                </span>
                            </td>
                            <td><?= date('d M Y', strtotime($r['created_at'])) ?></td>
                            <?php if ($_SESSION['role'] === 'admin'): ?>
                                <td>
                                    <?php if ($r['status'] === 'Pending'): ?>
                                        <a href="<?= $base ?>/emergency/fulfill.php?request_id=<?= $r['request_id'] ?>"
                                           class="btn btn-sm btn-primary">Fulfill</a>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
