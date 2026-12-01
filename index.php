<?php

include 'config/db.php';

include 'includes/auth.php';

// Total Products
$product_query = "SELECT COUNT(*) AS total FROM products";
$product_result = $conn->query($product_query);
$total_products = $product_result->fetch_assoc()['total'];

// Total Stock
$stock_query = "SELECT SUM(stock) AS total_stock FROM products";
$stock_result = $conn->query($stock_query);
$total_stock = $stock_result->fetch_assoc()['total_stock'] ?? 0;

// Inventory Value
$value_query = "SELECT SUM(price * stock) AS total_value FROM products";
$value_result = $conn->query($value_query);
$total_value = $value_result->fetch_assoc()['total_value'] ?? 0;

// Low Stock
$low_stock_query = "SELECT COUNT(*) AS low_stock FROM products WHERE stock <= 5";
$low_stock_result = $conn->query($low_stock_query);
$low_stock = $low_stock_result->fetch_assoc()['low_stock'];

// Low Stock Products List
$low_stock_products_query = "SELECT * FROM products WHERE stock <= 5 ORDER BY stock ASC";
$low_stock_products_result = $conn->query($low_stock_products_query);

// Total Customers
$customer_query = "SELECT COUNT(*) AS total FROM customers";
$customer_result = $conn->query($customer_query);
$total_customers = $customer_result->fetch_assoc()['total'];

// Total Sales Amount
$sales_query = "SELECT SUM(total_price) AS total_sales FROM sales";
$sales_result = $conn->query($sales_query);
$total_sales = $sales_result->fetch_assoc()['total_sales'] ?? 0;

// Total Orders
$orders_query = "SELECT COUNT(*) AS total_orders FROM orders";
$orders_result = $conn->query($orders_query);
$total_orders = $orders_result->fetch_assoc()['total_orders'] ?? 0;

// Pending Orders
$pending_orders_query = "SELECT COUNT(*) AS pending_orders FROM orders WHERE order_status = 'Pending'";
$pending_orders_result = $conn->query($pending_orders_query);
$pending_orders = $pending_orders_result->fetch_assoc()['pending_orders'] ?? 0;

// Sales Trend - Last 7 Days (Including Zero Sales Days)
$chart_sales_query = "
    SELECT 
        calendar.sale_day,
        COALESCE(SUM(s.total_price), 0) AS daily_sales
    FROM (
        SELECT CURDATE() - INTERVAL 6 DAY AS sale_day
        UNION SELECT CURDATE() - INTERVAL 5 DAY
        UNION SELECT CURDATE() - INTERVAL 4 DAY
        UNION SELECT CURDATE() - INTERVAL 3 DAY
        UNION SELECT CURDATE() - INTERVAL 2 DAY
        UNION SELECT CURDATE() - INTERVAL 1 DAY
        UNION SELECT CURDATE()
    ) AS calendar
    LEFT JOIN sales s ON DATE(s.sale_date) = calendar.sale_day
    GROUP BY calendar.sale_day
    ORDER BY calendar.sale_day ASC
";

$chart_sales_result = $conn->query($chart_sales_query);

// Top Selling Products
$top_products_query = "
    SELECT 
        products.product_name,
        SUM(sales.quantity) AS total_sold
    FROM sales
    JOIN products ON sales.product_id = products.id
    GROUP BY products.id, products.product_name
    ORDER BY total_sold DESC
    LIMIT 5
";

$top_products_result = $conn->query($top_products_query);

// Recent Sales
$recent_sales_query = "SELECT 
                            customers.customer_name,
                            products.product_name,
                            sales.quantity,
                            sales.total_price,
                            sales.sale_date
                       FROM sales
                       JOIN customers ON sales.customer_id = customers.id
                       JOIN products ON sales.product_id = products.id
                       ORDER BY sales.id DESC
                       LIMIT 5";

$recent_sales_result = $conn->query($recent_sales_query);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechStore Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

    <div class="container">

        <?php include "includes/sidebar.php"; ?>

        <!-- Main Content -->
        <div class="main-content">

            <?php include "includes/navbar.php"; ?>

            <div class="dashboard-welcome">
                <div>
                    <h1>Welcome back, Admin</h1>
                    <p>Here's what's happening with your store today.</p>
                </div>

                <div class="dashboard-date">
                    <?php echo date('d M Y'); ?>
                </div>
            </div>

            <!-- Dashboard Statistics -->
            <div class="dashboard-stats">

                <a href="products/index.php" class="stat-card products-card">
                    <div class="stat-info">
                        <span class="stat-title">Total Products</span>
                        <h2><?php echo $total_products; ?></h2>
                        <p>Products in inventory</p>
                    </div>
                    <div class="stat-icon">
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="m21 8-9-5-9 5 9 5 9-5Z"/>
                            <path d="M3 8v8l9 5 9-5V8"/>
                            <path d="M12 13v8"/>
                            <path d="m7.5 5.5 9 5"/>
                        </svg>
                    </div>
                </a>

                <a href="customers/index.php" class="stat-card customers-card">
                    <div class="stat-info">
                        <span class="stat-title">Total Customers</span>
                        <h2><?php echo $total_customers; ?></h2>
                        <p>Registered customers</p>
                    </div>
                    <div class="stat-icon">
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="10" cy="7" r="4"/>
                            <path d="M20 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>
                </a>

                <a href="sales/index.php" class="stat-card sales-card">
                    <div class="stat-info">
                        <span class="stat-title">Total Sales</span>
                        <h2>৳<?php echo number_format($total_sales, 2); ?></h2>
                        <p>Total revenue generated</p>
                    </div>
                    <div class="stat-icon">
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 3v18h18"/>
                            <path d="m7 14 4-4 4 4 5-7"/>
                            <path d="M17 7h3v3"/>
                        </svg>
                    </div>
                </a>

                <a href="products/index.php" class="stat-card stock-card">
                    <div class="stat-info">
                        <span class="stat-title">Stock Available</span>
                        <h2><?php echo $total_stock; ?></h2>
                        <p>Total units in stock</p>
                    </div>
                    <div class="stat-icon">
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="9" cy="21" r="1"/>
                            <circle cx="20" cy="21" r="1"/>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                        </svg>
                    </div>
                </a>

                <a href="products/index.php" class="stat-card inventory-card">
                    <div class="stat-info">
                        <span class="stat-title">Inventory Value</span>
                        <h2>৳<?php echo number_format($total_value, 2); ?></h2>
                        <p>Total stock worth</p>
                    </div>
                    <div class="stat-icon">
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="5" width="20" height="14" rx="2"/>
                            <path d="M2 10h20"/>
                            <path d="M16 15h2"/>
                        </svg>
                    </div>
                </a>

                <a href="orders/index.php" class="stat-card orders-card">
                    <div class="stat-info">
                        <span class="stat-title">Total Orders</span>
                        <h2><?php echo $total_orders; ?></h2>
                        <p>Orders received from store</p>
                    </div>

                    <div class="stat-icon">
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="16" rx="2"/>
                            <path d="M7 8h10"/>
                            <path d="M7 12h10"/>
                            <path d="M7 16h6"/>
                        </svg>
                    </div>
                </a>

                <a href="orders/index.php" class="stat-card pending-orders-card">
                    <div class="stat-info">
                        <span class="stat-title">Pending Orders</span>
                        <h2><?php echo $pending_orders; ?></h2>
                        <p>Orders awaiting confirmation</p>
                    </div>

                    <div class="stat-icon">
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 7v5l3 2"/>
                        </svg>
                    </div>
                </a>

            </div>

                <div class="recent-sales">

                    <h2>Low Stock Alert</h2>

                        <?php if ($low_stock_products_result->num_rows > 0): ?>

                        <table class="low-stock-table">
                            <thead>
                                <tr>
                                    <th>Product Name</th>
                                    <th>Brand</th>
                                    <th>Stock</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php while ($row = $low_stock_products_result->fetch_assoc()): ?>

                                    <tr>
                                        <td>
                                            <?php echo htmlspecialchars($row['product_name']); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($row['brand']); ?>
                                        </td>

                                        <td>
                                            <strong class="stock-count">
                                                <?php echo (int)$row['stock']; ?>
                                            </strong>
                                            <span class="stock-unit">units</span>
                                        </td>

                                        <td>
                                            <?php if ((int)$row['stock'] === 0): ?>

                                                <span class="stock-badge out-stock">
                                                    Out of Stock
                                                </span>

                                            <?php else: ?>

                                                <span class="stock-badge low-stock">
                                                    Low Stock
                                                </span>

                                            <?php endif; ?>
                                        </td>

                                        <td>
                                            <a href="/Techstore/products/edit.php?id=<?php echo (int)$row['id']; ?>"
                                            class="btn-restock">
                                                Restock
                                            </a>
                                        </td>
                                    </tr>

                                <?php endwhile; ?>
                            </tbody>
                        </table>

                        <?php else: ?>

                            <p>No low-stock products found.</p>

                        <?php endif; ?>

                </div>

                <div class="recent-sales">

                    <div class="section-header">
                        <h2>Recent Sales</h2>

                        <a href="sales/index.php" class="view-all-btn">View All</a>
                    </div>

                    <table>
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Customer</th>
                                <th>Price</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if ($recent_sales_result && $recent_sales_result->num_rows > 0): ?>

                                <?php while ($sale = $recent_sales_result->fetch_assoc()): ?>

                                    <tr>
                                        <td>
                                            <?php echo htmlspecialchars($sale['product_name']); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($sale['customer_name']); ?>
                                        </td>

                                        <td>
                                            ৳<?php echo number_format($sale['total_price'], 2); ?>
                                        </td>

                                        <td>
                                            <?php echo date('d M Y', strtotime($sale['sale_date'])); ?>
                                        </td>

                                        <td>
                                            <span class="status completed">Completed</span>
                                        </td>
                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="5" style="text-align:center;">
                                        No recent sales found.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>
                    </table>

                </div>
                <div class="dashboard-charts">

                    <div class="chart-card">
                        <h3>Sales Trend</h3>
                        <p>Last 7 days sales overview</p>
                        <canvas id="salesChart"></canvas>
                    </div>

                    <div class="chart-card">
                        <h3>Top Selling Products</h3>
                        <p>Best selling products overview</p>
                        <canvas id="productsChart"></canvas>
                    </div>

                </div>

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const salesLabels = [
            <?php
            $labels = [];
            $salesData = [];

            while ($row = $chart_sales_result->fetch_assoc()) {
                $labels[] = "'" . date('d M', strtotime($row['sale_day'])) . "'";
                $salesData[] = (float)$row['daily_sales'];
            }

            echo implode(',', $labels);
            ?>
        ];

        const salesData = [
            <?php echo implode(',', $salesData); ?>
        ];
    </script>

    <script>
        const salesCtx = document.getElementById('salesChart');

        new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: salesLabels,
                datasets: [{
                    label: 'Daily Sales (৳)',
                    data: salesData,
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.10)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointBackgroundColor: '#3b82f6',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Sales: ৳' + context.parsed.y.toLocaleString();
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '৳' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });
        </script>

        <script>
            const productLabels = [
                <?php
                $productLabels = [];
                $productData = [];

                while ($row = $top_products_result->fetch_assoc()) {
                    $productLabels[] = "'" . addslashes($row['product_name']) . "'";
                    $productData[] = (int)$row['total_sold'];
                }

                echo implode(',', $productLabels);
                ?>
            ];

            const productData = [
                <?php echo implode(',', $productData); ?>
            ];
        </script>

        <script>
            const productsCtx = document.getElementById('productsChart');

            new Chart(productsCtx, {
                type: 'bar',
                data: {
                    labels: productLabels,
                    datasets: [{
                        label: 'Units Sold',
                        data: productData,
                        backgroundColor: [
                            '#3b82f6',
                            '#06b6d4',
                            '#10b981',
                            '#f59e0b',
                            '#8b5cf6'
                        ],
                        borderRadius: 6,
                        barThickness: 35
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return 'Sold: ' + context.parsed.y + ' units';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        </script>

</body>
</html>