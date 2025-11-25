<?php

@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if (!isset($user_id)) {
   header('location:login.php');
};

if (isset($_POST['order'])) {

   $name = $_POST['name'];
   $name = filter_var($name);
   $number = $_POST['number'];
   $number = filter_var($number);
   $email = $_POST['email'];
   $email = filter_var($email);
   $method = $_POST['method'];
   $method = filter_var($method);
   $address = 'flat no. ' . $_POST['flat'] . ' ' . $_POST['street'] . ' ' . $_POST['city'] . ' ' . $_POST['state'] . ' ' . $_POST['country'] . ' - ' . $_POST['pin_code'];
   $address = filter_var($address);
   $placed_on = date('d-M-Y');

   $cart_total = 0;
   $cart_products[] = '';

   $cart_query = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
   $cart_query->execute([$user_id]);
   if ($cart_query->rowCount() > 0) {
      while ($cart_item = $cart_query->fetch(PDO::FETCH_ASSOC)) {
         $cart_products[] = $cart_item['name'] . ' ( ' . $cart_item['quantity'] . ' kg' . ' )';
         $sub_total = ($cart_item['price'] * $cart_item['quantity']);
         $cart_total += $sub_total;
      };
   };

   $total_products = implode(',', $cart_products);

   $order_query = $conn->prepare("SELECT * FROM `orders` WHERE name = ? AND number = ? AND email = ? AND method = ? AND address = ? AND total_products = ? AND total_price = ?");
   $order_query->execute([$name, $number, $email, $method, $address, $total_products, $cart_total]);

   if ($cart_total == 0) {
      $message[] = 'your cart is empty';
   } elseif ($order_query->rowCount() > 0) {
      $message[] = 'order placed already!';
   } else {
      $insert_order = $conn->prepare("INSERT INTO `orders`(user_id, name, number, email, method, address, total_products, total_price, placed_on) VALUES(?,?,?,?,?,?,?,?,?)");
      $insert_order->execute([$user_id, $name, $number, $email, $method, $address, $total_products, $cart_total, $placed_on]);
      $delete_cart = $conn->prepare("DELETE FROM `cart` WHERE user_id = ?");
      $delete_cart->execute([$user_id]);
      $message[] = 'order placed successfully!';
   }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Checkout</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">
   <!-- 
   <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
   <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script> -->

   <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Open+Sans|Candal|Alegreya+Sans">
   <link rel="stylesheet" type="text/css" href="css/font-awesome.min.css">
   <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
   <link rel="stylesheet" type="text/css" href="css/imagehover.min.css">
   <link rel="stylesheet" type="text/css" href="css/style.css">

   <!-- BS5 -->
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>
</head>

<body class="dark-theme">

   <?php include 'header.php'; ?>

   <section class="display-orders">

      <?php
      $cart_grand_total = 0;
      $select_cart_items = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
      $select_cart_items->execute([$user_id]);
      if ($select_cart_items->rowCount() > 0) {
         while ($fetch_cart_items = $select_cart_items->fetch(PDO::FETCH_ASSOC)) {
            $cart_total_price = ($fetch_cart_items['price'] * $fetch_cart_items['quantity']);
            $cart_grand_total += $cart_total_price;
      ?>
            <p> <?= $fetch_cart_items['name']; ?> <span>(<?= '₹' . $fetch_cart_items['price'] . '/kg x ' . $fetch_cart_items['quantity']; ?>)</span> </p>
      <?php
         }
      } else {
         echo '<p class="empty">your cart is empty!</p>';
      }
      ?>
      <div class="grand-total">Grand Total : <span>₹<?= $cart_grand_total; ?>/</span></div>
   </section>
   <!-- model php -->



   <!-- over php -->
   <section class="checkout-orders">
      <form action="" method="POST">
         <h3>Place Your Order</h3>
         <div class="flex">
            <div class="inputBox">
               <span>Your Name :</span>
               <input type="text" name="name" placeholder="enter your name" class="box" required>
            </div>
            <div class="inputBox">
               <span>Your Number :</span>
               <input type="number" name="number" placeholder="enter your number" class="box" required>
            </div>
            <div class="inputBox">
               <span>Your Email :</span>
               <input type="email" name="email" placeholder="<?php echo "$fetch_profile[email]"; ?>" class="box" required>
               <span>*Write your default email which you use for login</span>
            </div>
            <div class="inputBox">
               <span>Payment Method :</span>
               <select name="method" class="box" required>
                  <option value="C.O.D">C.O.D</option>
                  <!-- <option value="credit card">credit card</option>
               <option value="paytm">paytm</option>
               <option value="paypal">paypal</option> -->
               </select>
            </div>
            <div class="inputBox">
               <span>Address Line 01 :</span>
               <input type="text" name="flat" placeholder="e.g. flat number" class="box" required>
            </div>
            <div class="inputBox">
               <span>Address Line 02 :</span>
               <input type="text" name="street" placeholder="e.g. street name" class="box" required>
            </div>
            <div class="inputBox">
               <span>City :</span>
               <input type="text" name="city" placeholder="e.g. mumbai" class="box" required>
            </div>
            <div class="inputBox">
               <span>State :</span>
               <input type="text" name="state" placeholder="e.g. maharashtra" class="box" required>
            </div>
            <div class="inputBox">
               <span>Country :</span>
               <input type="text" name="country" placeholder="e.g. India" class="box" required>
            </div>
            <div class="inputBox">
               <span>Pincode :</span>
               <input type="number" min="0" name="pin_code" placeholder="e.g. 123456" class="box" required>
            </div>
         </div>
         <input type="button" class="btn btn-success <?= ($cart_grand_total > 1) ? '' : 'disabled'; ?>" value="Confirm Order" data-bs-toggle="modal" data-bs-target="#staticBackdrop" style="height: 6rem; font-size: 3rem; font-weight: 500; ">

         <!-- working -->
         <!-- <input type="submit" name="order" class="btn btn-success <?= ($cart_grand_total > 1) ? '' : 'disabled'; ?>" value="place order" style="height: 6rem; font-size: 3rem; font-weight: 500; "> -->
         <!--  -->

         <!-- model    -->
         <!-- Button trigger modal -->
         <!-- Modal -->
         <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog">
               <div class="modal-content">
                  <div class="modal-header">
                     <h1 class="modal-title " id="staticBackdropLabel">Confirm Order</h1>
                     <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
                  </div>
                  <div class="modal-body">
                     <!-- custbody -->
                     <div class="box-container">
                        <!-- select from user -->
                        <?php
                        $select_profile = $conn->prepare("SELECT * FROM `users` WHERE id = ?");
                        $select_profile->execute([$user_id]);
                        $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
                        ?>
                     <p><span style="font-size: 2rem; font-weight: 550;">Customer Id:</span><span style="font-size: 1.5rem; font-weight: 550;"><?= $fetch_profile['id']; ?></span></p>

                        <p><span style="font-size: 2rem; font-weight: 550;">Customer Name: </span><span style="font-size: 1.5rem; font-weight: 550;"><?= $fetch_profile['name']; ?></span></p>

                        <p><span style="font-size: 2rem; font-weight: 550;">Email Id: </span><span style="font-size: 1.5rem; font-weight: 550;"><?= $fetch_profile['email']; ?></span></p>
                        <!-- over user -->
                        <!-- select from cart table -->
                        <div class="grand-total"><span style="font-size: 2rem; font-weight: 550;">Grand total : </span><span style="font-size: 1.5rem; font-weight: 550;">₹<?= $cart_grand_total; ?>/-</span></div><br>
                        <!-- <div class="grand-total"><span style="font-size: 1.5rem; font-weight: 550;"> Including GST :</span> <span style="font-size: 1.5rem; font-weight: 550;">₹<?= intval($cart_grand_total + (($cart_grand_total * 10) / 100)); ?>/-</span></div><br> -->
                        <span style="margin-bottom: 6px; font-size: 1.5rem; font-weight: 550;">Products:</span>
                        <?php
                           $cart_grand_total = 0;
                           $select_cart_items = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
                           $select_cart_items->execute([$user_id]);
                           if ($select_cart_items->rowCount() > 0) {
                              while ($fetch_cart_items = $select_cart_items->fetch(PDO::FETCH_ASSOC)) {
                              $cart_total_price = ($fetch_cart_items['price'] * $fetch_cart_items['quantity']);
                              $cart_grand_total += $cart_total_price;
                        ?>
                        <ul>
                           <li><p style="font-size: 1.5rem; font-weight: 550;"><?= $fetch_cart_items['name'];?><span>:--<?='₹'.$fetch_cart_items['price']?></span></p> </li>
                        </ul>
                        <?php }} ?>
                        <p><span style="font-size: 1.5rem; font-weight: 550;">Payment Method:</span><span style="font-size: 1.5rem; font-weight: 550;">C.O.D</span></p>
                        <!-- over cart table -->

                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal" style="height: 4rem; font-size: 2rem;">Cancel Order</button>
                        <!-- <button type="button" class="btn btn-primary">Understood</button> -->
                        <input type="submit" name="order" class="btn btn-success <?= ($cart_grand_total > 1) ? '' : 'disabled'; ?>" value="place order" style="height: 6rem; font-size: 3rem; font-weight: 500; ">
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </form>
      <!-- over -->
   </section>
   <?php include 'footer.php'; ?>
   <script src="js/script.js"></script>
</body>

</html>