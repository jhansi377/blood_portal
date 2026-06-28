<?php
// ============================================================
// FILE: api/inventory_live.php
// PURPOSE: Live polling for full hospital inventory
// ============================================================
error_reporting(0);
ini_set('display_errors', 0);

require_once '../config/db.php';

header('Content-Type: application/json');
ob_clean();

$sql = "SELECT bi.inventory_id, bi.blood_group, bi.units_available, bi.last_updated,
               bb.name AS bank_name, bb.city AS bank_city,
               h.name AS hospital_name, h.hospital_id
        FROM BloodInventory bi
        JOIN BloodBank bb ON bb.bank_id = bi.bank_id
        JOIN Hospital h   ON h.hospital_id = bb.hospital_id
        ORDER BY h.name, bi.blood_group";

$result = mysqli_query($conn, $sql);
$grouped = [];
while ($row = mysqli_fetch_assoc($result)) {
    $row['units_available'] = (int)$row['units_available'];
    $row['formatted_date'] = date('d M', strtotime($row['last_updated']));
    $row['status_cls'] = $row['units_available'] > 10 ? 'inv-green' : ($row['units_available'] >= 5 ? 'inv-amber' : 'inv-red');
    $grouped[$row['hospital_name']][] = $row;
}

echo json_encode(['inventory' => $grouped]);
