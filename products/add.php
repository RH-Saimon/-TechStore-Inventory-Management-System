<?php

include '../includes/auth.php';

include '../includes/db.php';

require_once '../includes/low_stock_mail.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $product_name = trim($_POST['product_name']);
    $brand = trim($_POST['brand']);
    $category = $_POST['category'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $errors = [];

    if (empty($product_name)) {
        $errors[] = "Product name is required";
    }

    if (empty($brand)) {
        $errors[] = "Brand is required";
    }

    if (empty($category)) {
        $errors[] = "Category is required";
    }

    if (!is_numeric($price) || $price < 0) {
        $errors[] = "Price must be a valid number greater than or equal to 0.";
    }

    if (filter_var($stock, FILTER_VALIDATE_INT) === false || $stock < 0) {
        $errors[] = "Stock must be a non-negative integer.";
    }

    if (empty($errors)) {

    $sql = "INSERT INTO products (product_name, brand, category, price, stock)
        VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssdi",
        $product_name,
        $brand,
        $category,
        $price,
        $stock
    );

    if ($stmt->execute()) {

        // Send low stock alert if stock is 5 or less
        if ($stock <= 5) {
            sendLowStockEmail($product_name, $brand, $stock);
        }

        $_SESSION['success'] = "Product added successfully!";
        header("Location: index.php");
        exit();

    }
     else {
        echo "Error adding product: " . $conn->error;
    }

    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Product | TechStore</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="container">

        <?php include '../includes/sidebar.php'; ?>

        <div class="main-content">

            <?php include '../includes/navbar.php'; ?>

            <div class="header">
                <h1>Add Product</h1>
                <p>Add a new product to your inventory</p>
            </div>

            <div class="product-form-container">

            <?php if (!empty($errors)): ?>
                <div class="error-message">
                    <?php foreach ($errors as $error): ?>
                        <p><?php echo htmlspecialchars($error); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

                <form action="" method="POST">

                    <div class="form-group">
                        <label for="product_name">Product Name</label>
                        <input type="text" id="product_name" name="product_name"
                                placeholder="Enter product name"
                                value="<?php echo htmlspecialchars($_POST['product_name'] ?? ''); ?>"
                                required>
                    </div>

                    <div class="form-group">
                        <label for="brand">Brand</label>
                        <input type="text" id="brand" name="brand"
                                placeholder="Enter brand"
                                value="<?php echo htmlspecialchars($_POST['brand'] ?? ''); ?>"
                                required>
                    </div>

                    <div class="form-group">
                        <label for="category">Category</label>

                        <select id="category" name="category" required>
                            <option value="">Select Category</option>
                            <option value="Mouse" <?php echo (($_POST['category'] ?? '') == 'Mouse') ? 'selected' : ''; ?>>
                                Mouse
                            </option>
                            <option value="Keyboard" <?php echo (($_POST['category'] ?? '') == 'Keyboard') ? 'selected' : ''; ?>>
                                Keyboard
                            </option>
                            <option value="Monitor" <?php echo (($_POST['category'] ?? '') == 'Monitor') ? 'selected' : ''; ?>>
                                Monitor
                            </option>
                            <option value="Storage" <?php echo (($_POST['category'] ?? '') == 'Storage') ? 'selected' : ''; ?>>
                                Storage
                            </option>
                            <option value="Other" <?php echo (($_POST['category'] ?? '') == 'Other') ? 'selected' : ''; ?>>
                                Other
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="price">Price (৳)</label>
                        <input type="number" id="price" name="price"
                                placeholder="Enter price"
                                value="<?php echo htmlspecialchars($_POST['price'] ?? ''); ?>"
                                required>
                    </div>

                    <div class="form-group">
                        <label for="stock">Stock Quantity</label>
                        <input type="number" id="stock" name="stock"
                                placeholder="Enter stock"
                                value="<?php echo htmlspecialchars($_POST['stock'] ?? ''); ?>"
                                required>
                    </div>

                    <div class="form-buttons">
                        <button type="submit" class="add-product-btn">
                            Add Product
                        </button>

                        <a href="index.php" class="cancel-btn">
                            Cancel
                        </a>
                    </div>

                </form>

            </div>

        </div>

    </div>

</body>
</html>