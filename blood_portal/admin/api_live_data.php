<?php
error_reporting(0);
ini_set('display_errors', 0);

require_once '../includes/auth_check.php';
require_once '../config/db.php';

// If auth_check redirected, it would have called exit(). 
// If we reach here, we are authenticated.

header('Content-Type: application/json');
ob_clean(); // Clear any unexpected output/warnings

// Admin only
if ($_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

// Fetch latest 5 donors
$donors_res = mysqli_query($conn, "SELECT name, blood_group, city, created_at 
                                   FROM Donor 
                                   ORDER BY created_at DESC LIMIT 5");
$donors = [];
if ($donors_res) {
    while ($row = mysqli_fetch_assoc($donors_res)) {
        $donors[] = [
            'type' => 'Donor',
            'name' => $row['name'],
            'detail' => $row['blood_group'] . ' - ' . $row['city'],
            'time' => date('H:i:s', strtotime($row['created_at']))
        ];
    }
}

// Fetch latest 10 emergency requests with hospital names
$req_res = mysqli_query($conn, "SELECT er.*, h.name AS hospital_name 
                                FROM EmergencyRequest er
                                LEFT JOIN Hospital h ON h.hospital_id = er.hospital_id
                                ORDER BY er.created_at DESC LIMIT 10");
$requests = [];
if ($req_res) {
    while ($row = mysqli_fetch_assoc($req_res)) {
        $requests[] = [
            'id' => $row['request_id'],
            'patient' => $row['patient_name'],
            'blood' => $row['blood_group'],
            'units' => $row['units_needed'],
            'hospital' => $row['hospital_name'] ?? '—',
            'contact' => $row['contact'],
            'urgency' => $row['urgency_level'],
            'status' => $row['status'],
            'date' => date('d M Y', strtotime($row['created_at'])),
            'type' => 'Emergency Request', // for the feed
            'name' => $row['patient_name'],
            'detail' => $row['blood_group'] . ' (' . $row['urgency_level'] . ')',
            'time' => date('H:i:s', strtotime($row['created_at']))
        ];
    }
}

// Fetch latest 5 hospitals (Hospital table doesn't have created_at in schema.sql, 
// wait, let me check Hospital table again)
// Looking at schema.sql line 77, Hospital does NOT have created_at.
// I'll skip sorting by time for Hospital or use hospital_id DESC.
$hosp_res = mysqli_query($conn, "SELECT name, city FROM Hospital ORDER BY hospital_id DESC LIMIT 5");
$hospitals = [];
if ($hosp_res) {
    while ($row = mysqli_fetch_assoc($hosp_res)) {
        $hospitals[] = [
            'type' => 'Hospital',
            'name' => $row['name'],
            'detail' => $row['city'],
            'time' => 'Recently'
        ];
    }
}

// Combine and sort by time (though individual lists are already sorted)
$all = array_merge($donors, $requests, $hospitals);

echo json_encode([
    'stats' => [
        'donors' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM Donor"))['cnt'],
        'requests' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM EmergencyRequest WHERE status='Pending'"))['cnt'],
        'hospitals' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM Hospital"))['cnt']
    ],
    'feed' => $all
]);
