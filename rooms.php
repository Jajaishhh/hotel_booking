<?php
session_start();
include 'conn.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$checkin = isset($_GET['checkin']) ? $_GET['checkin'] : '';
$checkout = isset($_GET['checkout']) ? $_GET['checkout'] : '';
$guests = isset($_GET['guests']) ? intval($_GET['guests']) : 1;

$sql = "SELECT * FROM rooms WHERE capacity >= $guests";

if (!empty($search)) {
    $sql .= " AND resort_name LIKE '%$search%'";
}

$rooms = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Available Resorts</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">

<style>
body {
    margin: 0;
    font-family: 'Poppins', Arial, sans-serif;
    background: #f3fbf7;
}

/* 🌊 NAVBAR */
.navbar {
    background: rgba(0, 110, 140, 0.75) !important;
    backdrop-filter: blur(15px);
    padding: 15px 40px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
}

.navbar-brand {
    font-size: 30px;
    font-weight: 900;
    color: white !important;
}

.navbar-brand::before {
    content: "🌴 ";
}

/* 🌴 HERO */
.hero {
    background: url('images/beach.jpg') center/cover no-repeat;
    height: 45vh;
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
}

.overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        to bottom,
        rgba(0, 180, 200, 0.25),
        rgba(255, 140, 80, 0.45)
    );
}

.hero-title {
    position: relative;
    color: white;
    font-size: 48px;
    font-weight: 900;
    z-index: 2;
    text-align: center;
}

/* 🌴 BOOKING SUMMARY (FIXED STYLE) */
.search-box {
    margin: 40px auto;
    max-width: 900px;
    background: rgba(255,255,255,0.75);
    backdrop-filter: blur(15px);
    padding: 25px;
    border-radius: 25px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.08);
}

.booking-summary {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.summary-item {
    background: rgba(255,255,255,0.9);
    padding: 20px;
    border-radius: 20px;
    text-align: center;
    box-shadow: 0 10px 20px rgba(0,0,0,0.05);
}

.summary-item h6 {
    font-weight: 700;
    color: #00796b;
}

.summary-item p {
    margin: 0;
    color: #333;
}
.btn-book {
    background: linear-gradient(45deg, #00c6ff, #0072ff);
    color: white;
    border-radius: 50px;
    border: none;
    font-weight: bold;
}

.btn-book:hover {
    transform: scale(1.05);
    color: white;
}

h4 {
    color: #004f32;
    font-weight: 700;
}

/* 📱 MOBILE */
@media (max-width: 768px) {
    .hero-title {
        font-size: 30px;
    }

    .booking-summary {
        grid-template-columns: 1fr;
    }
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar d-flex align-items-center">

    <a class="navbar-brand" href="index.php">
        ParadiseStay
    </a>

    <div class="ms-auto d-flex gap-2">

        <a href="index.php" class="btn btn-outline-light rounded-pill">
            Home
        </a>

        <?php if(isset($_SESSION['user'])) { ?>
            <a href="logout.php" class="btn btn-danger rounded-pill">
                Logout
            </a>
        <?php } else { ?>
            <a href="login.php" class="btn btn-success rounded-pill">
                Sign In
            </a>
        <?php } ?>

    </div>

</nav>

<!-- HERO -->
<div class="hero">
    <div class="overlay"></div>
    <h1 class="hero-title">Available Resorts in Bataan</h1>
</div>

<!-- BOOKING SUMMARY -->
<div class="search-box">

    <div class="booking-summary">

        <div class="summary-item">
            <h6>Check-In</h6>
            <p><?php echo !empty($checkin) ? $checkin : 'Not selected'; ?></p>
        </div>

        <div class="summary-item">
            <h6>Check-Out</h6>
            <p><?php echo !empty($checkout) ? $checkout : 'Not selected'; ?></p>
        </div>

        <div class="summary-item">
            <h6>Guests</h6>
            <p><?php echo $guests; ?> Guest(s)</p>
        </div>

    </div>

</div>

<!-- ROOMS -->
<div class="container">
    <div class="row">

        <?php
        if($rooms->num_rows > 0){
            while($row = $rooms->fetch_assoc()){
        ?>

        <div class="col-md-4 mb-4">

            <div class="card">

                <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" class="room-img">

                <div class="card-body">

                    <h4><?php echo $row['resort_name']; ?></h4>

                    <p class="text-muted">
                        <?php echo $row['room_type']; ?> • <?php echo $row['capacity']; ?> Guests
                    </p>

                    <p><?php echo $row['description']; ?></p>

                    <p class="price">₱<?php echo $row['price']; ?>/night</p>

                    <?php if(isset($_SESSION['user'])) { ?>
                        <a href="book.php?room_id=<?php echo $row['id']; ?>&checkin=<?php echo $checkin; ?>&checkout=<?php echo $checkout; ?>&guests=<?php echo $guests; ?>" 
                           class="btn btn-book w-100">
                           Book Now
                        </a>
                    <?php } else { ?>
                        <a href="login.php" class="btn btn-book w-100">
                           Login to Book
                        </a>
                    <?php } ?>

                </div>

            </div>

        </div>

        <?php
            }
        } else {
            echo "<div class='text-center mt-5'>
                    <h3>No available resorts found.</h3>
                  </div>";
        }
        ?>

    </div>
</div>

</body>
</html>