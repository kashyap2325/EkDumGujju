<?php
session_start();
$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
    header("location: login.php");
}

?>


<?php
include 'config.php';

if (isset($_POST['save'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $detail = $_POST['detail'];
    $price = $_POST['price'];
    $category = $_POST['category_id'];

    // Handle image update
    $image = $_FILES['image']['name'];
    $image_tmp_name = $_FILES['image']['tmp_name'];

    if (!empty($image)) {
        $image_folder = 'uploaded_img/' . $image;
        move_uploaded_file($image_tmp_name, $image_folder);

        $update = $conn->prepare("UPDATE product SET name=?, detail=?, price=?, image=?, category_id=? WHERE id=?");
        $success = $update->execute([$name, $detail, $price, $image, $category, $id]);
    } else {
        $update = $conn->prepare("UPDATE product SET name=?, detail=?, price=?, category_id=? WHERE id=?");
        $success = $update->execute([$name, $detail, $price, $category, $id]);
    }

    if ($success) {
        echo "<script>alert('Product Updated Successfully');window.location.href='admin-product.php';</script>";
    } else {
        echo "<script>alert('Error while updating product');window.location.href='admin-product.php';</script>";
    }
}
?>
