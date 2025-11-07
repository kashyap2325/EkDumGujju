<?php
session_start();
include "config.php";

// ✅ Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    echo "<script>alert('Please login first'); window.location.href='login.php';</script>";
    exit; // only exit if not logged in
}

// ✅ Update order status when submitted
if (isset($_POST['update'])) {
    $order_id = intval($_POST['order_id']);
    $status = intval($_POST['status']);

    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$status, $order_id]);

    header("Location: admin-order.php");
    exit;
}

// ✅ Fetch all orders
$stmt = $conn->prepare("SELECT * FROM orders");
$stmt->execute();
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Orders</title>
    <link rel="stylesheet" href="css/admin-order.css">
</head>

<body>
    <?php include "admin-nav.php"; ?>

    <h1 class="label">Orders</h1>

    <div class="box-container">
        <?php if (!empty($orders)): ?>
            <?php foreach ($orders as $order): ?>
                <div class="box">
                    <p><strong>User ID:</strong> <?= htmlspecialchars($order['user_id']); ?></p>
                    <p><strong>Name:</strong> <?= htmlspecialchars($order['name']); ?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($order['email']); ?></p>
                    <p><strong>Number:</strong> <?= htmlspecialchars($order['phone']); ?></p>
                    <p><strong>Address:</strong> <?= htmlspecialchars($order['address']); ?></p>
                    <p><strong>Products:</strong> <?= htmlspecialchars($order['products']); ?></p>
                    <p><strong>Total Price:</strong> ₹<?= htmlspecialchars($order['total_price']); ?>/-</p>
                    <p><strong>Payment Method:</strong> <?= htmlspecialchars($order['payment_method']); ?></p>

                    <form action="" class="order-form" method="post">
                        <input type="hidden" name="order_id" value="<?= $order['id']; ?>" />
                        <select name="status" required>
                            <option value="0" <?= $order['status'] == 0 ? "selected" : ""; ?>>Pending</option>
                            <option value="1" <?= $order['status'] == 1 ? "selected" : ""; ?>>Completed</option>
                        </select>
                        <input class="order-btn" name="update" type="submit" value="Update" />
                    </form>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="text-align:center;">No orders found.</p>
        <?php endif; ?>
    </div>
</body>
</html>
