<?php
session_start();
include 'config/db.php';

// Only logged-in admins can create new accounts
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validate input
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = "All fields are required.";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    }
    elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters long.";
    }
    elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    }
    else {

        // Check if username or email already exists
        $check_sql = "SELECT id FROM users WHERE username = ? OR email = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("ss", $username, $email);
        $check_stmt->execute();

        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows > 0) {
            $error = "Username or email already exists.";
        }
        else {

            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert new admin
            $insert_sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
            $insert_stmt = $conn->prepare($insert_sql);
            $insert_stmt->bind_param("sss", $username, $email, $hashed_password);

            if ($insert_stmt->execute()) {
                $success = "Admin account created successfully!";
            }
            else {
                $error = "Something went wrong. Please try again.";
            }

            $insert_stmt->close();
        }

        $check_stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | TechStore</title>

    <link rel="stylesheet" href="/Techstore/assets/css/login.css">
</head>

<body class="login-page">

<main class="login-wrap">

    <div class="login-card">

        <div class="login-brand">
            <h1>TechStore</h1>
        </div>

        <h2 class="login-title">Create Admin Account</h2>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($success); ?>
            </div>

            <div style="text-align:center; margin-top:15px;">
                <a href="index.php" style="text-decoration:none; color:#2563eb; font-weight:600;">
                    ← Back to Dashboard
                </a>
            </div>
        <?php endif; ?>

        <form method="POST" autocomplete="on">

            <div class="form-group">
                <label for="username">Username</label>
                <div class="input-wrap">
                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Enter username"
                        required
                    >
                </div>
            </div>

            <div class="form-group">
                <label for="email">Email</label>

                <div class="input-wrap">
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter email address"
                        autocomplete="email"
                        required
                    >
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrap">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Create password"
                        minlength="8"
                        required
                    >
                    <button type="button" class="toggle-password" onclick="togglePassword('password', this)">
                        👁
                    </button>
                </div>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <div class="input-wrap">
                    <input
                        type="password"
                        id="confirm_password"
                        name="confirm_password"
                        placeholder="Confirm password"
                        required
                    >
                    <button type="button" class="toggle-password" onclick="togglePassword('confirm_password', this)">
                        👁
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                Create Account
            </button>

        </form>

        <p style="text-align:center; margin-top:20px;">
            Already have an account?
            <a href="admin_login.php">Sign in</a>
        </p>

    </div>

    <p class="login-footer">
        &copy; <?php echo date('Y'); ?> TechStore. All rights reserved.
    </p>

</main>

<script>
function togglePassword(id, button) {
    const input = document.getElementById(id);

    if (input.type === "password") {
        input.type = "text";
        button.textContent = "🙈";
    } else {
        input.type = "password";
        button.textContent = "👁";
    }
}
</script>

</body>
</html>