<?php
session_start();
$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
    header("location: login.php");
}

?>


<?php
include 'config.php';

if (isset($_POST['delete'])) {
    $id = $_POST['id'];

    $delete = $conn->prepare("DELETE FROM product WHERE id = ?");
    $delete->execute([$id]);

    if ($delete) {
        echo "<script>alert('Product Deleted Successfully');window.location.href='admin-product.php';</script>";
    } else {
        echo "<script>alert('Error while deleting product');window.location.href='admin-product.php';</script>";
    }
}
?>