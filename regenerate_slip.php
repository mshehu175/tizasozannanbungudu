<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'db.php';

$memberId = $_GET['id'] ?? '';
$phone     = $_GET['phone'] ?? '';

if (!$memberId && !$phone) {
    die('No Member ID or Phone supplied.');
}

$stmt = $conn->prepare("
SELECT m.*, l.name AS lga, w.name AS ward
FROM members m
LEFT JOIN lgas l ON m.lga_id = l.id
LEFT JOIN wards w ON m.ward_id = w.id
WHERE m.member_id = ? OR m.phone = ?
LIMIT 1
");

$stmt->bind_param('ss', $memberId, $phone);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die('Member not found.');
}

$row = $result->fetch_assoc();

/* ===== SERIAL NUMBER GENERATION ===== */

if (empty($row['serial_number'])) {

    $stateCode = "ZA";
    $lgaCode   = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $row['lga']), 0, 3));
    $wardCode  = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $row['ward']), 0, 2));

    do {
        $unique = rand(100,999);
        $serial = "$stateCode-$lgaCode-$wardCode-$unique";

        $check = $conn->prepare("SELECT id FROM members WHERE serial_number=?");
        $check->bind_param('s', $serial);
        $check->execute();
        $exists = $check->get_result()->num_rows;

    } while($exists > 0);

    $update = $conn->prepare("UPDATE members SET serial_number=? WHERE id=?");
    $update->bind_param('si', $serial, $row['id']);
    $update->execute();

} else {
    $serial = $row['serial_number'];
}
?>

<!DOCTYPE html>
<html>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<head>
<meta charset="UTF-8">
<title>Membership Card</title>

<style>
body{
    font-family:Arial, sans-serif;
    background:#f4f6f8;
    text-align:center;
}

/* SUCCESS */
.success{
    margin-top:30px;
}
.success h2{ margin-bottom:5px; }
.success h3{ color:#198754; margin-top:0; }

/* CENTER */
.wrapper{
    display:flex;
    justify-content:center;
    margin-top:20px;
}

/* CARD */
.card{
    width:85.60mm;
    height:53.98mm;
    border-radius:14px;
    overflow:hidden;
    border:2px solid #198754;
    background:#fff;
    box-shadow:0 10px 25px rgba(0,0,0,.15);
    position:relative;
}

/* HEADER */
.header{
    background:#198754;
    color:#fff;
    padding:6px;
    font-size:9pt;
    font-weight:bold;
    display:flex;
    justify-content:space-between;
}

/* BODY */
.body{
    display:flex;
    padding:8px;
    gap:8px;
}

/* PHOTO */
.photo{
    width:22mm;
    height:28mm;
    border-radius:6px;
    overflow:hidden;
    border:2px solid #198754;
}
.photo img{
    width:100%;
    height:100%;
    object-fit:cover;
}

/* DETAILS */
.details{
    flex:1;
    font-size:8pt;
    text-align:left;
}
.label{
    font-size:7pt;
    font-weight:bold;
    color:#555;
    margin-top:2px;
}
.value{
    font-size:9pt;
    font-weight:700;
    white-space:nowrap;
    overflow:hidden;
    text-overflow:ellipsis;
}
.serial{
    color:#198754;
}

/* STATE & LGA SAME ROW */
.row-inline{
    display:flex;
    justify-content:space-between;
    margin-top:4px;
}

/* QR */
.qr{
    position:absolute;
    bottom:6px;
    right:8px;
}
.qr img{
    width:14mm;
    height:14mm;
}

/* BACK */
.back{
    width:85.60mm;
    height:53.98mm;
    border-radius:14px;
    background:linear-gradient(135deg,#198754,#145c32);
    color:white;
    padding-top:20px;
    display:none;
}

/* BUTTONS */
.buttons{
    margin-top:25px;
}
button{
    padding:10px 18px;
    margin:5px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-weight:bold;
}
.primary{
    background:#198754;
    color:white;
}
.secondary{
    background:#e9ecef;
}

@media print{
    body{ background:white; padding:0; }
    .buttons, .success{ display:none; }
}
/* SUCCESS ICON */
.success-icon{
    width:70px;
    height:70px;
    background:#198754;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    margin:0 auto 15px auto;
    box-shadow:0 10px 25px rgba(25,135,84,.3);
    animation:pop 0.6s ease-out;
}

.success-icon i{
    color:white;
    font-size:32px;
}

@keyframes pop{
    0%{transform:scale(0);}
    80%{transform:scale(1.1);}
    100%{transform:scale(1);}
}
/* FORCE PRINT COLORS */
@media print {

    body{
        background:#ffffff !important;
        padding:0;
    }

    .buttons,
    .success{
        display:none !important;
    }

    /* FORCE COLOR PRINTING */
    *{
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    .header{
        background:#198754 !important;
        color:#ffffff !important;
    }

    .card{
        border:2px solid #198754 !important;
        box-shadow:none !important;
    }

    .back{
        background:linear-gradient(135deg,#198754,#145c32) !important;
        color:white !important;
    }
}
</style>

<script>
function printFrontBack(){
    document.getElementById('front').style.display='block';
    document.getElementById('back').style.display='block';
    window.print();
}
function printFront(){
    document.getElementById('front').style.display='block';
    document.getElementById('back').style.display='none';
    window.print();
}
function printBack(){
    document.getElementById('front').style.display='none';
    document.getElementById('back').style.display='block';
    window.print();
    document.getElementById('front').style.display='block';
}
function downloadPDF(){
    window.print();
}
</script>

</head>
<body>

<div class="success">

    <div class="success-icon">
        <i class="bi bi-check-lg"></i>
    </div>

    <h2>Registration Successful!</h2>
    <p>Your membership card has been generated</p>
    <h3><?php echo $serial; ?></h3>

</div>

<div class="wrapper">
<div id="front" class="card">

    <div class="header">
        <div>TINUBU/ZANNAH SUPPORT</div>
        <div>MEMBERSHIP CARD</div>
    </div>

    <div class="body">

        <div class="photo">
            <?php if ($row['passport']): ?>
                <img src="uploads/<?php echo htmlspecialchars($row['passport']); ?>">
            <?php endif; ?>
        </div>

        <div class="details">

            <!-- FULL NAME -->
            <div class="label">Full Name</div>
            <div class="value"><?php echo htmlspecialchars($row['full_name']); ?></div><p>

            <!-- CARD NUMBER -->
            <div class="label">Card Number</div>
            <div class="value serial"><?php echo $serial; ?></div><p>

            <!-- STATE & LGA SAME ROW -->
            <div class="row-inline">
                <div>
                    <div class="label">State</div>
                    <div class="value"><?php echo htmlspecialchars($row['state']); ?></div>
                </div>
                <div>
                    <div class="label">LGA</div>
                    <div class="value"><?php echo htmlspecialchars($row['lga']); ?></div><p>
                </div>
            </div>

            <!-- WARD -->
            <div class="label">Ward</div>
            <div class="value"><?php echo htmlspecialchars($row['ward']); ?></div>

        </div>

    </div>

    <div class="qr">
        <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=<?php 
            echo urlencode("Serial: $serial");
        ?>">
    </div>

</div>
</div>

<div class="wrapper">
<div id="back" class="back">
    <h3>MEMBERSHIP CARD</h3>
    <p>This card remains property of TIZASO</p>
    <p>If found return to Secretariat</p>
</div>
</div>

<div class="buttons">
    <button class="primary" onclick="printFrontBack()">Print Front & Back</button>
    <button class="primary" onclick="downloadPDF()">Download PDF</button>
    <button class="secondary" onclick="printFront()">Front Only</button>
    <button class="secondary" onclick="printBack()">Back Only</button>
</div>

</body>
</html>