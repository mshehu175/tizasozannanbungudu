<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'db.php';

$memberId = $_GET['id'] ?? '';

if (!$memberId) {
    die('No Membership ID supplied.');
}

$stmt = $conn->prepare("
SELECT m.member_id, m.full_name, m.phone, m.state, m.passport, m.created_at,
       l.name AS lga, w.name AS ward, pu.name AS polling_unit
FROM members m
LEFT JOIN lgas l ON m.lga_id = l.id
LEFT JOIN wards w ON m.ward_id = w.id
LEFT JOIN polling_units pu ON m.polling_unit_id = pu.id
WHERE m.member_id = ?
LIMIT 1
");

$stmt->bind_param('s', $memberId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die('Member not found.');
}

$row = $result->fetch_assoc();

foreach ($row as $k => $v) {
    $row[$k] = $v ?? '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>TIZASO Membership Slip</title>

<style>
body{font-family:Arial;background:#f4f6f8;margin:0;padding:20px}

.slip{
    width:900px;
    margin:auto;
    background:#fff;
    border:2px solid #0a7a3d;
    border-radius:10px;
    padding:14px 18px;

    background-image:url('tizaso.png');
    background-repeat:no-repeat;
    background-position:center;
    background-size:420px;
    position:relative;
}

.slip::before{
    content:"";
    position:absolute;
    inset:0;
    background:rgba(255,255,255,0.92);
}

.slip>*{position:relative}

/* HEADER */
.header{
    display:grid;
    grid-template-columns:120px 1fr 120px;
    align-items:center;
    border-bottom:2px solid #0a7a3d;
    padding-bottom:8px;
    margin-bottom:12px;
}

.header img{
    width:100px;
    height:100px;
    object-fit:contain;
}

.title-box{text-align:center}
.title{font-size:22px;font-weight:800;color:#0a7a3d}
.subtitle{font-size:13px;color:#444}

/* BODY */
.grid{display:grid;grid-template-columns:1fr 160px;gap:12px}

.info{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:6px 18px;
    font-size:14px
}

.label{font-weight:700}

.passport{
    width:150px;height:170px;
    border:1px solid #bbb;
    border-radius:6px;
    overflow:hidden
}

.passport img{width:100%;height:100%;object-fit:cover}

.footer{
    display:flex;
    justify-content:space-between;
    margin-top:10px;
    font-size:12px;
    border-top:1px dashed #aaa;
    padding-top:6px;
}

.id{font-weight:900;font-size:16px}

.print-btn{
    margin:12px auto;
    display:block;
    padding:8px 16px;
    background:#0a7a3d;
    color:#fff;
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-weight:600;
}

@media print{
    body{background:#fff;padding:0}
    .print-btn{display:none}
    .slip{border:1px solid #000;width:100%}
}
</style>
</head>
<body>

<div class="slip">

<div class="header">
    <img src="tinibu.jpg">
    <div class="title-box">
        <div class="title">TINUBU/ZANNAH SUPPORT ORGANISATION</div>
        <div class="subtitle">MEMBERSHIP REGISTRATION SLIP</div>
    </div>
    <img src="zanna.jpg">
</div>

<div class="grid">

<div class="info">
    <div><span class="label">Membership ID:</span>
        <span class="id"><?=htmlspecialchars($row['member_id'])?></span>
    </div>

    <div><span class="label">Registration Date:</span>
        <?=date('d M Y', strtotime($row['created_at']))?>
    </div>

    <div><span class="label">Full Name:</span>
        <?=htmlspecialchars($row['full_name'])?>
    </div>

    <div><span class="label">Phone:</span>
        <?=htmlspecialchars($row['phone'])?>
    </div>

    <div><span class="label">State:</span>
        <?=htmlspecialchars($row['state'])?>
    </div>

    <div><span class="label">LGA:</span>
        <?=htmlspecialchars($row['lga'])?>
    </div>

    <div><span class="label">Ward:</span>
        <?=htmlspecialchars($row['ward'])?>
    </div>

    <div><span class="label">Polling Unit:</span>
        <?=htmlspecialchars($row['polling_unit'])?>
    </div>
</div>

<div class="passport">
<?php if ($row['passport']): ?>
    <img src="uploads/<?=htmlspecialchars($row['passport'])?>">
<?php else: ?>
    <img src="tizaso.png">
<?php endif; ?>
</div>

</div>

<div class="footer">
    <div>Generated from TIZASO Membership System</div>
    <div><b>Official Copy</b></div>
</div>

</div>

<button class="print-btn" onclick="window.print()">Print Slip</button>

</body>
</html>