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
    <title>About us</title>
    <link rel="stylesheet" href="css/about.css">
</head>

<body>
    <?php
    include "nav.php";
    ?>
    <div class="content">
        <div class="inner-content">
            <h1>About EkDumGuJJu</h1>
            <p>
                EkDumGuJJu was born from a passion for authentic Gujarati cuisine and a desire to share it with the world.
                Our journey began in a small kitchen, where we meticulously crafted traditional recipes passed down through generations. 
                Today, we continue to uphold these culinary traditions, using only the finest ingredients to create dishes that are both delicious and true to their roots.
            </p>
        </div>
        <div class="inner-content"></div>
        <h1>Our Story</h1>
        <p>
            From our humble beginnings, EkDumGuJJu has grown into a beloved brand known for its commitment to quality and authenticity. 
            We take pride in our heritage and strive to bring the vibrant flavors of Gujarat to your table.
            Our team of skilled chefs and passionate food enthusiasts work tirelessly to ensure every dish is a culinary masterpiece.
        </p>
        <div class="inner-content">
            <h1>
                Our Mission
            </h1>
            <p>
                Our mission is to provide an exceptional dining experience that celebrates the rich culinary heritage of Gujarat.
                We aim to deliver authentic flavors, exceptional quality, and outstanding service, ensuring every customer enjoys a taste of Gujarat's finest cuisine.
            </p>
        </div>
        <div class="inner-content">
            <h1>
                Our Values
            </h1>
            <p>
                At EkDumGuJJu, we are guided by core values that shape everything we do. We are committed to authenticity, ensuring our dishes stay true to traditional recipes.
                We prioritize quality, using only the freshest, locally sourced ingredients. We value customer satisfaction, striving to exceed expectations with every order. 
                And we embrace innovation, constantly exploring new ways to enhance our offerings while honoring our heritage.
            </p>
        </div>
    </div>
    <?php
    include "footer.php";
    ?>
</body>
</html>