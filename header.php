<html>
<head>
<style>
   a {
    text-decoration: none;
}
.header .icons div {
    height: 4.5rem;
    width: 4.5rem;
    line-height: 4.5rem;
    border-radius: .5rem;
    background: #eee;
    color: var(--black);
    font-size: 2rem;
    margin-left: .3rem;
    cursor: pointer;
    text-align: center;
}
.header .icons div:hover {
    /* background: var(--orange); */
    color: red;
}
.header .icons .mihir:hover {
    color: #f98821;
}
.header .icons .search:hover {
    color: #1009;
}
</style>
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
<!-- Groco<span>.</span> -->
<header class="header" style="background-color: #FFF;">
   <div class="flex">
      
      <a href="admin_page.php" class="logo"> <img src="images/logo.png" alt="" srcset="" style="width: 15rem; margin-right:-11.2rem ;"> </a>
      <!-- Ever <span>Fresh</span> -->
      <nav class="navbar">
         <a href="home.php" style="color: black;">Home</a>
         <a href="shop.php" style="color: black;">Shop</a>
         <a href="orders.php" style="color: black;">Orders</a>
         <a href="about.php" style="color: black;">About</a>
         <a href="contact.php"style="color: black;">Contact</a>
      </nav>

      <div class="icons">
         <div id="menu-btn" class="fas fa-bars"></div>
         <a href="search_page.php" class="fas fa-search search"></a>
         <div id="user-btn" class="fas fa-user" style="background-color: #ffffff; margin-right: -1.1rem;" ></div>
         <?php
            $count_cart_items = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
            $count_cart_items->execute([$user_id]);
            $count_wishlist_items = $conn->prepare("SELECT * FROM `wishlist` WHERE user_id = ?");
            $count_wishlist_items->execute([$user_id]);
         ?>
         <a href="wishlist.php"><div class="fas fa-heart" id="cart-btn" style="background-color: #ffffff; margin-right: -1.1rem;"></div></a>
         <!-- <span>(<?= $count_wishlist_items->rowCount(); ?>)</span> -->
         <a href="cart.php"><div class="fas fa-shopping-cart mihir"  id="cart-btn" style="background-color: #ffffff;"></div></a>
         <span style="background:hover:black;">(<?= $count_cart_items->rowCount(); ?>)</span>
      </div>
      <div class="profile">
         <?php
            $select_profile = $conn->prepare("SELECT * FROM `users` WHERE id = ?");
            $select_profile->execute([$user_id]);
            $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
         ?>
         <img src="uploaded_img/<?= $fetch_profile['image']; ?>" alt="">
         <p><?= $fetch_profile['name']; ?></p>
         <a href="user_profile_update.php" class="btn btn-success" style="height: 4rem; font-size: 2rem; font-weight: 400;" >Update Profile</a>
         <a href="logout.php" class="delete-btn">Logout</a>
         <!-- <div class="flex-btn">
            <a href="login.php" class="option-btn">Login</a>
            <a href="register.php" class="option-btn">Register</a>
         </div> -->
      </div>
   </div>

</header>

</body>
</html>