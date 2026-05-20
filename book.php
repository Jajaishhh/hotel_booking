<?php
session_start();
include 'conn.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user']['id'];

$resort_id = $_GET['id'] ?? ($_GET['room_id'] ?? 0);
$resort_id = intval($resort_id);

$stmt = $conn->prepare("SELECT * FROM rooms WHERE id = ?");
$stmt->bind_param("i", $resort_id);
$stmt->execute();
$resort = $stmt->get_result()->fetch_assoc();

if (!$resort) {
    echo "<script>alert('Resort not found'); window.location.href='index.php';</script>";
    exit();
}

$availableRooms = $conn->query("
    SELECT * FROM resort_rooms
    WHERE resort_id = $resort_id
    ORDER BY room_number ASC
");

if (isset($_POST['book_now'])) {

    $room_slot_ids = $_POST['room_slot_ids'] ?? [];
    $guests = intval($_POST['guests']);
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $payment_method = $_POST['payment_method'];
    $down_payment = floatval($_POST['down_payment']);

    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);

    if (empty($room_slot_ids)) {
        echo "<script>alert('Please select at least one room.');</script>";
    } else {

        $clean_room_ids = [];

        foreach ($room_slot_ids as $slot_id) {
            $clean_room_ids[] = intval($slot_id);
        }

        $d1 = new DateTime($check_in);
        $d2 = new DateTime($check_out);
        $days = $d1->diff($d2)->days;

        if ($days < 1) {
            echo "<script>alert('Check-out must be after check-in.');</script>";
        } else {

            $selected_rooms = implode(",", $clean_room_ids);
            $room_count = count($clean_room_ids);
            $ids_for_query = implode(",", $clean_room_ids);

            $checkSelected = $conn->query("
                SELECT * FROM resort_rooms
                WHERE id IN ($ids_for_query)
                AND resort_id = $resort_id
                AND status = 'available'
            ");

            if ($checkSelected->num_rows != $room_count) {
                echo "<script>
                    alert('One or more selected rooms are no longer available.');
                    window.location.href='book.php?id=$resort_id';
                </script>";
                exit();
            }

            $proof_payment = "";

            if (isset($_FILES['proof_payment']) && $_FILES['proof_payment']['error'] == 0) {
                $proof_payment = time() . "_" . basename($_FILES['proof_payment']['name']);
                move_uploaded_file($_FILES['proof_payment']['tmp_name'], "uploads/" . $proof_payment);
            }

            $total_price = $resort['price'] * $days * $room_count;

            $customer = $conn->prepare("
                INSERT INTO customers (user_id, full_name, email, phone)
                VALUES (?, ?, ?, ?)
            ");
            $customer->bind_param("isss", $user_id, $fullname, $email, $phone);
            $customer->execute();

            $customer_id = $conn->insert_id;

            $insert = $conn->prepare("
                INSERT INTO bookings 
                (
                    user_id,
                    customer_id,
                    room_id,
                    selected_rooms,
                    check_in,
                    check_out,
                    guests,
                    total_price,
                    payment_method,
                    down_payment,
                    proof_payment,
                    status
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')
            ");

            $insert->bind_param(
                "iiisssidsds",
                $user_id,
                $customer_id,
                $resort_id,
                $selected_rooms,
                $check_in,
                $check_out,
                $guests,
                $total_price,
                $payment_method,
                $down_payment,
                $proof_payment
            );

            if ($insert->execute()) {

                foreach ($clean_room_ids as $slot_id) {
                    $conn->query("
                        UPDATE resort_rooms 
                        SET status='booked' 
                        WHERE id=$slot_id AND resort_id=$resort_id
                    ");
                }

                echo "<script>
                    alert('Booking request sent successfully!');
                    window.location.href='index.php';
                </script>";
                exit();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Book Resort</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    margin:0;
    font-family:'Poppins',sans-serif;
    background:
        linear-gradient(rgba(0,0,0,0.35),rgba(0,0,0,0.45)),
        url('images/bataan.jpg') center/cover fixed no-repeat;
    min-height:100vh;
}

.navbar-custom{
    padding:15px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:rgba(0,110,140,0.80);
    backdrop-filter:blur(15px);
    box-shadow:0 8px 25px rgba(0,0,0,0.2);
}

.logo{
    font-size:28px;
    font-weight:900;
    color:white;
}

.logo::before{
    content:"🌴 ";
}

.back-btn{
    color:white;
    text-decoration:none;
    border:2px solid rgba(255,255,255,0.7);
    border-radius:30px;
    padding:10px 18px;
    font-weight:700;
}

.booking-card{
    margin:45px auto;
    max-width:950px;
    background:rgba(255,255,255,0.16);
    backdrop-filter:blur(18px);
    border:1px solid rgba(255,255,255,0.25);
    border-radius:28px;
    overflow:hidden;
    color:white;
    box-shadow:0 20px 60px rgba(0,0,0,0.25);
}

.room-img{
    height:280px;
    width:100%;
    object-fit:cover;
}

.card-body{
    padding:30px;
}

.room-title{
    font-size:32px;
    font-weight:900;
}

.room-type,
.info{
    color:rgba(255,255,255,0.85);
}

.price{
    font-size:24px;
    font-weight:900;
    margin:15px 0;
}

.room-grid{
    display:grid;
    grid-template-columns:repeat(5,1fr);
    gap:12px;
    margin:15px 0 25px;
}

.room-option input{
    display:none;
}

.room-option label{
    display:block;
    text-align:center;
    padding:15px 8px;
    border-radius:15px;
    font-weight:900;
    cursor:pointer;
    color:white;
}

.room-option.available label{
    background:#198754;
}

.room-option.booked label{
    background:#dc3545;
    cursor:not-allowed;
    opacity:0.7;
}

.room-option input:checked + label{
    background:#0072ff;
    box-shadow:0 0 0 4px rgba(255,255,255,0.45);
}

.form-control,
.form-select{
    border-radius:15px;
    padding:12px;
    border:none;
}

label{
    font-weight:700;
    color:white;
}

.btn-book{
    width:100%;
    padding:14px;
    border:none;
    border-radius:50px;
    font-weight:900;
    color:white;
    background:linear-gradient(45deg,#00c6ff,#0072ff);
}

.note-box{
    background:rgba(255,255,255,0.12);
    border:1px solid rgba(255,255,255,0.20);
    border-radius:15px;
    padding:12px;
    color:white;
}

.multi-btn{
    border:none;
    padding:12px 30px;
    border-radius:50px;
    font-weight:900;
    background:rgba(255,255,255,0.18);
    color:white;
    transition:0.3s;
}

.multi-btn:hover{
    transform:scale(1.05);
}

.active-btn{
    background:linear-gradient(45deg,#00c6ff,#0072ff);
}

@media(max-width:768px){
    .room-grid{
        grid-template-columns:repeat(2,1fr);
    }

    .navbar-custom{
        padding:15px;
    }
}
</style>
</head>

<body>

<div class="navbar-custom">
    <div class="logo">ParadiseStay</div>
    <a href="index.php" class="back-btn">Back</a>
</div>

<div class="container">

<div class="booking-card">

    <img src="uploads/<?= htmlspecialchars($resort['image']); ?>" class="room-img">

    <div class="card-body">

        <div class="room-title">
            <?= htmlspecialchars($resort['resort_name']); ?>
        </div>

        <div class="room-type">
            <?= htmlspecialchars($resort['room_type']); ?> • 
            <?= htmlspecialchars($resort['capacity']); ?> Guests Capacity
        </div>

        <p class="info mt-3">
            <?= htmlspecialchars($resort['description']); ?>
        </p>

        <div class="price">
            ₱<?= number_format($resort['price'], 2); ?> / night / room
        </div>

        <form method="POST" enctype="multipart/form-data">

            <div class="mb-4">

                <label class="mb-3 fw-bold d-block">
                    Are you booking multiple rooms?
                </label>

                <div class="d-flex gap-3">

                    <button 
                        type="button"
                        id="singleBtn"
                        class="multi-btn active-btn">
                        No
                    </button>

                    <button 
                        type="button"
                        id="multiBtn"
                        class="multi-btn">
                        Yes
                    </button>

                </div>

                <input type="hidden" id="multiRoomSelect" value="single">

            </div>

            <h5 class="fw-bold mt-4">Select Room</h5>

            <div class="note-box mb-3">
                Green rooms are available. Red rooms are already booked.
            </div>

            <div class="room-grid">

                <?php while($room = $availableRooms->fetch_assoc()){ ?>

                    <div class="room-option <?= $room['status']; ?>">

                        <input 
                            type="checkbox"
                            class="room-checkbox"
                            name="room_slot_ids[]"
                            id="room<?= $room['id']; ?>"
                            value="<?= $room['id']; ?>"
                            <?= $room['status'] == 'booked' ? 'disabled' : ''; ?>>

                        <label for="room<?= $room['id']; ?>">
                            Room <?= $room['room_number']; ?><br>
                            <small><?= ucfirst($room['status']); ?></small>
                        </label>

                    </div>

                <?php } ?>

            </div>

            <div class="row">

                <div class="col-md-4 mb-3">
                    <label>Number of Guests</label>
                    <input type="number" name="guests" class="form-control" min="1" max="<?= $resort['capacity']; ?>" required>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Check-in Date</label>
                    <input type="date" name="check_in" class="form-control" required>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Check-out Date</label>
                    <input type="date" name="check_out" class="form-control" required>
                </div>

            </div>

            <div class="mb-3">
                <label>Mode of Payment</label>
                <select name="payment_method" class="form-select" required>
                    <option value="">Select payment method</option>
                    <option value="cash">Cash</option>
                    <option value="card">Card</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Down Payment Amount</label>
                <input type="number" name="down_payment" class="form-control" min="0" step="0.01" required>
            </div>

            <div class="mb-3">
                <label>Proof of Down Payment</label>
                <input type="file" name="proof_payment" class="form-control" accept="image/*" required>
            </div>

            <hr>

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

<script>
const multiSelect = document.getElementById("multiRoomSelect");

const singleBtn = document.getElementById("singleBtn");
const multiBtn = document.getElementById("multiBtn");

const roomCheckboxes = document.querySelectorAll(".room-checkbox");

/* SINGLE BUTTON */
singleBtn.addEventListener("click", () => {

    multiSelect.value = "single";

    singleBtn.classList.add("active-btn");
    multiBtn.classList.remove("active-btn");

    let checkedFound = false;

    roomCheckboxes.forEach(box => {

        if(box.checked){

            if(!checkedFound){
                checkedFound = true;
            }else{
                box.checked = false;
            }

        }

    });

});

/* MULTIPLE BUTTON */
multiBtn.addEventListener("click", () => {

    multiSelect.value = "multiple";

    multiBtn.classList.add("active-btn");
    singleBtn.classList.remove("active-btn");

});

/* ROOM LIMIT */
roomCheckboxes.forEach(box => {

    box.addEventListener("change", function(){

        if(multiSelect.value === "single" && this.checked){

            roomCheckboxes.forEach(other => {

                if(other !== this){
                    other.checked = false;
                }

            });

        }

    });

});
</script>

</body>
</html>