<?php
include("config.php");

// ADD PRODUCT LOGIC
if(isset($_POST['add_product'])){

    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $description = $_POST['description'];

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    // SAVE IMAGE IN uploads/
    move_uploaded_file($tmp, "assets/".$image);

    $query = "INSERT INTO products (name, price, category, description, image) 
              VALUES ('$name', '$price', '$category', '$description', '$image')";

    mysqli_query($conn, $query);
}

include("admin_header.php");
?>

<div class="admin-page">

    <form method="POST" enctype="multipart/form-data" class="admin-form">

        <h2>Add Product</h2>

        <label>Product Name</label>
        <input type="text" name="name" required>

        <label>Price</label>
        <input type="number" name="price" required>

        <label>Category</label>
        <select name="category" required>
            <option value="">Select Category</option>
            <option value="cakes">Cake</option>
            <option value="brownies">Brownie</option>
            <option value="cookies">Cookie</option>
            <option value="hampers">Gift Hamper</option>
        </select>

        <label>Description</label>
        <textarea name="description" required></textarea>

        <label>Product Image</label>
        <input type="file" name="image" required>

        <button type="submit" name="add_product" class="btn">Add Product</button>

    </form>

</div>

<?php include("admin_footer.php"); ?>