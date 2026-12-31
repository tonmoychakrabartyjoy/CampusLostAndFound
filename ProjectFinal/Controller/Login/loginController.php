<?php
require_once(__DIR__ . "/../../Config/session.php");
require_once(__DIR__ . "/../../Model/Login/users.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["login_id"] ?? "");
    $password = $_POST["password"] ?? "";
    $selectedRole = $_POST["role"] ?? "";

<<<<<<< Updated upstream
    if (isset($users[$username]) &&
        password_verify($password, $users[$username]["password"]) &&
        $selectedRole === $users[$username]["role"]) {

        if (isset($_POST["remember"])) {
            setcookie("remember_user", $username, time() + (86400 * 7), "/CampusLostAndFound/login/");
        } else {
            setcookie("remember_user", "", time() - 3600, "/CampusLostAndFound/login/");
        }

        session_regenerate_id(true);

        $_SESSION["user"] = $username;
        $_SESSION["role"] = $users[$username]["role"];

        if ($_SESSION["role"] === "security") {
            header("Location: /CampusLostAndFound/ProjectFinal/Controller/Security/securityDashboardController.php");
            exit();
        }

        header("Location: /CampusLostAndFound/ProjectFinal/Controller/Login/indexController.php");
        exit();
=======
function getDashboardUrlByRole(string $role): string {
    switch (strtolower($role)) {
        case 'student':
            return '/CampusLostAndFound/ProjectFinal/controller/student/dashboardController.php';
        case 'staff':
            return '/CampusLostAndFound/teacher/faculty_dashboard.html';
        case 'security':
            return '/CampusLostAndFound/ProjectFinal/Controller/Security/securityDashboardController.php';
        case 'admin':
            return '/CampusLostAndFound/ProjectFinal/Controller/Admin/adminDashboardController.php';
        default:
            return '/CampusLostAndFound/ProjectFinal/Controller/Login/loginController.php';
>>>>>>> Stashed changes
    }

    header("Location: /CampusLostAndFound/login/login.php?error=1");
    exit();
}

header("Location: /CampusLostAndFound/login/login.php");
exit();
?>
