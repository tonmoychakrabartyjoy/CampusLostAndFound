<?php
require_once(__DIR__ . "/../Config/session.php");

if (!isset($_SESSION["user"]) || !isset($_SESSION["role"]) || $_SESSION["role"] !== "security") {
header("Location: /CampusLostAndFound/login/login.php");
exit();
}
?>
