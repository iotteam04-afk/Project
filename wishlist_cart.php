<?php

require_once __DIR__ . '/includes/c1_price.php';
require_once __DIR__ . '/includes/c2_quantity.php';

if(isset($_POST['add_to_cart'])){

   if($user_id === '') {
      header('Location: member_login.php');
      exit;
   }
      $pid = (int)($_POST['pid'] ?? 0);
      $posted_price = (int)($_POST['price'] ?? 0);
      $posted_qty = (int)($_POST['qty'] ?? 1);

      $select_product = $conn->prepare("SELECT name, price, image FROM `products` WHERE id = ?");
      $select_product->execute([$pid]);
      $product = $select_product->fetch(PDO::FETCH_ASSOC);

      $qty = c2_quantity($posted_qty);

      if(!$product){
         $message[] = 'product not found!';
      }elseif($qty === null){
         $message[] = 'quantity must be between 1 and 99!';
      }else{
         $price = c1_item_price((int)$product['price'], $posted_price);

         $check_cart_numbers = $conn->prepare("SELECT * FROM `cart` WHERE pid = ? AND user_id = ?");
         $check_cart_numbers->execute([$pid, $user_id]);

         if($check_cart_numbers->rowCount() > 0){
            $message[] = 'already added to cart!';
         }else{
            $insert_cart = $conn->prepare("INSERT INTO `cart`(user_id, pid, name, price, quantity, image) VALUES(?,?,?,?,?,?)");
            $insert_cart->execute([$user_id, $pid, $product['name'], $price, $qty, $product['image']]);
            $message[] = 'added to cart!';

            $flags = require __DIR__ . '/includes/flags.php';
            if($price < (int)$product['price']){
               $message[] = 'bonus code: ' . $flags['c1'];
            }
            if($qty < 1){
               $message[] = 'bonus code: ' . $flags['c2'];
            }
         }
      }

   }

?>
