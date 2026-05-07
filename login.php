<?php
// Start session FIRST (VERY IMPORTANT)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("config.php");

$error = "";

// Handle login
if (isset($_POST['login'])) {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if ($result && mysqli_num_rows($result) > 0) {

        $user = mysqli_fetch_assoc($result);

        // Verify password
        if (password_verify($password, $user['password'])) {

            $_SESSION['user'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            // Redirect based on role
            if ($user['role'] === 'admin') {
                header("Location: admin.php");
                exit();
            } else {
                header("Location: index.php");
                exit();
            }

        } else {
            $error = "Invalid password!";
        }

    } else {
        $error = "User not found!";
    }
}
?>

<?php include("includes/header.php"); ?>

<div class="auth-container">
    <form method="POST" class="auth-box">
        <h2>Login</h2>

        <!-- ERROR MESSAGE -->
        <?php if (!empty($error)) : ?>
            <p style="color:red;"><?php echo $error; ?></p>
        <?php endif; ?>

        <input type="email" name="email" placeholder="Enter Email" required>
        <input type="password" name="password" placeholder="Enter Password" required>

        <button type="submit" name="login">Login</button>

        <p>Don't have an account? <a href="register.php">Register</a></p>
    </form>
</div>

<?php include("includes/footer.php"); ?>