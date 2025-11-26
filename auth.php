<?php
require_once __DIR__ . "/config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

function require_role(array $roles): void {
    if (!isset($_SESSION["role_name"]) || !in_array($_SESSION["role_name"], $roles, true)) {
        header("Location: dashboard.php");
        exit;
    }
}
?>
