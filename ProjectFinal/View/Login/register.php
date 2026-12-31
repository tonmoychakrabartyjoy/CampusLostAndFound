<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Lost &amp; Found | Registration</title>
    <link rel="stylesheet" href="/CampusLostAndFound/ProjectFinal/View/Login/style.css">
    <script src="/CampusLostAndFound/ProjectFinal/View/Login/script.js" defer></script>
</head>
<body>
    <header>
        <h1>Campus Lost &amp; Found</h1>
        <p>Create a new account</p>

        <nav>
            <a href="/CampusLostAndFound/ProjectFinal/Controller/Login/indexController.php">Home</a>
            <a href="/CampusLostAndFound/ProjectFinal/Controller/Login/loginController.php">Login</a>
            <a href="/CampusLostAndFound/ProjectFinal/Controller/Login/registerController.php">Register</a>
        </nav>
    </header>

    <main>
        <section class="form-section">
            <h2>Account Registration</h2>
            <p>Fill in the form to create your account.</p>
            <?php if ($message !== "") { ?>
                <p class="<?php echo $messageType === 'success' ? 'success-message' : 'error-message'; ?>"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
            <?php } ?>
            <form id="register-form" action="registerController.php" method="post">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                <p>
                    <label for="full-name">Full Name</label>
                    <input type="text" id="full-name" name="full_name"
                           placeholder="Enter your full name" value="<?php echo htmlspecialchars($oldData['full_name'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </p>
                <p>
                    <label for="user-id">Student / Employee ID</label>
                    <input type="text" id="user-id" name="user_id"
                           placeholder="Enter your student or employee ID" value="<?php echo htmlspecialchars($oldData['user_id'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </p>
                <p>
                    <label for="institutional-email">Institutional Email</label>
                    <input type="email" id="institutional-email" name="email"
                           placeholder="Enter your institutional email" value="<?php echo htmlspecialchars($oldData['email'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </p>
                <p>
                    <label for="register-role">Select your role</label>
                    <select id="register-role" name="role" required>
                        <option value="">Choose your role</option>
                        <option value="student" <?php echo $oldData['role'] === 'student' ? 'selected' : ''; ?>>Student</option>
                        <option value="staff" <?php echo $oldData['role'] === 'staff' ? 'selected' : ''; ?>>Staff</option>
                    </select>
                </p>
                <p>
                    <label for="register-password">Password</label>
                    <input type="password" id="register-password" name="password"
                           placeholder="Create a password" minlength="6" required>
                </p>
                <p>
                    <label for="confirm-password">Confirm Password</label>
                    <input type="password" id="confirm-password" name="confirm_password"
                           placeholder="Enter your password again" minlength="6" required>
                </p>
                <button type="submit">Create Account</button>
                <button type="reset" class="reset-button">Clear Form</button>
            </form>
            <p>Already have an account? <a href="/CampusLostAndFound/ProjectFinal/Controller/Login/loginController.php">Login here</a>.</p>
        </section>
    </main>
    <footer>
        <p>&copy; 2026 Campus Lost &amp; Found</p>
    </footer>
</body>
</html>
