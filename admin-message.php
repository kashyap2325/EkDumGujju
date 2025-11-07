<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin-message</title>
    <link rel="stylesheet" href="css/admin-Message.css">
</head>
<body>
    <?php
    include "admin-nav.php";
    session_start();
$user_id = $_SESSION['admin_id'];

if(!isset($user_id)){
    header("location: login.php");
}

    ?>

        <h1 class="label">Messages</h1>
        <div class="box-container">
            <div class="box">
                <p>user id : 34</p>
                <p>name : gojiya atul</p>
                <p>email : atulgojiya200@gmail.com</p>
                <p>Subject : regarding to frames</p>
                <p>message : your app is good but frams are not available till now this is little disapoiting i like to buy if you give me free peice</p>                
                <form class="message-form">
                    <input class="message-btn" type="submit" value="Delete" />
                </form>
                
            </div>
            <div class="box">
                <p> user id : 39</p>
                <p>name : kashyap</p>
                <p>email : kashyap@gmail</p>
                <p>Subject : feedback</p>
                <p>message : gggjgjfksjdfkjj</p>               
                <form class="message-form">
                    <input class="message-btn" type="submit" value="Delete" />
                </form>
            </div>
            <div class="box">
                <p> user id : 39</p>
                <p>name : kashyap</p>
                <p>email : kashyap@gmail</p>
                <p>Subject : feedback</p>
                <p>message : gggjgjfksjdfkjj</p>               
                <form class="message-form">
                    <input class="message-btn" type="submit" value="Delete" />
                </form>
            </div>
            
        </div>
</body>
</html>