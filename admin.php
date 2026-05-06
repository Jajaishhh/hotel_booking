<?php
session_start();
include 'conn.php';

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

/* DELETE ROOM */
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);

    $get = $conn->query("SELECT image FROM rooms WHERE id=$id");

    if($get && $get->num_rows > 0){
        $data = $get->fetch_assoc();

        if(!empty($data['image']) && file_exists("uploads/".$data['image'])){
            unlink("uploads/".$data['image']);
        }

        $conn->query("DELETE FROM rooms WHERE id=$id");
    }

    header("Location: admin.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>ParadiseStay Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">

<style>

/* 🌊 BODY */
body{
    margin:0;
    font-family:'Poppins',sans-serif;
    background: linear-gradient(135deg,#d0f4f7,#fef6e4);
}

/* 🌴 NAVBAR */
.navbar{
    padding:18px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;

    background: rgba(0, 110, 140, 0.75);
    backdrop-filter: blur(15px);
    box-shadow:0 8px 25px rgba(0,0,0,0.2);
    position:sticky;
    top:0;
    z-index:1000;
}

.logo{
    font-size:26px;
    font-weight:900;
    color:white;
}

.logo::before{
    content:"🌴 ";
}

/* DASHBOARD BOX */
.dashboard-box{
    background: rgba(255,255,255,0.65);
    backdrop-filter: blur(18px);
    margin-top:30px;
    border-radius:25px;
    padding:25px;
    box-shadow:0 15px 40px rgba(0,0,0,0.1);
}

/* 🌴 IMPORTANT FIX FOR GRID */
.row {
    align-items: stretch;
}

.col-md-4 {
    display: flex;
}



/* DESCRIPTION FIX (PANTAY HEIGHT) */
.description{
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;

    min-height: 60px;
    margin-bottom: auto;
}

/* PRICE */
.price{
    color:#0077b6;
    font-weight:900;
    font-size:18px;
}

/* BUTTONS */
.btn-success{
    background:linear-gradient(45deg,#00c6ff,#0072ff);
    border:none;
    border-radius:50px;
}

.btn-primary,
.btn-danger{
    border-radius:50px;
}

/* HEADINGS */
h3{
    font-weight:900;
    color:#0b6b4f;
}

/* BADGES */
.badge{
    border-radius:20px;
    padding:8px 12px;
}

</style>
</head>

<body>

<nav class="navbar">
    <div class="logo">ParadiseStay Admin</div>
    <a href="logout.php" class="btn btn-outline-light rounded-pill">Logout</a>
</nav>

<div class="container">

<!-- BOOKINGS -->
<div class="dashboard-box">
    <h3>Booking Requests</h3>

    <div class="table-responsive">

    <table class="table table-striped mt-3">

        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Room</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Guests</th>
                <th>Total</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
        <?php
        $bookings = $conn->query("SELECT * FROM bookings ORDER BY created_at DESC");

        while($b = $bookings->fetch_assoc()){
        ?>
        <tr>
            <td><?= $b['id']; ?></td>
            <td><?= $b['user_id']; ?></td>
            <td><?= $b['room_id']; ?></td>
            <td><?= $b['check_in']; ?></td>
            <td><?= $b['check_out']; ?></td>
            <td><?= $b['guests']; ?></td>
            <td>₱<?= $b['total_price']; ?></td>

            <td>
                <?php if($b['status']=='confirmed'){ ?>
                    <span class="badge bg-success">Confirmed</span>
                <?php } elseif($b['status']=='cancelled'){ ?>
                    <span class="badge bg-danger">Cancelled</span>
                <?php } else { ?>
                    <span class="badge bg-warning text-dark">Pending</span>
                <?php } ?>
            </td>

            <td>
                <?php if($b['status']=='pending'){ ?>
                    <a href="update_booking.php?id=<?= $b['id']; ?>&status=confirmed"
                       class="btn btn-success btn-sm">Confirm</a>

                    <a href="update_booking.php?id=<?= $b['id']; ?>&status=cancelled"
                       class="btn btn-danger btn-sm">Cancel</a>
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
        </tbody>

    </table>
    </div>
</div>

<!-- RESORTS -->
<div class="dashboard-box mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Resort Listings</h3>
        <a href="add_resort.php" class="btn btn-success rounded-pill">+ Add Resort</a>
    </div>

    <div class="row">

        <?php
        $rooms = $conn->query("SELECT * FROM rooms ORDER BY id DESC");

        while($row = $rooms->fetch_assoc()){
        ?>

        <div class="col-md-4 mb-4">

            <div class="card">

                <img src="uploads/<?= $row['image']; ?>" class="resort-img w-100">

                <div class="card-body">

                    <h5><?= $row['room_name']; ?></h5>

                    <p class="text-muted">
                        <?= $row['room_type']; ?> • <?= $row['capacity']; ?> Guests
                    </p>

                    <p class="description"><?= $row['description']; ?></p>

                    <p class="price">₱<?= $row['price']; ?>/night</p>

                    <span class="badge bg-success mb-3">
                        <?= ucfirst($row['status']); ?>
                    </span>

                    <div class="d-grid gap-2">

                        <a href="update_resort.php?id=<?= $row['id']; ?>"
                           class="btn btn-primary">Update</a>

                        <a href="?delete=<?= $row['id']; ?>"
                           class="btn btn-danger"
                           onclick="return confirm('Delete this resort?')">
                           Delete
                        </a>

                    </div>

                </div>

            </div>

        </div>

        <?php } ?>

    </div>

</div>

</div>

</body>
</html>