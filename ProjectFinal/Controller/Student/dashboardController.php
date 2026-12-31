<?php

require_once __DIR__ . '/student_auth.php';


if (!isset($_SESSION['user_email']) || $_SESSION['role'] !== 'student') {
    header("Location: ../../view/login.php?error=" . urlencode("Please login first."));
    exit();
}


require_once __DIR__ . '/../../model/student/DashboardModel.php';

$dashboardModel = new DashboardModel();

$sessionUserId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
$sessionEmail  = isset($_SESSION['user_email']) ? (string)$_SESSION['user_email'] : null;

if (isset($_GET['q'])) {
    $searchQuery = $dashboardModel->validateSearchQuery((string)$_GET['q']);
    if ($searchQuery !== '') {
        setcookie('clf_last_search', $searchQuery, time() + (86400 * 7), '/');

        $currentUser = $dashboardModel->getCurrentUser($sessionUserId, $sessionEmail);
        if ((int)$currentUser['id'] > 0) {
            $dashboardModel->saveSearchKeyword((int)$currentUser['id'], $searchQuery);
        }

        header('Location: itemsBrowseController.php?q=' . urlencode($searchQuery));
        exit();
    }
}

// <-- ADDED: Handles clicking "Mark all notifications as read"
if (isset($_GET['action']) && $_GET['action'] === 'mark_read') {
    $currentUser = $dashboardModel->getCurrentUser($sessionUserId, $sessionEmail);
    if ((int)$currentUser['id'] > 0) {
        $dashboardModel->markAllNotificationsRead((int)$currentUser['id']);
    }
    header('Location: dashboardController.php#PCN');
    exit();
}

$cookieSearchQuery = isset($_COOKIE['clf_last_search'])
    ? $dashboardModel->validateSearchQuery((string)$_COOKIE['clf_last_search'])
    : '';

$data = $dashboardModel->getDashboardData($sessionUserId, $sessionEmail, $cookieSearchQuery);

require_once __DIR__ . '/../../view/student/dashboard.php';

?>