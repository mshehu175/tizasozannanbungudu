<?php
include 'db.php';

if (!isset($_GET['ward'])) exit;

$ward_id = intval($_GET['ward']);

$sql = "SELECT id, name FROM polling_units WHERE ward_id = $ward_id ORDER BY name ASC";
$result = $conn->query($sql);

echo '<option value="">Select Polling Unit</option>';

while ($row = $result->fetch_assoc()) {
    echo '<option value="'.$row['id'].'">'.$row['name'].'</option>';
}
?>