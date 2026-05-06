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

if(isset($_POST['update_resort'])){

    $room_name = mysqli_real_escape_string($conn, $_POST['room_name']);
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
        room_name='$room_name',
        room_type='$room_type',
        price='$price',
        capacity='$capacity',
        description='$description',
        status='$status',
        image='$image'
        WHERE id=$id";

    if($conn->query($sql)){
        header("Location: admin.php");
        exit();
    }
}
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

/* 🌴 NAVBAR (same as admin/index style) */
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

/* 🌺 CENTER FORM CONTAINER */
.container{
    margin-top:40px;
}

/* 🌴 GLASS FORM BOX (same vibe ng dashboard-box mo) */
.form-box{
    background: rgba(255,255,255,0.65);
    backdrop-filter: blur(18px);
    border-radius:25px;
    padding:30px;
    box-shadow:0 15px 40px rgba(0,0,0,0.1);
}

/* INPUT STYLE */
.form-control,
.form-select{
    border-radius:12px;
    padding:12px;
    border: 1px solid rgba(0,0,0,0.1);
}

/* BUTTON SAME STYLE */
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

/* IMAGE */
img{
    border-radius:15px;
}

/* TITLE */
h2{
    font-weight:900;
    color:#0b6b4f;
}
</style>
</head>

<body>

<!-- NAV -->
<div class="navbar">
    <div class="logo">ParadiseStay Admin</div>

    <a href="admin.php" class="btn btn-light rounded-pill">
        Back
    </a>
</div>

<!-- FORM -->
<div class="container d-flex justify-content-center">

<div class="col-md-6">

<div class="form-box">

    <h2 class="mb-4">Update Resort</h2>

    <form method="POST" enctype="multipart/form-data">

        <input type="text" name="room_name" class="form-control mb-3"
               value="<?php echo $data['room_name']; ?>" required>

        <input type="text" name="room_type" class="form-control mb-3"
               value="<?php echo $data['room_type']; ?>" required>

        <input type="number" step="0.01" name="price" class="form-control mb-3"
               value="<?php echo $data['price']; ?>" required>

        <input type="number" name="capacity" class="form-control mb-3"
               value="<?php echo $data['capacity']; ?>" required>

        <textarea name="description" class="form-control mb-3" rows="4" required><?php echo $data['description']; ?></textarea>

        <select name="status" class="form-select mb-3">
            <option value="available" <?php if($data['status']=='available') echo 'selected'; ?>>Available</option>
            <option value="booked" <?php if($data['status']=='booked') echo 'selected'; ?>>Booked</option>
        </select>

        <label class="mb-2">Current Image:</label><br>
        <img src="uploads/<?php echo $data['image']; ?>" width="200" class="mb-3"><br>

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