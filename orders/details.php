<?php
include '../config/db.php';
include '../includes/auth.php';

// Get Order ID
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($order_id <= 0) {
    header("Location: index.php");
    exit();
}

// Fetch Order Information
$sql = "SELECT * FROM orders WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $order_id);
$stmt->execute();

$order_result = $stmt->get_result();
$order = $order_result->fetch_assoc();

if (!$order) {
    die("Order not found.");
}

// Fetch Ordered Products
$sql = "SELECT * FROM order_items WHERE order_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $order_id);
$stmt->execute();

$items_result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Order Details | TechStore Admin</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">

    <?php include "../includes/sidebar.php"; ?>

    <div class="main-content">

        <?php include "../includes/navbar.php"; ?>

        <div class="details-header">
            <div>
                <h1>Order #<?php echo (int)$order['id']; ?></h1>
                <p>Complete information about this customer order.</p>
            </div>

            <a href="index.php" class="btn back-btn">← Back to Orders</a>
        </div>

        <!-- Customer Information -->

        <div class="details-card customer-card">

            <h2>Customer Information</h2>

            <div class="customer-info-grid">

                <div class="info-item">
                    <span class="info-label">Customer Name</span>
                    <span class="info-value">
                        <?php echo htmlspecialchars($order['customer_name']); ?>
                    </span>
                </div>

                <div class="info-item">
                    <span class="info-label">Phone Number</span>
                    <span class="info-value">
                        <?php echo htmlspecialchars($order['phone']); ?>
                    </span>
                </div>

                <div class="info-item full-width">
                    <span class="info-label">Delivery Address</span>
                    <span class="info-value">
                        <?php echo htmlspecialchars($order['address']); ?>
                    </span>
                </div>

                <div class="info-item">
                    <span class="info-label">Order Date</span>
                    <span class="info-value">
                        <?php echo date('d M Y, h:i A', strtotime($order['order_date'])); ?>
                    </span>
                </div>

                <div class="info-item">
                    <span class="info-label">Payment Method</span>
                    <span class="info-value">
                        <?php echo htmlspecialchars($order['payment_method']); ?>
                    </span>
                </div>

                <div class="info-item">
                    <span class="info-label">Order Status</span>
                    <span class="info-value">
                        <?php echo htmlspecialchars($order['order_status']); ?>
                    </span>
                </div>

            </div>

            <div class="status-update-section">

                <h2>Update Order Status</h2>

                <form action="update_status.php" method="POST" class="status-update-form">

                    <input type="hidden" name="order_id"
                        value="<?php echo (int)$order['id']; ?>">

                    <div class="status-form-group">
                        <label for="order_status">Order Status</label>

                        <select name="order_status" id="order_status">
                            <option value="Pending" <?php if($order['order_status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                            <option value="Confirmed" <?php if($order['order_status'] == 'Confirmed') echo 'selected'; ?>>Confirmed</option>
                            <option value="Processing" <?php if($order['order_status'] == 'Processing') echo 'selected'; ?>>Processing</option>
                            <option value="Shipped" <?php if($order['order_status'] == 'Shipped') echo 'selected'; ?>>Shipped</option>
                            <option value="Delivered" <?php if($order['order_status'] == 'Delivered') echo 'selected'; ?>>Delivered</option>
                            <option value="Cancelled" <?php if($order['order_status'] == 'Cancelled') echo 'selected'; ?>>Cancelled</option>
                        </select>
                    </div>

                    <a href="invoice.php?id=<?php echo $order_id; ?>" target="_blank" class="btn btn-primary">
                        Download Invoice PDF
                    </a>

                    <button type="submit" class="update-status-btn">
                        Update Status
                    </button>

                </form>

            </div>

        </div>

        <!-- Product Information -->

        <div class="details-card products-card">

            <h2>Ordered Products</h2>

            <table>

                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>

                    <?php while ($item = $items_result->fetch_assoc()): ?>

                    <tr>

                        <td><?php echo htmlspecialchars($item['product_name']); ?></td>

                        <td>৳<?php echo number_format($item['price'], 2); ?></td>

                        <td><?php echo (int)$item['quantity']; ?></td>

                        <td>৳<?php echo number_format($item['subtotal'], 2); ?></td>

                    </tr>

                    <?php endwhile; ?>

                </tbody>

            </table>

            <h3>
                Total Amount: ৳<?php echo number_format($order['total_amount'], 2); ?>
            </h3>

        </div>

        <a href="index.php" class="btn">
            ← Back to Orders
        </a>

    </div>

</div>

</body>
</html>