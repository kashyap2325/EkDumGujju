<?php
@include 'config.php';
session_start();
if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $email = filter_var($email, FILTER_SANITIZE_STRING);
    $pass = md5($_POST['password']);
    $pass = filter_var($pass, FILTER_SANITIZE_STRING);

    $sql = "SELECT * FROM user WHERE user_email = ? AND user_password = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$email, $pass]);
    $rowCount = $stmt->rowCount();

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($rowCount > 0) {
        if ($row['isadmin'] == 1) {
            $_SESSION['admin_id'] = $row['user_id'];
            header('location:dashboard.php');
        } elseif ($row['isadmin'] == 0) {
            $_SESSION['user_id'] = $row['user_id'];
            header('location:index.php');
        } else {
            echo "<script>alert('❌ No User Found');</script>";
        }
    } else {
        echo "<script>alert('❌ Incorrect Email or Password');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <form class="login-form" method="post" action="">
        <img src="photo/main/login.png" width="60px" height="60px">
        <div class="input-wrap">
            <label>Email :</label>
            <input class="input" type="email" name="email" placeholder="Enter you email" required />
        </div>
        <div class="input-wrap">
            <label>Password :</label>
            <input class="input" type="password" name="password" placeholder="Enter your password" required />
        </div>
        <p>Don't have an Account <a class="link" href="signup.php">SignUp.</span></p>
        <input class="login-btn" type="submit" name="submit" value="Login" />
    </form>
</body>+
</html>