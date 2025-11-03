<?php
require_once 'db.php'; // provides $pdo

// Fetch all products from the `products` table
try {
    $stmt = $pdo->query('SELECT id as product_id, name as product_name, price as product_price, image as product_image FROM products ORDER BY id ASC');
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    // In production you might log this and return a friendly message
    http_response_code(500);
    echo '<p>Error fetching products: ' . htmlspecialchars($e->getMessage()) . '</p>';
    exit;
}

// Helper: render products as HTML (simple card grid). Consumers can also include this file and use $products directly.
function render_products_grid(array $products) {
    if (empty($products)) {
        echo '<p class="text-muted">No products found.</p>';
        return;
    }

    // base URL path for this project (e.g. "/WEBDEV-main/WEBDEV-main")
    $baseUrl = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
    $docRoot = rtrim(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']), '/');
    $placeholderRel = $baseUrl . '/image/placeholder.png';

    echo '<div class="row">';
    foreach ($products as $p) {
        $rawImg = isset($p['product_image']) ? trim($p['product_image']) : '';
        $name = htmlspecialchars($p['product_name'], ENT_QUOTES, 'UTF-8');
        $price = htmlspecialchars(number_format((float)$p['product_price'], 2), ENT_QUOTES, 'UTF-8');

        // Determine web URL for image
        if ($rawImg === '') {
            $imgUrl = $placeholderRel;
        } elseif (preg_match('#^(https?://|//)#i', $rawImg)) {
            // already a full URL
            $imgUrl = $rawImg;
        } else {
            // expected relative filename stored in DB, build web path and filesystem path
            $rel = $baseUrl . '/image/' . $rawImg;               // web-relative path
            $fs = $docRoot . $rel;                              // filesystem path
            if (file_exists($fs)) {
                $imgUrl = $rel;
            } else {
                // also check if the DB value already contains a relative path like "image/..."
                $altRel = $baseUrl . '/' . ltrim($rawImg, '/');
                $altFs  = $docRoot . $altRel;
                if (file_exists($altFs)) {
                    $imgUrl = $altRel;
                } else {
                    $imgUrl = $placeholderRel;
                }
            }
        }

        $imgEsc = htmlspecialchars($imgUrl, ENT_QUOTES, 'UTF-8');

        echo '<div class="col-md-4 mb-4">';
        echo '  <div class="card h-100">';
        echo '    <img src="' . $imgEsc . '" class="card-img-top" alt="' . $name . '" style="height:250px;object-fit:cover;">';
        echo '    <div class="card-body d-flex flex-column">';
        echo '      <h5 class="card-title">' . $name . '</h5>';
        echo '      <p class="card-text mt-auto">₱' . $price . '</p>';
        echo '    </div>';
        echo '  </div>';
        echo '</div>';
    }
    echo '</div>';
}


// If this file is requested directly, output a minimal HTML page to preview the products
if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'])) {
    ?><!doctype html>
    <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Products</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-light">
      <div class="container py-5">
        <h2 class="mb-4">Products</h2>
        <?php render_products_grid($products); ?>
      </div>
    </body>
    </html>
    <?php
}

// Export $products and render helper for include use
return;
