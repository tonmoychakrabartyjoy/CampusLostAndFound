<?php
if (!isset($statusMsg)) {
    $statusMsg   = '';
    $statusColor = '#d93025';
    $oldEmail    = '';
    $oldToken    = '';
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
    <title>Campus Lost &amp; Found | Password Recovery</title>
    <link rel="stylesheet" href="/CampusLostAndFound/ProjectFinal/view/Login/forgot_password.css">
    <script src="/CampusLostAndFound/ProjectFinal/view/Login/forgot_password.js" defer></script>
</head>
<body>
    <header>
        <h1>Campus Lost &amp; Found</h1>
        <p>Recover your account password</p>

        <nav>
            <a href="/CampusLostAndFound/ProjectFinal/Controller/Login/indexController.php">Home</a>
            <a href="/CampusLostAndFound/ProjectFinal/Controller/Login/loginController.php">Login</a>
            <a href="/CampusLostAndFound/ProjectFinal/Controller/Login/registerController.php">Register</a>
        </nav>
    </header>

    <main>
        <section class="form-section">
            <h2>Password Recovery</h2>
            <p>Enter your institutional email to request a password reset token.</p>

            <?php if ($statusMsg !== ''): ?>
                <p id="recovery-feedback" style="color: <?php echo e($statusColor); ?>; font-weight: bold;">
                    <?php echo e($statusMsg); ?>
                </p>
            <?php endif; ?>

            <form id="recovery-form" action="/CampusLostAndFound/ProjectFinal/Controller/Login/forgotPasswordController.php" method="post" novalidate>
                <p>
                    <label for="recovery-email">Institutional Email</label>
                    <input type="email" id="recovery-email" name="email"
                           value="<?php echo e($oldEmail); ?>"
                           placeholder="Enter your institutional email" required>
                </p>

                <button type="submit" name="action" value="request_token" id="request-token-button" formnovalidate>
                    Request Reset Token
                </button>

                <hr>

                <h3>Verify Token and Reset Password</h3>

                <p>
                    <label for="security-token">Security Token</label>
                    <input type="text" id="security-token" name="security_token"
                           value="<?php echo e($oldToken); ?>"
                           placeholder="Enter the 6-digit token sent to your email" autocomplete="off" required>
                </p>

                <p>
                    <label for="new-password">New Password</label>
                    <input type="password" id="new-password" name="new_password"
                           placeholder="Enter your new password" minlength="6" required>
                </p>

                <p>
                    <label for="confirm-new-password">Confirm New Password</label>
                    <input type="password" id="confirm-new-password" name="confirm_new_password"
                           placeholder="Enter your new password again" minlength="6" required>
                </p>

                <button type="submit" name="action" value="reset_password">Reset Password</button>
            </form>

            <p><a href="/CampusLostAndFound/ProjectFinal/Controller/Login/loginController.php">Return to Login</a></p>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Campus Lost &amp; Found</p>
    </footer>
</body>
</html>