<?php
include 'db.php';

/* LOAD LGAS */
$lgas = $pdo->query("SELECT id,name FROM lgas ORDER BY name ASC")->fetchAll();

/* FETCH WARDS */
if(isset($_POST['get_wards']))
{
    $lga_id = $_POST['lga_id'];

    $stmt = $pdo->prepare("SELECT id,name FROM wards WHERE lga_id=? ORDER BY name ASC");
    $stmt->execute([$lga_id]);

    echo '<option value="">-- Select Ward --</option>';

    while($row = $stmt->fetch())
    {
        echo '<option value="'.$row['id'].'">'.$row['name'].'</option>';
    }

    exit;
}


/* FETCH POLLING UNITS */
if(isset($_POST['get_pu']))
{
    $ward_id = $_POST['ward_id'];

    $stmt = $pdo->prepare("SELECT id,name FROM polling_units WHERE ward_id=? ORDER BY name ASC");
    $stmt->execute([$ward_id]);

    echo '<option value="">-- Select Polling Unit --</option>';

    while($row = $stmt->fetch())
    {
        echo '<option value="'.$row['id'].'">'.$row['name'].'</option>';
    }

    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>TINUBU / ZANNAH SUPPORT ORGANIZATION</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
:root{
  --apc-green:#008000;
  --apc-blue:#003399;
}

/* ========= PRELOADER ========= */
#preloader{
  position:fixed;
  width:100%;
  height:100%;
  background:#ffffff;
  z-index:99999;
  display:flex;
  align-items:center;
  justify-content:center;
  flex-direction:column;
  text-align:center;
}
#preloader img{
  width:130px;
  margin-bottom:20px;
  animation:pulse 1.5s infinite;
}
@keyframes pulse{
  0%{transform:scale(1);}
  50%{transform:scale(1.08);}
  100%{transform:scale(1);}
}

/* PREMIUM WELCOME MODAL */
#welcomeModal .modal-content{
  border-radius:1.5rem;
  box-shadow:0 15px 35px rgba(0,0,0,.4);
  overflow:hidden;
}
#welcomeModal .modal-header{
  background:linear-gradient(45deg, var(--apc-green), var(--apc-blue));
  color:white;
  border-bottom:none;
  justify-content:center;
  text-align:center;
}
#welcomeModal .modal-title{
  font-weight:900;
  font-size:1.5rem;
}
#welcomeModal .modal-body{
  max-height:60vh;
  overflow-y:auto;
  font-size:1rem;
  line-height:1.6;
  padding:2rem;
}
#welcomeModal .modal-body::-webkit-scrollbar {
  width: 8px;
}
#welcomeModal .modal-body::-webkit-scrollbar-thumb {
  background-color: var(--apc-green);
  border-radius: 4px;
}
#welcomeModal .btn-success{
  background: var(--apc-green);
  border:none;
  font-weight:700;
  padding:.75rem 2rem;
  border-radius:50px;
  transition:.3s;
}
#welcomeModal .btn-success:hover{
  background: var(--apc-blue);
  color:white;
}

/* NAVBAR */
.navbar{
  background:#fff!important;
  border-bottom:3px solid var(--apc-green);
}
.navbar-brand{
  color:var(--apc-green)!important;
  font-weight:800;
}
.navbar-logo{height:48px;}

/* HERO — ZANNAH BACKGROUND */
.hero{
  padding:5rem 0 3rem;
  text-align:center;
  background:
    linear-gradient(rgba(0,0,0,.6), rgba(0,0,0,.6)),
    url('zanna.jpg');
  background-size:cover;
  background-position:center;
  background-repeat:no-repeat;
}
.title{
  font-weight:900;
  text-transform:uppercase;
  color:#fff;
}

/* BUTTON */
.btn-join{
  background:var(--apc-green);
  color:#fff;
  font-weight:700;
  padding:.75rem 1.5rem;
  border-radius:50px;
}

/* LEADER IMAGES */
.avatar{
  aspect-ratio:3/4;
  object-fit:cover;
  border-radius:1rem;
  border:4px solid #fff;
  box-shadow:0 15px 35px rgba(0,0,0,.3);
  transition:.4s;
}
.avatar:hover{transform:translateY(-8px) scale(1.05);}

/* PROJECT CARD */
.project-card{
  background:#fff;
  border-radius:1.5rem;
  padding:2rem;
  text-align:center;
  box-shadow:0 15px 35px rgba(0,0,0,.15);
  transition:.4s;
}
.project-card:hover{transform:translateY(-6px);}

/* ACHIEVEMENT */
.achievement{
  background:#fff;
  padding:1.5rem;
  border-radius:1rem;
  box-shadow:0 10px 25px rgba(0,0,0,.15);
}

/* FOOTER */
footer{
  background:#f0f0f0;
  padding:2rem 0;
  text-align:center;
}

/* FLOATING WHATSAPP */
#join-button{
  position:fixed;
  bottom:30px;
  right:30px;
  z-index:999;
  background:#25D366;
  color:#fff;
  padding:.75rem 1.5rem;
  border-radius:50px;
  text-decoration:none;
  font-weight:bold;
}
.success-circle{
    width:80px;
    height:80px;
    background:#28a745;
    color:#fff;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:40px;
    margin:auto;
    box-shadow:0 8px 20px rgba(0,128,0,.3);
}

html, body {
  overscroll-behavior-y: none;
  scroll-behavior: smooth;
  -webkit-tap-highlight-color: transparent;
}

button, .btn {
  transition: all .2s ease-in-out;
}

button:active, .btn:active {
  transform: scale(.96);
}



/* PROFILE IMAGE PREMIUM EFFECT */

.profile-wrapper{
    position:relative;
    width:320px;
    height:320px;
    margin:auto;
    display:flex;
    align-items:center;
    justify-content:center;
}

.bio-img{
    width:280px;
    height:280px;
    object-fit:cover;
    border-radius:50%;
    border:6px solid white;
    box-shadow:0 20px 50px rgba(0,0,0,.25);
    animation:float 4s ease-in-out infinite;
    position:relative;
    z-index:2;
}

/* Glowing Animated Ring */
.profile-wrapper::before{
    content:'';
    position:absolute;
    width:320px;
    height:320px;
    border-radius:50%;
    background:conic-gradient(
        #008000,
        #003399,
        #008000,
        #003399,
        #008000
    );
    animation:spin 6s linear infinite;
    z-index:1;
}

.profile-wrapper::after{
    content:'';
    position:absolute;
    width:300px;
    height:300px;
    border-radius:50%;
    background:white;
    z-index:1;
}

/* Floating Animation */
@keyframes float{
    0%{transform:translateY(0px);}
    50%{transform:translateY(-12px);}
    100%{transform:translateY(0px);}
}

/* Ring Rotation */
@keyframes spin{
    0%{transform:rotate(0deg);}
    100%{transform:rotate(360deg);}
}

.profile-name{
    letter-spacing:1px;
}

/* ===== WHITE MODERN BIO SECTION ===== */
.modern-bio{
    background:#ffffff;
    padding-top:100px;
    padding-bottom:100px;
}

/* Modern Card Style */
.bio-card{
    background:#ffffff;
    border-radius:20px;
    padding:35px;
    color:#333;
    box-shadow:0 20px 40px rgba(0,0,0,.08);
    transition:.4s ease;
    text-align:left;
    border:1px solid rgba(0,0,0,.05);
}

.bio-card:hover{
    transform:translateY(-10px);
    box-shadow:0 25px 50px rgba(0,0,0,.15);
}

.bio-card h5{
    font-weight:700;
    margin-bottom:15px;
    color:#003399;
}

/* PROFILE CENTER FIX */
.profile-wrapper{
    position:relative;
    width:320px;
    height:320px;
    display:flex;
    align-items:center;
    justify-content:center;
    margin:auto;
}

.bio-img{
    width:280px;
    height:280px;
    object-fit:cover;
    border-radius:50%;
    border:6px solid #ffffff;
    box-shadow:0 20px 50px rgba(0,0,0,.15);
    animation:float 4s ease-in-out infinite;
    position:relative;
    z-index:2;
}

/* Animated Ring (Now softer for white background) */
.profile-wrapper::before{
    content:'';
    position:absolute;
    width:320px;
    height:320px;
    border-radius:50%;
    background:conic-gradient(#008000,#003399,#008000);
    animation:spin 6s linear infinite;
    opacity:.7;
}

.profile-wrapper::after{
    content:'';
    position:absolute;
    width:300px;
    height:300px;
    border-radius:50%;
    background:#ffffff;
}

/* Floating Animation */
@keyframes float{
    0%{transform:translateY(0px);}
    50%{transform:translateY(-12px);}
    100%{transform:translateY(0px);}
}

@keyframes spin{
    0%{transform:rotate(0deg);}
    100%{transform:rotate(360deg);}
}

/* Scroll Animation */
.animate,
.animate-delay{
    opacity:0;
    transform:translateY(40px);
    transition:all .8s ease;
}

.animate.show,
.animate-delay.show{
    opacity:1;
    transform:translateY(0);
}
/* ===== PROFILE NAME STYLE ===== */
.profile-name{
    font-size:32px;
    font-weight:900;
    margin-top:20px;
    color:#003399;
    letter-spacing:1px;
    text-transform:uppercase;
    text-shadow:0 3px 10px rgba(0,0,0,.08);
}

/* Optional: Subtitle Styling */
.profile-name + p{
    font-size:16px;
    font-weight:500;
    color:#555;
}

/* ===== MODERN ACHIEVEMENTS (WHITE VERSION) ===== */
.modern-achievements{
    background:#ffffff;
    padding-top:100px;
    padding-bottom:100px;
}

.stat-card{
    background:#ffffff;
    border-radius:20px;
    padding:40px;
    color:#003399;
    box-shadow:0 20px 40px rgba(0,0,0,.08);
    transition:.4s ease;
    border:1px solid rgba(0,0,0,.05);
}

.stat-card:hover{
    transform:translateY(-10px);
    box-shadow:0 25px 50px rgba(0,0,0,.12);
}

.stat-card h1{
    font-size:48px;
    font-weight:900;
    color:#008000;
}


/* ===== MODERN PROJECTS (WHITE VERSION) ===== */
.modern-projects{
    background:#ffffff;
    padding-top:100px;
    padding-bottom:100px;
}

.project-modern{
    background:#ffffff;
    border-radius:20px;
    padding:40px;
    color:#333;
    box-shadow:0 15px 35px rgba(0,0,0,.08);
    transition:.4s ease;
    border:1px solid rgba(0,0,0,.05);
}

.project-modern:hover{
    transform:translateY(-10px);
    box-shadow:0 25px 50px rgba(0,0,0,.15);
}

.project-modern i{
    font-size:40px;
    margin-bottom:20px;
    display:block;
    color:#008000;
}


/* ===== MODERN ABOUT (WHITE VERSION) ===== */
.modern-about{
    background:#ffffff;
    padding:100px 20px;
    color:#333;
    border-top:1px solid rgba(0,0,0,.05);
}

.modern-about h2{
    font-size:36px;
    color:#003399;
}

.modern-about .btn{
    background:#008000;
    color:white;
    border:none;
    transition:.3s;
}

.modern-about .btn:hover{
    background:#003399;
}

/* ===== MODERN SECTION TITLES ===== */
.section-title{
    font-size:34px;
    font-weight:800;
    color:#003399;
    position:relative;
    display:inline-block;
    padding-bottom:15px;
}

/* Stylish Underline Accent */
.section-title::after{
    content:'';
    position:absolute;
    left:50%;
    bottom:0;
    transform:translateX(-50%);
    width:80px;
    height:4px;
    background:linear-gradient(90deg,#008000,#003399);
    border-radius:10px;
}
/* ===== KEY ACHIEVEMENTS ===== */
.modern-achievements{
    background:#ffffff;
    padding-top:100px;
    padding-bottom:100px;
}

.stat-card{
    background:#ffffff;
    border-radius:20px;
    padding:40px;
    box-shadow:0 20px 40px rgba(0,0,0,.08);
    transition:.4s ease;
    border:1px solid rgba(0,0,0,.05);
}

.stat-card:hover{
    transform:translateY(-10px);
    box-shadow:0 25px 50px rgba(0,0,0,.15);
}

.stat-card h1{
    font-size:48px;
    font-weight:900;
    color:#008000;
}

.stat-card p{
    font-weight:500;
    color:#333;
}

.stat-icon{
    font-size:35px;
    color:#003399;
    margin-bottom:15px;
}

.bio-img {
    width: 180px;
    height: 180px;
    object-fit: cover;
}
</style>



<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="TIZASO">
</head>

<body>


<!-- INSTALL APP BUTTON -->
<button id="installBtn" 
style="display:none;position:fixed;bottom:90px;right:30px;z-index:9999;
background:#008000;color:#fff;border:none;padding:10px 20px;
border-radius:50px;font-weight:bold;box-shadow:0 4px 12px rgba(0,0,0,.3);">
📲 Install App
</button>



<!-- PRELOADER -->
<div id="preloader">
  <h1>ZANNAH NA KOWA...</h1>
  <img src="zanna.jpg" alt="Logo">
  <h2 style="color:#008000;font-weight:900;">
    TINUBU / ZANNAH SUPPORT ORGANIZATION PORTAL
  </h2>
  
</div>

<!-- PREMIUM WELCOME POPUP -->
<div class="modal fade" id="welcomeModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold text-center">
          WELCOME TO TINUBU/ZANNAN BUNGUDU SUPPORTERS REGISTRATION PAGE
        </h5>
      </div>
      <div class="modal-body">
        <p>This platform was designed to bring together all Zamfara state people who has an interest in Tinubu and Zannan Bungudu political movement to promote good governance, accountability, hospitality and transparency in Zamfara state comes 2027.</p>
        <p><b>Register Now</b></p>
        <p>Here, you can register your Details to be a member in Tinubu and Zannan Bungudu political movement and also to stay informed about political activities and leadership initiatives offered by Tinubu and Zannan Bungudu across Zamfara state.</p>
        <p>By joining, you become part of a network and information-sharing Member to others Zamfara state people regarding the capacity, quality and strength of Tinubu and Zannan Bungudu in leading Zamfara state aimed at building confidence, strengthening trust in leadership styles of Tinubu and Zannan Bungudu comes 2027.</p>
        <p>Thank you for your interest and involvement.</p>
      </div>
      <div class="modal-footer justify-content-center">
        <button class="btn btn-success" data-bs-dismiss="modal">Continue to Registration Page</button>
      </div>
    </div>
  </div>
</div>

<!-- MAIN CONTENT -->
<div id="main-content" style="display:none;">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg sticky-top navbar-light">
<div class="container">
<a class="navbar-brand" href="#">
<img src="TIZASO.png" class="navbar-logo">
TINUBU / ZANNAH SUPPORT ORGANIZATION
</a>
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
<span class="navbar-toggler-icon"></span>
</button>
<div id="nav" class="collapse navbar-collapse">
<ul class="navbar-nav ms-auto">
<li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
<li class="nav-item"><a class="nav-link" href="#biography">Biography</a></li>
<li class="nav-item"><a class="nav-link" href="#projects">Projects</a></li>
<li class="nav-item"><a class="nav-link" href="#about">About</a></li>
</ul>
</div>
</div>
</nav>

<!-- HERO -->
<header id="home" class="hero">
<div class="container">
<h1 class="display-5 title">TINUBU / ZANNAH SUPPORT ORGANIZATION</h1>
<h3 class="text-white">TIZASO</h3>
<p class="text-white">Mobilizing for progressive leadership, unity and development across Zamfara State towards 2027.</p>

<!-- JOIN BUTTON -->
<button class="btn btn-join btn-lg mt-3" data-bs-toggle="modal" data-bs-target="#membershipModal">
Join the Movement
</button>

<div class="row g-4 justify-content-center mt-5">
<div class="col-md-3"><img src="bola.jpg" class="w-100 avatar"></div>
<div class="col-md-3"><img src="shehi.jpg" class="w-100 avatar"></div>
<div class="col-md-3"><img src="belmat.jpeg" class="w-100 avatar"></div>
<div class="col-md-3"><img src="zanna.jpg" class="w-100 avatar"></div>
</div>
</div>
</header>

<!-- MEMBERSHIP MODAL -->
<div class="modal fade" id="membershipModal" tabindex="-1">
<div class="modal-dialog modal-xl modal-dialog-centered">
<div class="modal-content">
<div class="modal-body bg-light">

<div class="text-center bg-white p-3 rounded shadow-sm mb-4">
<div class="row align-items-center">

<!-- Tinubu -->
<div class="col-3 text-start text-center">
<img src="tinibu.jpg" class="img-fluid rounded" style="max-height:90px;border:3px solid red;">
<div class="fw-bold small mt-2">Asiwaju Bola Ahmed Tinubu</div>
<div class="text-danger small">For President 2027</div>
</div>

<!-- Logo -->
<div class="col-6 text-center">
<img src="TIZASO.png" style="width:70px;">
<h6 class="fw-bold mt-2 mb-0">TINUBU/ZANNAH SUPPORT ORGANISATION</h6>
<div class="fw-bold text-success">(TIZASO)</div>
</div>

<!-- Zannah -->
<div class="col-3 text-end text-center">
<img src="zanna.jpg" class="img-fluid rounded" style="max-height:90px;border:3px solid red;">
<div class="fw-bold small mt-2">Hon. Abdulmalik Zubairu <br>(Zannah Bungudu)</div>
<div class="text-danger small">For Zamfara State Governor 2027</div>
</div>

</div>

<div class="mt-3">
<span class="bg-danger text-white px-4 py-2 fw-bold rounded">MEMBERSHIP FORM</span>
</div>

</div>

<form method="POST" enctype="multipart/form-data" id="registrationForm">
<div class="row g-3">

<div class="col-md-4">
<label class="form-label">Passport Photograph</label>
<input type="file" id="passport" name="passport" required>
<img id="preview" class="img-fluid mt-2" style="display:none;">
</div>

<div class="col-md-4"><label class="form-label">Full Name</label><input type="text" id="fullName" name="fullName" class="form-control" required></div>
<div class="col-md-4"><label class="form-label">Phone Number</label><input type="tel" id="phone" name="phone" class="form-control" required></div>
<div class="col-md-4"><label class="form-label">Voter’s Card Number</label><input type="text" id="voter" name="voter" class="form-control"></div>
<div class="col-md-4"><label class="form-label">Gender</label><select id="gender" name="gender" class="form-select"><option>Male</option><option>Female</option></select></div>
<div class="col-md-4">
<label class="form-label">Age</label>
<select id="age" name="age" class="form-select" required>
    <option value="">-- Select Age --</option>
    <?php for($i = 18; $i <= 100; $i++): ?>
        <option value="<?= $i ?>"><?= $i ?> Years</option>
    <?php endfor; ?>
</select>
</div>
<div class="col-md-4"><label class="form-label">Occupation</label><select id="occupation" name="occupation" class="form-select"><option>Farmer</option><option>Trader</option><option>Civil Servant</option><option>Student</option><option>Artisan</option><option>Business Person</option><option>Teacher</option><option>Health Worker</option><option>Security Personnel</option><option>Politician</option><option>Other</option></select></div>
<div class="col-md-4"><label class="form-label">State</label><input type="text" class="form-control" value="Zamfara" readonly name="state"></div>

<div class="col-md-4">
<label class="form-label">LGA</label>
<select id="lga" name="lga_id" class="form-select" required>
<option value="">-- Select LGA --</option>

<?php foreach($lgas as $lga): ?>
<option value="<?= $lga['id'] ?>">
<?= htmlspecialchars($lga['name']) ?>
</option>
<?php endforeach; ?>

</select>
</div>


<div class="col-md-4">
<label class="form-label">Ward</label>
<select id="ward" name="ward_id" class="form-select" required>
<option value="">-- Select Ward --</option>
</select>
</div>


<div class="col-md-4">
<label class="form-label">Polling Unit</label>
<select id="pu" name="pu_id" class="form-select" required>
<option value="">-- Select Polling Unit --</option>
</select>
</div>

<div class="col-md-4"><label class="form-label">Association/Club</label><input type="text" id="club" name="club" class="form-control" ></div>

<div class="col-12 text-center mt-3"><button type="submit" class="btn btn-success px-5">Submit Registration</button></div>

</div>
</form>
</div>
</div>
</div>
</div>
</div>
</div>

<!-- ULTRA MODERN BIOGRAPHY HEADER -->

<div class="container text-center">

    <!-- BIOGRAPHY TITLE -->
    <h2 class="fw-bold mb-4" style="color:#0d6efd;">
        BIOGRAPHY
    </h2>

    <!-- PROFILE IMAGE CENTERED -->
    <div class="profile-wrapper mx-auto mb-3">
        <img src="zanna.jpg" class="bio-img rounded-circle">
    </div>

    <!-- NAME UNDER THE PICTURE -->
    <h3 class="fw-bold text-primary profile-name">
        Hon. Abdulmalik Zubairu
    </h3>

    <!-- POSITION -->
    <p class="text-primary mb-5">
        Member, House of Representatives | Bungudu/Maru Federal Constituency <br>
        <span class="fw-semibold">(Zannah Bungudu)</span>
    </p>

</div>
    <!-- MODERN BIO CARDS -->
    <div class="row g-4 justify-content-center">

        <div class="col-md-6">
            <div class="bio-card animate h-100">
                <h5>Early Life & Background</h5>
                <p>
                Hon. Abdulmalik Zubairu, popularly known as Zannah Bungudu, was born and raised in Zamfara State. From a young age, he demonstrated strong leadership qualities and a deep commitment to community service.
                </p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="bio-card animate-delay h-100">
                <h5>Political Career</h5>
                <p>
                He currently serves as the Honourable Member representing Bungudu/Maru Federal Constituency in the National Assembly. Through dedication and strong grassroots engagement, he has become a respected voice in legislative affairs.
                </p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="bio-card animate h-100">
                <h5>Legislative Achievements</h5>
                <p>
                He has sponsored and supported numerous bills and motions focusing on infrastructure, education reform, healthcare improvement, youth empowerment, and economic development initiatives.
                </p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="bio-card animate-delay h-100">
                <h5>Community Impact</h5>
                <p>
                His interventions include construction of roads, solar boreholes, electrification projects, classroom blocks, scholarship sponsorships, and empowerment programs for women and youth across Zamfara State.
                </p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="bio-card animate">
                <h5>Leadership Vision</h5>
                <p>
                Hon. Abdulmalik Zubairu remains committed to transparency, accountability, security, and sustainable development. His leadership is driven by unity and progress for a better Zamfara State.
                </p>
            </div>
        </div>

    </div>

</div>
</section>

</div>
</div>
</div>
</section>
<!-- MODERN PROJECTS -->
<section id="projects" class="py-5 modern-projects">
<div class="container text-center">

<h2 class="section-title mb-5">
    Key Projects & Initiatives
</h2>

<div class="row g-4 justify-content-center">

<div class="col-md-4">
<div class="project-modern">
<i class="bi bi-building"></i>
<h5>Infrastructure Development</h5>
<p>Strategic road construction, electrification, and rural connectivity expansion.</p>
</div>
</div>

<div class="col-md-4">
<div class="project-modern">
<i class="bi bi-mortarboard"></i>
<h5>Education Support</h5>
<p>Scholarships, classroom construction, and youth empowerment initiatives.</p>
</div>
</div>

<div class="col-md-4">
<div class="project-modern">
<i class="bi bi-heart-pulse"></i>
<h5>Healthcare Outreach</h5>
<p>Medical outreaches, clinic upgrades, and public health interventions.</p>
</div>
</div>

</div>
</div>
</section>

<!-- KEY ACHIEVEMENTS SECTION -->
<section class="py-5 modern-achievements">
<div class="container text-center">

    <h2 class="section-title mb-5">
        Key Achievements
    </h2>

    <div class="row g-4 justify-content-center">

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
                <h1 class="counter" data-target="27">0</h1>
                <p>Bills Sponsored</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-mortarboard"></i>
                </div>
                <h1 class="counter" data-target="850">0</h1>
                <p>Students Sponsored</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-building"></i>
                </div>
                <h1 class="counter" data-target="120">0</h1>
                <p>Kilometers of Roads Built</p>
            </div>
        </div>

    </div>
</div>
</section>


<!-- FOOTER -->
<footer>
<div class="container">
<small>© 2026 TINUBU / ZANNAH SUPPORT ORGANIZATION</small>
</div>
</footer>

<!-- WHATSAPP -->
<a href="https://wa.me/2349066072726" target="_blank" id="join-button">
Join Our WhatsApp Group
</a>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// PRELOADER & WELCOME POPUP
window.addEventListener("load", function(){
  setTimeout(function(){
    document.getElementById("preloader").style.display="none";
    const modal = new bootstrap.Modal(document.getElementById('welcomeModal'));
    modal.show();
    document.getElementById('welcomeModal').addEventListener('hidden.bs.modal', function () {
      document.getElementById("main-content").style.display="block";
    });
  },10000);
});

// PASSPORT PREVIEW
document.getElementById("passport").onchange = e => {
  preview.src = URL.createObjectURL(e.target.files[0])
  preview.style.display = "block"
}

// FORM SUBMIT
document.getElementById("membershipForm").addEventListener("submit", function(e){
  e.preventDefault()
  const id = "TIZASO-" + Date.now().toString().slice(-6)
  const name = fullName.value
  const phone = phone.value
  const lgaVal = lga.value
  const wardVal = ward.value
  const puVal = pu.value
  const photo = preview.src
  const win = window.open('', '_blank')
  win.document.write(`
  <html>
  <head>
  <title>Membership Slip</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
  body{background:#eef2f3}
  .slip{width:900px;height:300px;margin:40px auto;background:white;border-radius:14px;box-shadow:0 10px 30px rgba(0,0,0,.2);display:flex;}
  .left{width:30%;background:#008000;color:white;text-align:center;padding:20px;}
  .photo{width:130px;height:150px;object-fit:cover;border-radius:10px;border:3px solid white;}
  .right{width:70%;padding:25px;}
  .title{font-weight:900;color:#008000;font-size:20px;}
  </style>
  </head>
  <body>
  <div class="slip">
    <div class="left">
      <img src="TIZASO.png" width="80">
      <img src="${photo}" class="photo mt-3">
    </div>
    <div class="right">
      <div class="title">Membership Registration Slip</div>
      <p><b>ID:</b> ${id}</p>
      <p><b>Name:</b> ${name}</p>
      <p><b>Phone:</b> ${phone}</p>
      <p><b>LGA:</b> ${lgaVal}</p>
      <p><b>Ward:</b> ${wardVal}</p>
      <p><b>Polling Unit:</b> ${puVal}</p>
    </div>
  </div>
  <div class="text-center mt-3">
    <button onclick="window.print()" class="btn btn-success">Print Slip</button>
  </div>
  </body>
  </html>
  `)
  win.document.close()
})
</script>

<!-- Modern Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">

      <div class="modal-body text-center p-4">

        <div class="mb-3">
          <div class="success-circle">
            <i class="bi bi-check-lg"></i>
          </div>
        </div>

        <h4 class="fw-bold text-success">Registration Successful</h4>

        <p class="text-muted mb-1">Membership ID</p>
        <h5 id="modalMemberID" class="fw-bold text-dark"></h5>

        <div class="mt-4 d-grid gap-2">
          <button id="viewSlipBtn" class="btn btn-success rounded-pill">
            <i class="bi bi-printer"></i> View Slip
          </button>
          <button class="btn btn-light rounded-pill" data-bs-dismiss="modal">
            Close
          </button>
        </div>

      </div>

    </div>
  </div>
</div>
<script>
document.addEventListener("DOMContentLoaded", function(){

const form = document.getElementById('registrationForm');

form.addEventListener('submit', function(e){

    e.preventDefault(); // stop normal submit

    let formData = new FormData(form);

    fetch('register.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {

        if(data.status === 'success'){

            // Show membership ID
            document.getElementById('modalMemberID').innerText = data.membership_id;

            let successModal = new bootstrap.Modal(document.getElementById('successModal'));
            successModal.show();

            // Open slip in new tab
            document.getElementById('viewSlipBtn').onclick = function(){
                window.open('regenerate_slip.php?id=' + data.membership_id, '_blank');
            };

            // ✅ CLEAR FORM COMPLETELY
            form.reset();

            // Clear preview
            let preview = document.getElementById('preview');
            if(preview){
                preview.src = '';
                preview.style.display = 'none';
            }

            // Reset dynamic dropdowns
            document.getElementById('ward').innerHTML = '<option value="">-- Select Ward --</option>';
            document.getElementById('pu').innerHTML = '<option value="">-- Select Polling Unit --</option>';

        } else {
            alert(data.msg);
        }

    })
    .catch(error => {
        console.error(error);
        alert("Submission failed. Check console.");
    });

});

});
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>

/* FETCH WARDS */
$("#lga").change(function(){

var lga_id = $(this).val();

$.ajax({
url:"",
type:"POST",
data:{
get_wards:1,
lga_id:lga_id
},
success:function(data){

$("#ward").html(data);
$("#pu").html('<option value="">-- Select Polling Unit --</option>');

}
});

});


/* FETCH POLLING UNITS */
$("#ward").change(function(){

var ward_id = $(this).val();

$.ajax({
url:"",
type:"POST",
data:{
get_pu:1,
ward_id:ward_id
},
success:function(data){

$("#pu").html(data);

}
});

});

</script>

<script>
let deferredPrompt;
const installBtn = document.getElementById('installBtn');

window.addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault();
    deferredPrompt = e;
    installBtn.innerHTML = "📲 Install TIZASO App";
    installBtn.style.display = 'block';
});

installBtn.addEventListener('click', async () => {
    if (deferredPrompt) {
        deferredPrompt.prompt();
        const { outcome } = await deferredPrompt.userChoice;
        deferredPrompt = null;
        installBtn.style.display = 'none';
    }
});

window.addEventListener('appinstalled', () => {
    installBtn.style.display = 'none';
    console.log("App Installed Successfully");
});

if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('service-worker.js');
}
</script>

<script>
// Fade in on scroll
const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        if(entry.isIntersecting){
            entry.target.classList.add('show');
        }
    });
});

document.querySelectorAll('.animate, .animate-delay')
.forEach(el => observer.observe(el));
</script>


<script>
const counters = document.querySelectorAll('.counter');

const speed = 200;

counters.forEach(counter => {
  const updateCount = () => {
    const target = +counter.getAttribute('data-target');
    const count = +counter.innerText;

    const inc = target / speed;

    if(count < target){
      counter.innerText = Math.ceil(count + inc);
      setTimeout(updateCount, 10);
    } else {
      counter.innerText = target;
    }
  };

  updateCount();
});
</script>


<script>
const counters = document.querySelectorAll('.counter');
const speed = 200;

counters.forEach(counter => {
  const updateCount = () => {
    const target = +counter.getAttribute('data-target');
    const count = +counter.innerText;
    const inc = target / speed;

    if(count < target){
      counter.innerText = Math.ceil(count + inc);
      setTimeout(updateCount, 10);
    } else {
      counter.innerText = target;
    }
  };
  updateCount();
});
</script>
</body>
</html>
