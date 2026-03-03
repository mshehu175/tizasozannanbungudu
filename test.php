<?php
include 'db.php';

$ward_id = 1;

$stmt = $pdo->prepare("SELECT id,name FROM polling_units WHERE ward_id=?");
$stmt->execute([$ward_id]);

print_r($stmt->fetchAll());