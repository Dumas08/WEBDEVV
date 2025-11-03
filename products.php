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
  <title>Jeweluxe - Products</title>

  <!-- Bootstrap CSS -->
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
      <h1 class="display-4">Our Jewelry Collection</h1>
      <p class="lead">Discover timeless jewelry for every occasion!</p>
    </div>
  </header>

  <section class="container py-5">
    <?php
  // Load products once for all tabs
  require_once 'db.php';

  // Build a web-accessible image URL for a stored image filename.
  // If the DB stores only the filename (e.g. "anklet.jpg"), this returns 
  // "/<project_path>/image/anklet.jpg" which is correct for the browser.
  function image_url($raw) {
    $raw = trim((string)$raw);
    $docRoot = rtrim(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']), '/');
    $projectRel = str_replace('\\', '/', __DIR__);
    // convert filesystem project dir to web path by removing document root
    $projectRel = str_replace($docRoot, '', $projectRel);
    if ($projectRel === '') $projectRel = '/';
    // ensure leading slash
    if ($projectRel[0] !== '/') $projectRel = '/' . ltrim($projectRel, '/');

    $placeholder = $projectRel . '/image/placeholder.png';

    if ($raw === '') return $placeholder;
    // If raw is already a full URL or protocol-relative, use it
    if (preg_match('#^(https?://|//)#i', $raw)) return $raw;
    // If raw is an absolute web path (starts with /) just return it
    if (strpos($raw, '/') === 0) return $raw;

    // Candidate web path inside the project
    $candidate = $projectRel . '/image/' . ltrim($raw, '/');
    $fsCandidate = rtrim($docRoot, '/') . $candidate;
    if (file_exists($fsCandidate)) return $candidate;

    // Fallback: if the filename exists in __DIR__/image
    if (file_exists(__DIR__ . '/image/' . $raw)) return $projectRel . '/image/' . ltrim($raw, '/');

    return $placeholder;
  }
    
    // Function to determine category based on product name
    function getProductCategory($productName) {
        $name = strtolower($productName);
        if (strpos($name, 'ear') !== false) return 'earring';
        if (strpos($name, 'bracelet') !== false || strpos($name, 'anklet') !== false) return 'bracelet';
        if (strpos($name, 'neck') !== false) return 'necklace';
        return 'other';
    }
    
    try {
      $pstmt = $pdo->query('SELECT id as product_id, name as product_name, price as product_price, image as product_image FROM products ORDER BY id DESC');
      $prods = $pstmt->fetchAll(PDO::FETCH_ASSOC);
      
      // Add category to each product
      foreach ($prods as &$product) {
          $product['category'] = getProductCategory($product['product_name']);
      }
    } catch (Exception $e) {
      $prods = [];
    }
    ?>
    <!-- Tabs navigation -->
    <ul class="nav nav-tabs justify-content-center mb-4" id="productTabs" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button" role="tab" aria-controls="all" aria-selected="true">All</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="bracelets-tab" data-bs-toggle="tab" data-bs-target="#bracelets" type="button" role="tab" aria-controls="bracelets" aria-selected="false">Bracelets</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="earrings-tab" data-bs-toggle="tab" data-bs-target="#earrings" type="button" role="tab" aria-controls="earrings" aria-selected="false">Earrings</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="necklaces-tab" data-bs-toggle="tab" data-bs-target="#necklaces" type="button" role="tab" aria-controls="necklaces" aria-selected="false">Necklaces</button>
      </li>
    </ul>
    <!-- Tabs content -->
    <div class="tab-content" id="productTabsContent">
      
      <!-- All products -->
      <div class="tab-pane fade show active" id="all" role="tabpanel" aria-labelledby="all-tab">
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
          <?php
          if (empty($prods)) {
            echo '<div class="col"><p class="text-muted">No products available.</p></div>';
          } else {
            foreach ($prods as $p) {
              $img = htmlspecialchars(image_url($p['product_image']), ENT_QUOTES, 'UTF-8');
              $name = htmlspecialchars($p['product_name']);
              $price = '₱' . number_format((float)$p['product_price'], 2);
          ?>
              <div class="col">
                <div class="card h-100 text-center product-card-large">
                  <img src="<?= $img ?>" class="card-img-top" alt="<?= $name ?>">
                  <div class="card-body">
                    <h5 class="card-title"><?= $name ?></h5>
                    <p class="card-text text-muted mb-2"><?= $price ?></p>
                    <a href="#" class="btn btn-primary w-100">Add to Cart</a>
                  </div>
                </div>
              </div>
          <?php
            }
          }
          ?>
        </div>
      </div>
         
     <!-- // Bracelets products -->
      <div class="tab-pane fade" id="bracelets" role="tabpanel" aria-labelledby="bracelets-tab">
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
          <?php
          $found = false;
          foreach ($prods as $p) {
            if (stripos($p['category'] ?? '', 'bracelet') === false) continue;
            $found = true;
            $img = htmlspecialchars(image_url($p['product_image']), ENT_QUOTES, 'UTF-8');
            $name = htmlspecialchars($p['product_name']);
            $price = '₱' . number_format((float)$p['product_price'], 2);
          ?>
            <div class="col">
              <div class="card h-100 text-center product-card-large">
                <img src="<?= $img ?>" class="card-img-top" alt="<?= $name ?>">
                <div class="card-body">
                  <h5 class="card-title"><?= $name ?></h5>
                  <p class="card-text text-muted mb-2"><?= $price ?></p>
                  <a href="#" class="btn btn-primary w-100">Add to Cart</a>
                </div>
              </div>
            </div>
          <?php } if (!$found) echo '<div class="col"><p class="text-muted">No products available.</p></div>'; ?>
        </div>
      </div>
         
      <!-- Earrings products -->
      <div class="tab-pane fade" id="earrings" role="tabpanel" aria-labelledby="earrings-tab">
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
          <?php
          $found = false;
          foreach ($prods as $p) {
            if (stripos($p['category'] ?? '', 'earring') === false) continue;
            $found = true;
            $img = htmlspecialchars(image_url($p['product_image']), ENT_QUOTES, 'UTF-8');
            $name = htmlspecialchars($p['product_name']);
            $price = '₱' . number_format((float)$p['product_price'], 2);
          ?>
            <div class="col">
              <div class="card h-100 text-center product-card-large">
                <img src="<?= $img ?>" class="card-img-top" alt="<?= $name ?>">
                <div class="card-body">
                  <h5 class="card-title"><?= $name ?></h5>
                  <p class="card-text text-muted mb-2"><?= $price ?></p>
                  <a href="#" class="btn btn-primary w-100">Add to Cart</a>
                </div>
              </div>
            </div>
          <?php } if (!$found) echo '<div class="col"><p class="text-muted">No products available.</p></div>'; ?>
        </div>
      </div>
      
      <!-- Necklaces products -->
    <div class="tab-pane fade" id="necklaces" role="tabpanel" aria-labelledby="necklaces-tab">
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
          <?php
          $found = false;
          foreach ($prods as $p) {
            if (stripos($p['category'] ?? '', 'necklace') === false) continue;
            $found = true;
            $img = htmlspecialchars(image_url($p['product_image']), ENT_QUOTES, 'UTF-8');
            $name = htmlspecialchars($p['product_name']);
            $price = '₱' . number_format((float)$p['product_price'], 2);
          ?>
            <div class="col">
              <div class="card h-100 text-center product-card-large">
                <img src="<?= $img ?>" class="card-img-top" alt="<?= $name ?>">
                <div class="card-body">
                  <h5 class="card-title"><?= $name ?></h5>
                  <p class="card-text text-muted mb-2"><?= $price ?></p>
                  <a href="#" class="btn btn-primary w-100">Add to Cart</a>
                </div>
              </div>
            </div>
          <?php } if (!$found) echo '<div class="col"><p class="text-muted">No products available.</p></div>'; ?>
        </div>
      </div>

    </div>
  </section>
  </div>
  </div>
  </div>

  <?php include_once __DIR__ . '/includes/modals.php'; ?>
  <?php include_once __DIR__ . '/includes/footer.php'; ?>

</body>
</html>