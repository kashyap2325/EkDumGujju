<?php
session_start();
$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
    header("location: login.php");
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="main">
        <?php include "nav.php"; ?>
        <?php include "config.php"; ?>

        <div class="content">
            <img src="./photo/main/main.png" width="1200px" height="600px">
            <div class="inner-content">
                <h1>Authentic Gujarati Flavors Delivered to Your Doorstep</h1>
                <p>Experience the rich culinary heritage of Gujarat with our handcrafted snacks, sweets, and combos. Made with love and traditional recipes.</p>
                <a href="menu.php" class="menu-btn">Shop now</a>
            </div>
        </div>

        <!-- Explore Categories -->
        <section class="categories">
            <h1>Explore our categories</h1>
            <div class="category-list">
                <?php
                // Fetch only 3 categories
                $categories = $conn->query("SELECT * FROM category LIMIT 3");
                while ($cat = $categories->fetch(PDO::FETCH_ASSOC)) :
                ?>
                    <div class="category-item">
                        <!-- Pass category_id to menu.php -->
                        <a href="menu.php?category_id=<?= $cat['id']; ?>">
                            <img src="photo/main/<?= strtolower($cat['name']); ?>.png" width="270" height="270">
                        </a>
                        <p><?= htmlspecialchars($cat['name']); ?></p>
                    </div>
                <?php endwhile; ?>
            </div>
        </section>

        <!-- Featured Products -->
        <section class="products">
            <h1>Featured Products</h1>
            <div class="product-list">
                <?php
                // Get latest 3 products (recently added by admin)
                $products = $conn->query("SELECT * FROM product ORDER BY id DESC LIMIT 3");
                while ($row = $products->fetch(PDO::FETCH_ASSOC)) :
                ?>
                    <div class="product-item">
                        <a href="product-detail.php?id=<?= $row['id']; ?>">
                            <img src="uploaded_img/<?= htmlspecialchars($row['image']); ?>" width="270" height="270">
                        </a>
                        <p><?= htmlspecialchars($row['name']); ?></p>
                    </div>
                <?php endwhile; ?>
            </div>
        </section>

        <?php include "footer.php"; ?>
    </div>
</body>

</html>