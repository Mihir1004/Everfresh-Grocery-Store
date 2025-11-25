<?php

@include 'config.php';

session_start();

if (isset($_POST['submit'])) {

   $email = $_POST['email'];
   $email = filter_var($email);
   $pass = md5($_POST['pass']);
   $pass = filter_var($pass);

   $sql = "SELECT * FROM `users` WHERE email = ? AND password = ?";
   $stmt = $conn->prepare($sql);
   $stmt->execute([$email, $pass]);
   $rowCount = $stmt->rowCount();

   $row = $stmt->fetch(PDO::FETCH_ASSOC);

   if ($rowCount > 0) {

      if ($row['user_type'] == 'admin') {

         $_SESSION['admin_id'] = $row['id'];
         header('location:admin_page.php');
      } elseif ($row['user_type'] == 'user') {

         $_SESSION['user_id'] = $row['id'];
         header('location:home.php');
      } else {
         $message[] = 'no user found!';
      }
   } else {
      $message[] = 'incorrect email or password!';
   }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Login</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/components.css">
   <link rel="stylesheet" href="css/login.css">
   <link rel="stylesheet" href="css/button.css">
   <style>

   </style>
</head>
<!-- <body style="background: url(images/login-bg1.jpg);"> -->

<body>
   <?php

   if (isset($message)) {
      foreach ($message as $message) {
         echo '
      <div class="message">
         <span>' . $message . '</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
      }
   }
   ?>
   <section class="form-container" style="background: url(images/S1.png) no-repeat; background-size: cover;">
      <!-- <div class="logo"> -->
      <!-- <img src="images/ever fresh 1.png" alt="" srcset="" style="height: 30rem; margin-left: -20rem;"> -->
      <!-- </div><br> -->
      <form action="" method="POST">
         <div style="background-color: lightcyan;">
            <div class="login-box">
               <h2>Login</h2>
               <img src="images/logo.png" alt="" srcset="" style="width: 15rem;height: 15rem; margin-left:2.3rem; margin-top: -5rem;">
               <div class="user-box">
                  <input type="text" name="email" required="">
                  <label>Email </label>
               </div>
               <div class="user-box">
                  <input type="password" name="pass" required="">
                  <label>Password</label>
               </div>
               <div href="#" style="margin-left: -2rem;" class="a">
                  <!-- <span class="span1"></span>
                  <span class="span2"></span>
                  <span class="span3"></span>
                  <span class="span4"></span> -->
                  <!-- <div class="container"> -->
                     <!-- <button>LOGIN</button> -->
                  <!-- </div> -->
                  <input type="submit" value="login now" class="btn" name="submit">

               </div>
               <p>Don't Have An Account? <a href="register.php" style="color: #007fff;">Register Now</a></p>
            </div>
         </div>
         <!-- <h3>Login</h3>
      <input type="email" name="email" class="box" placeholder="enter your email" required>
      <input type="password" name="pass" class="box" placeholder="enter your password" required>
      <input type="submit" value="login now" class="btn" name="submit"> -->
      </form>

   </section>

</body>

</html>