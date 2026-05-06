<?php include 'conn.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>ParadiseStay Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
}

/* 🌴 BEACH BACKGROUND */
.bg-paradise {
    position: fixed;
    width: 100%;
    height: 100%;
    background: url('images/beach.jpg') no-repeat center center/cover;
    filter: blur(4px);
    transform: scale(1.1);
    z-index: -2;
}

/* 🌊 OCEAN + SUNSET OVERLAY */
.overlay {
    position: fixed;
    width: 100%;
    height: 100%;
    background: linear-gradient(
        rgba(0, 180, 200, 0.4),
        rgba(255, 140, 80, 0.3)
    );
    z-index: -1;
}

/* CENTER */
.center-box {
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* 🏝 GLASS CARD */
.card {
    width: 380px;
    border: none;
    border-radius: 25px;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(15px);
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
    padding: 30px;
    color: white;
    position: relative;
}

/* TITLE */
.title {
    font-weight: bold;
    color: #fff;
    letter-spacing: 1px;
}

/* INPUTS */
.form-control {
    border-radius: 50px;
    border: none;
    padding: 12px;
    background: rgba(255,255,255,0.85);
}

.form-control:focus {
    box-shadow: 0 0 10px rgba(0,200,255,0.6);
}

/* BUTTON */
.btn-primary {
    background: linear-gradient(45deg, #00c6ff, #0072ff);
    border: none;
    border-radius: 50px;
    padding: 10px;
    font-weight: bold;
}

.btn-primary:hover {
    background: linear-gradient(45deg, #0096c7, #005bea);
}

/* LOGIN BUTTON */
.btn-outline-primary {
    border-radius: 50px;
    border: 2px solid white;
    color: white;
}

.btn-outline-primary:hover {
    background: white;
    color: #0072ff;
}

/* TEXT */
.text-center p {
    color: #f0f0f0;
}

.card::before {
    content: "🌺";
    font-size: 35px;
    position: absolute;
    top: -20px;
    left: 20px;
}

.card::after {

    font-size: 35px;
    position: absolute;
    bottom: -20px;
    right: 20px;
}
</style>
</head>

<body>

<div class="bg-paradise"></div>
<div class="overlay"></div>

<div class="center-box">

    <div class="card">

        <h3 class="text-center title mb-3">ParadiseStay Register</h3>

        <form method="POST">

            <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>

            <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>

        

            <button name="register" class="btn btn-primary w-100">Register</button>
        </form>

        <div class="text-center mt-3">
            <p class="mb-1">Already have an account?</p>
            <a href="login.php" class="btn btn-outline-primary w-100">Login</a>
        </div>

        <?php
        if(isset($_POST['register'])){
            $user = $_POST['username'];
            $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $role = "user";

            $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
            $stmt->bind_param("s", $user);
            $stmt->execute();
            $check = $stmt->get_result();

          if($check->num_rows > 0){
                echo "<div class='alert alert-danger mt-2'>Username already exists!</div>";
            } else {
               $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
               $stmt->bind_param("sss", $user, $pass, $role);
               $stmt->execute();
                echo "<div class='alert alert-success mt-2'>Registered successfully!</div>";
            }
        }
        ?>

    </div>

</div>

</body>
</html>