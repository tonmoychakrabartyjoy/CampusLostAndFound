<?php
require_once(__DIR__ . "/../../Config/session.php");

session_unset();
session_destroy();

$params = session_get_cookie_params();

setcookie(session_name(), "", [
    "expires" => time() - 3600,
    "path" => $params["path"],
    "domain" => $params["domain"],
    "secure" => $params["secure"],
    "httponly" => $params["httponly"],
    "samesite" => "Lax"
]);

header("Location: /CampusLostAndFound/login/login.php");
exit();
?>
