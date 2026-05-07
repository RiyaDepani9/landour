<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("includes/header.php");
?>

<section class="category">
    <h2>Your Cart</h2>

    <div class="products">

        <?php 
        $total = 0;

        if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])): 
        ?>

            <?php foreach($_SESSION['cart'] as $id => $item): 
                $subtotal = $item['price'] * $item['qty'];
                $total += $subtotal;
            ?>
                <div class="product-card">

                    <!-- ❌ REMOVE BUTTON -->
                    <a href="remove_cart.php?id=<?php echo $id; ?>" class="remove-btn">❌</a>

                    <img src="assets/<?php echo $item['image']; ?>" width="100%">
                    
                    <h3><?php echo $item['name']; ?></h3>
                    <p>₹<?php echo $item['price']; ?></p>
                    <p>Qty: <?php echo $item['qty']; ?></p>
                    <p><strong>Subtotal: ₹<?php echo $subtotal; ?></strong></p>

                </div>
            <?php endforeach; ?>

        <?php else: ?>
            <p>Cart is empty 🛒</p>
        <?php endif; ?>

    </div>

    <!-- TOTAL + CHECKOUT -->
    <?php if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
        <div class="cart-summary">
            <h3>Total: ₹<?php echo $total; ?></h3>

            <a href="checkout.php" class="btn checkout-btn">
                Proceed to Checkout
            </a>
        </div>
    <?php endif; ?>

</section>

<?php include("includes/footer.php"); ?>