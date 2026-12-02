<?php
session_start();

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

$total = 0;

foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Checkout | TechStore</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="store-navbar">
    <div class="logo">TechStore</div>

    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="cart.php">Cart</a>
    </div>
</nav>

<div class="checkout-container">

    <div class="checkout-header">
        <h1>Checkout</h1>
        <p>Complete your information to place your order.</p>
    </div>

    <div class="checkout-layout">

        <form action="place_order.php" method="POST" class="checkout-form">

            <div class="checkout-card">

                <h2>Customer Information</h2>

                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text"
                           name="customer_name"
                           placeholder="Enter your full name"
                           required>
                </div>

                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel"
                           name="phone"
                           placeholder="01XXXXXXXXX"
                           pattern="01[3-9][0-9]{8}"
                           title="Enter a valid Bangladeshi phone number"
                           required>
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email"
                        name="email"
                        placeholder="Enter your email address"
                        required>
                </div>

                <div class="form-group">
                    <label>Delivery Address</label>
                    <textarea name="address"
                              placeholder="Enter your full delivery address"
                              rows="4"
                              required></textarea>
                </div>

            </div>

            <div class="checkout-card">

                <h2>Payment Method</h2>

                <div class="payment-method">
                    <label class="payment-option">

                        <input type="radio"
                               name="payment_method"
                               value="COD"
                               checked>

                        <div>
                            <strong>Cash on Delivery</strong>
                            <p>Pay when your order arrives.</p>
                        </div>

                    </label>
                </div>

            </div>

            <input type="hidden" name="total"
                   value="<?php echo $total; ?>">

            <button type="submit" class="place-order-btn">
                Place Order →
            </button>

        </form>

        <div class="checkout-summary">

            <h2>Order Summary</h2>

            <?php foreach ($_SESSION['cart'] as $item): ?>

                <div class="checkout-product-row">
                    <div>
                        <span class="checkout-product-name">
                            <?php echo htmlspecialchars($item['product_name']); ?>
                        </span>

                        <small>Qty: <?php echo (int)$item['quantity']; ?></small>
                    </div>

                    <strong>
                        ৳<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                    </strong>
                </div>

            <?php endforeach; ?>

            <div class="checkout-total">
                <span>Total Amount</span>
                <strong>৳<?php echo number_format($total, 2); ?></strong>
            </div>

            <a href="cart.php" class="back-to-cart">
                ← Back to Cart
            </a>

        </div>

    </div>

</div>

</body>
</html>