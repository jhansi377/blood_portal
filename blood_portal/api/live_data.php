<?php
// ============================================================
// FILE: api/live_data.php
// PURPOSE: Public API for live stats and availability
// ============================================================
error_reporting(0);
ini_set('display_errors', 0);

require_once '../config/db.php';

header('Content-Type: application/json');
ob_clean();

$action = $_GET['action'] ?? 'all';

$response = [];

// 1. Global Stats
if ($action === 'all' || $action === 'stats') {
    $total_donors     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM Donor"))['cnt'];
    $total_hospitals  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM Hospital"))['cnt'];
    $fulfilled        = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM EmergencyRequest WHERE status='Fulfilled'"))['cnt'];
    
    $response['stats'] = [
        'donors'    => $total_donors,
        'hospitals' => $total_hospitals,
        'fulfilled' => $fulfilled
    ];
}

// 2. Blood Availability (Summary)
if ($action === 'all' || $action === 'availability') {
    $sql = "SELECT blood_group, SUM(units_available) as total 
            FROM BloodInventory 
            GROUP BY blood_group";
    $res = mysqli_query($conn, $sql);
    $availability = [];
    while ($row = mysqli_fetch_assoc($res)) {
        $total = (int)$row['total'];
        $status = 'Low';
        if ($total > 10) $status = 'High';
        else if ($total >= 5) $status = 'Moderate';
        
        $availability[$row['blood_group']] = [
            'units'  => $total,
            'status' => $status
        ];
    }
    $response['availability'] = $availability;
}
// 3. Recent Activities (for Live Ticker)
if ($action === 'all' || $action === 'activities') {
    $activities = [];
    
    // Recent Donors
    $donors_res = mysqli_query($conn, "SELECT name, blood_group, city, created_at FROM Donor ORDER BY created_at DESC LIMIT 3");
    while ($row = mysqli_fetch_assoc($donors_res)) {
        $activities[] = [
            'type' => 'donor',
            'msg' => "🩸 " . $row['name'] . " (" . $row['blood_group'] . ") just joined from " . $row['city'],
            'time' => strtotime($row['created_at'])
        ];
    }
    
    // Recent Requests
    $req_res = mysqli_query($conn, "SELECT patient_name, blood_group, status, created_at FROM EmergencyRequest ORDER BY created_at DESC LIMIT 3");
    while ($row = mysqli_fetch_assoc($req_res)) {
        $icon = $row['status'] === 'Fulfilled' ? "✅" : "🚨";
        $verb = $row['status'] === 'Fulfilled' ? "fulfilled" : "requested";
        $activities[] = [
            'type' => 'request',
            'msg' => $icon . " Emergency " . $row['blood_group'] . " request " . $verb . " for " . $row['patient_name'],
            'time' => strtotime($row['created_at'])
        ];
    }
    
    // Sort combined by time
    usort($activities, function($a, $b) { return $b['time'] - $a['time']; });
    $response['activities'] = $activities;
}

echo json_encode($response);
