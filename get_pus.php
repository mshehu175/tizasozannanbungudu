<?php
include 'db.php';
$ward_id = $_GET['ward_id'] ?? 0;
$stmt = $pdo->prepare("SELECT id, name FROM polling_units WHERE ward_id=? ORDER BY name");
$stmt->execute([$ward_id]);
echo json_encode($stmt->fetchAll());
?>