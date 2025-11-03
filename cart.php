<?php
require_once __DIR__ . '/includes/auth.php';
// ensure the session is started before any output
init_session();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Jeweluxe - Cart</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <!-- Custom CSS -->
  <link href="styles.css" rel="stylesheet">
  <link href="css/custom.css" rel="stylesheet">
</head>
<body>
  <div class="main-content">

  <!-- NAVBAR -->
  <?php include_once __DIR__ . '/includes/navbar.php'; ?>

  <!-- HERO -->
  <header class="text-center text-white py-5 bg-dark" style="background:url(Video/wallpaper.jpg) center/cover no-repeat;">
    <div class="container">
      <h1 class="display-4">Your Shopping Cart</h1>
      <p class="lead">Review your selected jewelry items before checkout!</p>
    </div>
  </header>

  <!-- CART CONTENT -->
  <section class="py-5">
    <div class="container">
      <!-- Empty Cart Content -->
      <div id="emptyCart" class="text-center py-5">
        <div class="mb-4">
          <i class="fas fa-shopping-cart fa-5x text-primary opacity-75"></i>
        </div>
        <h3 class="mb-3">Your cart is empty</h3>
        <p class="text-muted mb-4 col-md-6 mx-auto">Discover our beautiful collection of jewelry and add your favorite pieces to your cart.</p>
        <div class="d-flex justify-content-center gap-3">
          <a href="products.php" class="btn btn-primary btn-lg">
            <i class="fas fa-shopping-bag me-2"></i>Browse Products
          </a>
          <a href="home.php" class="btn btn-outline-secondary btn-lg">
            <i class="fas fa-home me-2"></i>Return to Home
          </a>
        </div>
      </div>
      
      <!-- Cart Items -->
      <div id="cartItems" style="display: none;">
        <div class="row">
          <div class="col-lg-8">
            <div class="card mb-4">
              <div class="card-header bg-light">
                <h5 class="mb-0">Shopping Cart (<span id="cartItemCount">0</span> items)</h5>
              </div>
              <div class="card-body">
                <div class="cart-item-list">
                  <!-- Cart items will be dynamically inserted here -->
                </div>
              </div>
            </div>
          </div>
          
          <div class="col-lg-4">
            <div class="card">
              <div class="card-header bg-light">
                <h5 class="mb-0">Order Summary</h5>
              </div>
              <div class="card-body">
                <div class="d-flex justify-content-between mb-3">
                  <span>Subtotal</span>
                  <span id="cartSubtotal">₱0.00</span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                  <span>Shipping</span>
                  <span>₱150.00</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-3">
                  <strong>Total</strong>
                  <strong id="cartTotal">₱0.00</strong>
                </div>
                <button id="checkoutBtn" class="btn btn-success w-100">Proceed to Checkout</button>
              </div>
            </div>
            
            <!-- Checkout Form (initially hidden) -->
            <div id="checkoutForm" class="card mt-3" style="display: none;">
              <div class="card-header bg-light">
                <h5 class="mb-0">Checkout</h5>
              </div>
              <div class="card-body">
                <form id="paymentForm">
                  <div class="mb-3">
                    <label for="fullName" class="form-label">Full Name</label>
                    <input type="text" class="form-control" id="fullName" required>
                  </div>
                  <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" required>
                  </div>
                  <div class="mb-3">
                    <label for="address" class="form-label">Shipping Address</label>
                    <textarea class="form-control" id="address" rows="3" required></textarea>
                  </div>
                  <div class="mb-3">
                    <label for="cardNumber" class="form-label">Card Number</label>
                    <input type="text" class="form-control" id="cardNumber" placeholder="XXXX XXXX XXXX XXXX" required>
                  </div>
                  <div class="row">
                    <div class="col-md-6 mb-3">
                      <label for="expDate" class="form-label">Expiration Date</label>
                      <input type="text" class="form-control" id="expDate" placeholder="MM/YY" required>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label for="cvv" class="form-label">CVV</label>
                      <input type="text" class="form-control" id="cvv" placeholder="XXX" required>
                    </div>
                  </div>
                  <button type="submit" class="btn btn-primary w-100">Complete Order</button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  
  <!-- PRODUCT RECOMMENDATIONS -->
  <section class="py-4 bg-light">
    <div class="container">
      <h3 class="mb-4">You might also like</h3>
      <div class="row g-4">
        <!-- Recommendation 1 -->
        <div class="col-md-3">
          <div class="card product-card h-100" data-id="rec1" data-name="Pearl Earrings" data-price="1200" data-image="image/earpearl.jpg" data-sku="PEARL001">
            <div class="img-container" style="height: 200px; display: flex; align-items: center; justify-content: center;">
              <img src="image/earpearl.jpg" class="card-img-top" alt="Pearl Earrings" style="max-height: 180px; width: auto;">
            </div>
            <div class="card-body">
              <h5 class="card-title">Pearl Earrings</h5>
              <p class="card-text">₱1,200.00</p>
              <button class="btn btn-primary add-to-cart">Add to Cart</button>
            </div>
          </div>
        </div>  
        <!-- Recommendation 2 -->
        <div class="col-md-3">
          <div class="card product-card h-100" data-id="rec2" data-name="Lotus Bracelet" data-price="1500" data-image="image/lotusbrace.jpg" data-sku="LOTUS001">
            <div class="img-container" style="height: 200px; display: flex; align-items: center; justify-content: center;">
              <img src="image/lotusbrace.jpg" class="card-img-top" alt="Lotus Bracelet" style="max-height: 180px; width: auto;">
            </div>
            <div class="card-body">
              <h5 class="card-title">Lotus Bracelet</h5>
              <p class="card-text">₱1,500.00</p>
              <button class="btn btn-primary add-to-cart">Add to Cart</button>
            </div>
          </div>
        </div>
        <!-- Recommendation 3 -->
        <div class="col-md-3">
          <div class="card product-card h-100" data-id="rec3" data-name="Pearl Necklace" data-price="2200" data-image="image/neckpearl.jpg" data-sku="NECKP001">
            <div class="img-container" style="height: 200px; display: flex; align-items: center; justify-content: center;">
              <img src="image/neckpearl.jpg" class="card-img-top" alt="Pearl Necklace" style="max-height: 180px; width: auto;">
            </div>
            <div class="card-body">
              <h5 class="card-title">Pearl Necklace</h5>
              <p class="card-text">₱2,200.00</p>
              <button class="btn btn-primary add-to-cart">Add to Cart</button>
            </div>
          </div>
        </div>
        <!-- Recommendation 4 -->
        <div class="col-md-3">
          <div class="card product-card h-100" data-id="rec4" data-name="Lotus Earrings" data-price="1300" data-image="image/earlotus.jpg" data-sku="EARLOT001">
            <div class="img-container" style="height: 200px; display: flex; align-items: center; justify-content: center;">
              <img src="image/earlotus.jpg" class="card-img-top" alt="Lotus Earrings" style="max-height: 180px; width: auto;">
            </div>
            <div class="card-body">
              <h5 class="card-title">Lotus Earrings</h5>
              <p class="card-text">₱1,300.00</p>
              <button class="btn btn-primary add-to-cart">Add to Cart</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <?php include_once __DIR__ . '/includes/footer.php'; ?>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Cart Script -->
  <script src="js/cart.js"></script>
  <script>
    // Initialize cart page functionality
    document.addEventListener('DOMContentLoaded', function() {
      // Render cart on page load
      renderCartPage();
      
      // Setup checkout button
      const checkoutBtn = document.getElementById('checkoutBtn');
      if (checkoutBtn) {
        checkoutBtn.addEventListener('click', function() {
          const checkoutForm = document.getElementById('checkoutForm');
          checkoutForm.style.display = 'block';
          this.style.display = 'none';
        });
      }
      
      // Setup payment form submission
      const paymentForm = document.getElementById('paymentForm');
      if (paymentForm) {
        paymentForm.addEventListener('submit', function(e) {
          e.preventDefault();
          alert('Thank you for your order! Your payment has been processed.');
          // Clear cart and redirect to home
  <?php include_once __DIR__ . '/includes/modals.php'; ?>
  <!-- Footer removed as requested -->

</body>
</html>