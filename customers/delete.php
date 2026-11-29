<?php
include '../includes/auth.php';
include '../config/db.php';

$id = $_GET['id'] ?? 0;

if ($id <= 0) {
    header("Location: index.php");
    exit();
}

// Check whether the customer has any sales records
$check_sql = "SELECT COUNT(*) AS total FROM sales WHERE customer_id = ?";
$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param("i", $id);
$check_stmt->execute();

$result = $check_stmt->get_result();
$row = $result->fetch_assoc();

if ($row['total'] > 0) {
    header("Location: index.php?error=customer_has_sales");
    exit();
}

// Delete customer if no sales records exist
$sql = "DELETE FROM customers WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: index.php?success=customer_deleted");
    exit();
} else {
    header("Location: index.php?error=delete_failed");
    exit();
}
?>