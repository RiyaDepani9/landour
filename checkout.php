<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("config.php");
include("includes/header.php");

// Calculate total
$total = 0;
if(isset($_SESSION['cart'])){
    foreach($_SESSION['cart'] as $item){
        $total += $item['price'] * $item['qty'];
    }
}

// Handle order
if(isset($_POST['place_order'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $payment = "Cash on Delivery";

    // Save order (basic)
    mysqli_query($conn, "INSERT INTO orders(name,email,address,total,payment)
    VALUES('$name','$email','$address','$total','$payment')");

    // Clear cart
    unset($_SESSION['cart']);

    header("Location: order_success.php");
exit();
}
?>

<section class="checkout">

    <div class="checkout-container">

        <!-- FORM -->
        <div class="checkout-form">
            <h2>Checkout</h2>

            <form method="POST">
                <input type="text" name="name" placeholder="Full Name" required>
                <input type="email" name="email" placeholder="Email Address" required>

                <textarea name="address" placeholder="Full Address" required></textarea>

                <!-- PAYMENT -->
                <div class="payment-section">
    <label class="payment-option">
        <input type="radio" name="payment" value="Cash on Delivery" checked>
        <span>Cash on Delivery</span>
    </label>
</div>

                <button type="submit" name="place_order" class="btn">
                    Place Order
                </button>
            </form>
        </div>

        <!-- ORDER SUMMARY -->
        <div class="checkout-summary">
            <h3>Order Summary</h3>

            <?php if(isset($_SESSION['cart'])): ?>
                <?php foreach($_SESSION['cart'] as $item): ?>
                    <p>
                        <?php echo $item['name']; ?> 
                        (x<?php echo $item['qty']; ?>) 
                        - ₹<?php echo $item['price'] * $item['qty']; ?>
                    </p>
                <?php endforeach; ?>
            <?php endif; ?>
<br>
            <hr>
            <h3>Total: ₹<?php echo $total; ?></h3>
        </div>

    </div>

</section>

<?php include("includes/footer.php"); ?>