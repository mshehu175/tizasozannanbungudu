<?php
include 'db.php';

$search = $_GET['search'] ?? '';
$lga = $_GET['lga'] ?? '';
$ward = $_GET['ward'] ?? '';
$pu = $_GET['pu'] ?? '';

$sql = "
SELECT 
m.member_id,
m.full_name,
m.phone,
l.name AS lga,
w.name AS ward,
p.name AS polling_unit
FROM members m
LEFT JOIN lgas l ON m.lga_id = l.id
LEFT JOIN wards w ON m.ward_id = w.id
LEFT JOIN polling_units p ON m.polling_unit_id = p.id
WHERE 1=1
";

if($search){
$sql .= " AND (
m.full_name LIKE '%$search%' OR
m.phone LIKE '%$search%' OR
m.member_id LIKE '%$search%'
)";
}

if($lga){
$sql .= " AND m.lga_id='$lga'";
}

if($ward){
$sql .= " AND m.ward_id='$ward'";
}

if($pu){
$sql .= " AND m.polling_unit_id='$pu'";
}

$sql .= " ORDER BY m.id DESC";

$result = $conn->query($sql);

$sn = 1;

while($row = $result->fetch_assoc()){

echo "<tr>

<td>".$sn++."</td>

<td>".$row['member_id']."</td>

<td>".$row['full_name']."</td>

<td>".$row['phone']."</td>

<td>".$row['lga']."</td>

<td>".$row['ward']."</td>

<td>".$row['polling_unit']."</td>

</tr>";

}
?>