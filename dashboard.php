<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/dashboard.css">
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
                <li><a href="admin-message.php">Messages</a></li>

            </ul>
        </div>
        <form class="dasboard">
            <h1 class="label">Dashboard</h1>
            <div class="box-container">
                <div class="box">
                    <h1>5</h1>
                    <p>Total Orders</p>
                    <a href="admin-order.php" class="admin-btn">See Orders</a>
                </div>

                <div class="box">
                    <h1>5</h1>
                    <p>Total Category</p>
                    <a href="admin-category.php" class="admin-btn">See Category</a>
                </div>
                
                <div class="box">
                    <h1>30</h1>
                    <p>Total Products</p>
                    <a href="admin-product.php" class="admin-btn">See Products</a>
                </div>
                    
                <div class="box">
                    <h1>16</h1>
                    <p>Total Users</p>
                    <a href="admin-user.php" class="admin-btn">See Users</a>
                </div>

                <div class="box">
                    <h1>7</h1>
                    <p>Total Messages</p>
                    <a href="admin-message.php" class="admin-btn">See Messages</a>
                </div>
            </div>
        </form>
    </div>
</body>

</html>