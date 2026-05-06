<?php
session_start();
include 'conn.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user']['id'];

$room_id  = $_GET['room_id'] ?? 0;
$check_in = $_GET['checkin'] ?? '';
$check_out = $_GET['checkout'] ?? '';
$guests   = $_GET['guests'] ?? 1;

/* ROOM */
$stmt = $conn->prepare("SELECT * FROM rooms WHERE id = ?");
$stmt->bind_param("i", $room_id);
$stmt->execute();
$room = $stmt->get_result()->fetch_assoc();

if (!$room) {
    die("Room not found");
}

/* DAYS */
$days = 1;
if ($check_in && $check_out) {
    $d1 = new DateTime($check_in);
    $d2 = new DateTime($check_out);
    $days = $d1->diff($d2)->days;
    if ($days < 1) $days = 1;
}

$total_price = $room['price'] * $days;

/* BOOK */
if (isset($_POST['book_now'])) {

    if (empty($check_in) || empty($check_out)) {
        echo "<script>
            alert('Please select Check-in and Check-out dates!');
            window.history.back();
        </script>";
        exit();
    }

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $customer = $conn->prepare("
        INSERT INTO customers (user_id, full_name, email, phone)
        VALUES (?, ?, ?, ?)
    ");
    $customer->bind_param("isss", $user_id, $fullname, $email, $phone);
    $customer->execute();

    $customer_id = $conn->insert_id;

    $insert = $conn->prepare("
        INSERT INTO bookings 
        (user_id, customer_id, room_id, check_in, check_out, guests, total_price, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')
    ");

    $insert->bind_param(
        "iiissid",
        $user_id,
        $customer_id,
        $room_id,
        $check_in,
        $check_out,
        $guests,
        $total_price
    );

    if ($insert->execute()) {
        echo "<script>
            alert('Booking Successful!');
            window.location.href='rooms.php';
        </script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Book Room</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* 🌴 BODY */
body{
    margin:0;
    font-family:'Poppins', sans-serif;
    background: linear-gradient(135deg,#d0f4f7,#fef6e4);
}

/* 🌊 NAVBAR */
.navbar-custom{
    position:sticky;
    top:0;
    z-index:1000;
    padding:15px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;

    background: rgba(0, 110, 140, 0.75);
    backdrop-filter: blur(15px);
    box-shadow:0 8px 25px rgba(0,0,0,0.2);
}

.logo{
    font-size:26px;
    font-weight:900;
    color:white;
}

.logo::before{
    content:"🌴 ";
}

.back-btn{
    padding:10px 18px;
    border-radius:30px;
    text-decoration:none;
    font-weight:600;
    color:white;
    border:2px solid rgba(255,255,255,0.7);
    transition:0.3s;
}

.back-btn:hover{
    background:white;
    color:#0077b6;
}

/* 🌺 CARD (GLASS RESORT STYLE) */
.booking-card{
    margin-top:50px;
    border-radius:25px;
    overflow:hidden;
    background:rgba(255,255,255,0.6);
    backdrop-filter: blur(18px);
    box-shadow:0 20px 60px rgba(0,0,0,0.15);
    transition:0.3s;
}

.booking-card:hover{
    transform:translateY(-5px);
}

/* IMAGE */
.room-img{
    height:260px;
    width:100%;
    object-fit:cover;
}

/* BODY */
.card-body{
    padding:30px;
}

.room-title{
    font-size:26px;
    font-weight:900;
    color:#0b6b4f;
}

.room-type{
    color:#555;
    margin-bottom:10px;
}

/* INFO */
.info{
    color:#444;
    margin:5px 0;
}

/* PRICE */
.price{
    font-size:22px;
    font-weight:900;
    color:#0077b6;
    margin-top:15px;
}

/* 🌴 BUTTON */
.btn-book{
    width:100%;
    padding:12px;
    border:none;
    border-radius:50px;
    font-weight:bold;
    color:white;
    background:linear-gradient(45deg,#00c6ff,#0072ff);
    transition:0.3s;
}

.btn-book:hover{
    transform:scale(1.05);
}

/* INPUTS */
.form-control{
    border-radius:12px;
    border:1px solid #cce3e8;
}

/* LABEL */
label{
    font-weight:600;
    color:#0b6b4f;
}

</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar-custom">
    <div class="logo">ParadiseStay</div>

    <a href="rooms.php?checkin=<?php echo $check_in; ?>&checkout=<?php echo $check_out; ?>&guests=<?php echo $guests; ?>" 
       class="back-btn">
        ← Back
    </a>
</div>

<!-- CONTENT -->
<div class="container d-flex justify-content-center">

<div class="col-md-6">

<div class="booking-card">

    <img src="uploads/<?php echo $room['image']; ?>" class="room-img">

    <div class="card-body">

        <div class="room-title"><?php echo $room['room_name']; ?></div>
        <div class="room-type"><?php echo $room['room_type']; ?> • <?php echo $room['capacity']; ?> Guests</div>

        <p class="info"><b>Check-in:</b> <?php echo $check_in; ?></p>
        <p class="info"><b>Check-out:</b> <?php echo $check_out; ?></p>
        <p class="info"><b>Guests:</b> <?php echo $guests; ?></p>
        <p class="info"><b>Nights:</b> <?php echo $days; ?></p>

        <div class="price">
            Total: ₱<?php echo number_format($total_price, 2); ?>
        </div>

        <form method="POST" class="mt-3">

            <div class="mb-3">
                <label>Full Name</label>
                <input type="text" name="fullname" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control" required>
            </div>

            <button type="submit" name="book_now" class="btn-book">
                Confirm Booking
            </button>

        </form>

    </div>

</div>

</div>

</div>

</body>
</html>