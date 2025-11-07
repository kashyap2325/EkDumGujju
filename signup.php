<?php

include 'config.php';

if (isset($_POST['submit'])) {
   $fname = $_POST['fname'];
   $fname = filter_var($fname, FILTER_SANITIZE_STRING);
   $lname = $_POST['lname'];
   $lname = filter_var($lname, FILTER_SANITIZE_STRING);
   $email = $_POST['email'];
   $email = filter_var($email, FILTER_SANITIZE_STRING);
   $pass = md5($_POST['password']);
   $pass = filter_var($pass, FILTER_SANITIZE_STRING);
   $cpass = md5($_POST['cpassword']);
   $cpass = filter_var($cpass, FILTER_SANITIZE_STRING);


   $select = $conn->prepare("SELECT * FROM `user` WHERE user_email = ?");
   $select->execute([$email]);

   if ($select->rowCount() > 0) {
      $message[] = 'user email already exist!';
   } else {
      if ($pass != $cpass) {
         $message[] = 'confirm password not matched!';
      } else {
         $insert = $conn->prepare("INSERT INTO `user`(user_fname,user_lname,user_email,user_password) VALUES(?,?,?,?)");
         $insert->execute([$fname,$lname, $email, $pass]);

         if ($insert) {
               $message[] = 'Sign up successfully!';
               header('location:login.php');
            }else{
                $message[] = 'ERROR TRY AGAIN!!';
            }
         }
      }
   }

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="css/signup.css">
</head>

<body>
    <form class="signup-form" method="post" action="">
        <img src="photo/main/signup.png" width="60px" height="60px">

        <div class="input-wrap">
            <label>First Name :</label>
            <input class="input" type="Text" name="fname" placeholder="Enter you First Name" required />
        </div>

        <div class="input-wrap">
            <label>Last Name :</label>
            <input class="input" type="text" name="lname" placeholder="Enter your Last Name" required />
        </div>

        <div class="input-wrap">
            <label>Email :</label>
            <input class="input" type="email" name="email" placeholder="Enter you email" required />
        </div>

        <div class="input-wrap">
            <label>Password :</label>
            <input class="input" type="password" name="password" placeholder="Enter your password" required />
        </div>

        <div class="input-wrap">
            <label>Confrim Password :</label>
            <input class="input" type="password" name="cpassword" placeholder="Confrim your password" required />
        </div>
        <p>If already have an Account <a class="link" href="login.php">Login.</span></p>
        <input class="signup-btn" type="submit" name="submit" value="Sign Up" />
    </form>
</body>
</html>