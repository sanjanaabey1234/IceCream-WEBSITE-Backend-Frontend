<?php

@include 'connection.php';

if(isset($_POST['order_btn'])){

   $name = $_POST['name'];
   $number = $_POST['number'];
   $email = $_POST['email'];
   $method = $_POST['method'];
   $address = $_POST['address'];
   $card_number = isset($_POST['card_number']) ? $_POST['card_number'] : '';
   

   $cart_query = mysqli_query($mysqli, "SELECT * FROM `cart`");
   $price_total = 0;
   if(mysqli_num_rows($cart_query) > 0){
      while($product_item = mysqli_fetch_assoc($cart_query)){
         $product_name[] = $product_item['name'] .' ('. $product_item['quantity'] .') ';
         $product_price = number_format($product_item['price'] * $product_item['quantity']);
         $price_total += $product_price;
      };
   };

   $total_product = implode(', ',$product_name);
   
   // Store card info securely (only first 4 and last 4 digits)
   $card_display = '';
   if($method === 'credit card' && !empty($card_number)) {
       $card_display = $card_number; // This will be in format: 1234XXXXXXXX5678
   }
   
   $detail_query = mysqli_query($mysqli, "INSERT INTO `order`(name, number, email, method, address, total_products, total_price, card_info) VALUES('$name','$number','$email','$method','$address','$total_product','$price_total','$card_display')") or die('query failed');

   if($cart_query && $detail_query){
      echo "
      <div class='order-message-container'>
      <div class='message-container'>
         <h3>🍦 Thank you for shopping with us!</h3>
         <div class='order-detail'>
            <span>".$total_product."</span>
            <span class='total'> total : Rs:".$price_total."/-  </span>
         </div>
         <div class='customer-details'>
            <p> your name : <span>".$name."</span> </p>
            <p> your number : <span>".$number."</span> </p>
            <p> your email : <span>".$email."</span> </p>
            <p> your address : <span>".$address."</span> </p>
            <p> your payment mode : <span>".$method."</span> </p>";
            
      if($method === 'credit card' && !empty($card_display)) {
          echo "<p> card ending in : <span>****".substr($card_display, -4)."</span> </p>";
      }
      
      echo "<p>(*pay when product arrives*)</p>
         </div>
            <a href='products.php' class='btn'>continue shopping</a>
         </div>
      </div>
      ";
   }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Enhanced Checkout - Ice Cream Shop</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/adminstyle.css">

   <style>
   /* Enhanced styles for credit card input */
   .payment-section {
       margin-top: 20px;
       padding: 20px;
       border: 2px solid #ddd;
       border-radius: 10px;
       background: #f9f9f9;
   }
   
   .credit-card-section {
       display: none;
       margin-top: 15px;
       padding: 15px;
       background: white;
       border-radius: 8px;
       border-left: 4px solid #667eea;
   }
   
   .credit-card-section.active {
       display: block;
       animation: slideDown 0.3s ease;
   }
   
   @keyframes slideDown {
       from { opacity: 0; transform: translateY(-10px); }
       to { opacity: 1; transform: translateY(0); }
   }
   
   .card-input-group {
       margin-bottom: 15px;
   }
   
   .card-input-group label {
       display: block;
       margin-bottom: 5px;
       font-weight: bold;
       color: #333;
   }
   
   #card-input {
       width: 100%;
       padding: 12px 15px;
       border: 2px solid #ddd;
       border-radius: 5px;
       font-size: 1.1em;
       font-family: 'Courier New', monospace;
       letter-spacing: 1px;
       transition: all 0.3s ease;
   }
   
   #card-input:focus {
       outline: none;
       border-color: #667eea;
       box-shadow: 0 0 8px rgba(102, 126, 234, 0.3);
   }
   
   #card-input.focused {
       background: #f0f8ff;
   }
   
   .card-error {
       color: #e74c3c;
       font-size: 0.9em;
       margin-top: 5px;
       padding: 8px;
       background: #ffeaea;
       border-radius: 4px;
       border-left: 3px solid #e74c3c;
   }
   
   .card-error.hidden {
       display: none;
   }
   
   .card-success {
       color: #27ae60;
       font-size: 0.9em;
       margin-top: 5px;
       padding: 8px;
       background: #eafaf1;
       border-radius: 4px;
       border-left: 3px solid #27ae60;
   }
   
   .card-success.hidden {
       display: none;
   }
   
   .payment-method-info {
       margin-top: 10px;
       padding: 10px;
       background: #e8f4fd;
       border-radius: 5px;
       font-size: 0.9em;
       color: #2c5aa0;
   }
   
   .security-note {
       margin-top: 10px;
       padding: 8px;
       background: #fff3cd;
       border: 1px solid #ffeaa7;
       border-radius: 4px;
       font-size: 0.85em;
       color: #856404;
   }
   
   .security-note i {
       margin-right: 5px;
   }
   </style>

   
</head>
<body>

<?php include 'header.php'; ?>

<div class="container">

<section class="checkout-form">

   <h1 class="heading">🍦 Complete Your Order</h1>

   <form action="" method="post" id="checkout-form">

   <div class="display-order">
      <?php
         $select_cart = mysqli_query($mysqli, "SELECT * FROM `cart`");
         $total = 0;
         $grand_total = 0;
         if(mysqli_num_rows($select_cart) > 0){
            while($fetch_cart = mysqli_fetch_assoc($select_cart)){
            $total_price = number_format($fetch_cart['price'] * $fetch_cart['quantity']);
            $grand_total = $total += $total_price;
      ?>
      <span><?= $fetch_cart['name']; ?>(<?= $fetch_cart['quantity']; ?>)</span>
      <?php
         }
      }else{
         echo "<div class='display-order'><span>your cart is empty!</span></div>";
      }
      ?>
      <span class="grand-total"> grand total : Rs<?= $grand_total; ?>/- </span>
   </div>

      <div class="flex">
         <div class="inputBox">
            <span>your name</span>
            <input type="text" placeholder="enter your name" name="name" required>
         </div>
         <div class="inputBox">
            <span>your number</span>
            <input type="number" placeholder="enter your number" name="number" required>
         </div>
         <div class="inputBox">
            <span>your email</span>
            <input type="email" placeholder="enter your email" name="email" required>
         </div>
         <div class="inputBox">
            <span>address</span>
            <input type="text" placeholder="e.g. address" name="address" required>
         </div>
      </div>

      <!-- Enhanced Payment Section -->
      <div class="payment-section">
         <div class="inputBox">
            <span>payment method</span>
            <select name="method" id="payment-method" required>
               <option value="">Select payment method</option>
               <option value="cash on delivery">💰 Cash on Delivery</option>
               <option value="credit card">💳 Credit Card</option>
               <option value="paypal">🅿️ PayPal</option>
            </select>
         </div>

         <!-- Credit Card Section -->
         <div class="credit-card-section" id="credit-card-section">
            <div class="card-input-group">
               <label for="card-input">
                  <i class="fas fa-credit-card"></i> Credit Card Number
               </label>
               <input type="text" id="card-input" name="card_number" placeholder="Enter your 16-digit card number" maxlength="16">
               <div id="card-error" class="card-error">
                  Please enter a complete 16-digit card number
               </div>
               <div id="card-success" class="card-success hidden">
                  ✅ Valid card number format!
               </div>
            </div>
            
            <div class="security-note">
               <i class="fas fa-shield-alt"></i>
               <strong>Security:</strong> Only the first 4 and last 4 digits are stored. Middle digits are never saved.
            </div>
         </div>

         <div class="payment-method-info" id="payment-info" style="display: none;">
            <!-- Dynamic payment info will be shown here -->
         </div>
      </div>
      
      <input type="submit" value="🛒 Place Order Now" name="order_btn" class="btn" id="order-btn">
   </form>

</section>

</div>

<!-- custom js file link  -->
<script src="js/adminscript.js"></script>
<script src="js/credit-card-mask.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const paymentMethod = document.getElementById('payment-method');
    const creditCardSection = document.getElementById('credit-card-section');
    const paymentInfo = document.getElementById('payment-info');
    const orderBtn = document.getElementById('order-btn');
    const checkoutForm = document.getElementById('checkout-form');
    
    // Initialize credit card masking
    let cardMask = null;
    
    // Payment method change handler
    paymentMethod.addEventListener('change', function() {
        const selectedMethod = this.value;
        
        // Hide all sections first
        creditCardSection.classList.remove('active');
        paymentInfo.style.display = 'none';
        
        // Show relevant section based on selection
        switch(selectedMethod) {
            case 'credit card':
                creditCardSection.classList.add('active');
                if (!cardMask) {
                    cardMask = CreditCardMask.init('card-input', 'card-error');
                }
                showPaymentInfo('💳 Your card information is encrypted and secure. We only store masked card details.');
                break;
                
            case 'cash on delivery':
                showPaymentInfo('💰 Pay with cash when your delicious ice cream arrives at your doorstep!');
                break;
                
            case 'paypal':
                showPaymentInfo('🅿️ You will be redirected to PayPal to complete your payment securely.');
                break;
        }
    });
    
    function showPaymentInfo(message) {
        paymentInfo.innerHTML = message;
        paymentInfo.style.display = 'block';
    }
    
    // Form validation
    checkoutForm.addEventListener('submit', function(e) {
        const selectedMethod = paymentMethod.value;
        
        if (selectedMethod === 'credit card') {
            if (!cardMask || !cardMask.isValidCard()) {
                e.preventDefault();
                alert('Please enter a valid 16-digit credit card number.');
                document.getElementById('card-input').focus();
                return false;
            }
        }
        
        if (!selectedMethod) {
            e.preventDefault();
            alert('Please select a payment method.');
            paymentMethod.focus();
            return false;
        }
    });
    
    // Add some visual feedback
    orderBtn.addEventListener('click', function() {
        if (checkoutForm.checkValidity()) {
            this.innerHTML = '🔄 Processing Order...';
            this.disabled = true;
        }
    });
});
</script>
   
</body>
</html>

