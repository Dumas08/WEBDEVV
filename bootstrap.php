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
  <title>Jeweluxe - Bootstrap</title>

  <!-- Bootstrap CSS (comment out to see plain HTML) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <!-- Custom CSS -->
  <link href="styles.css" rel="stylesheet">
</head>
<body>
  <div class="main-content">

  <!-- NAVBAR -->
  <?php include_once __DIR__ . '/includes/navbar.php'; ?>

  <!-- HERO -->
  <header class="text-center text-white py-5 bg-dark" style="background:url(Video/wallpaper.jpg) center/cover no-repeat;">
    <div class="container">
      <h1 class="display-4">Shine Bright with Jeweluxe</h1>
      <p class="lead">Discover timeless jewelry for every occasion!</p>
      <div class="mt-4">
        <a href="products.php" class="btn btn-primary btn-lg me-3">Shop Collection</a>
        <a href="about.php" class="btn btn-outline-light btn-lg">Learn More</a>
      </div>
    </div>
  </header>

  <!-- FEATURED SECTION -->
  <section class="py-5">
    <div class="container">
      <h2 class="text-center mb-5">Why Choose Jeweluxe?</h2>
      <div class="row">
        <div class="col-md-4 mb-4">
          <div class="text-center">
            <i class="fas fa-gem fa-3x text-primary mb-3"></i>
            <h4>Premium Quality</h4>
            <p>Each piece is crafted with the finest materials and attention to detail.</p>
          </div>
        </div>
        <div class="col-md-4 mb-4">
          <div class="text-center">
            <i class="fas fa-shipping-fast fa-3x text-primary mb-3"></i>
            <h4>Fast Shipping</h4>
            <p>Quick and secure delivery to your doorstep worldwide.</p>
          </div>
        </div>
        <div class="col-md-4 mb-4">
          <div class="text-center">
            <i class="fas fa-heart fa-3x text-primary mb-3"></i>
            <h4>Customer Love</h4>
            <p>Join thousands of satisfied customers who trust Jeweluxe.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- PRODUCTS -->
  <section class="py-100">
    <div class="container">
      <h2 class="text-center mb-10" style="
        font-size: 1.8rem;
        font-weight: bold;
        color: #8B4513;
        letter-spacing: 2px;
        align-items: center;
      ">
        Featured Products
      </h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card h-100">
            <video src="Video/bracelet.mp4" class="card-img-top" autoplay muted loop poster="" style="width:100%;height:auto;">
            </video>
            <div class="card-body">
              <h5 class="card-title">Bracelet</h5>
              <p class="card-text">₱2,345.00</p>
              <a href="#" class="btn btn-primary w-100">Add to Cart</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100">
            <video src="Video/earring.mp4" class="card-img-top" autoplay muted loop poster="" style="width:100%;height:auto;">
            </video>
            <div class="card-body">
              <h5 class="card-title">Earrings</h5>
              <p class="card-text">₱1,600.00</p>
              <a href="#" class="btn btn-primary w-100">Add to Cart</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100">
            <video src="Video/necklace.mp4" class="card-img-top" autoplay muted loop poster="" style="width:100%;height:auto;">
            </video>
            <div class="card-body">
              <h5 class="card-title">Necklace</h5>
              <p class="card-text">₱2,499.00</p>
              <a href="#" class="btn btn-primary w-100">Add to Cart</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  </div>
  <footer class="bg-light text-dark text-center py-3">
    <p class="mb-0">© 2025 Jeweluxe | Exquisite Jewelry for You</p>
  </footer>

  <?php include_once __DIR__ . '/includes/modals.php'; ?>
  <?php include_once __DIR__ . '/includes/footer.php'; ?>

</body>
</html>