<?php

include 'db.php';

$lga_id = $_POST['lga_id'];

$stmt = $pdo->prepare("SELECT * FROM wards WHERE lga_id=? ORDER BY name ASC");
$stmt->execute([$lga_id]);

echo '<option value="">Select Ward</option>';

while($row = $stmt->fetch()){

echo '<option value="'.$row['id'].'">'.$row['name'].'</option>';

}

?>