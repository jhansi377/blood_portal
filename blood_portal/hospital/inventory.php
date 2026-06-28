<?php
// ============================================================
// FILE: hospital/inventory.php
// ============================================================
session_start();
require_once '../config/db.php';

// Fetch full inventory grouped by hospital
$sql = "SELECT bi.inventory_id, bi.blood_group, bi.units_available, bi.last_updated,
               bb.name AS bank_name, bb.city AS bank_city,
               h.name AS hospital_name, h.hospital_id
        FROM BloodInventory bi
        JOIN BloodBank bb ON bb.bank_id = bi.bank_id
        JOIN Hospital h   ON h.hospital_id = bb.hospital_id
        ORDER BY h.name, bi.blood_group";

$result   = mysqli_query($conn, $sql);
$grouped  = [];
while ($row = mysqli_fetch_assoc($result)) {
    $grouped[$row['hospital_name']][] = $row;
}

include '../includes/header.php';
?>

<div class="page-container">
    <div class="page-header-row">
        <div>
            <h1>Blood Inventory</h1>
            <p class="text-muted">Current blood stock across all hospitals</p>
        </div>
        <?php if (isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin','hospital'])): ?>
            <a href="<?= $base ?>/blood/update.php" class="btn btn-primary">Update Stock</a>
        <?php endif; ?>
    </div>

    <!-- Inventory Legend -->
    <div class="legend-bar card">
        <span class="legend-item"><span class="legend-dot legend-green"></span> &gt; 10 units — Adequate</span>
        <span class="legend-item"><span class="legend-dot legend-amber"></span> 5–10 units — Low</span>
        <span class="legend-item"><span class="legend-dot legend-red"></span> &lt; 5 units — Critical</span>
    </div>

    <div id="inventoryContainer">
        <?php if (empty($grouped)): ?>
            <div class="empty-state">
                <div class="empty-icon">🏥</div>
                <h3>No inventory data found</h3>
            </div>
        <?php else: ?>
            <?php foreach ($grouped as $hospital_name => $items): ?>
                <div class="card inventory-card">
                    <h3>🏥 <?= htmlspecialchars($hospital_name) ?>
                        <span class="text-muted" style="font-size:0.9rem;">— <?= htmlspecialchars($items[0]['bank_city']) ?></span>
                    </h3>
                    <p class="text-muted bank-name">Blood Bank: <?= htmlspecialchars($items[0]['bank_name']) ?></p>
                    <div class="inventory-grid">
                        <?php foreach ($items as $inv):
                            $units = intval($inv['units_available']);
                            $cls   = $units > 10 ? 'inv-green' : ($units >= 5 ? 'inv-amber' : 'inv-red');
                        ?>
                            <div class="inv-item <?= $cls ?>" id="inv-<?= $inv['inventory_id'] ?>">
                                <div class="inv-blood-group"><?= htmlspecialchars($inv['blood_group']) ?></div>
                                <div class="inv-units"><?= $units ?></div>
                                <div class="inv-label">units</div>
                                <div class="inv-updated">Updated: <?= date('d M', strtotime($inv['last_updated'])) ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <div style="text-align: center; margin-top: 20px; color: #64748b; font-size: 0.85rem;">
        <span class="live-indicator-inline">
            <span class="live-dot"></span> System is monitoring live stock levels...
        </span>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    function updateInventory() {
        fetch('../api/inventory_live.php')
            .then(res => res.json())
            .then(data => {
                if (data.inventory) {
                    for (const [hospital, items] of Object.entries(data.inventory)) {
                        items.forEach(inv => {
                            const item = document.getElementById('inv-' + inv.inventory_id);
                            if (item) {
                                item.className = 'inv-item ' + inv.status_cls;
                                item.querySelector('.inv-units').textContent = inv.units_available;
                                item.querySelector('.inv-updated').textContent = 'Updated: ' + inv.formatted_date;
                            }
                        });
                    }
                }
            })
            .catch(err => console.error('Inventory update error:', err));
    }
    
    // Poll every 5 seconds for inventory
    setInterval(updateInventory, 5000);
});
</script>
