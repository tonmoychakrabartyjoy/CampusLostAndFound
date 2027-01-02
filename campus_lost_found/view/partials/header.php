<?php
function e($text) { return htmlspecialchars((string) $text); } // stops XSS
$theme = ($_COOKIE['theme'] ?? "light") === "dark" ? "dark" : "light";
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
$menu = ["dashboard" => "Admin Dashboard", "user" => "User Moderation", "taxonomy" => "Taxonomy & Config", "item" => "View Live Listings"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo e($menu[$current]) ?> - Campus Lost and Found</title>
	<link rel="stylesheet" href="../view/assets/css/admin.css">
	<link rel="stylesheet" href="../view/assets/css/<?php echo $theme ?>.css">
</head>
<body data-token="<?php echo e($_SESSION['token']) ?>">
	<header>
		<div class="logo-area"><h1>Campus Lost &amp; Found</h1><p>Administrator Control Panel</p></div>
		<nav class="user-nav">
			<ul>
				<li><a href="../controller/themeController.php?currentPage=<?php echo $current ?>"><?php echo $theme === "light" ? "Dark" : "Light" ?> mode</a></li>
				<li><a href="#"><?php echo e($_SESSION['name']) ?></a></li>
				<li><a href="../controller/logoutController.php">Logout</a></li>
			</ul>
		</nav>
	</header>
	<div class="layout-container">
		<aside>
			<h3>Admin Navigation</h3>
			<nav class="sidebar-menu">
				<ul>
				<?php foreach ($menu as $key => $label) { ?>
					<li><a href="../controller/<?php echo $key ?>Controller.php" class="<?php echo $key === $current ? "active" : "" ?>"><?php echo e($label) ?></a></li>
				<?php } ?>
				</ul>
			</nav>
		</aside>
		<main class="main-content">
		<?php if ($flash) { ?>
			<div class="notice notice-<?php echo e($flash['type']) ?>"><?php echo e($flash['message']) ?></div>
		<?php } ?>
