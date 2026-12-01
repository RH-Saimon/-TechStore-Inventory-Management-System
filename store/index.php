<?php
session_start();

include '../config/db.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$sql = "SELECT * FROM products ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechStore | Online Shopping</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

    <!-- Navbar -->
    <nav class="store-navbar">

        <div class="store-logo">
            TechStore
        </div>

        <div>
            <a href="index.php">Home</a>
            <a href="#categories">Categories</a>
            <a href="#products">Products</a>
            <a href="cart.php">Cart 🛒</a>
        </div>

    </nav>


    <!-- Hero Section -->
    <section class="hero">

        <h1>Upgrade Your Setup</h1>

        <p>
            Discover the best computer accessories and upgrade
            your gaming or workspace with TechStore.
        </p>

        <a href="#products" class="shop-btn">
            Shop Now
        </a>

    </section>


    <!-- Categories -->
    <section class="categories" id="categories">

        <h2>Shop by Category</h2>

        <div class="category-grid">

            <div class="category-card">
                <h3>🖱️ Mouse</h3>
            </div>

            <div class="category-card">
                <h3>⌨️ Keyboard</h3>
            </div>

            <div class="category-card">
                <h3>🖥️ Monitor</h3>
            </div>

            <div class="category-card">
                <h3>💾 Storage</h3>
            </div>

            <div class="category-card">
                <h3>⚙️ Other</h3>
            </div>

        </div>

    </section>


    <!-- Products -->
    <section class="products-section" id="products">

        <h2>Featured Products</h2>

        <p>Explore our latest computer accessories and products.</p>

        <div class="product-grid">

            <?php if ($result && $result->num_rows > 0): ?>

                <?php while ($product = $result->fetch_assoc()): ?>

                    <div class="product-card">

                        <div class="product-image">

                            <?php
                            $name = strtolower($product['product_name']);

                            if (strpos($name, 'cooler') !== false) {
                                $image = 'cpu-cooler.png';
                            } elseif (strpos($name, 'wifi') !== false || strpos($name, 'adapter') !== false) {
                                $image = 'wifi-adapter.png';
                            } elseif (strpos($name, 'hdd') !== false) {
                                $image = 'hdd.png';
                            } elseif (strpos($name, 'ssd') !== false) {
                                $image = 'ssd.png';
                            } elseif (strpos($name, 'monitor') !== false) {
                                $image = 'monitor.png';
                            } elseif (strpos($name, 'keyboard') !== false) {
                                $image = 'keyboard.png';
                            } elseif (strpos($name, 'mouse') !== false) {
                                $image = 'mouse.png';
                            } else {
                                $image = 'monitor.png';
                            }
                            ?>

                            <img src="assets/images/products/<?php echo $image; ?>"
                                alt="<?php echo htmlspecialchars($product['product_name']); ?>">

                        </div>
                        <div class="product-info">

                            <span class="product-brand">
                                <?php echo htmlspecialchars($product['brand']); ?>
                            </span>

                            <h3>
                                <?php echo htmlspecialchars($product['product_name']); ?>
                            </h3>

                            <p class="product-price">
                                ৳<?php echo number_format($product['price'], 2); ?>
                            </p>

                            <p class="product-stock">
                                Stock: <?php echo (int)$product['stock']; ?>
                            </p>

                            <form action="add_to_cart.php" method="POST" class="add-to-cart-form">
                                <input type="hidden" name="product_id"
                                    value="<?php echo (int)$product['id']; ?>">

                                <?php if ($product['stock'] > 0): ?>

                                    <button class="add-cart-btn" type="submit">
                                        Add to Cart
                                    </button>

                                <?php else: ?>

                                    <button class="out-of-stock-btn" type="button" disabled>
                                        Out of Stock
                                    </button>

                                <?php endif; ?>
                            </form>

                        </div>

                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <p>No products available.</p>

            <?php endif; ?>

        </div>

    </section>


    <!-- Footer -->
    <footer class="store-footer">

        <p>© 2026 TechStore. All Rights Reserved.</p>

        <p>Your Trusted Computer Accessories Store.</p>

    </footer>

    <script>
        document.querySelectorAll('.add-to-cart-form').forEach(form => {

            form.addEventListener('submit', async function(e) {
                e.preventDefault();

                const button = form.querySelector('.add-cart-btn');
                const originalText = button.textContent;

                button.disabled = true;
                button.textContent = 'Adding...';

                try {
                    const formData = new FormData(form);
                    formData.append('ajax', '1');

                    const response = await fetch('add_to_cart.php', {
                        method: 'POST',
                        body: formData
                    });

                    const data = await response.json();

                    if (data.success) {
                        button.textContent = 'Added ✓';

                        showCartMessage(data.message);

                        setTimeout(() => {
                            button.textContent = originalText;
                            button.disabled = false;
                        }, 1000);

                    } else {
                        button.textContent = originalText;
                        button.disabled = false;
                        showCartMessage(data.message);
                    }

                } catch (error) {
                    button.textContent = originalText;
                    button.disabled = false;
                    showCartMessage('Something went wrong!');
                }
            });

        });

        function showCartMessage(message) {
            let notification = document.getElementById('cart-notification');

            if (!notification) {
                notification = document.createElement('div');
                notification.id = 'cart-notification';
                document.body.appendChild(notification);
            }

            notification.textContent = message;
            notification.classList.add('show');

            clearTimeout(notification.timer);

            notification.timer = setTimeout(() => {
                notification.classList.remove('show');
            }, 2500);
        }
        </script>

</body>
</html>