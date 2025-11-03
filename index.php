<?php
$page_title = 'Home';
require_once __DIR__ . '/includes/header.php';
?>
<body>
  <div class="main-content">
    <?php include_once __DIR__ . '/includes/navbar.php'; ?>

    <header class="text-center text-white py-5 bg-dark" style="background:url('<?php echo asset('Video/wallpaper.jpg'); ?>') center/cover no-repeat;">
    <div class="container">
      <h1 class="display-4">Welcome to Jeweluxe</h1>
      <p class="lead">Your journey to exquisite jewelry starts here!</p>
      <div class="mt-4">
        <a href="<?php echo BASE_URL; ?>/products.php" class="btn btn-primary btn-lg me-3">Explore Collection</a>
        <a href="<?php echo BASE_URL; ?>/about.php" class="btn btn-outline-light btn-lg">Learn More</a>
      </div>
    </div>
  </header>


  <section class="py-5">
    <div class="container">
      <h2 class="text-center mb-5">Quick Access</h2>
      <div class="row">
        <div class="col-md-4 mb-4">
          <div class="card h-100 text-center">
            <div class="card-body">
              <i class="fas fa-gem fa-3x text-primary mb-3"></i>
              <h5 class="card-title">Shop Jewelry</h5>
              <p class="card-text">Discover our stunning collection of rings, necklaces, earrings, and more.</p>
              <a href="<?php echo BASE_URL; ?>/products.php" class="btn btn-primary">Browse Products</a>
            </div>
          </div>
        </div>
        <div class="col-md-4 mb-4">
          <div class="card h-100 text-center">
            <div class="card-body">
              <i class="fas fa-info-circle fa-3x text-primary mb-3"></i>
              <h5 class="card-title">About Us</h5>
              <p class="card-text">Learn about our story, craftsmanship, and commitment to quality.</p>
              <a href="<?php echo BASE_URL; ?>/about.php" class="btn btn-primary">Learn More</a>
            </div>
          </div>
        </div>
        <div class="col-md-4 mb-4">
          <div class="card h-100 text-center">
            <div class="card-body">
              <i class="fas fa-envelope fa-3x text-primary mb-3"></i>
              <h5 class="card-title">Contact Us</h5>
              <p class="card-text">Get in touch with our team for any questions or assistance.</p>
              <a href="<?php echo BASE_URL; ?>/contactus.php" class="btn btn-primary">Contact Now</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>


  </div>

  <?php include_once __DIR__ . '/includes/modals.php'; ?>
  <?php include_once __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
