<?php
session_start();

if (!isset($_SESSION['last_order_id'])) {
    header("Location: index.php");
    exit();
}

$order_id = $_SESSION['last_order_id'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Order Successful | TechStore</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="store-navbar">
    <div class="logo">TechStore</div>

    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="index.php#products">Products</a>
    </div>
</nav>

<div class="success-container">

    <div class="success-card">

        <div class="success-icon">✓</div>

        <h1>Order Placed Successfully!</h1>

        <p class="success-message">
            Thank you for shopping with TechStore.
            Your order has been received successfully.
        </p>

        <div class="order-info">

            <p class="order-label">Your Order ID</p>

            <h2 class="order-id">#<?php echo (int)$order_id; ?></h2>

            <div class="order-status">
                <span class="status-label">Order Status</span>
                <span class="status-badge">Pending</span>
            </div>

            <div class="payment-info">
                <span>Payment Method</span>
                <strong>Cash on Delivery</strong>
            </div>

        </div>

        <div class="success-note">
            We will contact you regarding your order.
        </div>

        <a href="invoice.php?id=<?php echo (int)$order_id; ?>" class="success-shopping-btn">
            Download Invoice PDF ↓
        </a>

        <a href="index.php" class="success-shopping-btn">
            Continue Shopping →
        </a>

    </div>

</div>

</body>
</html>