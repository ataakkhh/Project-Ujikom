<?php
include('auth.php');
$testimonials = [
    [
        'name' => 'Dwi Lestari',
        'city' => 'Jakarta',
        'initials' => 'DL',
        'rating' => 5,
        'text' => 'Pelayanan sangat ramah dan fasilitasnya bersih. Saya merasa sangat rileks setelah sesi spa. Terapis-nya sangat profesional dan tahu persis di mana area yang perlu ditangani. Highly recommended!',
    ],
    [
        'name' => 'Rina Suwono',
        'city' => 'Bandung',
        'initials' => 'RS',
        'rating' => 5,
        'text' => 'Booking mudah dan suasana pemandian sangat menenangkan. Suasana spa yang tenang dengan musik latar yang pas membuat saya lupa semua stress dari pekerjaan. Akan datang lagi!',
    ],
    [
        'name' => 'Budi Santoso',
        'city' => 'Surabaya',
        'initials' => 'BS',
        'rating' => 5,
        'text' => 'Pijat tradisional di sini luar biasa! Terapis mereka sangat ahli dalam menggunakan teknik pijat yang tepat. Bahu saya yang tegang jadi rileks sempurna. Terima kasih Spa Relax!',
    ],
    [
        'name' => 'Siti Nurhaliza',
        'city' => 'Medan',
        'initials' => 'SN',
        'rating' => 5,
        'text' => 'Spa aromaterapi mereka menggunakan produk yang berkualitas bagus. Aroma yang digunakan sangat menenangkan dan membuat saya tidur nyenyak di malam itu. Sulit untuk tidak merekomendasikan ini!',
    ],
    [
        'name' => 'Andika Pratama',
        'city' => 'Yogyakarta',
        'initials' => 'AP',
        'rating' => 5,
        'text' => 'Tempat ini adalah oasis kedamaian di tengah kesibukan kota. Staf yang ramah, tempat yang bersih, dan terapis yang profesional. Harga juga sangat reasonable untuk kualitas yang diberikan.',
    ],
    [
        'name' => 'Maya Wijaya',
        'city' => 'Tangerang',
        'initials' => 'MW',
        'rating' => 5,
        'text' => 'Saya datang ke sini setiap bulan sekarang. Konsistensi kualitas layanan yang mereka berikan sangat memukau. Dari booking online hingga pelayanan di tempat, semuanya sempurna!',
    ],
];

// Color palette for avatar backgrounds
$avatarColors = ['#6a1b9a', '#ff6b9d', '#4a148c', '#e91e63', '#9c27b0', '#d81b60'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Testimoni Pelanggan — sewa pemandian & spa</title>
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
                        <a href="service.php" class="nav-link">Layanan</a>
                    </li>
                    <li class="nav-item">
                        <a href="about.php" class="nav-link">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a href="testimonials.php" class="nav-link active">Testimoni</a>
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

    <!-- Page Hero -->
    <section class="page-hero">
        <div class="page-hero-content">
            <h1>Testimoni Pelanggan</h1>
            <p>Dengarkan pengalaman nyata dari pelanggan yang telah merasakan layanan kami. Kepuasan Anda adalah prioritas kami.</p>
        </div>
    </section>

    <!-- Stats Bar -->
    <section class="testimonial-stats">
        <div class="stats-container">
            <div class="stat-item">
                <span class="stat-number">500+</span>
                <span class="stat-label">Pelanggan Puas</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">4.9</span>
                <span class="stat-label">Rating Rata-rata</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">98%</span>
                <span class="stat-label">Rekomendasi</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">5<span class="stat-star">⭐</span></span>
                <span class="stat-label">Ulasan Bintang 5</span>
            </div>
        </div>
    </section>

    <!-- Testimonials Grid -->
    <section class="testimonials-page">
        <h2 class="section-heading">Apa Kata Pelanggan Kami?</h2>
        <div class="testimonials-container">
            <?php foreach ($testimonials as $index => $testimonial): ?>
            <div class="testimonial-card-large">
                <div class="testimonial-card-top">
                    <div class="testimonial-avatar" style="background-color: <?php echo $avatarColors[$index % count($avatarColors)]; ?>">
                        <?php echo htmlspecialchars($testimonial['initials']); ?>
                    </div>
                    <div class="testimonial-user-info">
                        <strong class="testimonial-name"><?php echo htmlspecialchars($testimonial['name']); ?></strong>
                        <span class="testimonial-city">📍 <?php echo htmlspecialchars($testimonial['city']); ?></span>
                    </div>
                    <div class="testimonial-rating">
                        <?php for ($i = 0; $i < $testimonial['rating']; $i++): ?>⭐<?php endfor; ?>
                    </div>
                </div>
                <div class="testimonial-card-divider"></div>
                <blockquote class="testimonial-text">
                    "<?php echo htmlspecialchars($testimonial['text']); ?>"
                </blockquote>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <h2>Bergabunglah dengan Ribuan Pelanggan Puas Kami</h2>
        <p>Jadilah bagian dari keluarga besar Spa Relax dan rasakan perbedaannya hari ini.</p>
        <a href="booking.php" class="btn">Booking Sekarang</a>
    </section>

    <footer>
        <p>Copyright&copy; 2026 Sewa Pemandian & Spa</p>
    </footer>
</body>
</html>
