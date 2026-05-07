<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("includes/header.php");
?>

<section class="success-page">

    <div class="success-box">
        <h2>✅ Order Placed Successfully!</h2>
        <p>Thank you for shopping with us 🎉</p>

        <a href="index.php" class="btn continue-btn">
            Continue Shopping
        </a>
    </div>

</section>

<?php include("includes/footer.php"); ?>