<?php
session_start();
include 'conn.php';

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

$view = $_GET['view'] ?? '';
$resort_filter = isset($_GET['resort_id']) ? intval($_GET['resort_id']) : 0;

$where = "";

if($view == "resort" && $resort_filter > 0){
    $where = "WHERE b.room_id = $resort_filter";
}

$summary = $conn->query("
    SELECT 
        r.id,
        r.resort_name,
        COUNT(b.id) AS total_bookings,
        COUNT(CASE WHEN b.status='pending' THEN 1 END) AS pending_bookings,
        COUNT(CASE WHEN b.status='confirmed' THEN 1 END) AS confirmed_bookings,
        COUNT(CASE WHEN b.status='cancelled' THEN 1 END) AS cancelled_bookings
    FROM rooms r
    LEFT JOIN bookings b ON r.id = b.room_id
    GROUP BY r.id
    ORDER BY pending_bookings DESC, r.resort_name ASC
");

$bookings = null;

if($view == "all" || $view == "resort"){
    $bookings = $conn->query("
        SELECT 
            b.*,
            r.resort_name,
            r.room_type,
            c.full_name,
            c.email,
            c.phone,

            (
                SELECT GROUP_CONCAT(CONCAT('Room ', rr.room_number) ORDER BY rr.room_number SEPARATOR ', ')
                FROM resort_rooms rr
                WHERE FIND_IN_SET(rr.id, b.selected_rooms)
            ) AS booked_rooms

        FROM bookings b
        LEFT JOIN rooms r ON b.room_id = r.id
        LEFT JOIN customers c ON b.customer_id = c.id
        $where
        ORDER BY b.created_at DESC
    ");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Booking Confirmation</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    margin:0;
    font-family:'Poppins',sans-serif;
    background:linear-gradient(135deg,#d0f4f7,#fef6e4);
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
    background:rgba(255,255,255,0.7);
    backdrop-filter:blur(18px);
    margin-top:30px;
    border-radius:25px;
    padding:25px;
    box-shadow:0 15px 40px rgba(0,0,0,0.1);
}

h3{
    font-weight:900;
    color:#0b6b4f;
}

.summary-card{
    background:linear-gradient(135deg,#0077b6,#00b4d8);
    color:white;
    border-radius:22px;
    padding:22px;
    box-shadow:0 12px 30px rgba(0,0,0,0.15);
    height:100%;
}

.summary-card h5{
    font-weight:900;
}

.count{
    font-size:38px;
    font-weight:900;
    line-height:1;
}

.badge{
    border-radius:20px;
    padding:8px 12px;
}

.btn-success{
    background:linear-gradient(45deg,#00c6ff,#0072ff);
    border:none;
    border-radius:50px;
}

.btn-danger,
.btn-primary,
.btn-secondary,
.btn-warning,
.btn-light{
    border-radius:50px;
}

.proof-img{
    width:80px;
    height:80px;
    object-fit:cover;
    border-radius:10px;
    border:2px solid #ddd;
}

.table td{
    vertical-align:middle;
}
</style>
</head>

<body>

<nav class="navbar">
    <div class="logo">Booking Confirmation</div>

    <div class="d-flex gap-2">
        <a href="admin.php" class="btn btn-outline-light rounded-pill">Back to Admin</a>
        <a href="logout.php" class="btn btn-light rounded-pill">Logout</a>
    </div>
</nav>

<div class="container">

    <div class="dashboard-box">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Bookings Per Resort</h3>

            <a href="booking.php?view=all" class="btn btn-warning fw-bold">
                View All Bookings
            </a>
        </div>

        <div class="row">

            <?php while($s = $summary->fetch_assoc()){ ?>

                <div class="col-md-4 mb-4">
                    <div class="summary-card">

                        <h5><?= htmlspecialchars($s['resort_name']); ?></h5>

                        <div class="count">
                            <?= $s['pending_bookings']; ?>
                        </div>

                        <p class="mb-3">New / Pending Booking/s</p>

                        <div class="d-flex gap-2 flex-wrap mb-3">
                            <span class="badge bg-light text-dark">
                                Total: <?= $s['total_bookings']; ?>
                            </span>

                            <span class="badge bg-success">
                                Confirmed: <?= $s['confirmed_bookings']; ?>
                            </span>

                            <span class="badge bg-danger">
                                Cancelled: <?= $s['cancelled_bookings']; ?>
                            </span>
                        </div>

                        <a href="booking.php?view=resort&resort_id=<?= $s['id']; ?>" 
                           class="btn btn-light fw-bold w-100">
                            View Resort Bookings
                        </a>

                    </div>
                </div>

            <?php } ?>

        </div>

    </div>

    <?php if($view == "all" || $view == "resort"){ ?>

    <div class="dashboard-box">

        <h3>
            <?= $view == "all" ? "All Booking Records" : "Resort Booking Records"; ?>
        </h3>

        <div class="table-responsive">

            <table class="table table-striped table-hover mt-3">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Customer Info</th>
                        <th>Resort</th>
                        <th>Booked Room/s</th>
                        <th>Stay Date</th>
                        <th>Guests</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Proof</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                <?php if($bookings && $bookings->num_rows > 0){ ?>

                    <?php while($b = $bookings->fetch_assoc()){ ?>

                        <tr>
                            <td><?= $b['id']; ?></td>

                            <td>
                                <strong><?= htmlspecialchars($b['full_name'] ?? 'No name'); ?></strong><br>
                                <small><?= htmlspecialchars($b['email'] ?? 'No email'); ?></small><br>
                                <small><?= htmlspecialchars($b['phone'] ?? 'No phone'); ?></small>
                            </td>

                            <td>
                                <strong><?= htmlspecialchars($b['resort_name']); ?></strong><br>
                                <small class="text-muted">
                                    <?= htmlspecialchars($b['room_type']); ?>
                                </small>
                            </td>

                            <td>
                                <?php if(!empty($b['booked_rooms'])){ ?>
                                    <span class="badge bg-primary">
                                        <?= htmlspecialchars($b['booked_rooms']); ?>
                                    </span>
                                <?php } else { ?>
                                    <span class="text-muted">No selected room data</span>
                                <?php } ?>
                            </td>

                            <td>
                                <strong>In:</strong> <?= $b['check_in']; ?><br>
                                <strong>Out:</strong> <?= $b['check_out']; ?>
                            </td>

                            <td><?= $b['guests']; ?></td>

                            <td>
                                ₱<?= number_format($b['total_price'], 2); ?><br>
                                <small>
                                    Down: ₱<?= number_format($b['down_payment'] ?? 0, 2); ?>
                                </small>
                            </td>

                            <td>
                                <span class="badge bg-info text-dark">
                                    <?= ucfirst($b['payment_method'] ?? 'N/A'); ?>
                                </span>
                            </td>

                            <td>
                                <?php if(!empty($b['proof_payment'])){ ?>
                                    <a href="uploads/<?= htmlspecialchars($b['proof_payment']); ?>" target="_blank">
                                        <img src="uploads/<?= htmlspecialchars($b['proof_payment']); ?>" class="proof-img">
                                    </a>
                                <?php } else { ?>
                                    <span class="text-muted">No proof</span>
                                <?php } ?>
                            </td>

                            <td>
                                <?php if($b['status'] == 'confirmed'){ ?>
                                    <span class="badge bg-success">Confirmed</span>
                                <?php } elseif($b['status'] == 'cancelled'){ ?>
                                    <span class="badge bg-danger">Cancelled</span>
                                <?php } else { ?>
                                    <span class="badge bg-warning text-dark">Pending</span>
                                <?php } ?>
                            </td>

                            <td>
                                <?php if($b['status'] == 'pending'){ ?>

                                    <a href="update_booking.php?id=<?= $b['id']; ?>&status=confirmed"
                                       class="btn btn-success btn-sm mb-1"
                                       onclick="return confirm('Confirm this booking?')">
                                       Confirm
                                    </a>

                                    <a href="update_booking.php?id=<?= $b['id']; ?>&status=cancelled"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Cancel this booking?')">
                                       Cancel
                                    </a>

                                <?php } else { ?>
                                    <span class="text-muted">No action</span>
                                <?php } ?>
                            </td>
                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="11" class="text-center text-muted">
                            No booking records found.
                        </td>
                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

    <?php } ?>

</div>

</body>
</html>