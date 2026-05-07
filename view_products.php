<?php
session_start();
include("config.php");

if($_SESSION['role'] != 'admin'){
    header("Location: login.php");
}

$result = mysqli_query($conn, "SELECT * FROM products");
?>

<?php include("admin_header.php"); ?>

<div class="admin-container">
    <h2>All Products</h2>

    <div class="products">
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="product-card">
                <img src="assets/<?php echo $row['image']; ?>" width="100%">
                <h3><?php echo $row['name']; ?></h3>
                <p>₹<?php echo $row['price']; ?></p>
                <p><?php echo $row['category']; ?></p>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include("admin_footer.php"); ?>