<?php
session_start();
include 'conn.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>ParadiseStay</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Poppins',sans-serif;
    background:#f3fbf7;
    overflow-x:hidden;
}

/* NAVBAR */
.navbar{
    display:flex;
    justify-content:space-between;
    align-items:center;

    padding:18px 45px;

    position:fixed;
    top:0;
    left:0;
    width:100%;

    z-index:1000;

    background:rgba(0,110,140,0.80);

    backdrop-filter:blur(15px);

    box-shadow:0 8px 25px rgba(0,0,0,0.2);
}

.navbar-brand{
    font-size:32px;
    font-weight:900;
    color:white !important;
    text-decoration:none;
}

.navbar-brand::before{
    content:"🌴 ";
}

.nav-link-custom{
    color:white;
    text-decoration:none;
    font-weight:600;
}

/* HERO */
.hero{
    min-height:100vh;

    background:
    linear-gradient(
        rgba(0,0,0,0.35),
        rgba(0,0,0,0.45)
    ),
    url('images/bataan.jpg');

    background-size:cover;
    background-position:center;
    background-attachment:fixed;

    padding:120px 30px 60px;
}

/* TITLE */
.hero-title{
    text-align:center;
    color:white;
    margin-bottom:45px;
}

.hero-title h1{
    font-size:60px;
    font-weight:900;
    text-shadow:0 6px 25px rgba(0,0,0,0.45);
}

.hero-title p{
    font-size:17px;
    font-weight:500;
    opacity:0.9;
}

/* RESORT TITLE */
.section-title{
    color:white;
    text-align:center;
    font-weight:900;
    margin-bottom:30px;
    font-size:42px;
    text-shadow:0 5px 20px rgba(0,0,0,0.3);
}

/* CARD */
.card{
    background: rgba(255,255,255,0.14);

    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);

    border:1px solid rgba(255,255,255,0.20);

    border-radius:25px;

    overflow:hidden;

    box-shadow:0 15px 35px rgba(0,0,0,0.25);

    height:100%;
}

/* IMAGE */
.hotel-img{
    height:220px;
    object-fit:cover;
}

/* BODY */
.card-body{
    display:flex;
    flex-direction:column;
}

/* TEXT */
.card h4,
.card p,
.card strong{
    color:white;
}

.text-muted{
    color:rgba(255,255,255,0.8) !important;
}

.description{
    color:rgba(255,255,255,0.92);

    display:-webkit-box;
    -webkit-line-clamp:3;
    -webkit-box-orient:vertical;

    overflow:hidden;

    min-height:72px;
}

/* PRICE */
.price{
    color:#ffffff;
    font-size:24px;
    font-weight:900;
}

/* AVAILABILITY */
.availability-box{
    background: rgba(255,255,255,0.10);

    backdrop-filter: blur(10px);

    border:1px solid rgba(255,255,255,0.15);

    border-radius:18px;

    padding:14px;

    margin:14px 0;
}

/* ROOM GRID */
.room-grid{
    display:grid;
    grid-template-columns:repeat(5,1fr);
    gap:8px;
    margin-top:10px;
}

.room-slot{
    padding:10px 5px;
    border-radius:10px;

    text-align:center;

    font-size:12px;
    font-weight:800;

    color:white;
}

.room-slot.available{
    background:#198754;
}

/* BUTTON */
.btn-book{
    background:linear-gradient(45deg,#00c6ff,#0072ff);

    border:none;

    border-radius:50px;

    color:white;

    font-weight:700;

    padding:12px;

    transition:0.3s;

    display:block;
}

.btn-book:hover{
    transform:scale(1.03);
    color:white;
}

/* FOOTER */
.modern-footer{
    background:linear-gradient(135deg,#0077b6,#00b4d8,#90e0ef);

    color:white;

    padding:70px 0 25px;
}

.footer-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:40px;
}

.footer-grid a{
    color:#e0f7ff;
    text-decoration:none;
    display:block;
    margin-bottom:8px;
}

.brand{
    font-size:30px;
    font-weight:900;
}

.desc{
    font-size:14px;
    line-height:1.7;
}

.bottom{
    text-align:center;
    margin-top:40px;
    padding-top:20px;
    border-top:1px solid rgba(255,255,255,0.2);
}

/* MOBILE */
@media(max-width:768px){

    .hero{
        padding:110px 15px 40px;
    }

    .hero-title h1{
        font-size:38px;
    }

    .section-title{
        font-size:28px;
    }

    .room-grid{
        grid-template-columns:repeat(2,1fr);
    }

    .footer-grid{
        grid-template-columns:1fr;
        text-align:center;
    }

    .navbar{
        padding:15px;
    }
}

</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">

    <a class="navbar-brand" href="index.php">
        ParadiseStay
    </a>

    <div class="d-flex align-items-center gap-3">

        <a href="#footer" class="nav-link-custom">
            About
        </a>

        <?php if(isset($_SESSION['user'])) { ?>

            <a href="logout.php" class="btn btn-danger rounded-pill px-4">
                Logout
            </a>

        <?php } else { ?>

            <a href="login.php" class="btn btn-success rounded-pill px-4">
                Sign In
            </a>

        <?php } ?>

    </div>

</nav>

<!-- HERO -->
<div class="hero">

<div class="container">

    <!-- TITLE -->
    <div class="hero-title">

        <h1>Bataan Province Resorts</h1>

        <p>
            Choose your resort first, then enter your booking details.
        </p>

    </div>

    <h2 class="section-title">
        Find the right resort for you
    </h2>

    <!-- CARDS -->
    <div class="row justify-content-center">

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

                <!-- IMAGE -->
                <img src="uploads/<?= $row['image']; ?>" class="hotel-img w-100">

                <div class="card-body p-3">

                    <!-- NAME -->
                    <h4 class="fw-bold">
                        <?= htmlspecialchars($row['resort_name']); ?>
                    </h4>

                    <!-- TYPE -->
                    <p class="text-muted mb-2">
                        <?= htmlspecialchars($row['room_type']); ?>
                        •
                        <?= htmlspecialchars($row['capacity']); ?> Guests Capacity
                    </p>

                    <!-- DESC -->
                    <p class="description">
                        <?= htmlspecialchars($row['description']); ?>
                    </p>

                    <!-- PRICE -->
                    <p class="price">
                        ₱<?= number_format($row['price']); ?>/night
                    </p>

                    <!-- BUTTON -->
                    <?php if($available <= 0){ ?>

                        <button 
                            type="button"
                            class="btn-book text-center text-decoration-none mt-auto"
                            onclick="alert('No available rooms for this resort.');">

                            Book This Resort

                        </button>

                    <?php } else { ?>

                        <?php if(isset($_SESSION['user'])) { ?>

                            <a href="book.php?id=<?= $row['id']; ?>"
                               class="btn-book text-center text-decoration-none mt-auto">

                               Book This Resort

                            </a>

                        <?php } else { ?>

                            <a href="login.php"
                               class="btn-book text-center text-decoration-none mt-auto">

                               Login to Book

                            </a>

                        <?php } ?>

                    <?php } ?>

                </div>

            </div>

        </div>

    <?php } ?>

    </div>

</div>

</div>

<!-- FOOTER -->
<footer class="modern-footer" id="footer">

<div class="container">

    <div class="footer-grid">

        <div>

            <h3 class="brand">
                ParadiseStay
            </h3>

            <p class="desc">
                Find and book the best resorts in Bataan with ease.
                Comfort, convenience, and unforgettable stays.
            </p>

        </div>

        <div>

            <h4>Explore</h4>

            <a href="index.php">Home</a>
            <a href="login.php">Login</a>

        </div>

        <div>

            <h4>Support</h4>

            <a href="#">Help Center</a>
            <a href="#">Booking Guide</a>
            <a href="#">Contact Us</a>

        </div>

        <div>

            <h4>Contact</h4>

            <p>📍 Bataan, Philippines</p>
            <p>📞 0912 345 6789</p>
            <p>✉️ support@paradisestay.com</p>

        </div>

    </div>

    <div class="bottom">
        © <?= date("Y"); ?> ParadiseStay. All rights reserved.
    </div>

</div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>