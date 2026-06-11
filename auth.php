<?php
// Central authentication include — include on pages that require login
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$public_pages = ['login.php', 'register.php', 'logout.php'];
$current = basename($_SERVER['PHP_SELF']);

// If current script is not in public pages, require authentication
if (!in_array($current, $public_pages, true)) {
    if (empty($_SESSION['user_id'])) {
        // Build a safe redirect token (relative path + query) without leading slash
        $redirect = ltrim($_SERVER['REQUEST_URI'], '/');
        header('Location: login.php?redirect=' . urlencode($redirect));
        exit;
    }
}

$userLoggedIn = isset($_SESSION['user_id']);
?>
