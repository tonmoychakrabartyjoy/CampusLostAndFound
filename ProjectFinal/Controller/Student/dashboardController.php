<?php

require_once __DIR__ . '/../../model/student/DashboardModel.php';

if (isset($_GET['q'])) {
    $searchQuery = trim($_GET['q']);
    if ($searchQuery !== "") {
        header("Location: ../../view/student/items_browse.php?q=" . urlencode($searchQuery));
        exit();
    }
}

$data = getDashboardData();

require_once __DIR__ . '/../../view/student/dashboard.php';

?>