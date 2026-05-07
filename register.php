<?php 
include("config.php"); 
include("includes/header.php");
?>

<?php
if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    mysqli_query($conn, "INSERT INTO users(name,email,password,role)
    VALUES('$name','$email','$password','$role')");

    header("Location: login.php");
}
?>

<div class="auth-container">
    <form method="POST" class="auth-box">
        <h2>Register</h2>

        <input type="text" name="name" placeholder="Enter Name" required>
        <input type="email" name="email" placeholder="Enter Email" required>
        <input type="password" name="password" placeholder="Enter Password" required>

        <!-- ROLE SELECT -->
        <select name="role" required>
            <option value="">Select Role</option>
            <option value="user">User</option>
            <option value="admin">Admin</option>
        </select>

        <button name="register">Register</button>

        <p>Already have an account? <a href="login.php">Login</a></p>
    </form>
</div>

<?php include("includes/footer.php"); ?>