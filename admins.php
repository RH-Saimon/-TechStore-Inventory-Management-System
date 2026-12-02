<?php
session_start();
include 'config/db.php';

// Login protection
if (!isset($_SESSION['user_id'])) {
    header("Location: admin_login.php");
    exit();
}

$error = "";
$success = "";

// Delete admin
if (isset($_GET['delete'])) {

    $delete_id = (int)$_GET['delete'];

    // Prevent deleting own account
    if ($delete_id == $_SESSION['user_id']) {
        $error = "You cannot delete your own account.";
    } else {

        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $delete_id);

        if ($stmt->execute()) {
            $success = "Admin deleted successfully.";
        } else {
            $error = "Failed to delete admin.";
        }

        $stmt->close();
    }
}

// Fetch admins
$result = $conn->query("SELECT id, username, email, created_at FROM users ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Management | TechStore</title>

    <link rel="stylesheet" href="/Techstore/assets/css/style.css">
</head>

<body>

<div class="container">

    <?php include "includes/sidebar.php"; ?>

    <div class="main-content">

        <?php include "includes/navbar.php"; ?>

    <h1>Admin Management</h1>
    <p>Manage your system administrators.</p>

    <?php if ($error): ?>
        <div class="alert alert-danger">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($success); ?>
        </div>
    <?php endif; ?>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Created At</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php while ($admin = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $admin['id']; ?></td>
                        <td><?php echo htmlspecialchars($admin['username']); ?></td>
                        <td><?php echo htmlspecialchars($admin['email']); ?></td>
                        <td><?php echo htmlspecialchars($admin['created_at']); ?></td>
                        <td>
                            <?php if ($admin['id'] == $_SESSION['user_id']): ?>
                                <span>Current Admin</span>
                            <?php else: ?>
                                <a href="admins.php?delete=<?php echo $admin['id']; ?>"
                                   onclick="return confirm('Are you sure you want to delete this admin?');"
                                   style="color:red; text-decoration:none;">
                                    Delete
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    </div>

</div>

</body>
</html>