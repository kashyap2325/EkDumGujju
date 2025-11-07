<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id'])) {
  die("⚠️ Please login first.");
}
$user_id = $_SESSION['user_id'];

// Fetch cart items for summary
$stmt = $conn->prepare("SELECT c.quantity, p.name, p.price 
                        FROM cart c 
                        JOIN product p ON c.product_id = p.id 
                        WHERE c.user_id = ?");
$stmt->execute([$user_id]);
$cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name     = $_POST['name'];
  $email    = $_POST['email'];
  $phone    = $_POST['phone'];
  $address  = $_POST['address'];
  $payment  = $_POST['payment']; // COD, Card, Wallet
  $card     = $_POST['card_number'] ?? null;
  $expiry   = $_POST['expiry'] ?? null;
  $cvv      = $_POST['cvv'] ?? null;

  if (empty($cartItems)) {
    die("⚠️ Your cart is empty.");
  }
  // Prepare product list & total
  $products = "";
  $totalPrice = 0;
  foreach ($cartItems as $item) {
    $products .= $item['name'] . " (Qty: " . $item['quantity'] . "), ";
    $totalPrice += $item['price'] * $item['quantity'];
  }
  $products = rtrim($products, ", ");
  // Add shipping cost
  $shipping = 50;
  $finalTotal = $totalPrice + $shipping;
  // Insert order
  $insert = $conn->prepare("INSERT INTO orders 
        (user_id, name, email, phone, address, products, total_price, payment_method) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
  $insert->execute([$user_id, $name, $email, $phone, $address, $products, $finalTotal, $payment]);
  // Clear cart
  $clear = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
  $clear->execute([$user_id]);
  echo '
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order Success</title>
<link rel="stylesheet" href="css/checkout.css">
<style>
  body {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    background-color: var(--bg-color);
    font-family: "Helvetica Neue", sans-serif;
    margin: 0;
  }

  .thankyou-container {
    text-align: center;
    background: var(--surface);
    border: 2px solid var(--primary);
    border-radius: 16px;
    padding: 40px 60px;
    color: var(--surface-text);
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    animation: fadeInScale 1.2s ease-in-out forwards;
  }

  .thankyou-container h2 {
    color: var(--primary);
    font-size: 28px;
    margin-bottom: 10px;
  }

  .thankyou-container p {
    font-size: 18px;
    margin: 10px 0;
  }

  .checkmark {
    font-size: 60px;
    color: var(--primary);
    animation: pop 0.6s ease-out;
  }

  @keyframes fadeInScale {
    0% {
      opacity: 0;
      transform: scale(0.8);
    }
    100% {
      opacity: 1;
      transform: scale(1);
    }
  }

  @keyframes pop {
    0% {
      transform: scale(0);
      opacity: 0;
    }
    60% {
      transform: scale(1.2);
      opacity: 1;
    }
    100% {
      transform: scale(1);
    }
  }

  .home-btn {
    background: var(--primary);
    color: #fff;
    padding: 12px 28px;
    border: none;
    border-radius: 24px;
    font-size: 14px;
    margin-top: 20px;
    cursor: pointer;
    transition: all 0.3s ease;
  }

  .home-btn:hover {
    opacity: 0.85;
    transform: translateY(-2px);
  }
</style>
</head>
<body>
  <div class="thankyou-container">
    <div class="checkmark">✅</div>
    <h2>Thank You for Your Order!</h2>
    <p>Your order has been placed successfully.</p>
    <p><strong>Total: Rs. ' . $finalTotal . '/-</strong></p>
    <button class="home-btn" onclick="window.location.href=\'index.php\'">Continue Shopping</button>
  </div>
</body>
</html>
';
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Checkout</title>
  <link rel="stylesheet" href="css/checkout.css" />
</head>

<body>
  <div class="container">
    <h1>Checkout</h1>

    <!-- Shipping Form -->
    <h2>Shipping Address</h2>
    <form action="" method="POST">
      <input type="text" name="name" placeholder="Enter your Name" required />
      <input type="email" name="email" placeholder="Enter your Email" required />
      <input type="text" name="phone" placeholder="Enter your Phone No." required />
      <input type="text" name="address" placeholder="Enter your Address" required />

      <!-- Payment Method -->
      <h2>Payment Method</h2>
      <div class="radio-group">
        <label>
          <input type="radio" name="payment" value="COD" checked />
          <div><strong>Cash on Delivery</strong></div>
        </label>
        <label>
          <input type="radio" name="payment" value="Card" />
          <div>
            <strong>Credit Card</strong><br />
            <small>Visa, Mastercard, Amex</small>
          </div>
        </label>
        <label>
          <input type="radio" name="payment" value="Wallet" />
          <div>
            <strong>Digital Wallet</strong><br />
            <small>Paypal, GPay</small>
          </div>
        </label>
      </div>

      <!-- Card Details (Optional, only if card selected) -->
      <input type="text" name="card_number" placeholder="Enter your card number" />
      <div class="card-details">
        <input type="text" name="expiry" placeholder="MM/YY" />
        <input type="text" name="cvv" placeholder="123" />
      </div>

      <!-- Order Summary -->
      <h2>Order Summary</h2>
      <div class="summary">
        <?php
        $subtotal = 0;
        if ($cartItems) {
          foreach ($cartItems as $item) {
            $itemTotal = $item['price'] * $item['quantity'];
            $subtotal += $itemTotal;
            echo "
            <div class='item'>
              <div class='item-details'>
                <span class='item-name'>{$item['name']}</span>
                <small class='item-qty'>Quantity: {$item['quantity']}</small>
              </div>
              <span class='item-price'>Rs. {$itemTotal}/-</span>
            </div>
          ";
          }
        } else {
          echo "<p>Your cart is empty.</p>";
        }
        $shipping = $subtotal > 0 ? 50 : 0;
        $total = $subtotal + $shipping;
        ?>
      </div>


      <!-- Price Calculation -->
      <div class="price">
        <div><span>Subtotal</span><span>Rs. <?= $subtotal ?>/-</span></div>
        <div><span>Shipping</span><span>Rs. <?= $shipping ?>/-</span></div>
        <div class="total"><span>Total</span><span>Rs. <?= $total ?>/-</span></div>
      </div>

      <input type="hidden" name="subtotal" value="<?= $subtotal ?>">
      <input type="hidden" name="shipping" value="<?= $shipping ?>">
      <input type="hidden" name="total" value="<?= $total ?>">

      <?php if ($subtotal > 0): ?>
        <button type="submit">Place Order</button>
      <?php endif; ?>
    </form>
  </div>

  <?php include "footer.php"; ?>
</body>

</html>