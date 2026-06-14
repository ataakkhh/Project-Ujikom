<?php
session_start();
include("db/db.php");

$errors = [];
$message = '';
$messageClass = '';

if (isset($_SESSION['user_id'])) {
    header('Location: booking.php');
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (empty($name)) {
        $errors[] = 'Nama wajib diisi.';
    } elseif (strlen($name) < 3) {
        $errors[] = 'Nama minimal 3 karakter.';
    }

    if (empty($email)) {
        $errors[] = 'Email wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email tidak valid.';
    }

    if (empty($password)) {
        $errors[] = 'Password wajib diisi.';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Password minimal 6 karakter.';
    }

    if ($password !== $confirmPassword) {
        $errors[] = 'Password dan konfirmasi tidak sama.';
    }

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 's', $email);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);
            if (mysqli_stmt_num_rows($stmt) > 0) {
                $errors[] = 'Email sudah terdaftar.';
            }
            mysqli_stmt_close($stmt);
        }
    }

    if (empty($errors)) {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'sss', $name, $email, $passwordHash);
            if (mysqli_stmt_execute($stmt)) {
                $messageClass = 'success';
                $message = 'Registrasi berhasil. Silakan login.';
            } else {
                $errors[] = 'Gagal menyimpan pengguna. Silakan coba lagi.';
            }
            mysqli_stmt_close($stmt);
        } else {
            $errors[] = 'Gagal menyiapkan query registrasi.';
        }
    }

    if (!empty($errors) && $message === '') {
        $messageClass = 'error';
        $message = implode('<br>', $errors);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - sewa pemandian & spa</title>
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
                    <li class="nav-item"><a href="index.php" class="nav-link">Home</a></li>
                    <li class="nav-item"><a href="service.php" class="nav-link">Layanan</a></li>
                    <li class="nav-item"><a href="about.php" class="nav-link">Tentang</a></li>
                    <li class="nav-item"><a href="testimonials.php" class="nav-link">Testimoni</a></li>
                    <li class="nav-item"><a href="booking.php" class="nav-link nav-cta">Booking</a></li>
                    <li class="nav-item"><a href="login.php" class="nav-link">Login</a></li>
                    <li class="nav-item"><a href="register.php" class="nav-link active">Register</a></li>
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
        <form method="POST" class="form" action="register.php">
            <h2>Daftar Akun Baru</h2>

            <?php if ($message): ?>
                <div class="<?= htmlspecialchars($messageClass) ?>-box"><?= $message ?></div>
            <?php endif; ?>

            <div class="form-group">
                <label for="name">Nama Lengkap *</label>
                <input type="text" id="name" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label for="password">Password *</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="confirm_password">Konfirmasi Password *</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Daftar</button>
                <a href="login.php" class="btn btn-secondary">Sudah Punya Akun</a>
            </div>
        </form>
    </div>
</body>
</html>
