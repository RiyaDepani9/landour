<?php
include("config.php");
include("includes/header.php");

$result = mysqli_query($conn, "SELECT * FROM products WHERE category='hampers'");
?>

<section class="category">
    <h2>Gift Hampers</h2>

    <div class="products">
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="product-card">
                <img src="assets/<?php echo $row['image']; ?>" width="100%">
                <h3><?php echo $row['name']; ?></h3>
                <p>₹<?php echo $row['price']; ?></p>
<a href="product_detail.php?id=<?php echo $row['id']; ?>" class="btn">
        View Details
    </a>
            </div>
        <?php endwhile; ?>
    </div>
</section>

<?php include("includes/footer.php"); ?>