<?php

include 'config.php';
session_start();
$user_id = $_SESSION['admin_id'];

if(!isset($user_id)){
    header("location: login.php");
}


if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $detail = $_POST['detail'];
    $category = $_POST['category_id'];
    $price = $_POST['price'];

    $image = $_FILES['image']['name'];
    $image_size = $_FILES['image']['size'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_folder = 'uploaded_img/' . $image;

    $insert = $conn->prepare("INSERT INTO product(name,detail,price,image,category_id) VALUES(?,?,?,?,?)");
    $insert->execute([$name, $detail, $price, $image, $category]);

    if ($insert) {
        if ($image_size > 200000000) {
            echo "<script>alert('image size is too large')</script>";
        } else {
            move_uploaded_file($image_tmp_name, $image_folder);
            echo "<script>alert('Item Added')</script>";
            header('location:admin-product.php');
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=\, initial-scale=1.0">
    <title>Admin-product</title>
    <link rel="stylesheet" href="css/admin-product.css">
</head>

<body>
    <?php
    include "admin-nav.php";
    ?>

    <form class="product-form" enctype="multipart/form-data" method="post" action="">
        <h1>Add Product</h1>
        <div class="input-wrap">
            <label> Prduct Name :</label>
            <input class="input" type="Text" name="name" placeholder="Enter you Product Name" required />
        </div>

        <div class="input-wrap">
            <label>Product Detail:</label>
            <input class="input" type="Text" name="detail" placeholder="Enter Product Detail" required />
        </div>

          <div class="input-wrap">
            <label>Product Category:</label>
            <select name="category_id" id="category" required>
                <option value="">--Select Category--</option>
                <?php
                $sql = "SELECT id,name FROM category";
                $result = $conn->query($sql);

                while ($row = $result->fetch(PDO::FETCH_ASSOC)){
                ?>
                    <option value="<?= $row['id'] ?>">
                        <?= htmlspecialchars($row['name']); ?>
                    </option>
                <?php
                }
                ?>
            </select>
        </div>
        <div class="input-wrap">
            <label>Product Price:</label>
            <input class="input" type="text" name="price" placeholder="Enter Product Price" required />
        </div>

        <div class="input-wrap">
            <label>Product Photo :</label>
            <input class="input" type="file" name="image" placeholder="Add File" accept="image/jpg, image/jpeg, image/png" required />
        </div>
        <input class="product-btn" type="submit" name="submit" value="Add Product" />
    </form>
    <h1 class="label">Product List</h1>
    <div class="see-product">
        <?php
        $sql = "SELECT p.id, p.name as pname, p.price as price, p.image as pimage, c.name as cname
        FROM product p 
        JOIN category c ON p.category_id = c.id";
        $result = $conn->query($sql);

        while($row = $result->fetch(PDO::FETCH_ASSOC)):?>
        <div class="product-box">
            <h2>Name : <?= htmlspecialchars($row['pname']);?></h2>
            <h4>Price : <?= htmlspecialchars($row['price']);?></h4>
            <h4>Category : <?= htmlspecialchars($row['cname']);?></h4>
             <img src="uploaded_img/<?= htmlspecialchars($row['pimage']); ?>" width="100">

            <form class="product"enctype="multipart/form-data" method="post" action="product-update.php">
                <input type="hidden" name="id" value="<?= $row['id']; ?>"/>
                <input class="product-btn" type="submit" name="update" value="Update"/>
            </form>
            <form class="product"enctype="multipart/form-data" method="post" action="product-delete.php">
                <input type="hidden" name="id" value="<?= $row['id']; ?>"/>
                <input class="product-btn" type="submit" name="delete" value="Delete"/>
            </form>
        </div>
        <?php endwhile;
        ?>
    </div>
</body>
</html>