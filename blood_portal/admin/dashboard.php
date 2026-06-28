<?php
// ============================================================
// FILE: admin/dashboard.php
// ============================================================
require_once '../includes/auth_check.php';
require_once '../config/db.php';

// Admin only
if ($_SESSION['role'] !== 'admin') {
    $_SESSION['message']      = 'Access denied. Admin only.';
    $_SESSION['message_type'] = 'error';
    header('Location: ' . $base . '/index.php');
    exit();
}

// Stat queries
$total_donors     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM Donor"))['cnt'];
$pending_requests = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM EmergencyRequest WHERE status='Pending'"))['cnt'];
$fulfilled        = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM EmergencyRequest WHERE status='Fulfilled'"))['cnt'];
$critical_pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM EmergencyRequest WHERE urgency_level='Critical' AND status='Pending'"))['cnt'];
$total_hospitals  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM Hospital"))['cnt'];

// Filter
$filter = $_GET['filter'] ?? 'all';
$valid_filters = ['all','Pending','Fulfilled','Critical','Cancelled'];
if (!in_array($filter, $valid_filters)) $filter = 'all';

$where = '';
if ($filter === 'Critical') {
    $where = "WHERE er.urgency_level = 'Critical'";
} elseif (in_array($filter, ['Pending','Fulfilled','Cancelled'])) {
    $where = "WHERE er.status = '$filter'";
}

$sql = "SELECT er.*, h.name AS hospital_name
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
    <div class="page-header">
        <h1>Admin Dashboard</h1>
        <p class="text-muted">Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?></p>
    </div>

    <!-- Stat Cards -->
    <div class="stat-grid">
        <div class="stat-card" id="statDonors">
            <div class="stat-number"><?= $total_donors ?></div>
            <div class="stat-label">Total Donors</div>
            <div class="stat-icon">🩸</div>
        </div>
        <div class="stat-card stat-card-amber" id="statPending">
            <div class="stat-number"><?= $pending_requests ?></div>
            <div class="stat-label">Pending Requests</div>
            <div class="stat-icon">⏳</div>
        </div>
        <div class="stat-card stat-card-green" id="statFulfilled">
            <div class="stat-number"><?= $fulfilled ?></div>
            <div class="stat-label">Fulfilled</div>
            <div class="stat-icon">✅</div>
        </div>
        <div class="stat-card stat-card-red" id="statCritical">
            <div class="stat-number"><?= $critical_pending ?></div>
            <div class="stat-label">Critical Pending</div>
            <div class="stat-icon">🚨</div>
        </div>
        <div class="stat-card" id="statHospitals">
            <div class="stat-number"><?= $total_hospitals ?></div>
            <div class="stat-label">Hospitals</div>
            <div class="stat-icon">🏥</div>
        </div>
    </div>

    <!-- Live Registration Feed [NEW] -->
    <div class="card live-feed-card">
        <div class="live-feed-header">
            <h3>Live Registration Feed</h3>
            <div class="live-indicator">
                <span class="live-dot"></span>
                Live
            </div>
        </div>
        <div class="feed-list" id="liveFeed">
            <p class="text-muted">Initializing live feed...</p>
        </div>
    </div>

    <!-- Filter Buttons -->
    <div class="filter-tabs" id="adminFilterTabs">
        <?php foreach (['all'=>'All','Pending'=>'Pending','Fulfilled'=>'Fulfilled','Critical'=>'Critical','Cancelled'=>'Cancelled'] as $val => $lbl): ?>
            <a href="?filter=<?= $val ?>"
               class="filter-tab <?= $filter === $val ? 'active' : '' ?>"
               data-filter="<?= $val ?>">
                <?= $lbl ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Requests Table -->
    <div class="card table-card">
        <div class="live-feed-header">
            <h3>Emergency Requests</h3>
            <div class="live-indicator">
                <span class="live-dot"></span>
                Auto-refreshing
            </div>
        </div>
        <div id="requestsTableContainer">
            <?php if (empty($requests)): ?>
                <p class="text-muted">No requests for this filter.</p>
            <?php else: ?>
                <table class="table" id="adminRequestsTable">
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
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="requestsTableBody">
                        <?php foreach ($requests as $r): ?>
                            <tr data-id="<?= $r['request_id'] ?>" 
                                data-status="<?= htmlspecialchars($r['status']) ?>"
                                data-urgency="<?= htmlspecialchars($r['urgency_level']) ?>">
                                <td><?= $r['request_id'] ?></td>
                                <td><?= htmlspecialchars($r['patient_name']) ?></td>
                                <td><span class="badge badge-blood"><?= htmlspecialchars($r['blood_group']) ?></span></td>
                                <td><?= htmlspecialchars($r['units_needed']) ?></td>
                                <td><?= htmlspecialchars($r['hospital_name'] ?? '—') ?></td>
                                <td><?= htmlspecialchars($r['contact']) ?></td>
                                <td>
                                    <span class="badge badge-urgency-<?= strtolower($r['urgency_level']) ?>">
                                        <?= htmlspecialchars($r['urgency_level']) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-status-<?= strtolower($r['status']) ?>">
                                        <?= htmlspecialchars($r['status']) ?>
                                    </span>
                                </td>
                                <td><?= date('d M Y', strtotime($r['created_at'])) ?></td>
                                <td>
                                    <?php if ($r['status'] === 'Pending'): ?>
                                        <a href="<?= $base ?>/emergency/fulfill.php?request_id=<?= $r['request_id'] ?>"
                                           class="btn btn-sm btn-primary">Mark Fulfilled</a>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="admin-quick-links">
        <a href="<?= $base ?>/donor/register.php"   class="card quick-link-card">➕ Add Donor</a>
        <a href="<?= $base ?>/hospital/manage.php"  class="card quick-link-card">🏥 Manage Hospitals</a>
        <a href="<?= $base ?>/blood/update.php"     class="card quick-link-card">🩸 Update Inventory</a>
        <a href="<?= $base ?>/admin/reports.php"    class="card quick-link-card">📊 Reports</a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const liveFeed = document.getElementById('liveFeed');
    const requestsTableBody = document.getElementById('requestsTableBody');
    const stats = {
        donors: document.querySelector('#statDonors .stat-number'),
        pending: document.querySelector('#statPending .stat-number'),
        fulfilled: document.querySelector('#statFulfilled .stat-number'),
        critical: document.querySelector('#statCritical .stat-number'),
        hospitals: document.querySelector('#statHospitals .stat-number')
    };

    function updateLiveFeed() {
        fetch('api_live_data.php')
            .then(response => response.json())
            .then(data => {
                // Update Stats
                if (stats.donors) stats.donors.textContent = data.stats.donors;
                if (stats.pending) stats.pending.textContent = data.stats.requests;
                if (stats.hospitals) stats.hospitals.textContent = data.stats.hospitals;

                // Update Feed
                if (data.feed.length === 0) {
                    liveFeed.innerHTML = '<p class="text-muted">No recent registrations.</p>';
                } else {
                    let feedHtml = '';
                    data.feed.filter(item => item.type).forEach(item => {
                        const typeClass = 'feed-item-' + item.type.replace(' ', '-');
                        feedHtml += `
                            <div class="feed-item ${typeClass}">
                                <div class="feed-item-info">
                                    <span class="feed-item-type">${item.type}</span>
                                    <span class="feed-item-name">${item.name}</span>
                                    <span class="feed-item-detail">${item.detail}</span>
                                </div>
                                <span class="feed-item-time">${item.time}</span>
                            </div>
                        `;
                    });
                    liveFeed.innerHTML = feedHtml;
                }

                // Update Table (if on "all" or matching filter)
                if (requestsTableBody && data.feed) {
                    const reqs = data.feed.filter(item => item.id);
                    if (reqs.length > 0) {
                        let tableHtml = '';
                        reqs.forEach(r => {
                            tableHtml += `
                                <tr data-id="${r.id}" data-status="${r.status}" data-urgency="${r.urgency}">
                                    <td>${r.id}</td>
                                    <td>${r.patient}</td>
                                    <td><span class="badge badge-blood">${r.blood}</span></td>
                                    <td>${r.units}</td>
                                    <td>${r.hospital}</td>
                                    <td>${r.contact}</td>
                                    <td><span class="badge badge-urgency-${r.urgency.toLowerCase()}">${r.urgency}</span></td>
                                    <td><span class="badge badge-status-${r.status.toLowerCase()}">${r.status}</span></td>
                                    <td>${r.date}</td>
                                    <td>
                                        ${r.status === 'Pending' 
                                            ? `<a href="../emergency/fulfill.php?request_id=${r.id}" class="btn btn-sm btn-primary">Mark Fulfilled</a>`
                                            : '<span class="text-muted">—</span>'}
                                    </td>
                                </tr>
                            `;
                        });
                        requestsTableBody.innerHTML = tableHtml;
                    }
                }
            })
            .catch(err => console.error('Error fetching live data:', err));
    }

    // Initial fetch
    updateLiveFeed();

    // Poll every 5 seconds
    setInterval(updateLiveFeed, 5000);
});
</script>
