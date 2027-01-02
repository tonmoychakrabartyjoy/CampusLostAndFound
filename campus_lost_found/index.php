<?php
// ROUTER: decides the first page
session_start();
if (isset($_SESSION['logged_in']) && $_SESSION['role'] === 'admin') {
	header("Location: ./controller/dashboardController.php");
} else {
	header("Location: ./view/login.php");
}
exit();
