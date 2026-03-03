<?php
session_start();
if(!isset($_SESSION['admin'])) header('Location: admin_login.php');
include 'db.php';

// SUMMARY COUNTS
$members = $conn->query("SELECT COUNT(*) c FROM members")->fetch_assoc()['c'];
$lgas = $conn->query("SELECT COUNT(*) c FROM lgas")->fetch_assoc()['c'];
$wards = $conn->query("SELECT COUNT(*) c FROM wards")->fetch_assoc()['c'];
$pus = $conn->query("SELECT COUNT(*) c FROM polling_units")->fetch_assoc()['c'];

// Registrations today
$today = $conn->query("
SELECT COUNT(*) c FROM members 
WHERE DATE(created_at)=CURDATE()
")->fetch_assoc()['c'];

// Top LGAs
$topLgas = $conn->query("
SELECT l.name, COUNT(m.id) total
FROM members m
LEFT JOIN lgas l ON m.lga_id=l.id
GROUP BY m.lga_id
ORDER BY total DESC
LIMIT 5
");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>TIZASO National Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
background:#eef1f4;
font-family:Segoe UI;
}

.card{
border:none;
border-radius:14px;
box-shadow:0 6px 20px rgba(0,0,0,.05);
}

.stat{
font-size:30px;
font-weight:700;
}

.navbar{
border-bottom:3px solid #008000;
}

footer{
margin-top:60px;
padding:15px;
text-align:center;
background:#fff;
border-top:1px solid #ddd;
}

.compact-table{
font-size:13px;
}

.compact-table th,
.compact-table td{
white-space:nowrap;
text-align:center;
}

.lga-card{
background:#fff;
border-radius:12px;
padding:15px;
text-align:center;
}

.lga-name{
font-weight:600;
color:#666;
}

.lga-count{
font-size:28px;
font-weight:700;
color:#0d6efd;
}

</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm px-4">
<div class="container-fluid">

<a class="navbar-brand d-flex align-items-center fw-bold text-success" href="#">
<img src="TIZASO.png" style="height:45px;margin-right:10px;">
<span>
<i class="bi bi-shield-check me-1"></i>
TIZASO National Dashboard
</span>
</a>

<div class="d-flex align-items-center">
<span class="me-3 text-muted small">
Welcome, <?= $_SESSION['admin'] ?>
</span>

<a href="logout.php" class="btn btn-outline-danger btn-sm">
<i class="bi bi-box-arrow-right"></i> Logout
</a>
</div>

</div>
</nav>


<div class="container py-4">

<!-- SUMMARY CARDS -->
<div class="row g-4">

<div class="col-md-3">
<div class="card p-3">
<small>Total Members</small>
<div class="stat text-success"><?= $members ?></div>
</div>
</div>

<div class="col-md-3">
<div class="card p-3">
<small>Local Governments</small>
<div class="stat text-primary"><?= $lgas ?></div>
</div>
</div>

<div class="col-md-3">
<div class="card p-3">
<small>Wards</small>
<div class="stat text-warning"><?= $wards ?></div>
</div>
</div>

<div class="col-md-3">
<div class="card p-3">
<small>Polling Units</small>
<div class="stat text-success"><?= $pus ?></div>
</div>
</div>

</div>


<!-- ANALYTICS -->
<div class="row g-4 mt-2">

<div class="col-md-4">
<div class="card p-3 text-center">

<h6 class="text-muted">Registrations Today</h6>

<div style="font-size:35px;font-weight:700;color:#198754">
<?= $today ?>
</div>

<small class="text-muted">New Members Today</small>

</div>
</div>


<div class="col-md-8">
<div class="card p-3">

<h6 class="mb-3">Top Performing LGAs</h6>

<table class="table table-sm">

<thead>
<tr>
<th>#</th>
<th>LGA</th>
<th>Members</th>
</tr>
</thead>

<tbody>

<?php
$i=1;
while($row=$topLgas->fetch_assoc()){
?>

<tr>
<td><?= $i++ ?></td>
<td><?= $row['name'] ?></td>
<td>
<span class="badge bg-success">
<?= $row['total'] ?>
</span>
</td>
</tr>

<?php } ?>

</tbody>

</table>

</div>
</div>

</div>



<!-- SEARCH + REGENERATE -->
<div class="card p-3 mt-4">

<div class="row g-3">

<div class="col-md-6">
<input type="text" id="search" class="form-control" placeholder="Search by Name or Phone">
</div>

<div class="col-md-6">

<form action="regenerate_slip.php" method="GET" target="_blank">

<div class="input-group">

<input type="text" name="phone" class="form-control" placeholder="Re-Generate Slip by Phone" required>

<button class="btn btn-primary">
<i class="bi bi-printer"></i>
</button>

</div>

</form>

</div>

</div>

</div>



<!-- FILTERS -->
<div class="card p-3 mt-4">

<h5>Filter by Location</h5>

<div class="row g-3">

<div class="col-md-4">

<select id="lga" class="form-select">
<option value="">Select LGA</option>

<?php
$lga_list = $conn->query("SELECT id,name FROM lgas ORDER BY name");

while($l = $lga_list->fetch_assoc()){
echo '<option value="'.$l['id'].'">'.$l['name'].'</option>';
}
?>

</select>

</div>


<div class="col-md-4">
<select id="ward" class="form-select">
<option value="">Select Ward</option>
</select>
</div>


<div class="col-md-4">
<select id="pu" class="form-select">
<option value="">Select Polling Unit</option>
</select>
</div>

</div>

</div>



<!-- EXPORT -->
<div class="mt-4">
<button id="exportBtn" class="btn btn-success">
<i class="bi bi-file-earmark-excel"></i> Export to Excel
</button>
</div>



<!-- REGISTERED MEMBERS TABLE -->
<div class="card p-3 mt-3">

<h5>Registered Members</h5>

<div class="table-responsive">

<table class="table table-hover table-sm compact-table">

<thead class="table-light">

<tr>
<th>S/N</th>
<th>ID</th>
<th>Name</th>
<th>Phone</th>
<th>LGA</th>
<th>Ward</th>
<th>Polling Unit</th>
</tr>

</thead>

<tbody id="membersTable"></tbody>

</table>

</div>

</div>



<!-- LGA MEMBER CARDS -->

<div class="card p-3 mt-4">

<h5 class="mb-3">Members Count by Local Government</h5>

<div class="row g-3">

<?php

$lgaMembers = $conn->query("
SELECT l.name AS lga_name, COUNT(m.id) AS total_members
FROM lgas l
LEFT JOIN members m ON m.lga_id = l.id
GROUP BY l.id
ORDER BY l.name ASC
");

while($row = $lgaMembers->fetch_assoc()){
?>

<div class="col-lg-3 col-md-4 col-sm-6">

<div class="lga-card">

<div class="lga-name">
<?= $row['lga_name'] ?>
</div>

<div class="lga-count">
<?= $row['total_members'] ?>
</div>

<small class="text-muted">Members</small>

</div>

</div>

<?php } ?>

</div>

</div>



<!-- REGISTRATION CHART -->

<div class="card p-4 mt-4">

<h5 class="mb-3">Registration Growth</h5>

<canvas id="regChart"></canvas>

</div>


</div>


<footer>
© <?= date('Y') ?> TIZASO Administrator Membership System
</footer>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

// LOAD MEMBERS
function loadMembers(url){
fetch(url)
.then(res => res.text())
.then(data => document.getElementById("membersTable").innerHTML = data);
}

loadMembers("filter_members.php");


// SEARCH
document.getElementById("search").addEventListener("keyup", function(){
loadMembers("filter_members.php?search=" + this.value);
});


// LGA → WARDS
document.getElementById("lga").addEventListener("change", function(){

fetch("fetch_wards.php?lga=" + this.value)
.then(res => res.text())
.then(data => document.getElementById("ward").innerHTML = data);

});


// WARD → PU
document.getElementById("ward").addEventListener("change", function(){

fetch("fetch_pus.php?ward=" + this.value)
.then(res => res.text())
.then(data => document.getElementById("pu").innerHTML = data);

});


// FILTER
document.querySelectorAll("#lga,#ward,#pu").forEach(el=>{

el.addEventListener("change", function(){

const lga = document.getElementById("lga").value;
const ward = document.getElementById("ward").value;
const pu = document.getElementById("pu").value;

loadMembers(`filter_members.php?lga=${lga}&ward=${ward}&pu=${pu}`);

});

});


// EXPORT
document.getElementById("exportBtn").addEventListener("click", function(){

const lga = document.getElementById("lga").value;
const ward = document.getElementById("ward").value;
const pu = document.getElementById("pu").value;
const search = document.getElementById("search").value;

let url = "export_members.php?lga="+lga+"&ward="+ward+"&pu="+pu+"&search="+encodeURIComponent(search);

window.open(url,"_blank");

});


// CHART
fetch("registration_stats.php")
.then(res=>res.json())
.then(data=>{

new Chart(document.getElementById("regChart"),{

type:"line",

data:{
labels:data.labels,

datasets:[{
label:"Registrations",
data:data.values,
borderWidth:3,
fill:false
}]

}

});

});

</script>

</body>
</html>