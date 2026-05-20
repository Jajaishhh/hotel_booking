<?php
session_start();
include 'conn.php';

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

if(!isset($_GET['id'])){
    header("Location: admin.php");
    exit();
}

$id = intval($_GET['id']);

$resort = $conn->query("SELECT * FROM rooms WHERE id=$id");
$data = $resort->fetch_assoc();

if(!$data){
    header("Location: admin.php");
    exit();
}

/* AUTO CREATE 10 ROOMS PER RESORT */
$checkRooms = $conn->query("SELECT COUNT(*) AS total FROM resort_rooms WHERE resort_id=$id");
$roomCount = $checkRooms->fetch_assoc()['total'];

if($roomCount == 0){
    for($i = 1; $i <= 10; $i++){
        $conn->query("INSERT INTO resort_rooms (resort_id, room_number, status) VALUES ($id, $i, 'available')");
    }
}

/* UPDATE RESORT */
if(isset($_POST['update_resort'])){

    $resort_name = mysqli_real_escape_string($conn, $_POST['resort_name']);
    $room_type = mysqli_real_escape_string($conn, $_POST['room_type']);
    $price = $_POST['price'];
    $capacity = $_POST['capacity'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $status = $_POST['status'];

    $image = $data['image'];

    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){

        if(!empty($data['image']) && file_exists("uploads/".$data['image'])){
            unlink("uploads/".$data['image']);
        }

        $image = time() . "_" . basename($_FILES['image']['name']);
        $target = "uploads/" . $image;

        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    }

    $sql = "UPDATE rooms SET
        resort_name='$resort_name',
        room_type='$room_type',
        price='$price',
        capacity='$capacity',
        description='$description',
        status='$status',
        image='$image'
        WHERE id=$id";

    $conn->query($sql);

    if(isset($_POST['room_status'])){
        foreach($_POST['room_status'] as $room_id => $room_status){
            $room_id = intval($room_id);
            $room_status = mysqli_real_escape_string($conn, $room_status);

            $conn->query("UPDATE resort_rooms SET status='$room_status' WHERE id=$room_id AND resort_id=$id");
        }
    }

    header("Location: admin.php");
    exit();
}

$roomSlots = $conn->query("SELECT * FROM resort_rooms WHERE resort_id=$id ORDER BY room_number ASC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Update Resort</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    margin:0;
    font-family:'Poppins',sans-serif;
    background: linear-gradient(135deg,#d0f4f7,#fef6e4);
}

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
    color:white;
}

.logo{
    font-size:26px;
    font-weight:900;
}

.container{
    margin-top:40px;
}

.form-box{
    background: rgba(255,255,255,0.65);
    backdrop-filter: blur(18px);
    border-radius:25px;
    padding:30px;
    box-shadow:0 15px 40px rgba(0,0,0,0.1);
}

.form-control,
.form-select{
    border-radius:12px;
    padding:12px;
    border: 1px solid rgba(0,0,0,0.1);
}

.btn-green{
    background:linear-gradient(45deg,#00c6ff,#0072ff);
    color:white;
    border:none;
    border-radius:50px;
    padding:12px;
    font-weight:bold;
    transition:0.3s;
}

.btn-green:hover{
    transform:scale(1.05);
}

img{
    border-radius:15px;
}

h2, h4{
    font-weight:900;
    color:#0b6b4f;
}

.room-grid{
    display:grid;
    grid-template-columns:repeat(5, 1fr);
    gap:12px;
    margin-bottom:20px;
}

.room-box{
    border-radius:15px;
    padding:12px;
    text-align:center;
    background:white;
    box-shadow:0 6px 18px rgba(0,0,0,0.1);
    border:2px solid transparent;
}

.room-box.available{
    border-color:#198754;
}

.room-box.booked{
    border-color:#dc3545;
    background:#ffe5e8;
}

.room-number{
    font-weight:900;
    margin-bottom:8px;
}

@media(max-width:768px){
    .room-grid{
        grid-template-columns:repeat(2, 1fr);
    }
}
</style>
</head>

<body>

<div class="navbar">
    <div class="logo">ParadiseStay Admin</div>

    <a href="admin.php" class="btn btn-light rounded-pill">
        Back
    </a>
</div>

<div class="container d-flex justify-content-center">

<div class="col-md-8">

<div class="form-box">

    <h2 class="mb-4">Update Resort</h2>

    <form method="POST" enctype="multipart/form-data">

        <input type="text" name="resort_name" class="form-control mb-3"
               value="<?= htmlspecialchars($data['resort_name']); ?>" required>

        <input type="text" name="room_type" class="form-control mb-3"
               value="<?= htmlspecialchars($data['room_type']); ?>" required>

        <input type="number" step="0.01" name="price" class="form-control mb-3"
               value="<?= $data['price']; ?>" required>

        <input type="number" name="capacity" class="form-control mb-3"
               value="<?= $data['capacity']; ?>" required>

        <textarea name="description" class="form-control mb-3" rows="4" required><?= htmlspecialchars($data['description']); ?></textarea>

        <select name="status" class="form-select mb-3">
            <option value="available" <?= $data['status']=='available' ? 'selected' : ''; ?>>Available</option>
            <option value="booked" <?= $data['status']=='booked' ? 'selected' : ''; ?>>Booked</option>
        </select>

        <h4 class="mb-3">Room Availability</h4>

        <div class="room-grid">
            <?php while($room = $roomSlots->fetch_assoc()){ ?>
                <div class="room-box <?= $room['status']; ?>">
                    <div class="room-number">
                        Room <?= $room['room_number']; ?>
                    </div>

                    <select name="room_status[<?= $room['id']; ?>]" class="form-select form-select-sm">
                        <option value="available" <?= $room['status']=='available' ? 'selected' : ''; ?>>
                            Available
                        </option>
                        <option value="booked" <?= $room['status']=='booked' ? 'selected' : ''; ?>>
                            Booked
                        </option>
                    </select>
                </div>
            <?php } ?>
        </div>

        <label class="mb-2">Current Image:</label><br>
        <img src="uploads/<?= $data['image']; ?>" width="200" class="mb-3"><br>

        <input type="file" name="image" class="form-control mb-3">

        <button type="submit" name="update_resort" class="btn-green w-100">
            Update Resort
        </button>

    </form>

</div>

</div>

</div>

</body>
</html>