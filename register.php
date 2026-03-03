<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'db.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        /* FORM DATA */
        $full_name = trim($_POST['fullName'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $voter_id = $_POST['voter'] ?? null;
        $gender = $_POST['gender'] ?? '';
        $age = $_POST['age'] ?? null;
        $occupation = $_POST['occupation'] ?? '';
        $state = $_POST['state'] ?? '';
        $lga_id = $_POST['lga_id'] ?? null;
        $ward_id = $_POST['ward_id'] ?? null;
        $polling_unit_id = $_POST['pu_id'] ?? null;
        $club = $_POST['club'] ?? null;

        /* BASIC VALIDATION */

        if ($full_name == '' || $phone == '' || $gender == '' || $age == '') {
            throw new Exception("Please fill all required fields");
        }

        /* PASSPORT UPLOAD */

        $passport_name = '';

        if (isset($_FILES['passport']) && $_FILES['passport']['error'] === 0) {

            $uploadDir = __DIR__ . '/uploads/';

            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $ext = strtolower(pathinfo($_FILES['passport']['name'], PATHINFO_EXTENSION));

            $allowed = ['jpg','jpeg','png','webp'];

            if (!in_array($ext, $allowed)) {
                throw new Exception("Invalid image format. Allowed: JPG, PNG, WEBP");
            }

            $passport_name = 'passport_' . time() . '_' . rand(1000,9999) . '.' . $ext;

            move_uploaded_file($_FILES['passport']['tmp_name'], $uploadDir . $passport_name);
        }

        /* MEMBERSHIP ID */

        $membership_id = 'TIZ' . date('YmdHis') . rand(10,99);

        /* INSERT */

        $stmt = $pdo->prepare("
            INSERT INTO members 
            (member_id, full_name, phone, voter_id, gender, age, occupation, state, lga_id, ward_id, polling_unit_id, club, passport, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");

        $stmt->execute([
            $membership_id,
            $full_name,
            $phone,
            $voter_id,
            $gender,
            $age,
            $occupation,
            $state,
            $lga_id,
            $ward_id,
            $polling_unit_id,
            $club,
            $passport_name
        ]);

        echo json_encode([
            'status' => 'success',
            'membership_id' => $membership_id
        ]);
        exit;

    } catch (Exception $e) {

        echo json_encode([
            'status' => 'error',
            'msg' => $e->getMessage()
        ]);
        exit;
    }
}

echo json_encode([
    'status' => 'error',
    'msg' => 'Invalid request'
]);