<?php
require_once __DIR__ . "/auth.php";

$orderId   = isset($_POST["order_id"]) ? (int) $_POST["order_id"] : 0;
$newStatus = $_POST["new_status"] ?? "";

if ($orderId <= 0 || $newStatus === "") {
    header("Location: dashboard.php");
    exit;
}

$allowedTransitionsByRole = [
    "Chef" => ["Preparing", "Ready to serve"],
    "Waiter" => ["Served"],
];

$role = $_SESSION["role_name"] ?? "";

if (!isset($allowedTransitionsByRole[$role]) || !in_array($newStatus, $allowedTransitionsByRole[$role], true)) {
    header("Location: dashboard.php");
    exit;
}

$stmt = $conn->prepare("UPDATE orders SET status=? WHERE id=?");
$stmt->bind_param("si", $newStatus, $orderId);
$stmt->execute();
$stmt->close();

if ($role === "Chef") {
    header("Location: chef_orders.php");
} elseif ($role === "Waiter") {
    header("Location: waiter_orders.php");
} else {
    header("Location: dashboard.php");
}
exit;
