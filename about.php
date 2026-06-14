<?php
include('auth.php');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Spa Relax</title>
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
                        <a href="about.php" class="nav-link active">Tentang</a>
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
                    <span></span>
                </div>
            </div>
        </nav>
    </header>

    <section class="hero">
        <h2>Tentang Spa Relax</h2>
        <p>Kami Berkomitmen untuk Memberikan Pengalaman Relaksasi Terbaik</p>
    </section>

    <section class="about about-page">
        <h2>Siapa Kami?</h2>
        <p>Spa Relax adalah pusat spa dan pemandian premium yang telah melayani ribuan pelanggan dengan dedikasi penuh. Kami memahami bahwa kesehatan dan kesejahteraan adalah prioritas utama dalam kehidupan modern yang penuh stres.</p>
    </section>

    <section class="about about-mission">
        <div class="mission-grid">
            <div class="mission-card">
                <div class="mission-icon">✨</div>
                <h3>Misi Kami</h3>
                <p>Memberikan layanan spa berkualitas tinggi dengan harga terjangkau, menciptakan pengalaman relaksasi yang tak terlupakan bagi setiap pelanggan kami.</p>
            </div>
            <div class="mission-card">
                <div class="mission-icon">🎯</div>
                <h3>Visi Kami</h3>
                <p>Menjadi pusat spa terpercaya dan terdepan di region, dikenal karena kualitas layanan, profesionalisme staff, dan kepuasan pelanggan yang konsisten.</p>
            </div>
            <div class="mission-card">
                <div class="mission-icon">💝</div>
                <h3>Nilai Kami</h3>
                <p>Kepercayaan, kebersihan, profesionalisme, dan kepedulian terhadap kebutuhan pelanggan adalah fondasi dari setiap layanan yang kami berikan.</p>
            </div>
        </div>
    </section>

    <section class="about about-features">
        <h2>Mengapa Memilih Kami?</h2>
        <div class="features-list">
            <div class="feature-item">
                <span class="feature-icon">👥</span>
                <h4>Terapis Profesional</h4>
                <p>Tim terapis bersertifikat dan berpengalaman dengan training rutin untuk kualitas terbaik</p>
            </div>
            <div class="feature-item">
                <span class="feature-icon">🏨</span>
                <h4>Fasilitas Modern</h4>
                <p>Ruang spa yang nyaman, bersih, dan dilengkapi dengan peralatan terkini</p>
            </div>
            <div class="feature-item">
                <span class="feature-icon">⏰</span>
                <h4>Jadwal Fleksibel</h4>
                <p>Buka setiap hari dengan jam operasional panjang untuk kenyamanan Anda</p>
            </div>
            <div class="feature-item">
                <span class="feature-icon">💰</span>
                <h4>Harga Kompetitif</h4>
                <p>Paket layanan dengan harga terjangkau tanpa mengurangi kualitas</p>
            </div>
            <div class="feature-item">
                <span class="feature-icon">🌿</span>
                <h4>Produk Alami</h4>
                <p>Menggunakan produk aromaterapi dan perawatan dari bahan-bahan alami pilihan</p>
            </div>
            <div class="feature-item">
                <span class="feature-icon">🛡️</span>
                <h4>Standar Kebersihan</h4>
                <p>Protokol kebersihan ketat untuk menjamin keamanan dan kenyamanan Anda</p>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <h2>Rasakan Perbedaannya Sendiri</h2>
        <p>Kunjungi Spa Relax dan nikmati pengalaman relaksasi yang akan mengubah cara Anda merawat diri.</p>
        <a href="booking.php" class="btn">Booking Sekarang</a>
    </section>

    <footer>
        <p>Copyright &copy; 2026 Sewa Pemandian & Spa</p>
    </footer>
</body>
</html>
