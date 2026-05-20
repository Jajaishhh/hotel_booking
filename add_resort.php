<?php
session_start();
include 'conn.php';

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

if(isset($_POST['add_resort'])){

    $resort_name = mysqli_real_escape_string($conn, $_POST['resort_name']);
    $room_type = mysqli_real_escape_string($conn, $_POST['room_type']);
    $price = $_POST['price'];
    $capacity = $_POST['capacity'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $status = $_POST['status'];

    /* IMAGE FIX */
    $image = "";
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){

        $image = time() . "_" . basename($_FILES['image']['name']);
        $target = "uploads/" . $image;

        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    }

    $sql = "INSERT INTO rooms (resort_name, room_type, price, capacity, description, image, status)
            VALUES ('$resort_name','$room_type','$price','$capacity','$description','$image','$status')";

    if($conn->query($sql)){
        header("Location: admin.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Resort</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg,#d0f4f7,#fef6e4);
}

/* 🌴 NAVBAR (same style as admin) */
.navbar {
    padding: 18px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;

    background: rgba(0, 110, 140, 0.75);
    backdrop-filter: blur(15px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    position: sticky;
    top: 0;
    z-index: 1000;

    color: white;
}

.logo {
    font-size: 26px;
    font-weight: 900;
}

/* 🌊 HERO SECTION (kept but styled same vibe) */
.hero {
    background: url('images/bataan.jpg') center/cover no-repeat;
    height: 35vh;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
}

.overlay {
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.35);
}

.hero-title {
    position: relative;
    z-index: 2;
    color: white;
    font-size: 42px;
    font-weight: 900;
}

/* 🌴 GLASS FORM BOX (same as admin dashboard-box) */
.form-box {
    background: rgba(255,255,255,0.65);
    backdrop-filter: blur(18px);
    margin-top: -50px;
    border-radius: 25px;
    padding: 35px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.1);
}

/* INPUTS */
.form-control,
.form-select {
    border-radius: 12px;
    padding: 12px;
    border: 1px solid rgba(0,0,0,0.1);
}

/* LABEL */
label {
    font-weight: 600;
    margin-bottom: 6px;
}

/* 🌊 BUTTON (same gradient style as admin) */
.btn-green {
    background: linear-gradient(45deg,#00c6ff,#0072ff);
    color: white;
    border: none;
    border-radius: 50px;
    padding: 12px;
    font-weight: bold;
    transition: 0.3s;
}

.btn-green:hover {
    transform: scale(1.03);
}

/* LINKS BUTTON */
.btn-outline-success,
.btn-outline-danger {
    border-radius: 50px;
}
.btn-outline-success {
    background: transparent;
    color: white;
    border: 2px solid white;
    border-radius: 50px;
    font-weight: 600;
    transition: 0.3s;
}

.btn-outline-success:hover {
    background: white;
    color: #0072ff;
}
</style>
</head>

<body>

<nav class="navbar d-flex justify-content-between">
    <div class="logo">ParadiseStay Admin</div>

    <div>
        <a href="admin.php" class="btn btn-outline-success rounded-pill me-2">Dashboard</a>
        <a href="logout.php" class="btn btn-outline-danger rounded-pill">Logout</a>
    </div>
</nav>

<div class="hero">
    <div class="overlay"></div>
    <h1 class="hero-title">Add New Resort</h1>
</div>

<div class="container mb-5">
    <div class="form-box">

        <form method="POST" enctype="multipart/form-data">

            <div class="row g-3">

                <div class="col-md-6">
                    <label>Resort Name</label>
                    <input type="text" name="resort_name" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label>Room Type</label>
                    <input type="text" name="room_type" class="form-control" placeholder="Deluxe, Family, Villa..." required>
                </div>

                <div class="col-md-4">
                    <label>Price per Night</label>
                    <input type="number" step="0.01" name="price" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label>Capacity</label>
                    <input type="number" name="capacity" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label>Status</label>
                    <select name="status" class="form-select">
                        <option value="available">Available</option>
                        <option value="booked">Booked</option>
                    </select>
                </div>

                <div class="col-12">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="4" required></textarea>
                </div>

                <div class="col-12">
                    <label>Upload Resort Image</label>
                    <input type="file" name="image" class="form-control" required>
                </div>

                <div class="col-12">
                    <button type="submit" name="add_resort" class="btn btn-green w-100">
                        Add Resort
                    </button>
                </div>

            </div>

        </form>

    </div>
</div>

</body>
</html>