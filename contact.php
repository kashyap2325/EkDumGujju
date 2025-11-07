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
    <title>Contact us</title>

    <link rel="stylesheet" href="css/contact.css">
</head>

<body>
    <?php
    include "nav.php"
    ?>
    <div class="contact">
    <form class="contact-form">
        <h1>
            Contact us
        </h1>

        <div class="input-wrap">
            <label>Your Name :</label>
            <input class="input" type="Text" name="fname" placeholder="Enter your Name" required />
        </div>

        <div class="input-wrap">
            <label>Your Email :</label>
            <input class="input" type="email" name="email" placeholder="Enter your email" required />
        </div>

        <div class="input-wrap">
            <label>Subject :</label>
            <input class="input" type="text" name="subject" placeholder="Enter your subject" required />
        </div>

        <div class="input-wrap">
            <label>Message :</label>
            <textarea class="input" name="message" placeholder="Enter Your message"></textarea>
        </div>
        <input class="contact-btn" type="submit" value="Submit" />
    </form>
    
        <div class="inner-contact">
            <h1>
                Our Contact Information
            </h1>
        </div>
        <div class="inner-contact">
            <p>Email : ekdumgujju@gmail.com</p>
        </div>
        <div class="inner-contact">
            <p>Phone : +91 98906 43210</p>
        </div>
        <div class="inner-contact">
            <p>Addres : Opp.Balaji Arcade Nr.Sadhna Studio S.V.P. Road Porbandar-360575</p>
        </div>
    </div>

    <?php
    include "footer.php";
    ?>
</body>
</html>