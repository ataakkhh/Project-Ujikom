<?php
include('auth.php');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sewa Pemandian & Spa</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js" defer></script>
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="navbar-container">
                <div class="navbar-logo">
                    <a href="index.php" class="logo-link">
                        <span class="logo-emoji">🌸</span>
                        <span class="logo-text">sewa pemandian & spa</span>
                    </a>
                </div>
                <ul class="nav-menu">
                    <li class="nav-item">
                        <a href="index.php" class="nav-link active">Home</a>
                    </li>
                    <li class="nav-item">
                        <a href="service.php" class="nav-link">Layanan</a>
                    </li>
                    <li class="nav-item">
                        <a href="about.php" class="nav-link">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a href="testimonials.php" class="nav-link">Testimoni</a>
                    </li>
                    <li class="nav-item">
                        <a href="booking.php" class="nav-link nav-cta">Booking</a>
                    </li>
                    <?php if ($userLoggedIn): ?>
                    <li class="nav-item">
                        <a href="logout.php" class="nav-link">Logout</a>
                    </li>
                    <?php else: ?>
                    <li class="nav-item">
                        <a href="login.php" class="nav-link">Login</a>
                    </li>
                    <li class="nav-item">
                        <a href="register.php" class="nav-link">Register</a>
                    </li>
                    <?php endif; ?>
                </ul>
                <div class="hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </nav>
    </header>

    <section class="hero" id="home">
        <h2>Rasakan Relaksasi Premium</h2>
        <p>Pesan layanan spa dan pemandian dengan mudah.</p>
        <a href="booking.php" class="btn">Booking Sekarang</a>
    </section>

    <footer>
        <p>Copyright&copy; 2024 Sewa Pemandian & Spa</p>
    </footer>
</body>
</html>
