<?php

@include 'config.php';

session_start();
$user_id = $_SESSION['user_id'];
if (!isset($user_id)) {
   header('location:login.php');
};

if (isset($_POST['add_to_wishlist'])) {

   $pid = $_POST['pid'];
   $pid = filter_var($pid,);
   $p_name = $_POST['p_name'];
   $p_name = filter_var($p_name,);
   $p_price = $_POST['p_price'];
   $p_price = filter_var($p_price,);
   $p_image = $_POST['p_image'];
   $p_image = filter_var($p_image,);

   $check_wishlist_numbers = $conn->prepare("SELECT * FROM `wishlist` WHERE name = ? AND user_id = ?");
   $check_wishlist_numbers->execute([$p_name, $user_id]);

   $check_cart_numbers = $conn->prepare("SELECT * FROM `cart` WHERE name = ? AND user_id = ?");
   $check_cart_numbers->execute([$p_name, $user_id]);

   if ($check_wishlist_numbers->rowCount() > 0) {
      $message[] = 'already added to wishlist!';
   } elseif ($check_cart_numbers->rowCount() > 0) {
      $message[] = 'already added to cart!';
   } else {
      $insert_wishlist = $conn->prepare("INSERT INTO `wishlist`(user_id, pid, name, price, image) VALUES(?,?,?,?,?)");
      $insert_wishlist->execute([$user_id, $pid, $p_name, $p_price, $p_image]);
      $message[] = 'added to wishlist!';
   }
}

if (isset($_POST['add_to_cart'])) {

   $pid = $_POST['pid'];
   $pid = filter_var($pid,);
   $p_name = $_POST['p_name'];
   $p_name = filter_var($p_name,);
   $p_price = $_POST['p_price'];
   $p_price = filter_var($p_price,);
   $p_image = $_POST['p_image'];
   $p_image = filter_var($p_image,);
   $p_qty = $_POST['p_qty'];
   $p_qty = filter_var($p_qty,);

   $check_cart_numbers = $conn->prepare("SELECT * FROM `cart` WHERE name = ? AND user_id = ?");
   $check_cart_numbers->execute([$p_name, $user_id]);

   if ($check_cart_numbers->rowCount() > 0) {
      $message[] = 'already added to cart!';
   } else {

      $check_wishlist_numbers = $conn->prepare("SELECT * FROM `wishlist` WHERE name = ? AND user_id = ?");
      $check_wishlist_numbers->execute([$p_name, $user_id]);

      if ($check_wishlist_numbers->rowCount() > 0) {
         $delete_wishlist = $conn->prepare("DELETE FROM `wishlist` WHERE name = ? AND user_id = ?");
         $delete_wishlist->execute([$p_name, $user_id]);
      }

      $insert_cart = $conn->prepare("INSERT INTO `cart`(user_id, pid, name, price, quantity, image) VALUES(?,?,?,?,?,?)");
      $insert_cart->execute([$user_id, $pid, $p_name, $p_price, $p_qty, $p_image]);
      $message[] = 'added to cart!';
   }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Ever Fresh</title>
   <!-- <link rel="shortcut icon" href="images/pic-1.png" type="image/x-icon"> -->
   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">
   <link rel="stylesheet" href="js/script.js">

   <script rel="javascript" href="js/script.js"></script>
   <link rel="stylesheet" href="css/slider.css">

   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>
    
  <style>
   .d-block{
      width: 80vw;
      margin-left: 15rem;
   }
  </style>
</head>

<body>
   <!-- onpageshow="welcome()" -->
   <?php include 'header.php'; ?>



   <div class="home-bg">



      <!-- <section class="home"> -->



         <div class="content">
            <!-- <div class="images" style="margin-left: -4rem;">
               <a href="#" class="btn btn-left"><i class="fa-solid fa-caret-left"></i></a>
               <a href="#" class="btn btn-right"><i class="fa-solid fa-caret-right"></i></a>
            </div> -->

            <!--  -->


<div id="carouselExample" class="carousel slide">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="slimg/1.png" class="d-block" alt="...">
    </div>
    <div class="carousel-item">
      <img src="slimg/2.png" class="d-block" alt="...">
    </div>
    <div class="carousel-item">
      <img src="slimg/3.png" class="d-block"  alt="...">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>



<!--  -->

            <!-- <span>don't panic, go organice</span>
         <h3>Reach For A Healthier You With Organic Foods</h3>
         <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Iusto natus culpa officia quasi, accusantium explicabo?</p>
         <a href="about.php" class="btn">about us</a> -->
         </div>



      </section>

   </div>

   <section class="home-category">

      <h1 class="title">Shop By Category</h1>

      <div class="box-container">

         <div class="box">
            <img src="images/cat-1.png" alt="" style="height: 18rem;">
            <h3>Fruits</h3>
            <p>Fruits are edible, usually sweet or sour, fleshy, and seed-bearing structures that develop from the ovaries of flowering plants.</p>
            <a href="category.php?category=fruits" class="btn btn-success" style="height: 4rem; font-size: 2rem; font-weight: 500;">Fruits</a>
         </div>

         <div class="box">
            <img src="images/cat-2.jpg" alt="" style="height: 18rem;">
            <h3>Dairy Product</h3>
            <p>Dairy products are food items that are made from milk. Milk is an important source of nutrients, including calcium, protein.</p>
            <a href="category.php?category=Dairy Product" class="btn btn-success" style="height: 4rem; font-size: 2rem; font-weight: 500;">Dairy Product</a>
         </div>

         <div class="box">
            <img src="images/cat-3.png" alt="" style="height: 18rem;">
            <h3>Vegetables</h3>
            <p>Vegetables are edible plants that are typically consumed as a source of nutrients in the human diet,Vegetables come in a wide range of shapes.</p>
            <a href="category.php?category=Vegetables" class="btn btn-success" style="height: 4rem; font-size: 2rem; font-weight: 500;">Vegetables</a>
         </div>

         <div class="box">
            <img src="images/cat-4.png" alt="" style="height: 18rem;">
            <h3>Dry Fruit</h3>
            <p>Dry fruits, also known as dried fruits, are fruits that have had most of their water content such as sun-drying, oven-drying, or dehydration. </p>
            <a href="category.php?category=Dry Fruit" class="btn btn-success" style="height: 4rem; font-size: 2rem; font-weight: 500;" >Dry Fruit</a>
         </div>

      </div>

   </section>

   <section class="products">

      <h1 class="title">Latest Products</h1>

      <div class="box-container">

         <?php
         $select_products = $conn->prepare("SELECT * FROM `products` LIMIT 8");
         $select_products->execute();
         if ($select_products->rowCount() > 0) {
            while ($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)) {
         ?>
               <form action="" class="box" method="POST">
                  <div class="price">₹<span><?= $fetch_products['price']; ?></span>/Kg</div>
                  <a href="view_page.php?pid=<?= $fetch_products['id']; ?>" class="fas fa-eye"></a>
                  <img src="project images/<?= $fetch_products['image']; ?>" alt="" style="height: 25rem;">
                  <div class="name"><?= $fetch_products['name']; ?></div>
                  <input type="hidden" name="pid" value="<?= $fetch_products['id']; ?>">
                  <input type="hidden" name="p_name" value="<?= $fetch_products['name']; ?>">
                  <input type="hidden" name="p_price" value="<?= $fetch_products['price']; ?>">
                  <input type="hidden" name="p_image" value="<?= $fetch_products['image']; ?>">
                  <input type="number" min="0.5" value="1" step="0.5" name="p_qty" class="qty">
                  <input type="submit" value="add to wishlist" class="option-btn" name="add_to_wishlist">
                  <input type="submit" value="add to cart" class="btn btn-success" name="add_to_cart" style="height: 4rem; font-size: 2rem; font-weight: 400;">
                  <!-- <input type="submit" value="click" class="" name="" onclick="click123456()"> -->
               </form>
         <?php
            }
         } else {
            echo '<p class="empty">no products added yet!</p>';
         }
         ?>
      </div>
   </section>

   <?php
   echo "<script>
   function welcome(){
      window.alert('welcome to Ever Fresh $fetch_profile[name]');
   }
</script>
";
   ?>

   <?php include 'footer.php';
   ?>

   <script src="js/script.js"></script>
   <script src="js/slider.js"></script>
</body>

</html>