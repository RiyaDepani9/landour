<?php
include("config.php");
include("admin_header.php");

$result = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");
?>

<h2>All Orders</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Address</th>
        <th>Total</th>
        <th>Payment</th>
        <th>Date</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td><?php echo $row['address']; ?></td>
        <td>₹<?php echo $row['total']; ?></td>
        <td><?php echo $row['payment']; ?></td>
        <td><?php echo $row['created_at']; ?></td>
    </tr>
    <?php endwhile; ?>

</table>

<?php include("admin_footer.php"); ?>