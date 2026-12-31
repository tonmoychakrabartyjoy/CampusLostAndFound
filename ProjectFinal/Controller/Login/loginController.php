<?php

session_start();

require_once __DIR__ . '/../../Model/Login/LoginModel.php';

function getDashboardUrlByRole(string $role): ?string {
    switch (strtolower(trim($role))) {
        case 'student':
            return '/CampusLostAndFound/ProjectFinal/controller/student/dashboardController.php';

        case 'staff':
        case 'teacher':
        case 'faculty':
            return '/CampusLostAndFound/ProjectFinal/View/Teacher/faculty_dashboard.php';

        case 'security':
            return '/CampusLostAndFound/ProjectFinal/View/Security/security_dashboard.php';

        case 'admin':
            // Auto-detect whichever Admin dashboard path your group member creates later
            $adminCandidates = [
                'Controller/Admin/adminDashboardController.php' => '/CampusLostAndFound/ProjectFinal/Controller/Admin/adminDashboardController.php',
                'View/Admin/admin_dashboard.php'                => '/CampusLostAndFound/ProjectFinal/View/Admin/admin_dashboard.php',
                'View/Management/admin_dashboard.php'           => '/CampusLostAndFound/ProjectFinal/View/Management/admin_dashboard.php',
            ];
            foreach ($adminCandidates as $relativePath => $url) {
                if (file_exists(__DIR__ . '/../../' . $relativePath)) {
                    return $url;
                }
            }
            return null;

        default:
            return null;
    }
}

// Redirect already-logged-in users to their role dashboard on GET
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_SESSION['user_id'], $_SESSION['role'])) {
    $existingRedirect = getDashboardUrlByRole((string)$_SESSION['role']);
    if ($existingRedirect !== null) {
        header('Location: ' . $existingRedirect);
        exit();
    }
}

$loginModel = new LoginModel();

$savedLoginId    = isset($_COOKIE['remember_user']) ? $loginModel->cleanInput((string)$_COOKIE['remember_user']) : '';
$oldLoginId      = $savedLoginId;
$oldRole         = '';
$rememberChecked = ($savedLoginId !== '');
$errorMsg        = '';

if (isset($_GET['error'])) {
    $rawErr   = trim((string)$_GET['error']);
    $errorMsg = ($rawErr === '1' || $rawErr === '') ? 'Wrong username or password.' : $rawErr;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $oldLoginId      = isset($_POST['login_id']) ? $loginModel->cleanInput((string)$_POST['login_id']) : '';
    $password        = isset($_POST['password']) ? (string)$_POST['password'] : '';
    $oldRole         = isset($_POST['role']) ? $loginModel->cleanInput((string)$_POST['role']) : '';
    $rememberChecked = isset($_POST['remember']) && $_POST['remember'] === '1';

    $result = $loginModel->authenticate($oldLoginId, $password, $oldRole);

    if ($result['status']) {
        $user        = $result['user'];
        $redirectUrl = getDashboardUrlByRole((string)$user['role']);

        if ($redirectUrl === null) {
            $errorMsg = 'The Administrator dashboard has not been implemented yet.';
        } else {
            session_regenerate_id(true);
            $_SESSION['user_id']    = (int)$user['id'];
            $_SESSION['campus_id']  = (string)($user['campus_id'] ?? '');
            $_SESSION['username']   = (string)($user['username'] ?? '');
            $_SESSION['user_name']  = (string)$user['full_name'];
            $_SESSION['user_email'] = (string)$user['email'];
            $_SESSION['role']       = (string)$user['role'];

            if ($rememberChecked) {
                setcookie('remember_user', $oldLoginId, [
                    'expires'  => time() + (86400 * 7),
                    'path'     => '/',
                    'httponly' => true,
                    'samesite' => 'Lax'
                ]);
            } else {
                setcookie('remember_user', '', time() - 3600, '/');
            }

            header('Location: ' . $redirectUrl);
            exit();
        }
    } else {
        $errorMsg = $result['message'];
    }
}

require_once __DIR__ . '/../../view/Login/login.php';

?>