<?php
session_start();
include("config.php");

if(isset($_POST['add_to_cart'])){

    $id = $_POST['id'];
    $qty = $_POST['qty'];

    $result = mysqli_query($conn, "SELECT * FROM products WHERE id='$id'");
    $product = mysqli_fetch_assoc($result);

    if($product){
        $_SESSION['cart'][$id] = [
            "name" => $product['name'],
            "price" => $product['price'],
            "image" => $product['image'],
            "qty" => $qty
        ];

        header("Location: cart_view.php");
        exit();
    }
}
?>