<?php
// Navbar include - expects session to be initialized and includes/auth.php loaded if needed
require_once __DIR__ . '/config.php';
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand text-start" href="<?php echo BASE_URL; ?>/home.php">← Jeweluxe</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/home.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/products.php">Products</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/about.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/contactus.php">Contact Us</a></li>
        <li class="nav-item">
          <?php 
          // Show cart as modal only on products page, otherwise link to cart page
          $current_page = basename($_SERVER['PHP_SELF']);
          if ($current_page === 'products.php'): 
          ?>
            <a class="nav-link position-relative" href="#" data-bs-toggle="modal" data-bs-target="#cartModal">
              🛒 Cart <span class="cart-count position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="display:none;">0</span>
            </a>
          <?php else: ?>
            <a class="nav-link position-relative" href="<?php echo BASE_URL; ?>/cart.php">
              🛒 Cart <span class="cart-count position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="display:none;">0</span>
            </a>
          <?php endif; ?>
        </li>
        <li class="nav-item"><a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#accountModal">👤 Account</a></li>
      </ul>
    </div>
  </div>
</nav>
