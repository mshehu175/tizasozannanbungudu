<?php
include 'db.php';
$ward_id = $_GET['ward_id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM polling_units WHERE ward_id = ? ORDER BY name ASC");
$stmt->execute([$ward_id]);
$pus = $stmt->fetchAll();
echo json_encode($pus);