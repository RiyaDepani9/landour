<?php
include("config.php");
include("admin_header.php");

// TOTAL ORDERS
$order_result = mysqli_query($conn, "SELECT COUNT(*) AS total_orders FROM orders");
$order_data = mysqli_fetch_assoc($order_result);

// TOTAL REVENUE
$revenue_result = mysqli_query($conn, "SELECT SUM(total) AS total_revenue FROM orders");
$revenue_data = mysqli_fetch_assoc($revenue_result);
?>

<div class="admin-dashboard">

    <h2>Admin Dashboard</h2>

    <div class="dashboard-cards">

        <div class="card">
            <h3>Total Orders</h3>
            <p><?php echo $order_data['total_orders']; ?></p>
        </div>

        <div class="card">
            <h3>Total Revenue</h3>
            <p>₹<?php echo $revenue_data['total_revenue'] ?? 0; ?></p>
        </div>

    </div>

    <a href="manage_products.php" class="btn">Manage Products</a>
    <a href="view_orders.php" class="btn">View Orders</a>

</div>

<?php include("admin_footer.php"); ?>