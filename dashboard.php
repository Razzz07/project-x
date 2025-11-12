<?php
session_start();
if(!isset($_SESSION['username'])) header("Location: login.php");
?>
<!doctype html>
<html lang="en">
<head>
  <link href="assets/css/bootstrap.min.css" rel="stylesheet">
  <title>Dashboard</title>
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="#">Smart IoT Bell</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="schedules.php">Schedules</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>
<div class="container mt-5">
  <div class="alert alert-success">Welcome, <?php echo $_SESSION['username']; ?></div>
</div>
<script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
