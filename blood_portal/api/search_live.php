<?php
// ============================================================
// FILE: api/search_live.php
// PURPOSE: Live polling for donor search results
// ============================================================
error_reporting(0);
ini_set('display_errors', 0);

require_once '../config/db.php';

header('Content-Type: application/json');
ob_clean();

$blood_group = $_GET['blood_group'] ?? '';
$city = $_GET['city'] ?? '';

if (empty($blood_group) || empty($city)) {
    echo json_encode(['donors' => []]);
    exit();
}

$bg = mysqli_real_escape_string($conn, $blood_group);
$ct = mysqli_real_escape_string($conn, $city);

$donors = [];
$res = mysqli_query($conn, "CALL SearchCompatibleDonors('$bg', '$ct')");
if ($res) {
    while ($row = mysqli_fetch_assoc($res)) {
        // Mask name and format date
        $row['masked_name'] = strtoupper(substr($row['name'], 0, 1)) . '***';
        $row['initial'] = strtoupper(substr($row['name'], 0, 1));
        $row['formatted_date'] = $row['last_donation_date'] ? date('d M Y', strtotime($row['last_donation_date'])) : 'First time donor';
        $donors[] = $row;
    }
    mysqli_free_result($res);
    while (mysqli_more_results($conn)) { mysqli_next_result($conn); }
}

echo json_encode(['donors' => $donors]);
