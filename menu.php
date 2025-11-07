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
    <title>Menu</title>
    <link rel="stylesheet" href="css/menu.css">
</head>
<body>
    <?php
    include "nav.php";
    include "config.php"; // db connection
    ?>
    <section class="menu">
        <h1>Menu</h1>
        <!-- Category Filter (Optional) -->
        <form method="get" action="">
            <select class="category" name="category_id" onchange="this.form.submit()">
                <option value="">-- Select Category --</option>
                <?php
                $categories = $conn->query("SELECT * FROM category");
                while ($cat = $categories->fetch(PDO::FETCH_ASSOC)) {
                    $selected = (isset($_GET['category_id']) && $_GET['category_id'] == $cat['id']) ? 'selected' : '';
                    echo "<option value='{$cat['id']}' $selected>" . htmlspecialchars($cat['name']) . "</option>";
                }
                ?>
            </select>
        </form>

        <div class="menu-list">
            <?php
            // Fetch products (filter if category selected)
            if (isset($_GET['category_id']) && $_GET['category_id'] !== "") {
                $stmt = $conn->prepare("SELECT * FROM product WHERE category_id = ?");
                $stmt->execute([$_GET['category_id']]);
            } else {
                $stmt = $conn->query("SELECT * FROM product");
            }
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) : ?>
                <div class="menu-item">
                    <a href="product-detail.php?id=<?= $row['id']; ?>">
                        <img src="uploaded_img/<?= htmlspecialchars($row['image']); ?>" width="270" height="270">
                    </a>
                    <p><?= htmlspecialchars($row['name']); ?></p>
                    <p>Rs.<?= htmlspecialchars($row['price']); ?></p>
                </div>
            <?php endwhile; ?>
        </div>
    </section>

    <?php include "footer.php"; ?>
</body>
</html>