<?php

include 'config.php';
session_start();
$user_id = $_SESSION['admin_id'];

if(!isset($user_id)){
    header("location: login.php");
}


if (isset($_POST['submit'])) 
{
   $name = $_POST['name'];
   
   //enctype="multipart/form-data"
   $image = $_FILES['image']['name'];
   $image_size = $_FILES['image']['size'];
   $image_tmp_name = $_FILES['image']['tmp_name'];
   $image_folder = 'uploaded_img/' . $image;

    $insert = $conn->prepare("INSERT INTO category(name,image) VALUES(?,?)");
    $insert->execute([$name, $image]);

    if ($insert)
    {
        if ($image_size > 200000000)
        {
            echo "<script type='text/javascript'>alert('image size is too large')</script>";
        } 
        else
        {
            move_uploaded_file($image_tmp_name, $image_folder);
            echo "<script>alert('Category Added')</script>";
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
    <link rel="stylesheet" href="css/admin-category.css">
</head>
<body>
    <?php
    include "admin-nav.php";
    ?>

    <form class="category-form" enctype="multipart/form-data" method="post" action="">
        <h1>Add Product</h1>
        <div class="input-wrap">
            <label> Category Name :</label>
            <input class="input" type="Text" name="name" placeholder="Enter you First Name" required />
        </div>
        <div class="input-wrap">
            <label>Category Photo :</label>
            <input class="input" type="file" name="image" placeholder="Add File" accept="image/jpg, image/jpeg, image/png" required />
        </div>
        <input class="category-btn" type="submit" name="submit" value="Add Category" />
        </div>
    </form>
</body>
</html>