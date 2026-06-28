<?php
// ============================================================
// FILE: donor/search.php
// ============================================================
session_start();
require_once '../config/db.php';

$blood_group = trim($_GET['blood_group'] ?? '');
$city        = trim($_GET['city'] ?? '');
$donors      = [];

if (!empty($blood_group) && !empty($city)) {
    $bg   = mysqli_real_escape_string($conn, $blood_group);
    $ct   = mysqli_real_escape_string($conn, $city);
    $res  = mysqli_query($conn, "CALL SearchCompatibleDonors('$bg', '$ct')");
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $donors[] = $row;
        }
        mysqli_free_result($res);
        // consume extra result sets from stored procedure
        while (mysqli_more_results($conn)) { mysqli_next_result($conn); }
    }
}

include '../includes/header.php';
$blood_groups = ['A+','A-','B+','B-','AB+','AB-','O+','O-'];
$cities       = ['Bagalkot', 'Ballari', 'Belagavi', 'Bengaluru Rural', 'Bengaluru Urban', 'Bidar', 'Chamarajanagar', 'Chikkaballapur', 'Chikkamagaluru', 'Chitradurga', 'Dakshina Kannada', 'Davangere', 'Dharwad', 'Gadag', 'Hassan', 'Haveri', 'Kalaburagi', 'Kodagu', 'Kolar', 'Koppal', 'Mandya', 'Mysuru', 'Raichur', 'Ramanagara', 'Shivamogga', 'Tumakuru', 'Udupi', 'Uttara Kannada', 'Vijayapura', 'Yadgir', 'Vijayanagara'];
?>

<div class="page-container">
    <div class="page-header">
        <h1>Find a Donor</h1>
        <p class="text-muted">Search by blood group and city to find available donors</p>
    </div>

    <div class="card search-card">
        <form method="GET" action="">
            <div class="search-row">
                <div class="form-group">
                    <label for="blood_group">Blood Group</label>
                    <select id="blood_group" name="blood_group" required>
                        <option value="">— Select Blood Group —</option>
                        <?php foreach ($blood_groups as $bg): ?>
                            <option value="<?= $bg ?>" <?= $blood_group === $bg ? 'selected' : '' ?>><?= $bg ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="city">City</label>
                    <select id="city" name="city" required>
                        <option value="">— Select City —</option>
                        <?php foreach ($cities as $c): ?>
                            <option value="<?= $c ?>" <?= $city === $c ? 'selected' : '' ?>><?= $c ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group form-group-btn">
                    <button type="submit" class="btn btn-primary">Search Donors 🔍</button>
                </div>
            </div>
        </form>
    </div>

    <?php if (!empty($blood_group) && !empty($city)): ?>
        <div class="results-header">
            <h3>
                <span id="donorCount"><?= count($donors) ?></span> Donor<?= count($donors) !== 1 ? 's' : '' ?> found
                for <span class="badge badge-blood"><?= htmlspecialchars($blood_group) ?></span>
                in <?= htmlspecialchars($city) ?>
                <span class="live-indicator-inline" style="margin-left: 10px; font-size: 0.8rem; color: #64748b; font-weight: normal;">
                    <span class="live-dot"></span> Monitoring... Last check: <span id="searchSyncTime"><?= date('h:i:s A') ?></span>
                </span>
            </h3>
        </div>

        <div id="donorGridContainer">
            <?php if (empty($donors)): ?>
                <div class="empty-state">
                    <div class="empty-icon">😔</div>
                    <h3>No donors found</h3>
                    <p>No available donors matching your criteria right now. Try a different city or check back later.</p>
                    <a href="<?= $base ?>/emergency/request.php" class="btn btn-danger">Submit Emergency Request</a>
                </div>
            <?php else: ?>
                <div class="donor-grid" id="donorGrid">
                    <?php foreach ($donors as $d):
                        $masked = strtoupper(substr($d['name'], 0, 1)) . '***';
                        $last   = $d['last_donation_date'] ? date('d M Y', strtotime($d['last_donation_date'])) : 'First time donor';
                    ?>
                        <div class="donor-card card" data-id="<?= $d['donor_id'] ?>">
                            <div class="donor-card-top">
                                <div class="donor-avatar"><?= strtoupper(substr($d['name'], 0, 1)) ?></div>
                                <div>
                                    <h4 class="donor-name"><?= htmlspecialchars($masked) ?></h4>
                                    <span class="badge badge-blood"><?= htmlspecialchars($d['blood_group']) ?></span>
                                </div>
                            </div>
                            <div class="donor-meta">
                                <p>📍 <?= htmlspecialchars($d['city']) ?></p>
                                <p>🗓 Last donated: <?= htmlspecialchars($last) ?></p>
                            </div>
                            <a href="tel:<?= htmlspecialchars($d['phone']) ?>" class="btn btn-outline btn-full">
                                📞 Contact Donor
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const bg = "<?= $blood_group ?>";
    const city = "<?= $city ?>";
    
    if (bg && city) {
        function pollDonors() {
            fetch(`../api/search_live.php?blood_group=${encodeURIComponent(bg)}&city=${encodeURIComponent(city)}`)
                .then(res => res.json())
                .then(data => {
                    const grid = document.getElementById('donorGridContainer');
                    const countSpan = document.getElementById('donorCount');
                    
                    if (data.donors.length === 0) {
                        grid.innerHTML = `
                            <div class="empty-state">
                                <div class="empty-icon">😔</div>
                                <h3>No donors found</h3>
                                <p>No available donors matching your criteria right now. Try a different city or check back later.</p>
                                <a href="../emergency/request.php" class="btn btn-danger">Submit Emergency Request</a>
                            </div>`;
                        countSpan.textContent = '0';
                    } else {
                        countSpan.textContent = data.donors.length;
                        let html = '<div class="donor-grid">';
                        data.donors.forEach(d => {
                            html += `
                                <div class="donor-card card" data-id="${d.donor_id}">
                                    <div class="donor-card-top">
                                        <div class="donor-avatar">${d.initial}</div>
                                        <div>
                                            <h4 class="donor-name">${d.masked_name}</h4>
                                            <span class="badge badge-blood">${d.blood_group}</span>
                                        </div>
                                    </div>
                                    <div class="donor-meta">
                                        <p>📍 ${d.city}</p>
                                        <p>🗓 Last donated: ${d.formatted_date}</p>
                                    </div>
                                    <a href="tel:${d.phone}" class="btn btn-outline btn-full">
                                        📞 Contact Donor
                                    </a>
                                </div>`;
                        });
                        html += '</div>';
                        grid.innerHTML = html;
                    }
                    
                    const syncSpan = document.getElementById('searchSyncTime');
                    if(syncSpan) {
                        syncSpan.textContent = new Date().toLocaleTimeString();
                    }
                })
                .catch(err => {
                    console.error('Live search error:', err);
                    const indicator = document.querySelector('.live-indicator-inline');
                    if(indicator) indicator.innerHTML = '❌ Disconnected';
                });
        }
        
        // Poll every 5 seconds for donor search
        setInterval(pollDonors, 5000);
    }
});
</script>
