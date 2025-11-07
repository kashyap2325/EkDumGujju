<?php
include "config.php"; 

session_start();
// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login first!'); window.location.href='login.php';</script>";
    exit;
}

if (!isset($_GET['id'])) {
    echo "No product selected.";
    exit;
}
$product_id = $_GET['id'];

// Fetch product details
$stmt = $conn->prepare("SELECT * FROM product WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    echo "Product not found!";
    exit;
}


$user_id = $_SESSION['user_id'];
$product_id = $_POST['product_id'] ?? null;
$quantity = $_POST['quantity'] ?? 1;

if ($product_id) {
    // Insert into cart
    $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
    $stmt->execute([$user_id, $product_id, $quantity]);

    echo "<script>alert('Product added to cart!');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Detail</title>
    <link rel="stylesheet" href="css/product-detail.css">
</head>

<body>
    <?php
    include "nav.php"
    ?>
     <div class="product-container">
        <div class="product-image">
            <img src="uploaded_img/<?= htmlspecialchars($product['image']); ?>" width="270" height="270">
        </div>
        <div class="product-details">
            <h1><?= htmlspecialchars($product['name']); ?></h1>
            <h3>Rs.<?= htmlspecialchars($product['price']); ?></h3>
            <p><?= htmlspecialchars($product['detail']); ?></p>

            <form action="" method="post">
                <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
                <input type="number" class="product-quantity" name="quantity" value="1" min="1" required>
                <button type="submit" class="product-btn">Add To Cart</button>
            </form>
        </div>
    </div>
</body>
</html>