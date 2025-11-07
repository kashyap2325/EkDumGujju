<?php
session_start();
include "config.php"; // DB connection

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit("⚠️ Please login to view your cart.");
}

$userId = $_SESSION['user_id'];

// ✅ Handle remove item
if (isset($_GET['remove'])) {
    $cart_id = $_GET['remove'];
    $stmt = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $stmt->execute([$cart_id, $userId]);
    header("Location: cart.php");
    exit;
}

// ✅ Handle add to cart (POST from product page)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    // Check if product already exists in cart
    $stmt = $conn->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$userId, $product_id]);
    $existing = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($existing) {
        // Update quantity
        $newQty = $existing['quantity'] + $quantity;
        $update = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
        $update->execute([$newQty, $existing['id']]);
    } else {
        // Insert new cart item
        $insert = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
        $insert->execute([$userId, $product_id, $quantity]);
    }
    header("Location: cart.php");
    exit;
}

// ✅ Fetch cart items from DB
$stmt = $conn->prepare("SELECT c.id as cart_id, c.quantity, p.name, p.price 
                        FROM cart c 
                        JOIN product p ON c.product_id = p.id 
                        WHERE c.user_id = ?");
$stmt->execute([$userId]);
$cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

$subtotal = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Shopping Cart</title>
  <link rel="stylesheet" href="css/cart.css" />
</head>
<body>
  <div class="cart-container">
    <h1>Shopping Cart</h1>

    <div class="cart-items">
      <?php if ($cartItems): ?>
        <?php foreach ($cartItems as $item): 
          $lineTotal = $item['price'] * $item['quantity'];
          $subtotal += $lineTotal;
        ?>
          <div class="item">
            <div class="details">
              <h3><?= htmlspecialchars($item['name']); ?></h3>
              <p>Price: Rs.<?= htmlspecialchars($item['price']); ?></p>
            </div>
            <div class="quantity">
              <p>Quantity: <?= $item['quantity']; ?></p>
            </div>
            <div class="remove">
              <a href="cart.php?remove=<?= $item['cart_id']; ?>">Remove</a>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p>Your cart is empty.</p>
      <?php endif; ?>
    </div>

    <div class="summary">
      <h2>Order Summary</h2>
      <div class="summary-row">
        <span>Subtotal</span>
        <span>Rs.<?= $subtotal; ?>/-</span>
      </div>
      <div class="summary-row">
        <span>Shipping</span>
        <span>Rs.<?= $subtotal > 0 ? 50 : 0; ?>/-</span>
      </div>
      <div class="summary-total">
        <strong>Total</strong>
        <strong>Rs.<?= $subtotal > 0 ? $subtotal + 50 : 0; ?>/-</strong>
      </div>
      <?php if ($subtotal > 0): ?>
        <a href="checkout.php"><button class="checkout">Proceed to Checkout</button></a>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>
