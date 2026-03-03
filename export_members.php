<?php
session_start();
if(!isset($_SESSION['admin'])) header('Location: admin_login.php');
include 'db.php';

// Prepare filter
$where = "WHERE 1";

if(isset($_GET['search']) && $_GET['search'] != ''){
    $search = $conn->real_escape_string($_GET['search']);
    $where .= " AND (m.full_name LIKE '%$search%' OR m.phone LIKE '%$search%')";
}

if(isset($_GET['lga']) && $_GET['lga'] != ''){
    $lga = (int)$_GET['lga'];
    $where .= " AND m.lga_id = $lga";
}

if(isset($_GET['ward']) && $_GET['ward'] != ''){
    $ward = (int)$_GET['ward'];
    $where .= " AND m.ward_id = $ward";
}

if(isset($_GET['pu']) && $_GET['pu'] != ''){
    $pu = (int)$_GET['pu'];
    $where .= " AND m.polling_unit_id = $pu";
}

// Query members
$sql = "
SELECT 
m.member_id,
m.full_name,
m.phone,
l.name AS lga,
w.name AS ward,
p.name AS pu
FROM members m
LEFT JOIN lgas l ON m.lga_id = l.id
LEFT JOIN wards w ON m.ward_id = w.id
LEFT JOIN polling_units p ON m.polling_unit_id = p.id
$where
ORDER BY m.id DESC
";

$result = $conn->query($sql);

// CSV headers
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=members_' . date('Ymd_His') . '.csv');

// Output CSV
$output = fopen('php://output', 'w');

// Column headers
fputcsv($output, ['Member ID', 'Full Name', 'Phone', 'LGA', 'Ward', 'Polling Unit']);

// Output data
if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        fputcsv($output, [$row['member_id'], $row['full_name'], $row['phone'], $row['lga'], $row['ward'], $row['pu']]);
    }
}

fclose($output);
exit;