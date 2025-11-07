<?php
include 'config.php';
session_start();
$user_id = $_SESSION['admin_id'];

if(!isset($user_id)){
    header("location: login.php");
}


if (isset($_POST['update'])) {
    $id = $_POST['id'];

    // Fetch current product details
    $stmt = $conn->prepare("SELECT * FROM product WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=\, initial-scale=1.0">
    <title>product Update</title>
    <link rel="stylesheet" href="css/product-update.css">
</head>
<body>
    <?php
    include "admin-nav.php";
    ?>
    
    <form action="product-update-save.php" method="post" enctype="multipart/form-data" class="update-form">
        <h1>Update Product</h1>

        <input type="hidden" name="id" value="<?= $product['id']; ?>"/>
        <div class="input-wrap">
        <label>Name:</label>
        <input class="input" type="text" name="name" value="<?= htmlspecialchars($product['name']); ?>" required><br>
        </div>

        <div class="input-wrap">
        <label>Detail:</label>
        <input class="input" type="text" name="detail" value="<?= htmlspecialchars($product['detail']); ?>" required><br>
        </div>

        <div class="input-wrap">
        <label>Price:</label>
        <input class="input" type="text" name="price" value="<?= htmlspecialchars($product['price']); ?>" required><br>
        </div>

        <div class="input-wrap">
        <label>Image:</label>
        <input class="input" type="file" name="image"><br>
        <img src="uploaded_img/<?= $product['image']; ?>" width="100">
        </div>

        <div class="input-wrap">
        <label>Category:</label>
        <select name="category_id" required>
            <?php
            $categories = $conn->query("SELECT * FROM category");
            while ($row = $categories->fetch(PDO::FETCH_ASSOC)) {
                $selected = $row['id'] == $product['category_id'] ? 'selected' : '';
                echo "<option value='{$row['id']}' $selected>{$row['name']}</option>";
            }
            ?>
        </select><br><br>
        </div>

        <button type="submit" name="save" class="update-btn">Save Changes</button>
    </form>
</body>
</html>
