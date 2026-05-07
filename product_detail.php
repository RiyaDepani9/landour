<?php
include("config.php");
include("includes/header.php");

// Get product ID
$id = $_GET['id'];

// Fetch product
$result = mysqli_query($conn, "SELECT * FROM products WHERE id='$id'");
$product = mysqli_fetch_assoc($result);
?>

<section class="product-detail">

    <div class="detail-container">

        <!-- IMAGE -->
        <div class="detail-image">
            <img src="assets/<?php echo $product['image']; ?>" width="100%">
        </div>

        <!-- DETAILS -->
        <div class="detail-info">
            <h2><?php echo $product['name']; ?></h2>
            <p class="price">₹<?php echo $product['price']; ?></p>

            <p class="desc">
                <?php echo $product['description']; ?>
            </p>

            <!-- ADD TO CART FORM -->
            <form method="POST" action="cart.php">
                <input type="hidden" name="id" value="<?php echo $product['id']; ?>">

                <label>Quantity:</label>
                <input type="number" name="qty" value="1" min="1" required>

                <button type="submit" name="add_to_cart" class="btn">
                    Add to Cart
                </button>
            </form>

        </div>

    </div>

</section>

<?php include("includes/footer.php"); ?>