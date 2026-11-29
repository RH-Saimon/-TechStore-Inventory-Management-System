<?php

include '../includes/auth.php';

include '../config/db.php';

$search = $_GET['search'] ?? '';

if (!empty($search)) {
    $sql = "SELECT * FROM products 
            WHERE product_name LIKE ? OR brand LIKE ?
            ORDER BY id DESC";

    $stmt = $conn->prepare($sql);
    $searchTerm = "%" . $search . "%";
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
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

    <title>Products | TechStore</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="container">

        <?php include '../includes/sidebar.php'; ?>

        <div class="main-content">

            <?php include '../includes/navbar.php'; ?>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="success-message">
                    <?php echo htmlspecialchars($_SESSION['success']); ?>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <div class="page-header products-header">
                <div class="page-header-content">
                    <h1>Products</h1>
                    <p>Manage your inventory, products and stock levels.</p>
                </div>
                
                <div class="page-header-badge">
                    📦 Inventory Management
                </div>
            </div>
                <div class="products-section">

                    <div class="products-toolbar">

                        <div class="product-list-title">
                            <h2>Product List</h2>
                            <p>View and manage all your products</p>
                        </div>

                        <div class="product-actions">

                            <form method="GET" class="search-form">
                                <div class="search-input-wrapper">
                                    <span class="search-icon">🔍</span>

                                    <input type="text" name="search"
                                        placeholder="Search product or brand..."
                                        value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                                </div>

                                <button type="submit" class="search-btn">Search</button>

                                <a href="index.php" class="reset-btn">Reset</a>
                            </form>

                            <a href="add.php" class="add-product-btn">
                                <span>＋</span> Add Product
                            </a>

                        </div>

                    </div>

                <div class="table-container">
                    <table class="products-table">

                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Brand</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if ($result->num_rows > 0): ?>

                                <?php while ($row = $result->fetch_assoc()): ?>

                                    <tr>
                                        <td class="product-name">
                                            <?php echo htmlspecialchars($row['product_name']); ?>
                                        </td>

                                        <td><?php echo htmlspecialchars($row['brand']); ?></td>

                                        <td>
                                            <span class="category-label">
                                                <?php echo htmlspecialchars($row['category']); ?>
                                            </span>
                                        </td>

                                        <td class="product-price">
                                            ৳<?php echo number_format((float)$row['price'], 2); ?>
                                        </td>

                                        <td class="stock-number">
                                            <?php echo $row['stock']; ?> units
                                        </td>

                                        <td>
                                            <?php if ($row['stock'] == 0): ?>
                                                <span class="stock-out">Out of Stock</span>

                                            <?php elseif ($row['stock'] <= 5): ?>
                                                <span class="stock-low">Low Stock</span>

                                            <?php else: ?>
                                                <span class="stock-in">In Stock</span>
                                            <?php endif; ?>
                                        </td>

                                        <td class="action-buttons">
                                            <a href="edit.php?id=<?php echo $row['id']; ?>" class="edit-btn">
                                                Edit
                                            </a>

                                            <form action="delete.php" method="POST" style="display:inline;">
                                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

                                                <button type="submit" class="delete-btn"
                                                    onclick="return confirm('Are you sure you want to delete this product?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="7" class="empty-products">
                                        No products found.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>
                </div>

            </div>

        </div>

    </div>

</body>
</html>