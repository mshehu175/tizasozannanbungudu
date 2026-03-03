<?php
require_once 'db.php';

$ward_id = $_POST['ward_id'] ?? '';

if (!$ward_id) {
    exit;
}

$stmt = $conn->prepare("SELECT id, name FROM polling_units WHERE ward_id = ? ORDER BY name ASC");
$stmt->bind_param("i", $ward_id);
$stmt->execute();
$result = $stmt->get_result();

echo '<option value="">Select Polling Unit</option>';

while ($row = $result->fetch_assoc()) {
    echo '<option value="'.$row['id'].'">'.$row['name'].'</option>';
}