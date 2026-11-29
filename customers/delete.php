<?php
include '../includes/auth.php';
include '../config/db.php';

$id = $_GET['id'] ?? 0;

$sql = "DELETE FROM customers WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: index.php");
    exit();
} else {
    echo "Failed to delete customer.";
}

?>