<?php
include('auth.php');
include("db/db.php");

// Define service prices and details
$servicePrices = [
    'Pemandian Air Hangat' => ['price' => 150000, 'duration' => '60 menit', 'description' => 'Relaksasi tubuh dengan air hangat alami'],
    'Spa Aromaterapi' => ['price' => 250000, 'duration' => '90 menit', 'description' => 'Pengalaman spa dengan aroma menenangkan'],
    'Pijat Tradisional' => ['price' => 200000, 'duration' => '75 menit', 'description' => 'Mengurangi pegal dan stres dengan pijat tradisional']
];

// Get current step
$step = isset($_GET['step']) ? intval($_GET['step']) : 1;
$message = '';
$messageClass = '';
$errors = [];

// Initialize session booking data
if (!isset($_SESSION['booking'])) {
    $_SESSION['booking'] = [
        'name' => '',
        'email' => '',
        'phone' => '',
        'service' => '',
        'date' => '',
        'time' => ''
    ];
}

if (empty($_SESSION['booking']['name']) && isset($_SESSION['user_name'])) {
    $_SESSION['booking']['name'] = $_SESSION['user_name'];
}
if (empty($_SESSION['booking']['email']) && isset($_SESSION['user_email'])) {
    $_SESSION['booking']['email'] = $_SESSION['user_email'];
}

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'step1_next') {
            // Validate Step 1: Personal Information
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');

            if (empty($name)) {
                $errors[] = 'Nama lengkap wajib diisi.';
            } elseif (strlen($name) < 3) {
                $errors[] = 'Nama minimal 3 karakter.';
            }

            if (empty($email)) {
                $errors[] = 'Email wajib diisi.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Alamat email tidak valid.';
            }

            if (empty($phone)) {
                $errors[] = 'Nomor telepon wajib diisi.';
            } elseif (!preg_match('/^[0-9]{10,15}$/', preg_replace('/[^0-9]/', '', $phone))) {
                $errors[] = 'Nomor telepon tidak valid (10-15 digit).';
            }

            if (empty($errors)) {
                $_SESSION['booking']['name'] = $name;
                $_SESSION['booking']['email'] = $email;
                $_SESSION['booking']['phone'] = $phone;
                header("Location: booking.php?step=2");
                exit;
            } else {
                $messageClass = 'error';
                $message = implode('<br>', $errors);
            }
        }

        elseif ($_POST['action'] === 'step2_next') {
            // Validate Step 2: Service Selection
            $service = trim($_POST['service'] ?? '');
            $date = trim($_POST['date'] ?? '');
            $time = trim($_POST['time'] ?? '');

            if (empty($service)) {
                $errors[] = 'Pilih layanan terlebih dahulu.';
            } elseif (!isset($servicePrices[$service])) {
                $errors[] = 'Layanan tidak valid.';
            }

            if (empty($date)) {
                $errors[] = 'Tanggal booking wajib diisi.';
            } elseif (strtotime($date) < strtotime('today')) {
                $errors[] = 'Tanggal booking tidak boleh di masa lalu.';
            }

            if (empty($time)) {
                $errors[] = 'Waktu booking wajib diisi.';
            }

            if (empty($errors)) {
                $_SESSION['booking']['service'] = $service;
                $_SESSION['booking']['date'] = $date;
                $_SESSION['booking']['time'] = $time;
                header("Location: booking.php?step=3");
                exit;
            } else {
                $messageClass = 'error';
                $message = implode('<br>', $errors);
                $step = 2;
            }
        }

        elseif ($_POST['action'] === 'step3_submit') {
            // Submit booking to database
            $booking = $_SESSION['booking'];
            $price = $servicePrices[$booking['service']]['price'];

            $stmt = mysqli_prepare($conn, "INSERT INTO bookings (user_id, name, email, phone, service, `date`, `time`, price) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, 'issssssd', $_SESSION['user_id'], $booking['name'], $booking['email'], $booking['phone'], $booking['service'], $booking['date'], $booking['time'], $price);
                if (mysqli_stmt_execute($stmt)) {
                    $bookingId = mysqli_insert_id($conn);
                    $_SESSION['booking_success'] = [
                        'id' => $bookingId,
                        'data' => $booking
                    ];
                    header("Location: booking.php?step=4");
                    exit;
                } else {
                    $errors[] = 'Terjadi kesalahan saat menyimpan booking. Silakan coba lagi.';
                }
                mysqli_stmt_close($stmt);
            } else {
                $errors[] = 'Gagal menyiapkan query booking.';
            }

            if (!empty($errors)) {
                $messageClass = 'error';
                $message = implode('<br>', $errors);
                $step = 3;
            }
        }

        elseif ($_POST['action'] === 'reset') {
            session_destroy();
            header("Location: booking.php");
            exit;
        }
    }
}

// Handle Previous button
if (isset($_POST['previous'])) {
    $step = $step > 1 ? $step - 1 : 1;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Spa - Step <?= $step ?></title>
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
                        <a href="testimonials.php" class="nav-link">Testimoni</a>
                    </li>
                    <li class="nav-item">
                        <a href="booking.php" class="nav-link nav-cta active">Booking</a>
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

    <div class="booking-container">
        <?php if ($step !== 4): ?>
            <div class="progress-bar">
                <div class="progress-step <?= $step >= 1 ? 'active' : '' ?>">
                    <span>1</span>
                    <p>Data Pribadi</p>
                </div>
                <div class="progress-line <?= $step >= 2 ? 'active' : '' ?>"></div>
                <div class="progress-step <?= $step >= 2 ? 'active' : '' ?>">
                    <span>2</span>
                    <p>Pilih Layanan</p>
                </div>
                <div class="progress-line <?= $step >= 3 ? 'active' : '' ?>"></div>
                <div class="progress-step <?= $step >= 3 ? 'active' : '' ?>">
                    <span>3</span>
                    <p>Review</p>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($message): ?>
            <div class="<?= htmlspecialchars($messageClass) ?>-box">
                <?= $message ?>
            </div>
        <?php endif; ?>

        <!-- STEP 1: Personal Information -->
        <?php if ($step === 1): ?>
        <form method="POST" class="form" action="booking.php">
            <h2>Langkah 1: Data Pribadi Anda</h2>
            <fieldset>
                <div class="form-group">
                    <label for="name">Nama Lengkap *</label>
                    <input type="text" id="name" name="name" placeholder="Masukkan nama lengkap" required value="<?= htmlspecialchars($_SESSION['booking']['name']) ?>">
                </div>
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" placeholder="Masukkan email" required value="<?= htmlspecialchars($_SESSION['booking']['email']) ?>">
                </div>
                <div class="form-group">
                    <label for="phone">Nomor Telepon *</label>
                    <input type="text" id="phone" name="phone" placeholder="Masukkan nomor telepon (10-15 digit)" required value="<?= htmlspecialchars($_SESSION['booking']['phone']) ?>">
                </div>
            </fieldset>

            <div class="form-actions">
                <button type="submit" name="action" value="step1_next" class="btn">Lanjut Ke Langkah 2</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>

        <!-- STEP 2: Service Selection -->
        <?php elseif ($step === 2): ?>
        <form method="POST" class="form" action="booking.php">
            <h2>Langkah 2: Pilih Layanan & Jadwal</h2>
            <fieldset>
                <div class="form-group">
                    <label for="service">Pilih Layanan *</label>
                    <select id="service" name="service" required onchange="updateServiceInfo()">
                        <option value="">-- Pilih Layanan --</option>
                        <?php foreach ($servicePrices as $svc => $details): ?>
                        <option value="<?= htmlspecialchars($svc) ?>" <?= ($_SESSION['booking']['service'] === $svc) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($svc) ?> - Rp <?= number_format($details['price'], 0, ',', '.') ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div id="service-info" class="service-info">
                    <!-- Will be filled by JavaScript -->
                </div>

                <div class="form-group">
                    <label for="date">Tanggal Booking *</label>
                    <input type="date" id="date" name="date" required value="<?= htmlspecialchars($_SESSION['booking']['date']) ?>">
                </div>
                <div class="form-group">
                    <label for="time">Waktu Booking *</label>
                    <input type="time" id="time" name="time" required value="<?= htmlspecialchars($_SESSION['booking']['time']) ?>">
                </div>
            </fieldset>

            <div class="form-actions">
                <button type="submit" name="previous" value="1" class="btn btn-secondary">Kembali</button>
                <button type="submit" name="action" value="step2_next" class="btn">Lanjut Ke Review</button>
            </div>
        </form>

        <!-- STEP 3: Review & Confirmation -->
        <?php elseif ($step === 3): ?>
        <div class="review-section">
            <h2>Langkah 3: Review Booking Anda</h2>
            
            <div class="review-box">
                <div class="review-group">
                    <h3>Informasi Pribadi</h3>
                    <p><strong>Nama:</strong> <?= htmlspecialchars($_SESSION['booking']['name']) ?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($_SESSION['booking']['email']) ?></p>
                    <p><strong>Telepon:</strong> <?= htmlspecialchars($_SESSION['booking']['phone']) ?></p>
                </div>

                <div class="review-group">
                    <h3>Detail Booking</h3>
                    <p><strong>Layanan:</strong> <?= htmlspecialchars($_SESSION['booking']['service']) ?></p>
                    <p><strong>Durasi:</strong> <?= htmlspecialchars($servicePrices[$_SESSION['booking']['service']]['duration']) ?></p>
                    <p><strong>Tanggal:</strong> <?= date('d F Y', strtotime($_SESSION['booking']['date'])) ?></p>
                    <p><strong>Waktu:</strong> <?= htmlspecialchars($_SESSION['booking']['time']) ?></p>
                </div>

                <div class="review-group total">
                    <h3>Total Harga</h3>
                    <p class="total-price">Rp <?= number_format($servicePrices[$_SESSION['booking']['service']]['price'], 0, ',', '.') ?></p>
                </div>
            </div>

            <form method="POST" action="booking.php">
                <div class="form-actions">
                    <button type="submit" name="previous" value="1" class="btn btn-secondary">Kembali</button>
                    <button type="submit" name="action" value="step3_submit" class="btn">Konfirmasi & Pesan</button>
                </div>
            </form>
        </div>

        <!-- STEP 4: Success -->
        <?php elseif ($step === 4 && isset($_SESSION['booking_success'])): ?>
        <div class="success-section">
            <div class="success-icon">✓</div>
            <h2>Booking Berhasil!</h2>
            <p>Terima kasih telah memesan layanan spa kami.</p>

            <div class="success-details">
                <div class="detail-item">
                    <span class="label">Nomor Booking:</span>
                    <span class="value">#<?= htmlspecialchars($_SESSION['booking_success']['id']) ?></span>
                </div>
                <div class="detail-item">
                    <span class="label">Nama:</span>
                    <span class="value"><?= htmlspecialchars($_SESSION['booking_success']['data']['name']) ?></span>
                </div>
                <div class="detail-item">
                    <span class="label">Layanan:</span>
                    <span class="value"><?= htmlspecialchars($_SESSION['booking_success']['data']['service']) ?></span>
                </div>
                <div class="detail-item">
                    <span class="label">Tanggal & Waktu:</span>
                    <span class="value"><?= date('d F Y', strtotime($_SESSION['booking_success']['data']['date'])) ?> pukul <?= htmlspecialchars($_SESSION['booking_success']['data']['time']) ?></span>
                </div>
            </div>

            <p class="success-message">
                Kami akan menghubungi Anda di <strong><?= htmlspecialchars($_SESSION['booking_success']['data']['email']) ?></strong> 
                untuk konfirmasi dan instruksi lebih lanjut.
            </p>

            <div class="form-actions">
                <form method="POST" action="booking.php" style="display:inline;">
                    <button type="submit" name="action" value="reset" class="btn">Pesan Lagi</button>
                </form>
                <a href="index.php" class="btn btn-secondary">Kembali ke Beranda</a>
            </div>
        </div>

        <?php else: ?>
        <div class="error-section">
            <p>Terjadi kesalahan. Silakan mulai dari awal.</p>
            <a href="booking.php" class="btn">Mulai Booking</a>
        </div>
        <?php endif; ?>
    </div>

    <footer>
        <p>Copyright&copy; 2026 Sewa Pemandian & Spa</p>
    </footer>

    <script>
        const serviceDetails = <?= json_encode($servicePrices) ?>;
        
        function updateServiceInfo() {
            const serviceSelect = document.getElementById('service');
            const serviceInfoDiv = document.getElementById('service-info');
            const selectedService = serviceSelect.value;

            if (selectedService && serviceDetails[selectedService]) {
                const details = serviceDetails[selectedService];
                serviceInfoDiv.innerHTML = `
                    <div class="service-detail">
                        <p><strong>Deskripsi:</strong> ${details.description}</p>
                        <p><strong>Durasi:</strong> ${details.duration}</p>
                        <p><strong>Harga:</strong> Rp ${new Intl.NumberFormat('id-ID').format(details.price)}</p>
                    </div>
                `;
            } else {
                serviceInfoDiv.innerHTML = '';
            }
        }

        // Update on page load if service is already selected
        document.addEventListener('DOMContentLoaded', updateServiceInfo);
    </script>
</body>
</html>

