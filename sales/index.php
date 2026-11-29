<?php

include '../includes/auth.php';
include '../config/db.php';

// Get all sales records
$sql = "SELECT 
            sales.id,
            customers.customer_name,
            products.product_name,
            sales.quantity,
            sales.total_price,
            sales.sale_date
        FROM sales
        INNER JOIN customers ON sales.customer_id = customers.id
        INNER JOIN products ON sales.product_id = products.id
        ORDER BY sales.id DESC";

$result = $conn->query($sql);

// Calculate total sales
$total_query = "SELECT SUM(total_price) AS total_sales FROM sales";
$total_result = $conn->query($total_query);
$total_sales = $total_result->fetch_assoc()['total_sales'] ?? 0;
?>

<div class="container">

    <?php include '../includes/sidebar.php'; ?>

    <div class="main-content">

        <?php include '../includes/navbar.php'; ?>

        <!-- তোমার Sales History content এখানে থাকবে -->

    <div class="main-content">

        <div class="content-header">
            <div>
                <h2>Sales History</h2>
                <p>View all recorded sales transactions</p>
            </div>

            <a href="add.php" class="btn btn-primary">
                + Add New Sale
            </a>
        </div>

        <div class="sales-total-card">

            <div>
                <p style="color: #64748b; margin: 0;">Total Revenue</p>

                <h3>
                    ৳<?php echo number_format($total_sales, 2); ?>
                </h3>
            </div>

            <div class="sales-total-icon">
                💰
            </div>

        </div>

        <div class="sales-history-card">

            <div class="sales-history-heading">
                <h3>Transaction History</h3>
                <p>All completed sales are listed below.</p>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Sale ID</th>
                            <th>Customer</th>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Total Price</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if ($result && $result->num_rows > 0): ?>

                            <?php while ($sale = $result->fetch_assoc()): ?>

                                <tr>
                                    <td>#<?php echo $sale['id']; ?></td>
                                    <td><?php echo htmlspecialchars($sale['customer_name']); ?></td>
                                    <td><?php echo htmlspecialchars($sale['product_name']); ?></td>
                                    <td><?php echo $sale['quantity']; ?></td>
                                    <td class="sale-price">
                                        ৳<?php echo number_format($sale['total_price'], 2); ?>
                                    </td>
                                    <td>
                                        <?php echo date('d M Y', strtotime($sale['sale_date'])); ?>
                                    </td>
                                </tr>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="6" style="text-align:center;">
                                    No sales records found.
                                </td>
                            </tr>

                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>

    </div>
</div>  