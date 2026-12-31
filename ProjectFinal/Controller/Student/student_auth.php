<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Prevent browser Back button from showing old cached pages after logout
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

if (
    !isset($_SESSION['user_id']) ||
    (int)$_SESSION['user_id'] <= 0 ||
    !isset($_SESSION['role']) ||
    strtolower((string)$_SESSION['role']) !== 'student'
) {
    header('Location: /CampusLostAndFound/ProjectFinal/Controller/Login/loginController.php?error=' . urlencode('Please login first.'));
    exit();
}
