<?php
include 'db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role']!='admin') die("Access denied!");
if($_POST){
    $day = $_POST['day'];
    $time = $_POST['time'];
    $desc = $_POST['description'];
    $conn->query("INSERT INTO bell_schedule(day,time,description) VALUES('$day','$time','$desc')");
    header("Location: admin.php");
}
