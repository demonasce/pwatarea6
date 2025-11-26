<?php
require_once __DIR__ . "/auth.php";
require_role(["Client", "Waiter"]);

$userId = $_SESSION["user_id"];

if ($_SESSION["role_name"] === "Waiter" && isset($_POST["client_id"]) && $_POST["client_id"] !== "") {
    $userId = (int) $_POST["client_id"];
}

$dishId   = isset($_POST["dish_id"]) ? (int) $_POST["dish_id"] : 0;
$quantity = isset($_POST["quantity"]) ? (int) $_POST["quantity"] : 0;

if ($dishId <= 0 || $quantity <= 0) {
    header("Location: " . ($_SESSION["role_name"] === "Client" ? "menu_client.php" : "waiter_orders.php"));
    exit;
}

$stmt = $conn->prepare("INSERT INTO orders (user_id, dish_id, quantity, status) VALUES (?, ?, ?, 'Pending')");
$stmt->bind_param("iii", $userId, $dishId, $quantity);
$stmt->execute();
$stmt->close();

header("Location: " . ($_SESSION["role_name"] === "Client" ? "menu_client.php" : "waiter_orders.php"));
exit;
