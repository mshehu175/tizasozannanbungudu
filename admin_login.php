<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
include 'db.php';

if(isset($_SESSION['admin'])){
    header("Location: dashboard.php");
    exit();
}

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM admins WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if(!$result){
        die("Query Error: " . $conn->error);
    }

    if($result->num_rows > 0){
        $_SESSION['admin'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>TIZASO Admin Portal</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg, #006400, #00a859);
    height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    font-family:Segoe UI, sans-serif;
}

.login-card{
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(10px);
    border-radius:20px;
    box-shadow:0 20px 40px rgba(0,0,0,0.2);
    padding:40px;
    width:100%;
    max-width:420px;
}

.logo{
    width:80px;
    margin-bottom:15px;
}

.form-control{
    border-radius:10px;
    padding:10px;
}

.btn-success{
    border-radius:30px;
    padding:10px;
    font-weight:600;
    letter-spacing:.5px;
}

.portal-title{
    font-weight:700;
    color:#006400;
}

.footer-text{
    font-size:13px;
    color:#777;
    margin-top:15px;
}
</style>

</head>
<body>

<div class="login-card text-center">

    <!-- TIZASO LOGO -->
    <img src="TIZASO.png" class="logo" alt="TIZASO Logo">

    <h4 class="portal-title mb-2">TIZASO Admin Portal</h4>
    <p class="text-muted mb-4">Secure National Membership System</p>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="post">

        <div class="mb-3">
            <input name="username" class="form-control" placeholder="Username" required>
        </div>

        <div class="mb-3">
            <input name="password" type="password" class="form-control" placeholder="Password" required>
        </div>

        <button name="login" class="btn btn-success w-100">
            Login to Dashboard
        </button>

    </form>

    <div class="footer-text">
        © <?= date('Y') ?> TIZASO National System
    </div>

</div>

</body>
</html>