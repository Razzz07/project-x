<?php
include 'db.php';
if($_POST){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE username='$username'");
    if($result->num_rows == 1){
        $user = $result->fetch_assoc();
        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            if($user['role'] == 'admin') header("Location: admin.php");
            else header("Location: index.php");
        } else { $error = "Incorrect password!"; }
    } else { $error = "User not found!"; }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login - Smart Bell</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
/* Background particles */
/* Background with purple → cyan → blue */
body {
    height: 100vh;
    margin: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #6a11cb, #00c6ff, #2575fc);
    overflow: hidden;
    font-family: 'Segoe UI', sans-serif;
    position: relative;
}
body::before {
    content:'';
    position:absolute;
    width:200%;
    height:200%;
    background:radial-gradient(circle,rgba(255,255,255,0.1) 1px,transparent 1px);
    background-size:50px 50px;
    animation:moveBg 20s linear infinite;
}
@keyframes moveBg {0%{transform:translate(0,0);}100%{transform:translate(-50px,-50px);}}


/* Glassmorphism Card */
.card {
    padding: 2rem;
    border-radius: 20px;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    box-shadow: 0 8px 32px 0 rgba(0,0,0,0.37);
    border: 1px solid rgba(255,255,255,0.18);
    width: 380px;
    animation: fadeIn 1s ease-in-out;
    color: #fff;
    text-align: center;
    position: relative;
}

/* Heading & Bell */
.card h2 {
    margin-bottom: 1rem;
    animation: slideDown 0.8s ease forwards;
}
.bell {
    font-size: 50px;
    display:inline-block;
    animation: bounce 2s infinite;
    margin-right:10px;
}

/* Bounce animation */
@keyframes bounce {
    0%,20%,50%,80%,100%{transform:translateY(0);}
    40%{transform:translateY(-15px);}
    60%{transform:translateY(-7px);}
}

/* Inputs Neon Style */
.form-control {
    border-radius: 50px;
    padding: 0.75rem 1rem;
    border: 1px solid rgba(255,255,255,0.5);
    background: rgba(255,255,255,0.05);
    color:#fff;
    transition: all 0.3s ease;
}
.form-control:focus {
    box-shadow: 0 0 10px #00fff0;
    border-color:#00fff0;
    background: rgba(255,255,255,0.1);
}

/* Neon Button */
.btn-primary {
    border-radius: 50px;
    padding: 0.75rem;
    background: #00fff0;
    border: none;
    color: #000;
    font-weight: bold;
    transition: all 0.3s ease;
}
.btn-primary:hover {
    background: #0ff;
    transform:scale(1.05);
}

/* Alert animation */
.alert {
    border-radius: 15px;
    animation: slideAlert 0.5s ease;
}

/* Card & Heading Animations */
@keyframes fadeIn { from {opacity:0;} to {opacity:1;} }
@keyframes slideDown { from {opacity:0; transform:translateY(-30px);} to {opacity:1; transform:translateY(0);} }
@keyframes slideAlert { from {opacity:0; transform:translateY(-20px);} to {opacity:1; transform:translateY(0);} }

/* Theme Toggle */
.theme-toggle {
    position: absolute;
    top:20px;
    right:20px;
}
</style>
</head>
<body>
<!-- Theme Toggle -->
<div class="theme-toggle form-check form-switch">
    <input class="form-check-input" type="checkbox" id="themeSwitch">
    <label class="form-check-label text-white" for="themeSwitch">Dark Mode</label>
</div>

<div class="card">
    <h2><span class="bell">🔔</span>Smart Bell Login</h2>
    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <form method="POST" class="mt-3">
        <div class="mb-3">
            <input type="text" name="username" class="form-control" placeholder="Username" required>
        </div>
        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
        <button class="btn btn-primary w-100">Login</button>
    </form>
    <p class="mt-3">Don't have account? <a href="register.php" class="text-white">Register</a></p>
</div>

<script>
const themeSwitch = document.getElementById('themeSwitch');
themeSwitch.addEventListener('change', ()=>{
    if(themeSwitch.checked){
        document.body.style.background = 'linear-gradient(135deg,#000428,#004e92)';
    } else {
        document.body.style.background = 'linear-gradient(135deg,#6a11cb,#2575fc)';
    }
});
</script>
</body>
</html>
