<?php

include 'config.php';

if(isset($_POST['submit'])){

   $name = $_POST['name'];
   $name = filter_var($name, );
   $email = $_POST['email'];
   $email = filter_var($email, );
   $pass = md5($_POST['pass']);
   $pass = filter_var($pass, );
   $cpass = md5($_POST['cpass']);
   $cpass = filter_var($cpass, );
   $image = $_FILES['image']['name'];
   $image = filter_var($image, );
   $image_size = $_FILES['image']['size'];
   $image_tmp_name = $_FILES['image']['tmp_name'];
   $image_folder = 'uploaded_img/'.$image;
   $select = $conn->prepare("SELECT * FROM `users` WHERE email = ?");
   $select->execute([$email]);

   if($select->rowCount() > 0){
      $message[] = 'user email already exist!';
   }else{
      if($pass != $cpass){
         $message[] = 'confirm password not matched!';
      }else{
         $insert = $conn->prepare("INSERT INTO `users`(name, email, password, image) VALUES(?,?,?,?)");
         $insert->execute([$name, $email, $pass, $image]);

         if($insert){
            if($image_size > 2000000){
               $message[] = 'image size is too large!';
            }else{
               move_uploaded_file($image_tmp_name, $image_folder);
               $message[] = 'registered successfully!';
               header('location:login.php');
            }
         }
      }
   }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Register</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/components.css">
   <link rel="stylesheet" href="css/login.css">

</head>
<body>

<?php

if(isset($message)){
   foreach($message as $message){
      echo '
      <div class="message">
         <span>'.$message.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}
?>
<section class="form-container"  style="background: url(images/S1.png) no-repeat; background-size: cover;">

   <form action="" enctype="multipart/form-data" method="POST">

<div style="background-color: lightcyan;">
            <div class="login-box">
               <h2>Register</h2>
                  <img src="images/logo.png" alt="" srcset="" style="width: 15rem;height: 15rem; margin-left:2.3rem; margin-top: -5rem;">
                  <div class="user-box" style="margin-bottom: -2rem;">
                     <input type="text" name="name" required="">
                     <label>Name </label>
                  </div>
                  <div class="user-box" style="margin-bottom: -2rem;">
                     <input type="email" name="email" required="">
                     <label>Email</label>
                  </div>
                  <div class="user-box" style="margin-bottom: -2rem;">
                     <input type="password" name="pass" required="">
                     <label>Password</label>
                  </div>
                  <div class="user-box" style="margin-bottom: -2rem;"> 
                     <input type="password" name="cpass" required="">
                     <label>Confirm Password</label>
                  </div>
                  <div class="user-box" style="margin-bottom: -2rem;">
                     <input type="file" name="image" class="box" accept="image/jpg, image/jpeg, image/png">
                  </div>
                  <div href="#" style="margin-left: -2rem;" class="a">
                     <!-- <span class="span1"></span> -->
                     <!-- <span class="span2"></span>
                     <span class="span3"></span>
                     <span class="span4"></span> -->
                     <input type="submit" value="Register" class="btn" name="submit">
                  </div>
                  <p>Already Have An Account? <a href="login.php">Login Now</a></p>
            </div>
         </div>


      <!-- <h3>Register Now</h3>
      <input type="text" name="name" class="box" placeholder="enter your name" required>
      <input type="email" name="email" class="box" placeholder="enter your email" required>
      <input type="password" name="pass" class="box" placeholder="enter your password" required>
      <input type="password" name="cpass" class="box" placeholder="confirm your password" required>
      <input type="file" name="image" class="box" accept="image/jpg, image/jpeg, image/png">
      <input type="submit" value="register now" class="btn" name="submit"> -->
     
   </form>

</section>

</body>
</html>