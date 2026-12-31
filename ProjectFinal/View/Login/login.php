<?php
if (!isset($oldLoginId)) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $oldLoginId      = isset($_COOKIE['remember_user']) ? trim((string)$_COOKIE['remember_user']) : '';
    $oldRole         = '';
    $rememberChecked = ($oldLoginId !== '');
    $errorMsg        = '';

    if (isset($_GET['error'])) {
        $rawErr   = trim((string)$_GET['error']);
        $errorMsg = ($rawErr === '1' || $rawErr === '') ? 'Wrong username or password.' : $rawErr;
    }
}

if (!function_exists('e')) {
    function e($value): string {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Lost &amp; Found | Login</title>
    <link rel="stylesheet" href="/CampusLostAndFound/ProjectFinal/view/Login/style.css">
    <script src="/CampusLostAndFound/ProjectFinal/view/Login/script.js" defer></script>
</head>
<body>
    <header>
        <h1>Campus Lost &amp; Found</h1>
        <p>Login to your account</p>

        <nav>
            <a href="/CampusLostAndFound/ProjectFinal/Controller/Login/indexController.php">Home</a>
            <a href="/CampusLostAndFound/ProjectFinal/Controller/Login/loginController.php">Login</a>
            <a href="/CampusLostAndFound/ProjectFinal/Controller/Login/registerController.php">Register</a>
        </nav>
    </header>

    <main>
        <section class="form-section">
            <h2>Login</h2>
            <p>Enter your account information to continue.</p>

            <form id="login-form" action="/CampusLostAndFound/ProjectFinal/Controller/Login/loginController.php" method="post">
                <p>
                    <label for="login-id">Username / Student or Employee ID</label>
                    <input type="text" id="login-id" name="login_id"
                           value="<?php echo e($oldLoginId); ?>"
                           placeholder="Enter your username, ID, or email" required>
                </p>

                <p>
                    <label for="login-password">Password</label>
                    <input type="password" id="login-password" name="password"
                           placeholder="Enter your password" required>
                </p>

                <p>
                    <label for="login-role">Select your role</label>
                    <select id="login-role" name="role" required>
                        <option value="" <?php if ($oldRole === '') echo 'selected'; ?>>Choose your role</option>
                        <option value="student" <?php if ($oldRole === 'student') echo 'selected'; ?>>Student</option>
                        <option value="teacher" <?php if (in_array($oldRole, ['teacher', 'staff', 'faculty'], true)) echo 'selected'; ?>>Teacher / Faculty</option>
                        <option value="security" <?php if ($oldRole === 'security') echo 'selected'; ?>>Security Officer</option>
                        <option value="admin" <?php if ($oldRole === 'admin') echo 'selected'; ?>>Administrator</option>
                    </select>
                </p>

                <p>
                    <label style="display: flex; align-items: center; gap: 8px; font-weight: normal; cursor: pointer;">
                        <input type="checkbox" name="remember" value="1" style="width: auto; margin: 0;" <?php if ($rememberChecked) echo 'checked'; ?>>
                        Remember my username
                    </label>
                </p>

                <button type="submit">Login</button>

                <?php if ($errorMsg !== ''): ?>
                    <p id="login-message" class="error-message" role="alert"><?php echo e($errorMsg); ?></p>
                <?php else: ?>
                    <p id="login-message" class="error-message" role="alert"></p>
                <?php endif; ?>
            </form>

            <p><a href="/CampusLostAndFound/ProjectFinal/Controller/Login/forgotPasswordController.php">Forgot Password?</a></p>
            <p>Do not have an account? <a href="/CampusLostAndFound/ProjectFinal/Controller/Login/registerController.php">Register here</a>.</p>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Campus Lost &amp; Found</p>
    </footer>
</body>
</html>