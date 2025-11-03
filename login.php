<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Jeweluxe - Login</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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
      <h1 class="display-4">Welcome Back to Jeweluxe</h1>
      <p class="lead">Sign in to access your account and continue shopping!</p>
    </div>
  </header>

  <!-- LOGIN FORM SECTION -->
  <section class="py-5">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
          <div class="contact-form-card">
            <h3 class="text-center mb-4">👤 Account Login</h3>
            <?php if (isset($_GET['registered']) && $_GET['registered'] == '1'): ?>
              <div class="alert alert-success text-center">Your account was created. Please sign in.</div>
            <?php endif; ?>
            <form id="loginForm" method="post" action="login_handler.php">
              <input type="hidden" name="redirect_to" value="home.php">
              <div class="mb-3">
                <label for="loginEmail" class="form-label">Email Address</label>
                <input name="email" type="email" class="form-control" id="loginEmail" placeholder="Enter your email" required>
              </div>
              <div class="mb-3">
                <label for="loginPassword" class="form-label">Password</label>
                <div class="input-group password-group">
                  <input name="password" type="password" class="form-control" id="loginPassword" placeholder="Enter your password" data-required="true">
                  <button class="btn btn-outline-secondary toggle-password" type="button" id="toggleLoginPassword" data-target="#loginPassword">
                    <i class="fas fa-eye" id="loginPasswordIcon"></i>
                  </button>
                </div>
              </div>
              <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="rememberMe">
                <label class="form-check-label" for="rememberMe">
                  Remember me
                </label>
              </div>
              <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">Sign In</button>
              </div>
            </form>
            <hr class="my-4">
            <div class="text-center">
              <p class="mb-3">Don't have an account yet?</p>
              <button type="button" class="btn btn-outline-primary" onclick="window.location.href='home.php'">
                Go Back to Home
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <?php include_once __DIR__ . '/includes/modals.php'; ?>
  <?php include_once __DIR__ . '/includes/footer.php'; ?>

</body>
</html>