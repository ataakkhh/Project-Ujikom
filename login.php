<?php
session_start();
include("db/db.php");

$errors = [];
$message = '';
$messageClass = '';

$redirect = 'booking.php';
if (!empty($_GET['redirect'])) {
    $candidate = trim($_GET['redirect']);
    if (strpos($candidate, '/') === false && stripos($candidate, 'login.php') === false && stripos($candidate, 'register.php') === false) {
        $redirect = $candidate;
    }
}

if (isset($_SESSION['user_id'])) {
    header('Location: booking.php');
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email)) {
        $errors[] = 'Email wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email tidak valid.';
    }

    if (empty($password)) {
        $errors[] = 'Password wajib diisi.';
    }

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn, "SELECT id, name, email, password FROM users WHERE email = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 's', $email);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result($stmt, $userId, $userName, $userEmail, $passwordHash);
            if (mysqli_stmt_fetch($stmt)) {
                if (password_verify($password, $passwordHash)) {
                    $_SESSION['user_id'] = $userId;
                    $_SESSION['user_name'] = $userName;
                    $_SESSION['user_email'] = $userEmail;
                    mysqli_stmt_close($stmt);
                    header('Location: ' . $redirect);
                    exit;
                }
            }
            mysqli_stmt_close($stmt);
        }

        $errors[] = 'Email atau password salah.';
    }

    if (!empty($errors)) {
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
    <title>Login - Spa Relax</title>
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
                    <li class="nav-item"><a href="login.php" class="nav-link active">Login</a></li>
                    <li class="nav-item"><a href="register.php" class="nav-link">Register</a></li>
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
        <form method="POST" class="form" action="login.php<?= htmlspecialchars(!empty($_GET['redirect']) ? '?redirect=' . urlencode($_GET['redirect']) : '') ?>">
            <h2>Login Akun Anda</h2>

            <?php if ($message): ?>
                <div class="<?= htmlspecialchars($messageClass) ?>-box"><?= $message ?></div>
            <?php endif; ?>

            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label for="password">Password *</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Login</button>
                <a href="register.php" class="btn btn-secondary">Daftar Baru</a>
            </div>
        </form>
    </div>
</body>
</html>
