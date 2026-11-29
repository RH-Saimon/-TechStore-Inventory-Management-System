<?php
include '../includes/auth.php';
include '../config/db.php';

$id = $_GET['id'] ?? 0;

// Fetch customer
$sql = "SELECT * FROM customers WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$customer = $result->fetch_assoc();

if (!$customer) {
    die("Customer not found!");
}

// Update customer
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = trim($_POST['customer_name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);

    $sql = "UPDATE customers 
            SET customer_name = ?, phone = ?, email = ?, address = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssi", $name, $phone, $email, $address, $id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Customer | TechStore</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="container">

    <?php include "../includes/sidebar.php"; ?>

    <div class="main-content">

        <?php include "../includes/navbar.php"; ?>

        <div class="header">
            <h1>Edit Customer</h1>
            <p>Update customer information</p>
        </div>

        <div class="form-container">

            <form method="POST">

                <div class="form-group">
                    <label>Customer Name</label>
                    <input type="text" name="customer_name"
                   value="<?php echo htmlspecialchars($customer['customer_name']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="phone"
                   value="<?php echo htmlspecialchars($customer['phone']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email"
                   value="<?php echo htmlspecialchars($customer['email']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Address</label>
                    <textarea name="address" required><?php echo htmlspecialchars($customer['address']); ?></textarea>
                </div>

                <button type="submit" class="submit-btn">Update Customer</button>

                <a href="index.php" class="cancel-btn">Cancel</a>

            </form>

        </div>

    </div>

</div>

</body>
</html>