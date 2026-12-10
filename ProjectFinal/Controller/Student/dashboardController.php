<?php

require_once __DIR__ . '/../../model/student/DashboardModel.php';

$dashboardModel = new DashboardModel();

if (isset($_GET['q'])) {
    $searchQuery = $dashboardModel->validateSearchQuery($_GET['q']);
    if ($searchQuery !== "") {
        setcookie("clf_last_search", $searchQuery, time() + (86400 * 7), "/");
        header("Location: itemsBrowseController.php?q=" . urlencode($searchQuery));
        exit();
    }
}

$lastSearchQuery = isset($_COOKIE['clf_last_search']) ? htmlspecialchars(stripslashes(trim($_COOKIE['clf_last_search'])), ENT_QUOTES, 'UTF-8') : "";
$data = $dashboardModel->getDashboardData($lastSearchQuery);

require_once __DIR__ . '/../../view/student/dashboard.php';

?>