<?php

include '../includes/auth.php';
include '../config/db.php';

require_once '../includes/low_stock_mail.php';
require_once '../includes/order_confirmation_mail.php';

$message = "";
$error = "";

// Get customers
$customer_query = "SELECT * FROM customers ORDER BY customer_name ASC";
$customers = $conn->query($customer_query);

// Get products with available stock
$product_query = "SELECT * FROM products WHERE stock > 0 ORDER BY product_name ASC";
$products = $conn->query($product_query);

// Handle sale submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $customer_id = (int)$_POST['customer_id'];
    $product_id = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'];

    if ($customer_id <= 0 || $product_id <= 0 || $quantity <= 0) {
        $error = "Please provide valid information.";
    } else {

        // Get product information
        $sql = "SELECT product_name, price, stock FROM products WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $product = $result->fetch_assoc();

        // Get customer information
        $sql = "SELECT customer_name, email FROM customers WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $customer_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $customer = $result->fetch_assoc();

        if (!$product || !$customer) {
            $error = "Customer or product not found.";
        } elseif ($quantity > $product['stock']) {
            $error = "Insufficient stock available!";
        } else {

            $total_price = $product['price'] * $quantity;

            $conn->begin_transaction();

            try {

                // Insert sale record
                $sql = "INSERT INTO sales (customer_id, product_id, quantity, total_price)
                        VALUES (?, ?, ?, ?)";

                $stmt = $conn->prepare($sql);
                $stmt->bind_param("iiid", $customer_id, $product_id, $quantity, $total_price);
                $stmt->execute();

                // Reduce product stock
                $sql = "UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("iii", $quantity, $product_id, $quantity);
                $stmt->execute();

                if ($stmt->affected_rows == 0) {
                    throw new Exception("Stock update failed.");
                }

                // Commit transaction
                $conn->commit();

                // Send order confirmation email
                sendOrderConfirmationEmail(
                    $customer['email'],
                    $customer['customer_name'],
                    $product['product_name'],
                    $quantity,
                    $total_price
                );

                // Send low stock alert if remaining stock is low
                $remaining_stock = $product['stock'] - $quantity;

                if ($remaining_stock <= 5) {
                    sendLowStockEmail(
                        $product['product_name'],
                        '',
                        $remaining_stock
                    );
                }

                header("Location: index.php");
                exit();

            } catch (Exception $e) {

                if ($conn->errno) {
                    $conn->rollback();
                }

                error_log("Sale processing error: " . $e->getMessage());
                $error = "Sale failed. Please try again.";
            }
        }
    }
}
?>
<div class="container">

    <?php include '../includes/sidebar.php'; ?>

    <div class="main-content">

        <?php include '../includes/navbar.php'; ?>

    <div class="content-header">
        <h2>Add New Sale</h2>
        <p>Record a new product sale</p>
    </div>

    <?php if ($error != ""): ?>
        <div class="alert alert-danger">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

        <div class="sale-form-card">

        <div class="sale-form-heading">
            <h3>Sale Information</h3>
            <p>Fill in the details below to complete a sale.</p>
        </div>

        <form method="POST">

            <div class="form-group">
                <label>Customer</label>

                <select name="customer_id" required>
                    <option value="">Select Customer</option>

                    <?php while ($customer = $customers->fetch_assoc()): ?>
                        <option value="<?php echo $customer['id']; ?>">
                            <?php echo htmlspecialchars($customer['customer_name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Product</label>

                <select name="product_id" required>
                    <option value="">Select Product</option>

                    <?php while ($product = $products->fetch_assoc()): ?>
                        <option value="<?php echo $product['id']; ?>">
                            <?php echo htmlspecialchars($product['product_name']); ?>
                            - ৳<?php echo number_format($product['price'], 2); ?>
                            (Stock: <?php echo $product['stock']; ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Quantity</label>
                <input type="number" name="quantity" min="1" placeholder="Enter quantity" required>
            </div>

            <div class="sale-form-actions">
                <button type="submit" class="btn btn-primary">
                    Confirm Sale
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Cancel
                </a>
            </div>

        </form>

    </div>

</div>