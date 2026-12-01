<?php
include '../config/db.php';
include '../includes/auth.php';

$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? '';

$sql = "SELECT * FROM orders WHERE 1=1";
$params = [];
$types = "";

if (!empty($search)) {
    $sql .= " AND (id LIKE ? OR customer_name LIKE ?)";
    
    $searchTerm = "%" . $search . "%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $types .= "ss";
}

if (!empty($status)) {
    $sql .= " AND order_status = ?";
    
    $params[] = $status;
    $types .= "s";
}

$sql .= " ORDER BY id DESC";

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Orders | TechStore Admin</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="container">

        <?php include "../includes/sidebar.php"; ?>

        <div class="main-content">

            <?php include "../includes/navbar.php"; ?>

            <div class="orders-page">

                <div class="orders-header">
                    <div>
                        <h1>Customer Orders</h1>
                        <p>Manage customer orders from your store.</p>
                    </div>
                </div>

                <form method="GET" action="index.php" class="orders-toolbar">

                    <div class="orders-search">
                        <input 
                            type="text" 
                            name="search" 
                            placeholder="Search order ID or customer..."
                            value="<?php echo htmlspecialchars($search); ?>"
                        >
                    </div>

                    <div class="orders-filter">
                        <select name="status">
                            <option value="">All Status</option>

                            <option value="Pending" <?php if($status == 'Pending') echo 'selected'; ?>>
                                Pending
                            </option>

                            <option value="Confirmed" <?php if($status == 'Confirmed') echo 'selected'; ?>>
                                Confirmed
                            </option>

                            <option value="Processing" <?php if($status == 'Processing') echo 'selected'; ?>>
                                Processing
                            </option>

                            <option value="Shipped" <?php if($status == 'Shipped') echo 'selected'; ?>>
                                Shipped
                            </option>

                            <option value="Delivered" <?php if($status == 'Delivered') echo 'selected'; ?>>
                                Delivered
                            </option>

                            <option value="Cancelled" <?php if($status == 'Cancelled') echo 'selected'; ?>>
                                Cancelled
                            </option>
                        </select>

                        <button type="submit" class="search-btn">Search</button>
                        
                    </div>

                </form>

                <div class="orders-table-container">

                <table class="orders-table">

                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Phone</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if ($result && $result->num_rows > 0): ?>

                            <?php while ($order = $result->fetch_assoc()): ?>

                                <tr>
                                    <td>#<?php echo (int)$order['id']; ?></td>

                                    <td>
                                        <?php echo htmlspecialchars($order['customer_name']); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($order['phone']); ?>
                                    </td>

                                    <td>
                                        <?php echo date('d M Y', strtotime($order['order_date'])); ?>
                                    </td>

                                    <td>
                                        ৳<?php echo number_format($order['total_amount'], 2); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($order['payment_method']); ?>
                                    </td>

                                   <td>
                                        <span class="status-badge status-<?php echo strtolower($order['order_status']); ?>">
                                            <?php echo htmlspecialchars($order['order_status']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <a href="details.php?id=<?php echo (int)$order['id']; ?>"
                                        class="view-btn">
                                            View Details
                                        </a>
                                    </td>
                                </tr>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="7">No orders found.</td>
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