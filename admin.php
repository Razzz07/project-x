<?php
include 'db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role']!='admin'){
    die("Access denied!");
}
$result = $conn->query("SELECT * FROM bell_schedule ORDER BY day, time");
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Panel - Smart Bell</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
/* Background gradient with particles */
body {
    height: 100vh;
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #6a11cb, #00c6ff, #2575fc);
    position: relative;
    overflow: hidden;
}
body::before {
    content:'';
    position:absolute;
    width:200%;
    height:200%;
    background:radial-gradient(circle,rgba(255,255,255,0.05) 1px,transparent 1px);
    background-size:50px 50px;
    animation:moveBg 20s linear infinite;
}
@keyframes moveBg {0%{transform:translate(0,0);}100%{transform:translate(-50px,-50px);}}

/* Glassmorphism Card */
.card-container {
    padding: 2rem;
    border-radius: 20px;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    box-shadow: 0 8px 32px 0 rgba(0,0,0,0.37);
    border: 1px solid rgba(255,255,255,0.18);
    margin-top: 100px; /* leave space for navbar */
    color: #fff;
    animation: fadeIn 1s ease-in-out;
}

/* Glassmorphism Navbar */
/* Navbar slide-in on page load */
.navbar {
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    animation: slideNavbar 1s ease forwards;
    transform: translateY(-100%);
}
@keyframes slideNavbar {
    from { transform: translateY(-100%); opacity:0; }
    to { transform: translateY(0); opacity:1; }
}

/* Nav-link neon hover & underline animation */
.navbar .nav-link {
    color: #fff;
    position: relative;
    transition: all 0.3s ease;
}
.navbar .nav-link::after {
    content: '';
    position: absolute;
    width: 0;
    height: 2px;
    background: #00fff0;
    left: 0;
    bottom: -3px;
    transition: 0.3s;
}
.navbar .nav-link:hover::after { width: 100%; }
.navbar .nav-link:hover {
    color: #00fff0;
    transform: scale(1.1);
    text-shadow: 0 0 8px #00fff0;
}

/* Theme toggle glow */
#themeSwitch {
    cursor: pointer;
    transition: all 0.3s ease;
}
#themeSwitch:checked {
    box-shadow: 0 0 10px #00fff0;
}


/* Animated heading & bell */
h2 {
    text-align: center;
    margin-bottom: 1rem;
    animation: slideDown 0.8s ease forwards;
}
.bell {
    font-size: 50px;
    display:inline-block;
    animation: bounce 2s infinite;
    margin-right:10px;
}
@keyframes bounce {
    0%,20%,50%,80%,100%{transform:translateY(0);}
    40%{transform:translateY(-15px);}
    60%{transform:translateY(-7px);}
}

/* Neon Buttons & Inputs */
.btn-primary {
    border-radius: 50px;
    padding: 0.5rem 1rem;
    background: #00fff0;
    border: none;
    color: #000;
    font-weight: bold;
    transition: all 0.3s ease;
}
.btn-primary:hover { background: #0ff; transform: scale(1.05);}
.btn-warning, .btn-danger { border-radius:50px; transition:0.3s; }
.btn-warning:hover { transform:scale(1.05);}
.btn-danger:hover { transform:scale(1.05);}

.form-control {
    border-radius: 50px;
    padding: 0.5rem 1rem;
    border: 1px solid rgba(255,255,255,0.5);
    background: rgba(255,255,255,0.05);
    color: #fff;
    transition: all 0.3s ease;
}
.form-control:focus {
    box-shadow: 0 0 10px #00fff0;
    border-color: #00fff0;
    background: rgba(255,255,255,0.1);
}

/* Alerts animation */
.alert {
    border-radius: 15px;
    animation: slideAlert 0.5s ease;
}
@keyframes slideAlert { from {opacity:0; transform:translateY(-20px);} to {opacity:1; transform:translateY(0);} }

/* Card & Heading Animations */
@keyframes fadeIn { from {opacity:0;} to {opacity:1;} }
@keyframes slideDown { from {opacity:0; transform:translateY(-30px);} to {opacity:1; transform:translateY(0);} }

/* Theme toggle */
.theme-toggle {
    position: absolute;
    top:20px;
    right:20px;
    color:#fff;
}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand text-white" href="#"><span class="bell">🔔</span>Smart Bell Admin</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item"><a class="nav-link" href="upload_voice.php">voice</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Schedule</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Users</a></li>
        <li class="nav-item">
          <div class="form-check form-switch ms-3 mb-0">
            <input class="form-check-input" type="checkbox" id="themeSwitch">
            <label class="form-check-label text-white" for="themeSwitch">Dark Mode</label>
          </div>
        </li>
        <li class="nav-item"><a class="nav-link btn btn-danger text-white ms-2" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>


<!-- Bell sound -->
<audio id="bellSound" src="bell.mp3" preload="auto"></audio>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const themeSwitch = document.getElementById('themeSwitch');
themeSwitch.addEventListener('change', ()=>{
    if(themeSwitch.checked){
        document.body.style.background = 'linear-gradient(135deg,#000428,#004e92,#0ff)';
    } else {
        document.body.style.background = 'linear-gradient(135deg, #6a11cb, #00c6ff, #2575fc)';
    }
});

// Bell sound function
function playBell(){
    document.getElementById('bellSound').play();
}
</script>
</body>
</html>
