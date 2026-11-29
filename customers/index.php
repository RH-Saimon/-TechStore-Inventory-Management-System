<?php
include '../includes/auth.php';
include '../config/db.php';

// Fetch customers
$sql = "SELECT * FROM customers ORDER BY id DESC";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customers | TechStore</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="container">

    <?php include "../includes/sidebar.php"; ?>

    <div class="main-content">

        <?php include "../includes/navbar.php"; ?>

        <div class="header">
            <h1>Customers</h1>
            <p>Manage your store customers</p>
        </div>

        <div class="products-container">

            <?php if (isset($_GET['error'])): ?>

                <?php if ($_GET['error'] == 'customer_has_sales'): ?>
                    <div class="alert alert-danger">
                        This customer cannot be deleted because sales records exist.
                    </div>

                <?php elseif ($_GET['error'] == 'delete_failed'): ?>
                    <div class="alert alert-danger">
                        Failed to delete customer.
                    </div>
                <?php endif; ?>

            <?php endif; ?>


            <?php if (isset($_GET['success']) && $_GET['success'] == 'customer_deleted'): ?>
                <div class="alert alert-success">
                    Customer deleted successfully!
                </div>
            <?php endif; ?>
            <div class="products-header">
                <div>
                    <h2>Customer List</h2>
                    <p>View and manage all your registered customers</p>
                </div>

                <a href="add.php" class="add-product-btn">
                    + Add Customer
                </a>
            </div>

            
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Address</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($result->num_rows > 0): ?>

                        <?php while ($row = $result->fetch_assoc()): ?>

                            <tr>
                                <td><?php echo $row['id']; ?></td>

                                <td>
                                    <?php echo htmlspecialchars($row['customer_name']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['phone']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['email']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['address']); ?>
                                </td>

                                <td>
                                    <a href="edit.php?id=<?php echo $row['id']; ?>" class="edit-btn">Edit</a>

                                    <a href="delete.php?id=<?php echo $row['id']; ?>"
                                    class="delete-btn"
                                    onclick="return confirm('Are you sure you want to delete this customer?');">
                                    Delete
                                    </a>
                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" style="text-align:center;">
                                No customers found.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>
            </table>

        </div>

    </div>

</div>

</body>
</html>