<?php
session_start();

include '../config/db.php';
require_once '../includes/order_confirmation_mail.php';
// Check cart
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

// Get customer information
$customer_name = trim($_POST['customer_name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
$payment_method = $_POST['payment_method'] ?? 'COD';
$email = trim($_POST['email'] ?? '');

// Validate customer information
if ($customer_name === '' || $phone === '' || $email === '' || $address === '') {
    die("Please fill in all required fields.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Please enter a valid email address.");
}
if ($payment_method !== 'COD') {
    die("Invalid payment method.");
}

$cart = $_SESSION['cart'];

try {

    $conn->begin_transaction();

    $total_amount = 0;
    $validated_products = [];

    // Validate products and stock
    foreach ($cart as $product_id => $item) {

        $product_id = (int)$product_id;

        $sql = "SELECT id, product_name, price, stock
                FROM products
                WHERE id = ?
                FOR UPDATE";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $product_id);
        $stmt->execute();

        $result = $stmt->get_result();
        $product = $result->fetch_assoc();

        if (!$product) {
            throw new Exception("A product in your cart no longer exists.");
        }

        $quantity = (int)$item['quantity'];

        if ($quantity <= 0 || $quantity > $product['stock']) {
            throw new Exception(
                "Insufficient stock for " . $product['product_name']
            );
        }

        $subtotal = $product['price'] * $quantity;
        $total_amount += $subtotal;

        $validated_products[] = [
            'id' => $product['id'],
            'product_name' => $product['product_name'],
            'price' => $product['price'],
            'quantity' => $quantity,
            'subtotal' => $subtotal
        ];
    }

    // Insert order
    $sql = "INSERT INTO orders
            (customer_name, phone, email, address, payment_method, total_amount)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
        $stmt->bind_param(
        "sssssd",
        $customer_name,
        $phone,
        $email,
        $address,
        $payment_method,
        $total_amount
    );

    $stmt->execute();

    $order_id = $conn->insert_id;

    // Insert order items and update stock
    foreach ($validated_products as $product) {

        $sql = "INSERT INTO order_items
                (order_id, product_id, product_name, price, quantity, subtotal)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "iisdid",
            $order_id,
            $product['id'],
            $product['product_name'],
            $product['price'],
            $product['quantity'],
            $product['subtotal']
        );

        $stmt->execute();

        // Reduce stock
        $sql = "UPDATE products
                SET stock = stock - ?
                WHERE id = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "ii",
            $product['quantity'],
            $product['id']
        );

        $stmt->execute();
    }

    // Commit transaction
    $conn->commit();

    // Send order confirmation email
    sendStoreOrderConfirmationEmail(
        $email,
        $customer_name,
        $order_id,
        $validated_products,
        $total_amount
    );

    // Clear cart
    unset($_SESSION['cart']);

    // Store order ID for confirmation page
    $_SESSION['last_order_id'] = $order_id;

    header("Location: order_success.php");
    exit();

} catch (Exception $e) {

    $conn->rollback();

    die("Order failed: " . htmlspecialchars($e->getMessage()));
}
?>