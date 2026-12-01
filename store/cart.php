<?php
session_start();

include '../config/db.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$cart = $_SESSION['cart'];
$total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart | TechStore</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="store-navbar">
    <div class="logo">TechStore</div>

    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="index.php#products">Products</a>
        <a href="cart.php">Cart</a>
    </div>
</nav>

<div class="cart-container">

    <div class="cart-header">
        <h1>Shopping Cart</h1>
        <p>Review your items before proceeding to checkout.</p>
    </div>

    <?php if (empty($cart)): ?>

        <div class="empty-cart">
            <h2>Your cart is empty!</h2>
            <p>Add some products to your cart first.</p>

            <a href="index.php" class="add-cart-btn">
                Continue Shopping
            </a>
        </div>

    <?php else: ?>

        <div class="cart-content">

            <div class="cart-table-wrapper">

                <table class="cart-table">

                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($cart as $product_id => $item): ?>

                            <?php
                            $subtotal = $item['price'] * $item['quantity'];
                            $total += $subtotal;
                            ?>

                            <tr>
                                <td class="cart-product">
                                    <strong>
                                        <?php echo htmlspecialchars($item['product_name']); ?>
                                    </strong>
                                </td>

                                <td>
                                    ৳<?php echo number_format($item['price'], 2); ?>
                                </td>

                                <td>
                                    <div class="quantity-control">

                                        <form action="update_cart.php" method="POST">
                                            <input type="hidden" name="product_id" value="<?php echo (int)$product_id; ?>">
                                            <input type="hidden" name="action" value="decrease">
                                            <button type="submit">−</button>
                                        </form>

                                        <span><?php echo (int)$item['quantity']; ?></span>

                                        <form action="update_cart.php" method="POST">
                                            <input type="hidden" name="product_id" value="<?php echo (int)$product_id; ?>">
                                            <input type="hidden" name="action" value="increase">
                                            <button type="submit">+</button>
                                        </form>

                                    </div>
                                </td>

                                <td class="cart-subtotal">
                                    ৳<?php echo number_format($subtotal, 2); ?>
                                </td>

                                <td>
                                    <form action="update_cart.php" method="POST">
                                        <input type="hidden" name="product_id" value="<?php echo (int)$product_id; ?>">
                                        <input type="hidden" name="action" value="remove">

                                        <button type="submit" class="remove-btn">
                                            Remove
                                        </button>
                                    </form>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <div class="cart-summary">

                <h2>Order Summary</h2>

                <div class="summary-row">
                    <span>Total Items</span>
                    <span>
                        <?php
                        $total_items = 0;
                        foreach ($cart as $item) {
                            $total_items += $item['quantity'];
                        }
                        echo $total_items;
                        ?>
                    </span>
                </div>

                <div class="summary-row">
                    <span>Subtotal</span>
                    <span>৳<?php echo number_format($total, 2); ?></span>
                </div>

                <div class="summary-total">
                    <span>Total</span>
                    <strong>৳<?php echo number_format($total, 2); ?></strong>
                </div>

                <a href="checkout.php" class="checkout-btn">
                    Proceed to Checkout →
                </a>

                <a href="index.php" class="continue-shopping">
                    ← Continue Shopping
                </a>

            </div>

        </div>

    <?php endif; ?>

</div>

</body>
</html>