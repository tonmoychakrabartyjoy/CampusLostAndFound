<?php
$theme = ($_COOKIE['theme'] ?? "light") === "light" ? "dark" : "light";
setcookie("theme", $theme, time() + 3600 * 24 * 30, "/");

// only known pages are allowed, so the redirect cannot be abused
$pages = ["dashboard", "user", "taxonomy", "item"];
$page = $_GET['currentPage'] ?? "";
if (in_array($page, $pages)) {
	header("Location: ./{$page}Controller.php");
} else {
	header("Location: ../view/login.php");
}
