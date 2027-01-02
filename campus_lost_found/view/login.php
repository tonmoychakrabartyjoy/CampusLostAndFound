<?php
session_start();
$theme = ($_COOKIE['theme'] ?? "light") === "dark" ? "dark" : "light";
$error = $_SESSION['login_error'] ?? "";
unset($_SESSION['login_error']);
$email = $_COOKIE['remember_email'] ?? "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Admin Login - Campus Lost and Found</title>
	<link rel="stylesheet" href="./assets/css/admin.css">
	<link rel="stylesheet" href="./assets/css/<?php echo $theme ?>.css">
</head>
<body>
	<div class="content-card login-box">
		<h3>Admin Login</h3>
		<?php if (isset($_GET['logoutSuccess'])) { ?><div class="notice notice-success">You have logged out.</div><?php } ?>
		<?php if ($error !== "") { ?><div class="notice notice-error"><?php echo htmlspecialchars($error) ?></div><?php } ?>
		<form action="../controller/loginController.php" method="post">
			<div class="form-group"><label for="email">Email</label>
				<input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email) ?>" required></div>
			<div class="form-group"><label for="pass">Password</label>
				<input type="password" id="pass" name="pass" required></div>
			<label><input type="checkbox" name="remember" <?php echo $email !== "" ? "checked" : "" ?>> Remember my email</label>
			<button type="submit" class="btn-primary">Log in</button>
		</form>
	</div>
</body>
</html>
