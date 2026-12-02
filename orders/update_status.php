<?php

include '../config/db.php';
include '../includes/auth.php';
require_once '../includes/order_confirmation_mail.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit();
}

$order_id = isset($_POST['order_id']) ? (int)$_POST['order_id'] : 0;
$status = $_POST['order_status'] ?? '';

$allowed_statuses = [
    'Pending',
    'Confirmed',
    'Processing',
    'Shipped',
    'Delivered',
    'Cancelled'
];

if ($order_id <= 0 || !in_array($status, $allowed_statuses, true)) {
    die("Invalid order ID or status.");
}

$conn->begin_transaction();

try {

    // Get order information
    $sql = "SELECT * FROM orders WHERE id = ? FOR UPDATE";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $order_id);
    $stmt->execute();

    $order = $stmt->get_result()->fetch_assoc();

    if (!$order) {
        throw new Exception("Order not found.");
    }

    $old_status = $order['order_status'];

    // Update order status
    $sql = "UPDATE orders SET order_status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $status, $order_id);
    $stmt->execute();


    // Create sales records when order is confirmed
    if ($status === 'Confirmed') {

        // Find existing customer using phone or email
        $sql = "SELECT id FROM customers
                WHERE phone = ? OR (email = ? AND email != '')
                LIMIT 1";

        $stmt = $conn->prepare($sql);

        $phone = $order['phone'];
        $email = $order['email'] ?? '';

        $stmt->bind_param("ss", $phone, $email);
        $stmt->execute();

        $customer = $stmt->get_result()->fetch_assoc();

        if ($customer) {

            $customer_id = (int)$customer['id'];

        } else {

            // Create new customer
            $sql = "INSERT INTO customers
                    (customer_name, phone, email, address, created_at)
                    VALUES (?, ?, ?, ?, NOW())";

            $stmt = $conn->prepare($sql);

            $stmt->bind_param(
                "ssss",
                $order['customer_name'],
                $phone,
                $email,
                $order['address']
            );

            $stmt->execute();

            $customer_id = $conn->insert_id;
        }


        // Get ordered products
        $sql = "SELECT * FROM order_items WHERE order_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $order_id);
        $stmt->execute();

        $items = $stmt->get_result();


        // Insert each product into sales
        while ($item = $items->fetch_assoc()) {

            $sql = "INSERT IGNORE INTO sales
                    (order_id, customer_id, product_id, quantity,
                     total_price, sale_date)
                    VALUES (?, ?, ?, ?, ?, NOW())";

            $sale_stmt = $conn->prepare($sql);

            $product_id = (int)$item['product_id'];
            $quantity = (int)$item['quantity'];
            $total_price = (float)$item['subtotal'];

            $sale_stmt->bind_param(
                "iiiid",
                $order_id,
                $customer_id,
                $product_id,
                $quantity,
                $total_price
            );

            $sale_stmt->execute();
        }
    }

    $conn->commit();

    // Send email when order is confirmed
    if (
        $status === 'Confirmed' &&
        $old_status !== 'Confirmed' &&
        !empty($order['email'])
    ) {
        $email_sent = sendOrderStatusEmail(
        $order['email'],
        $order['customer_name'],
        $order_id,
        $status
    );

    if (!$email_sent) {
        $_SESSION['email_error'] = "Confirmation email could not be sent.";
    } else {
        $_SESSION['email_success'] = "Confirmation email sent successfully.";
    }
    }

    header("Location: details.php?id=" . $order_id);
    exit();

} catch (Throwable $e) {

    $conn->rollback();

    die("Failed to update order: " . htmlspecialchars($e->getMessage()));
}

?>