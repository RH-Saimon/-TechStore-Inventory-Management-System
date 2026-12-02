<?php
session_start();

include '../config/db.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');

if ($category !== '') {

    $sql = "SELECT * FROM products WHERE category = ? ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $category);
    $stmt->execute();
    $result = $stmt->get_result();

} elseif ($search !== '') {

    $sql = "SELECT * FROM products
            WHERE product_name LIKE ?
            OR brand LIKE ?
            ORDER BY id DESC";

    $stmt = $conn->prepare($sql);
    $search_term = "%" . $search . "%";
    $stmt->bind_param("ss", $search_term, $search_term);
    $stmt->execute();
    $result = $stmt->get_result();

} else {

    $sql = "SELECT * FROM products ORDER BY id DESC";
    $result = $conn->query($sql);
}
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


    <!-- Explore Categories -->
    <section class="categories" id="categories">

        <div class="category-heading">
            <span class="category-subtitle">FIND YOUR GEAR</span>
            <h2>Explore Categories</h2>
            <p>Find the perfect accessories for your setup.</p>
        </div>

        <div class="category-grid">

            <a href="index.php?category=Mouse#products" class="category-card">
                <div class="category-card-content">
                    <div class="category-image">
                        <img src="assets/images/products/mouse.png" alt="Mouse">
                    </div>
                    <h3>Mouse</h3>
                    <span class="category-explore">Explore Mouse →</span>
                </div>
            </a>

            <a href="index.php?category=Keyboard#products" class="category-card">
                <div class="category-card-content">
                    <div class="category-image">
                        <img src="assets/images/products/keyboard.png" alt="Keyboard">
                    </div>
                    <h3>Keyboard</h3>
                    <span class="category-explore">Explore Keyboard →</span>
                </div>
            </a>

            <a href="index.php?category=Monitor#products" class="category-card">
                <div class="category-card-content">
                    <div class="category-image">
                        <img src="assets/images/products/monitor.png" alt="Monitor">
                    </div>
                    <h3>Monitor</h3>
                    <span class="category-explore">Explore Monitor →</span>
                </div>
            </a>

            <a href="index.php?category=Storage#products" class="category-card">
                <div class="category-card-content">
                    <div class="category-image">
                        <img src="assets/images/products/ssd.png" alt="Storage">
                    </div>
                    <h3>Storage</h3>
                    <span class="category-explore">Explore Storage →</span>
                </div>
            </a>

            <a href="index.php?category=Other#products" class="category-card">
                <div class="category-card-content">
                    <div class="category-image">
                        <img src="assets/images/products/wifi-adapter.png" alt="Other Accessories">
                    </div>
                    <h3>Other Accessories</h3>
                    <span class="category-explore">Explore Accessories →</span>
                </div>
            </a>

        </div>
    </section>


    <!-- Products Section -->
    <section class="products-section" id="products">

        <div class="products-heading">

            <?php if ($category !== ''): ?>

                <h2><?php echo htmlspecialchars($category); ?> Products</h2>

            <?php elseif ($search !== ''): ?>

                <h2>Search Results</h2>

            <?php else: ?>

                <h2>Featured Products</h2>

            <?php endif; ?>

        </div>


        <!-- Search Form -->
        <form method="GET" action="index.php#products" class="product-search-form">

            <div class="search-input-wrap">

                <input
                    type="text"
                    name="search"
                    placeholder="Search products by name or brand..."
                    value="<?php echo htmlspecialchars($search); ?>"
                >

                <?php if ($search !== ''): ?>

                    <a href="index.php#products" class="clear-search">✕</a>

                <?php endif; ?>

            </div>

            <button type="submit">🔍 Search</button>

        </form>


        <!-- Clear Category Filter -->
        <?php if ($category !== '' || $search !== ''): ?>

            <div class="filter-reset">
                <a href="index.php#products">View All Products</a>
            </div>

        <?php endif; ?>


        <!-- Product Grid -->
        <div class="product-grid">

            <?php if ($result && $result->num_rows > 0): ?>

                <?php while ($product = $result->fetch_assoc()): ?>

                    <div class="product-card">

                        <div class="product-image">
                            <img
                                src="assets/images/products/<?php echo htmlspecialchars($product['image'] ?? ''); ?>"
                                alt="<?php echo htmlspecialchars($product['product_name']); ?>"
                            >
                        </div>

                        <div class="product-info">

                            <h3>
                                <?php echo htmlspecialchars($product['product_name']); ?>
                            </h3>

                            <p class="product-brand">
                                <?php echo htmlspecialchars($product['brand']); ?>
                            </p>

                            <p class="product-price">
                                ৳<?php echo number_format($product['price'], 2); ?>
                            </p>

                            <p class="product-stock">
                                Stock: <?php echo (int)$product['stock']; ?>
                            </p>


                            <?php if ($product['stock'] > 0): ?>

                                <form class="add-to-cart-form" method="POST" action="add_to_cart.php">

                                    <input
                                        type="hidden"
                                        name="product_id"
                                        value="<?php echo $product['id']; ?>"
                                    >

                                    <button type="submit" class="add-cart-btn">
                                        Add to Cart
                                    </button>

                                </form>

                            <?php else: ?>

                                <button class="add-cart-btn" disabled>
                                    Out of Stock
                                </button>

                            <?php endif; ?>

                        </div>

                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <div class="no-products">
                    <h3>No products found!</h3>
                    <p>Try another search or category.</p>
                    <a href="index.php#products">View All Products</a>
                </div>

            <?php endif; ?>

        </div>

    </section>


    <!-- Footer -->
    <footer class="store-footer">

        <p>© 2026 TechStore. All Rights Reserved.</p>

        <p>Your Trusted Computer Accessories Store.</p>

    </footer>


    <!-- Add to Cart Script -->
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