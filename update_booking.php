<?php
session_start();
include 'conn.php';

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$status = $_GET['status'];

$conn->query("UPDATE bookings SET status='$status' WHERE id=$id");

header("Location: admin.php");
exit();
?>