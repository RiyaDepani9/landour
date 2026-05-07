<?php
include("config.php");

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM products WHERE id='$id'");
$product = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $price = $_POST['price'];

    mysqli_query($conn, "UPDATE products SET name='$name', price='$price' WHERE id='$id'");
    header("Location: manage_products.php");
}
?>

<form method="POST">
    <input type="text" name="name" value="<?php echo $product['name']; ?>">
    <input type="text" name="price" value="<?php echo $product['price']; ?>">
    <button name="update">Update</button>
</form>