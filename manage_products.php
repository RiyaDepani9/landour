<?php
include("config.php");
include("admin_header.php");

$result = mysqli_query($conn, "SELECT * FROM products");
?>

<h2>Manage Products</h2>

<table class="admin-table">
    <tr>
        <th>ID</th>
        <th>Image</th>
        <th>Name</th>
        <th>Category</th>
        <th>Price</th>
        <th>Action</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><img src="assets/<?php echo $row['image']; ?>" width="60"></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['category']; ?></td>
        <td>₹<?php echo $row['price']; ?></td>

        <td>
            <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="action-btn edit-btn">Edit</a>
            <a href="delete_product.php?id=<?php echo $row['id']; ?>" 
               class="action-btn delete-btn"
               onclick="return confirm('Delete this product?')">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include("admin_footer.php"); ?>