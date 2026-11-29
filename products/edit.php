<?php

include '../includes/auth.php';

include '../config/db.php';

$id = $_GET['id'];

$sql = "SELECT * FROM products WHERE id = $id";
$result = $conn->query($sql);

$product = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $product_name = trim($_POST['product_name']);
    $brand = trim($_POST['brand']);
    $category = $_POST['category'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $sql = "UPDATE products SET
        product_name = ?,
        brand = ?,
        category = ?,
        price = ?,
        stock = ?
        WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssdii",
        $product_name,
        $brand,
        $category,
        $price,
        $stock,
        $id
    );

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error updating product: " . $conn->error;
    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Product | TechStore</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="container">

        <?php include '../includes/sidebar.php'; ?>

        <div class="main-content">

            <?php include '../includes/navbar.php'; ?>

            <div class="header">
                <h1>Edit Product</h1>
                <p>Update product information</p>
            </div>

            <div class="product-form-container">

                <form action="" method="POST">

                    <div class="form-group">
                        <label for="product_name">Product Name</label>
                        <input type="text" id="product_name" name="product_name"
                            value="<?php echo htmlspecialchars($product['product_name']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="brand">Brand</label>
                        <input type="text" id="brand" name="brand"
                            value="<?php echo htmlspecialchars($product['brand']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="category">Category</label>

                        <select id="category" name="category" required>
                            <option value="Mouse" <?php if($product['category']=="Mouse") echo "selected"; ?>>Mouse</option>
                            <option value="Keyboard" <?php if($product['category']=="Keyboard") echo "selected"; ?>>Keyboard</option>
                            <option value="Monitor" <?php if($product['category']=="Monitor") echo "selected"; ?>>Monitor</option>
                            <option value="Storage" <?php if($product['category']=="Storage") echo "selected"; ?>>Storage</option>
                            <option value="Other" <?php if($product['category']=="Other") echo "selected"; ?>>Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="price">Price (৳)</label>

                        <input type="number" id="price" name="price"
                            value="<?php echo htmlspecialchars($product['price']); ?>"
                            min="0" step="0.01" required>
                    </div>

                    <div class="form-group">
                        <label for="stock">Stock Quantity</label>

                        <input type="number" id="stock" name="stock"
                            value="<?php echo htmlspecialchars($product['stock']); ?>"
                            min="0" required>
                    </div>

                    <div class="form-buttons">
                        <button type="submit" class="add-product-btn">
                            Update Product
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