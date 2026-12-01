<?php
include '../config/db.php';
include '../includes/auth.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit();
}

// Get submitted data
$order_id = isset($_POST['order_id']) ? (int)$_POST['order_id'] : 0;
$status = $_POST['order_status'] ?? '';

// Allowed statuses
$allowed_statuses = [
    'Pending',
    'Confirmed',
    'Processing',
    'Shipped',
    'Delivered',
    'Cancelled'
];

// Validate order ID and status
if ($order_id <= 0 || !in_array($status, $allowed_statuses, true)) {
    die("Invalid order ID or status.");
}

// Check whether order exists
$check_sql = "SELECT id FROM orders WHERE id = ?";
$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param("i", $order_id);
$check_stmt->execute();

$check_result = $check_stmt->get_result();

if ($check_result->num_rows === 0) {
    die("Order not found.");
}

// Update order status
$sql = "UPDATE orders SET order_status = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $status, $order_id);

if ($stmt->execute()) {
    header("Location: details.php?id=" . $order_id);
    exit();
} else {
    die("Failed to update order status.");
}
?>