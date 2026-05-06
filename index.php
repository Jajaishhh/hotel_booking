    <?php
    session_start();
    include 'conn.php';
    ?>

    <!DOCTYPE html>
    <html>
    <head>
    <title>Bataan Province Resorts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

<style>
body {
    margin: 0;
    font-family: 'Poppins', Arial, sans-serif;
    background: #f3fbf7;
}

/* 🌊 NAVBAR (TROPICAL GLASS LUXURY) */
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 18px 45px;
    position: sticky;
    top: 0;
    z-index: 1000;

    background: rgba(0, 110, 140, 0.75);
    backdrop-filter: blur(15px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
}

.navbar-brand {
    font-size: 30px;
    font-weight: 900;
    color: white !important;
    letter-spacing: 1px;
}

.navbar-brand::before {
    content: "🌴 ";
}

.btn-success {
    background: linear-gradient(45deg, #00c6ff, #0072ff);
    border: none;
    border-radius: 50px;
    font-weight: bold;
}

.btn-success:hover {
    transform: scale(1.05);
}
.nav-link-custom {
    color: white;
    text-decoration: none;
    font-weight: 600;
    position: relative;
    padding: 6px 10px;
    transition: 0.3s;
}

/* underline animation */
.nav-link-custom::after {
    content: "";
    position: absolute;
    width: 0%;
    height: 2px;
    background: #00e0ff;
    left: 0;
    bottom: 0;
    transition: 0.3s;
}

.nav-link-custom:hover {
    color: #e0f7ff;
}

.nav-link-custom:hover::after {
    width: 100%;
}

/* 🌴 HERO (SUNSET BEACH) */
.hero {
    background: url('images/bataan.jpg') center/cover no-repeat;
    height: 90vh;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* 🌅 OVERLAY */
.overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        to bottom,
        rgba(0, 180, 200, 0.25),
        rgba(255, 140, 80, 0.45)
    );
}

/* 🏝 BOOKING BOX (GLASS RESORT STYLE) */
.booking-box {
    position: relative;
    z-index: 2;
    background: rgba(255,255,255,0.2);
    backdrop-filter: blur(18px);
    padding: 50px;
    border-radius: 30px;
    width: 80%;
    max-width: 1100px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.25);
    text-align: center;
    color: white;
}

.booking-title {
    font-size: 55px;
    font-weight: 900;
    letter-spacing: 2px;
    margin-bottom: 25px;
}

/* GRID */
.booking-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}

/* INPUTS */
.booking-input {
    border: none;
    border-radius: 50px;
    padding: 18px;
    width: 100%;
    background: rgba(255,255,255,0.9);
    text-align: center;
}

/* LABEL */
.input-label {
    position: absolute;
    top: 6px;
    left: 50%;
    transform: translateX(-50%);
    font-size: 12px;
    color: #00796b;
    font-weight: bold;
}
.section-title {
    color: #2a87c2;
    font-weight: 800;
    margin-top: 60px;
    margin-bottom: 25px;
    text-align: center;
}

/* 🌴 FOOTER (SUMMER OCEAN GLOW) */
.modern-footer {
    background: linear-gradient(135deg, #0077b6, #00b4d8, #90e0ef);
    color: white;
    padding: 80px 0 30px;
    margin-top: 100px;
    position: relative;
    overflow: hidden;
}

/* WAVES */
.modern-footer::before {
    content: "";
    position: absolute;
    bottom: 0;
    left: 0;
    width: 200%;
    height: 120px;
    background: url('https://svgshare.com/i/15pX.svg') repeat-x;
    opacity: 0.4;
    animation: waveMove 10s linear infinite;
}

@keyframes waveMove {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}

/* FOOTER GRID */
.footer-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 40px;
    position: relative;
    z-index: 2;
}

.brand {
    font-size: 30px;
    font-weight: 900;
}

.desc {
    font-size: 14px;
    color: #e0f7ff;
    line-height: 1.6;
}

.footer-grid a {
    color: #e0f7ff;
    text-decoration: none;
    display: block;
    margin-bottom: 8px;
}

.footer-grid a:hover {
    color: white;
    transform: translateX(6px);
}

.bottom {
    text-align: center;
    margin-top: 50px;
    padding-top: 20px;
    border-top: 1px solid rgba(255,255,255,0.2);
    font-size: 13px;
}

/* 📱 MOBILE */
@media (max-width: 768px) {
    .booking-grid {
        grid-template-columns: 1fr;
    }

    .footer-grid {
        grid-template-columns: 1fr;
        text-align: center;
    }

    .booking-title {
        font-size: 32px;
    }

    .navbar {
        flex-direction: column;
        gap: 10px;
    }
}
</style>
    </head>

    <body>


<nav class="navbar px-4 py-3 d-flex align-items-center">


    <a class="navbar-brand fw-bold fs-2 text-white" href="index.php">
        ParadiseStay
    </a>

   
    <div class="flex-grow-1"></div>

  
    <div class="d-flex align-items-center gap-3">

      <a href="#footer" class="nav-link-custom">About</a>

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


    <div class="hero">
        <div class="overlay"></div>

        <div class="booking-box">

            <h1 class="booking-title">Bataan Province Resorts</h1>

          
<form action="rooms.php" method="GET">

    <div class="booking-grid">

        <div class="input-wrapper">
            <input type="date" name="checkin" class="booking-input" required>
            <span class="input-label">Check-in</span>
        </div>

  
        <div class="input-wrapper">
            <input type="date" name="checkout" class="booking-input" required>
            <span class="input-label">Check-out</span>
        </div>

  
        <div class="input-wrapper">
            <select name="guests" class="booking-input" required>
                <option value="2">1 Room, 2 Guests</option>
                <option value="4">1 Room, 4 Guests</option>
                <option value="6">2 Rooms, 4-6 Guests</option>
            </select>
            <span class="input-label">Guests</span>
        </div>

        <div class="input-wrapper d-flex align-items-center justify-content-center">
            <button type="submit" class="btn btn-success btn-lg rounded-pill px-4 w-100">
                Search
            </button>
        </div>

    </div>

</form>
        </div>
    </div>

    <div class="container">

        <h2 class="section-title">Find the right hotel for you</h2>

        <div class="row">

            <?php
            $rooms = $conn->query("SELECT * FROM rooms LIMIT 3");

            while($row = $rooms->fetch_assoc()){
            ?>

            <div class="col-md-4 mb-4">
                <div class="card">

                    <img src="uploads/<?php echo $row['image']; ?>" class="hotel-img w-100">

                    <div class="card-body">

                        <h4><?php echo $row['room_name']; ?></h4>
                        <p><?php echo $row['description']; ?></p>
                        <p class="price">₱<?php echo $row['price']; ?>/night</p>

                        <?php if(isset($_SESSION['user'])) { ?>
                            <a href="rooms.php?room_id=<?php echo $row['id']; ?>" class="btn btn-success w-100 rounded-pill">
                                Check Availability
                            </a>
                        <?php } else { ?>
                            <a href="login.php" class="btn btn-success w-100 rounded-pill">
                                Login to Book
                            </a>
                        <?php } ?>

                    </div>

                </div>
            </div>

            <?php } ?>

        </div>

    </div>

<footer class="modern-footer" id="footer">

        <div class="container">

            <div class="footer-grid">

                <div>
                    <h3 class="brand">ParadiseStay</h3>
                    <p class="desc">
                        Find and book the best resorts in Bataan with ease.
                        Comfort, convenience, and unforgettable stays.
                    </p>
                </div>

                <div>
                    <h4>Explore</h4>
                    <a href="index.php">Home</a>
                    <a href="rooms.php">Rooms</a>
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
                © <?php echo date("Y"); ?> ParadiseStay. All rights reserved.
            </div>

        </div>

    </footer>

    </body>
    </html>