<?php
session_start();
include 'conn.php';

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

/* DELETE RESORT */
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

<style>
body{
    margin:0;
    font-family:'Poppins',sans-serif;
    background:url('images/bataan.jpg')no-repeat center center/cover;

}

.navbar{
    padding:18px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:rgba(0,110,140,0.75);
    backdrop-filter:blur(15px);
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

.dashboard-box{
    background:rgba(255,255,255,0.65);
    backdrop-filter:blur(18px);
    margin:30px;
    border-radius:25px;
    padding:25px;
    box-shadow:0 15px 40px rgba(0,0,0,0.1);
}

.row{
    align-items:stretch;
}

.col-md-4{
    display:flex;
}

.card{
    width:100%;
    border:none;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

.resort-img{
    height:220px;
    object-fit:cover;
}

.description{
    display:-webkit-box;
    -webkit-line-clamp:3;
    -webkit-box-orient:vertical;
    overflow:hidden;
    min-height:60px;
    margin-bottom:auto;
}

.price{
    color:#0077b6;
    font-weight:900;
    font-size:20px;
}

.btn-success{
    background:linear-gradient(45deg,#00c6ff,#0072ff);
    border:none;
    border-radius:50px;
}

.btn-primary,
.btn-danger,
.btn-warning{
    border-radius:50px;
}

h3{
    font-weight:900;
    color:#0b6b4f;
}

.badge{
    border-radius:20px;
    padding:8px 14px;
    font-size:13px;
}

.booking-summary-card{
    background:linear-gradient(135deg,#0077b6,#00b4d8);
    color:white;
    border-radius:22px;
    padding:20px;
    width:100%;
    box-shadow:0 12px 30px rgba(0,0,0,0.15);
}

.booking-summary-card h5{
    font-weight:900;
    margin-bottom:10px;
}

.booking-count{
    font-size:38px;
    font-weight:900;
    line-height:1;
}

.booking-label{
    opacity:0.9;
    font-size:14px;
}

.room-status-box{
    background:#f8f9fa;
    border-radius:15px;
    padding:12px;
    margin-top:15px;
}

.room-grid{
    display:grid;
    grid-template-columns:repeat(5,1fr);
    gap:8px;
    margin-top:10px;
}

.room-slot{
    text-align:center;
    padding:10px 5px;
    border-radius:12px;
    font-size:12px;
    font-weight:700;
    color:white;
}

.room-slot.available{
    background:#198754;
}

.room-slot.booked{
    background:#dc3545;
}

@media(max-width:768px){
    .room-grid{
        grid-template-columns:repeat(2,1fr);
    }

    .dashboard-box{
        margin:15px;
    }
}
</style>
</head>

<body>

<nav class="navbar">
    <div class="logo">ParadiseStay Admin</div>

    <div class="d-flex gap-2">
        <a href="booking.php" class="btn btn-light rounded-pill">
            Booking Confirmation
        </a>

        <a href="logout.php" class="btn btn-outline-light rounded-pill">
            Logout
        </a>
    </div>
</nav>

<!-- NEW BOOKING SUMMARY -->
<div class="dashboard-box">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>New Bookings Per Resort</h3>

        <a href="booking.php" class="btn btn-warning fw-bold">
            View All Booking Requests
        </a>
    </div>

    <div class="row">

        <?php
        $bookingSummary = $conn->query("
            SELECT 
                r.id,
                r.resort_name,
                COUNT(b.id) AS pending_bookings
            FROM rooms r
            LEFT JOIN bookings b 
                ON r.id = b.room_id 
                AND b.status = 'pending'
            GROUP BY r.id
            ORDER BY pending_bookings DESC, r.resort_name ASC
        ");

        while($summary = $bookingSummary->fetch_assoc()){
        ?>

            <div class="col-md-4 mb-3">
                <div class="booking-summary-card">

                    <h5><?= htmlspecialchars($summary['resort_name']); ?></h5>

                    <div class="booking-count">
                        <?= $summary['pending_bookings']; ?>
                    </div>

                    <div class="booking-label">
                        New / Pending Booking<?= $summary['pending_bookings'] == 1 ? '' : 's'; ?>
                    </div>

                    <?php if($summary['pending_bookings'] > 0){ ?>
                        <a href="booking.php" class="btn btn-light rounded-pill mt-3 fw-bold">
                            Review Booking
                        </a>
                    <?php } else { ?>
                        <span class="badge bg-light text-dark mt-3">
                            No new booking
                        </span>
                    <?php } ?>

                </div>
            </div>

        <?php } ?>

    </div>

</div>

<!-- RESORTS -->
<div class="dashboard-box">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Resort Listings</h3>

        <a href="add_resort.php" class="btn btn-success rounded-pill">
            + Add Resort
        </a>
    </div>

    <div class="row">

    <?php
    $rooms = $conn->query("
        SELECT 
            r.*,
            COUNT(rr.id) AS total_rooms,
            COUNT(CASE WHEN rr.status='booked' THEN 1 END) AS booked_rooms,
            COUNT(CASE WHEN rr.status='available' THEN 1 END) AS available_rooms
        FROM rooms r
        LEFT JOIN resort_rooms rr
        ON r.id = rr.resort_id
        GROUP BY r.id
        ORDER BY r.id DESC
    ");

    while($row = $rooms->fetch_assoc()){

        $available = $row['available_rooms'];

        $roomSlots = $conn->query("
            SELECT * FROM resort_rooms
            WHERE resort_id=".$row['id']."
            ORDER BY room_number ASC
        ");
    ?>

        <div class="col-md-4 mb-4">

            <div class="card">

                <img src="uploads/<?= $row['image']; ?>" class="resort-img w-100">

                <div class="card-body d-flex flex-column">

                    <h5 class="fw-bold">
                        <?= htmlspecialchars($row['resort_name']); ?>
                    </h5>

                    <p class="text-muted">
                        <?= htmlspecialchars($row['room_type']); ?> • 
                        <?= htmlspecialchars($row['capacity']); ?> Guests
                    </p>

                    <p class="description">
                        <?= htmlspecialchars($row['description']); ?>
                    </p>

                    <p class="price">
                        ₱<?= number_format($row['price']); ?>/night
                    </p>

                    <div class="d-flex gap-2 flex-wrap mb-3">

                        <span class="badge bg-primary">
                            Total: <?= $row['total_rooms']; ?>
                        </span>

                        <span class="badge bg-danger">
                            Booked: <?= $row['booked_rooms']; ?>
                        </span>

                        <span class="badge bg-success">
                            Available: <?= $row['available_rooms']; ?>
                        </span>

                    </div>

                    <?php if($available <= 0){ ?>
                        <span class="badge bg-danger mb-3">Fully Booked</span>
                    <?php } else { ?>
                        <span class="badge bg-success mb-3">Open for Booking</span>
                    <?php } ?>

                    <div class="room-status-box">
                        <strong>Room Slots</strong>

                        <div class="room-grid">
                            <?php while($slot = $roomSlots->fetch_assoc()){ ?>
                                <div class="room-slot <?= $slot['status']; ?>">
                                    Room <?= $slot['room_number']; ?>
                                </div>
                            <?php } ?>
                        </div>
                    </div>

                    <div class="d-grid gap-2 mt-4">

                        <a href="update_resort.php?id=<?= $row['id']; ?>" class="btn btn-primary">
                            Update
                        </a>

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

</body>
</html>