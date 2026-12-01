<?php

require_once __DIR__ . '/../../model/student/DashboardModel.php';

$dashboardModel = new DashboardModel();

if (isset($_GET['q'])) {
    $searchQuery = $dashboardModel->validateSearchQuery($_GET['q']);
    if ($searchQuery !== "") {
        header("Location: itemsBrowseController.php?q=" . urlencode($searchQuery));
        exit();
    }
}

$data = $dashboardModel->getDashboardData();

require_once __DIR__ . '/../../view/student/dashboard.php';

?>