<?php
// ============================================================
// FILE: blood/availability.php  (public — no auth required)
// ============================================================
session_start();
require_once '../config/db.php';

// Aggregate units per blood group across all banks
$result = mysqli_query($conn,
    "SELECT blood_group, SUM(units_available) AS total_units
     FROM BloodInventory
     GROUP BY blood_group
     ORDER BY blood_group"
);

$availability = [];
while ($row = mysqli_fetch_assoc($result)) {
    $availability[$row['blood_group']] = intval($row['total_units']);
}

$all_groups = ['A+','A-','B+','B-','AB+','AB-','O+','O-'];

// Blood group colors
$bg_colors = [
    'A+'  => '#DC2626', 'A-'  => '#B91C1C',
    'B+'  => '#2563EB', 'B-'  => '#1D4ED8',
    'AB+' => '#7C3AED', 'AB-' => '#6D28D9',
    'O+'  => '#059669', 'O-'  => '#047857',
];

include '../includes/header.php';
?>

<div class="page-container">
    <div class="page-header">
        <h1>Blood Availability</h1>
        <p class="text-muted">Live blood stock across all registered hospitals and blood banks</p>
    </div>

    <div class="availability-grid" id="availabilityGrid">
        <?php foreach ($all_groups as $group):
            $units = $availability[$group] ?? 0;
            $color = $bg_colors[$group];
            $level = $units > 20 ? 'High' : ($units > 5 ? 'Moderate' : ($units > 0 ? 'Low' : 'Unavailable'));
            $level_cls = $units > 20 ? 'avail-high' : ($units > 5 ? 'avail-mod' : ($units > 0 ? 'avail-low' : 'avail-none'));
            $id = 'avail-' . str_replace(['+','-'], ['plus','minus'], $group);
        ?>
            <div class="avail-card card" id="<?= $id ?>">
                <div class="avail-circle" style="background:<?= $color ?>">
                    <?= $group ?>
                </div>
                <div class="avail-units"><?= $units ?></div>
                <div class="avail-label">units available</div>
                <span class="avail-status <?= $level_cls ?>"><?= $level ?></span>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="card availability-note">
        <p>⚠️ <strong>Note:</strong> Availability updates in real-time as donations are made and requests fulfilled.
           If your required blood group shows low availability, please
           <a href="<?= $base ?>/emergency/request.php">submit an emergency request</a> immediately.</p>
        <p>Last updated: <span id="lastUpdated"><?= date('d M Y, h:i A') ?></span></p>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    function updateAvailability() {
        fetch('../api/live_data.php?action=availability')
            .then(res => res.json())
            .then(data => {
                if (data.availability) {
                    for (const [group, info] of Object.entries(data.availability)) {
                        const id = 'avail-' + group.replace('+', 'plus').replace('-', 'minus');
                        const card = document.getElementById(id);
                        if (card) {
                            card.querySelector('.avail-units').textContent = info.units;
                            const statusBadge = card.querySelector('.avail-status');
                            statusBadge.textContent = info.status;
                            
                            // Update status colors
                            statusBadge.className = 'avail-status';
                            if (info.units > 20) statusBadge.classList.add('avail-high');
                            else if (info.units >= 5) statusBadge.classList.add('avail-mod');
                            else if (info.units > 0) statusBadge.classList.add('avail-low');
                            else statusBadge.classList.add('avail-none');
                        }
                    }
                    document.getElementById('lastUpdated').textContent = new Date().toLocaleString('en-GB', { 
                        day: '2-digit', month: 'short', year: 'numeric', 
                        hour: '2-digit', minute: '2-digit', hour12: true 
                    }).replace(',', '');
                }
            })
            .catch(err => console.error('Availability update error:', err));
    }
    
    // Poll every 5 seconds for dedicated availability page
    setInterval(updateAvailability, 5000);
});
</script>
