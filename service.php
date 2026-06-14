<?php
include('auth.php');
// Data layanan spa
$services = [
    [
        'icon' => '🛁',
        'name' => 'Pemandian Air Hangat',
        'desc' => 'Relaksasi tubuh dengan berendam di air hangat yang diperkaya mineral alami. Membantu melancarkan peredaran darah dan meredakan pegal linu.',
        'price' => 'Rp 150.000',
        'duration' => '60 menit',
    ],
    [
        'icon' => '💆',
        'name' => 'Pijat Tradisional',
        'desc' => 'Pijat seluruh tubuh dengan teknik tradisional yang melepaskan ketegangan otot dan mengembalikan keseimbangan energi tubuh.',
        'price' => 'Rp 200.000',
        'duration' => '90 menit',
    ],
    [
        'icon' => '🧖',
        'name' => 'Facial & Perawatan Wajah',
        'desc' => 'Perawatan wajah menyeluruh menggunakan bahan alami untuk kulit yang lebih bersih, segar, dan bercahaya.',
        'price' => 'Rp 175.000',
        'duration' => '60 menit',
    ],
    [
        'icon' => '🪷',
        'name' => 'Aromaterapi',
        'desc' => 'Sesi relaksasi dengan essential oil pilihan yang menenangkan pikiran, mengurangi stres, dan meningkatkan mood.',
        'price' => 'Rp 130.000',
        'duration' => '45 menit',
    ],
    [
        'icon' => '🦶',
        'name' => 'Refleksi Kaki',
        'desc' => 'Terapi pijat pada titik-titik refleksi kaki untuk merangsang organ tubuh dan memulihkan kesehatan secara alami.',
        'price' => 'Rp 120.000',
        'duration' => '45 menit',
    ],
    [
        'icon' => '🌿',
        'name' => 'Body Scrub & Lulur',
        'desc' => 'Pengelupasan sel kulit mati dengan scrub alami, diikuti lulur rempah yang melembapkan dan menghaluskan kulit.',
        'price' => 'Rp 185.000',
        'duration' => '75 menit',
    ],
    [
        'icon' => '💑',
        'name' => 'Paket Pasangan',
        'desc' => 'Pengalaman spa romantis untuk dua orang: pijat, berendam, dan aromaterapi dalam satu sesi istimewa.',
        'price' => 'Rp 450.000',
        'duration' => '120 menit',
    ],
    [
        'icon' => '👑',
        'name' => 'Paket VIP',
        'desc' => 'Perawatan eksklusif all-in-one: pijat, facial, body scrub, aromaterapi, dan akses lounge privat.',
        'price' => 'Rp 750.000',
        'duration' => '180 menit',
    ],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Kami — sewa pemandian & spa</title>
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
                        <a href="index.php" class="nav-link">Home</a>
                    </li>
                    <li class="nav-item">
                        <a href="service.php" class="nav-link active">Layanan</a>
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

    <!-- Hero Section -->
    <section class="page-hero">
        <div class="page-hero-content">
            <h1>Layanan Kami</h1>
            <p>Pilih perawatan terbaik untuk tubuh dan pikiran Anda. Setiap layanan dirancang untuk memberikan relaksasi maksimal.</p>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services-page">
        <div class="services-container">
            <?php foreach ($services as $service): ?>
            <div class="service-card">
                <div class="service-card-icon"><?php echo $service['icon']; ?></div>
                <div class="service-card-body">
                    <h3><?php echo htmlspecialchars($service['name']); ?></h3>
                    <p class="service-card-desc"><?php echo htmlspecialchars($service['desc']); ?></p>
                    <div class="service-card-meta">
                        <span class="service-duration">⏱️ <?php echo htmlspecialchars($service['duration']); ?></span>
                        <span class="service-price"><?php echo htmlspecialchars($service['price']); ?></span>
                    </div>
                </div>
                <a href="booking.php?service=<?php echo urlencode($service['name']); ?>" class="service-card-btn">Pesan Sekarang</a>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <h2>Siap Merasakan Relaksasi?</h2>
        <p>Pesan sesi spa Anda sekarang dan nikmati pengalaman relaksasi premium bersama kami.</p>
        <a href="booking.php" class="btn">Booking Sekarang</a>
    </section>

    <footer>
        <p>Copyright&copy; 2024 Sewa Pemandian & Spa</p>
    </footer>
</body>
</html>
