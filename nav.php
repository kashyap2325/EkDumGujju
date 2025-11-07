<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>nav Page</title>
    <link rel="stylesheet" href="css/nav.css">
</head>
<body>
    <div class="navbar">
        <img src="photo/main/logo.png" width="60px" height="60px">

        <ul class="links">
            <li><a href="index.php">Home</a></li>
            <li><a href="menu.php">Menu</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><a href="contact.php">Contact us</a></li>

            <?php if (isset($_SESSION['user_id'])): ?>
                <!-- If user is logged in -->
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <!-- If user is not logged in -->
                <li><a href="login.php">Login</a></li>
            <?php endif; ?>

            <li><a href="cart.php"><img src="photo/main/cart.png" width="40px" height="40px" /></a></li>
        </ul>
    </div>
</body>
</html>
