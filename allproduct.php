<?php
include("config.php");
include("includes/header.php");

// ✅ ADD THIS QUERY (VERY IMPORTANT)
$result = mysqli_query($conn, "SELECT * FROM products");
?>

<section class="category">
    <h2>All Products</h2>

    <div class="products">

        <?php if($result && mysqli_num_rows($result) > 0): ?>

            <?php while($row = mysqli_fetch_assoc($result)): ?>
                <div class="product-card">
                    <img src="assets/<?php echo $row['image']; ?>" width="100%">
                    <h3><?php echo $row['name']; ?></h3>
                    <p>₹<?php echo $row['price']; ?></p>
                    <p><?php echo $row['category']; ?></p>
<a href="product_detail.php?id=<?php echo $row['id']; ?>" class="btn">
        View Details
    </a>
                </div>
            <?php endwhile; ?>

        <?php else: ?>
            <p>No products found</p>
        <?php endif; ?>

    </div>
</section>

<?php include("includes/footer.php"); ?>