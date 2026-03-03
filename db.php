<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "tizasoregistration";


// ===== MYSQLI CONNECTION =====
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("MySQLi connection failed: " . $conn->connect_error);
}


// ===== PDO CONNECTION =====
try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("PDO connection failed: " . $e->getMessage());
}
?>