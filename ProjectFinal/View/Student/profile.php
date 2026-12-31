<?php
require_once __DIR__ . '/../../controller/student/student_auth.php';
if (!isset($profile)) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    require_once __DIR__ . '/../../model/student/ProfileModel.php';
    $profileModel  = new ProfileModel();
    $sessionUserId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
    $sessionEmail  = isset($_SESSION['user_email']) ? (string)$_SESSION['user_email'] : null;

    $profile          = $profileModel->getProfileData($sessionUserId, $sessionEmail);
    $profileMsg       = '';
    $profileMsgColor  = '#d93025';
    $passwordMsg      = '';
    $passwordMsgColor = '#d93025';
}

function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$departmentOptions = [
    'Computer Science & Engineering (CSE)',
    'Electrical & Electronic Engineering (EEE)',
    'Business Administration (BBA)',
    'Architecture',
    'English'
];
if ($profile['department'] !== '' && !in_array($profile['department'], $departmentOptions, true)) {
    $departmentOptions[] = $profile['department'];
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Profile &amp; Settings - Campus Lost and Found</title>
        <link rel="stylesheet" href="../../view/student/assets/profile.css">
    </head>
    <body>
        <header>
            <div id="header_text">
                <h1>Campus Lost &amp; Found</h1>
                <p>AIUB</p>
            </div>

            <form action="../../controller/student/itemsBrowseController.php" method="get" onsubmit="return validateSearch(event)">
                <label for="search">Search</label>
                <input type="text" id="search" name="q" placeholder="Search lost item, bag, pen .....">
                <button id="submit" type="submit">Submit</button>
            </form>

            <nav id="header_navigation">
                <ul>
                    <li><a href="../../controller/student/dashboardController.php#PCN">Notifications(<?php echo e($profile['notificationCount']); ?>)</a></li>
                    <li><a href="../../controller/student/profileController.php" id="nav_username"><?php echo e($profile['headerName']); ?> (<?php echo e($profile['headerRole']); ?>)</a></li>
                    <li><a href="../../Controller/Login/logoutController.php">Logout</a></li>
                </ul>
            </nav>
        </header>

        <div>
            <aside>
                <nav id="aside_navigation">
                    <h1>Portal Navigation</h1>
                    <ul>
                        <li><a href="../../controller/student/dashboardController.php">Dashboard</a></li>
                        <li><a href="../../controller/student/itemsBrowseController.php">Browse Listing</a></li>
                        <li><a href="../../controller/student/reportLostController.php">Report Lost Property</a></li>
                        <li><a href="../../controller/student/reportFoundController.php">Report Found Property</a></li>
                        <li><a href="../../controller/student/reportHistoryController.php">My Reports and Claims</a></li>
                        <li><a href="../../controller/student/profileController.php">Profile &amp; Settings</a></li>
                    </ul>
                </nav>
                <div id="aside_ex_text">
                    <h4>Campus Security Desk</h4>
                    <p>Location: Ground Floor, Building D <br> Helpline: +880 155******8 </p>
                </div>
            </aside>

            <main id="main_body">
                <div id="main_head">
                    <h1>Student Profile &amp; Account Settings</h1>
                    <p>View your verified university credentials, update contact details, and manage account security.</p>
                </div>

                <div id="profile_container">
                    <div id="profile_card">
                        <div class="avatar_circle" id="avatar_initials"><?php echo e($profile['initials']); ?></div>
                        <h2 id="display_fullname"><?php echo e($profile['fullName']); ?></h2>
                        <p class="role_badge">Verified AIUB <?php echo e($profile['headerRole']); ?></p>

                        <div class="profile_meta">
                            <p><strong>Student ID:</strong> <span id="display_id"><?php echo e($profile['studentId']); ?></span></p>
                            <p><strong>Department:</strong> <span id="display_dept"><?php echo e($profile['department']); ?></span></p>
                            <p><strong>Institutional Email:</strong> <span id="display_email"><?php echo e($profile['email']); ?></span></p>
                            <p><strong>Phone:</strong> <span id="display_phone"><?php echo e($profile['phone']); ?></span></p>
                            <p><strong>Account Status:</strong> <?php echo e($profile['status']); ?></p>
                        </div>
                    </div>

                    <div id="settings_column">
                        <div class="settings_box">
                            <form id="profile_form" action="../../controller/student/profileController.php" method="post" onsubmit="return updateStudentProfile(event)" novalidate>
                                <input type="hidden" name="form_action" value="update_profile">
                                <legend>Personal &amp; Contact Information</legend>

                                <div class="form_group">
                                    <label for="full_name">Full Name: <span class="required">*</span></label>
                                    <input type="text" id="full_name" name="full_name" value="<?php echo e($profile['fullName']); ?>" required>
                                </div>

                                <div class="form_group">
                                    <label for="student_id">University Student ID:</label>
                                    <input type="text" id="student_id" name="student_id" value="<?php echo e($profile['studentId']); ?>" readonly>
                                    <h6>Student ID is synced with AIUB records and cannot be edited manually.</h6>
                                </div>

                                <div class="form_group">
                                    <label for="uni_email">Institutional Email:</label>
                                    <input type="email" id="uni_email" name="uni_email" value="<?php echo e($profile['email']); ?>" readonly>
                                </div>

                                <div class="form_group">
                                    <label for="department">Department: <span class="required">*</span></label>
                                    <select id="department" name="department" required>
                                        <?php foreach ($departmentOptions as $deptOption): ?>
                                            <option value="<?php echo e($deptOption); ?>" <?php if ($profile['department'] === $deptOption) echo 'selected'; ?>>
                                                <?php echo e($deptOption); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="form_group">
                                    <label for="phone_number">Contact Phone Number: <span class="required">*</span></label>
                                    <input type="tel" id="phone_number" name="phone_number" value="<?php echo e($profile['phone']); ?>" required>
                                </div>

                                <div class="form_group checkbox_group">
                                    <input type="checkbox" id="email_alerts" name="email_alerts" <?php if ($profile['emailAlerts']) echo 'checked'; ?>>
                                    <label for="email_alerts">Receive instant match alerts when a found item matches my lost reports.</label>
                                </div>

                                <p id="profile_msg" class="status_msg" style="color: <?php echo e($profileMsgColor); ?>;"><?php echo e($profileMsg); ?></p>

                                <div class="btn_row">
                                    <button type="submit" id="btn_save_profile">Save Profile Changes</button>
                                </div>
                            </form>
                        </div>

                        <div class="settings_box">
                            <form id="password_form" action="../../controller/student/profileController.php" method="post" onsubmit="return changePassword(event)" novalidate>
                                <input type="hidden" name="form_action" value="change_password">
                                <legend>Change Portal Password</legend>

                                <div class="form_group">
                                    <label for="current_password">Current Password: <span class="required">*</span></label>
                                    <input type="password" id="current_password" name="current_password" placeholder="Enter current password" required>
                                </div>

                                <div class="form_group">
                                    <label for="new_password">New Password: <span class="required">*</span></label>
                                    <input type="password" id="new_password" name="new_password" placeholder="Minimum 6 characters" required>
                                </div>

                                <div class="form_group">
                                    <label for="confirm_password">Confirm New Password: <span class="required">*</span></label>
                                    <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter new password" required>
                                </div>

                                <p id="password_msg" class="status_msg" style="color: <?php echo e($passwordMsgColor); ?>;"><?php echo e($passwordMsg); ?></p>

                                <div class="btn_row">
                                    <button type="submit" id="btn_update_password">Update Password</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </main>
        </div>

        <footer>
            <p>&copy; 2026 Campus Lost and Found Platform | American International University-Bangladesh (AIUB)</p>
            <p>CSC 3215 Web Technologies Project | Team <code>HTTP/1.1 200 OK</code></p>
        </footer>

        <script src="../../view/student/assets/profile.js"></script>
    </body>
</html>