<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>nav Page</title>
    <link rel="stylesheet" href="css/admin-nav.css">
</head>

<body>
    <div class="main">
        <div class="navbar">
            <label class="admin">Admin Panel</label>
            <ul class="links">
                <li><a href="dashboard.php">Home</a></li>
                <li><a href="admin-order.php">Orders</a></li>
                <li><a href="admin-category.php">Category</a></li>
                <li><a href="admin-product.php">Products</a></li>
                <li><a href="admin-user.php">Users</a></li>
                <?php if (isset($_SESSION['admin_id'])): ?>
                    <!-- If user is logged in -->
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <!-- If user is not logged in -->
                    <li><a href="login.php">Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</body>

</html>