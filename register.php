<?php
// Simple registration handler (no hashing, no validation, no uniqueness checks)
require_once 'db.php'; // provides $pdo (PDO)
require_once __DIR__ . '/includes/auth.php';
// ensure session available for shared navbar/modal behavior
init_session();

// detect AJAX / XHR requests (accept JSON or X-Requested-With)
$isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
      || (isset($_SERVER['HTTP_ACCEPT']) && stripos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  if ($isAjax) {
    header('Content-Type: application/json', true, 405);
    echo json_encode(['success' => false, 'error' => 'method_not_allowed']);
    exit;
  }
  header('Location: home.php');
  exit;
}

$first = isset($_POST['first_name']) ? trim($_POST['first_name']) : '';
$last = isset($_POST['last_name']) ? trim($_POST['last_name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

// Basic server-side validation
$errors = [];
if ($first === '') $errors[] = 'First name is required.';
if ($last === '') $errors[] = 'Last name is required.';
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email address is required.';
if ($username === '') $errors[] = 'Username is required.';
if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';

// Determine which email and username column names the `users` table uses
$ok = false;
$error = null;
$emailColumn = null;
$usernameColumn = null;
$canInsert = true;
try {
  // Look for expected column variants in INFORMATION_SCHEMA
  $colStmt = $pdo->prepare(
    "SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'users' AND COLUMN_NAME IN ('email','email_address','username','user_name')"
  );
  // $db is defined in db.php
  $colStmt->execute([$db]);
  $cols = $colStmt->fetchAll(PDO::FETCH_COLUMN);

  foreach ($cols as $c) {
    if (in_array($c, ['email', 'email_address'])) {
      $emailColumn = $c;
    }
    if (in_array($c, ['username', 'user_name'])) {
      $usernameColumn = $c;
    }
  }

  // If no matching columns found, check if the table exists at all
  if (!$emailColumn || !$usernameColumn) {
    $tblStmt = $pdo->prepare("SELECT COUNT(*) FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'users'");
    $tblStmt->execute([$db]);
    if ($tblStmt->fetchColumn() == 0) {
      throw new Exception("Required table 'users' not found in database '$db'. Run sql/create_users_table.sql to create it.");
    }
    // Give specific guidance about which column is missing
    $missing = [];
    if (!$emailColumn) $missing[] = "email or email_address";
    if (!$usernameColumn) $missing[] = "username or user_name";
    throw new Exception("Missing column(s) in 'users' table: " . implode(', ', $missing) . ". Please adjust the schema or update register.php to match your column names.");
  }

} catch (Exception $e) {
  $canInsert = false;
  $errors[] = $e->getMessage();
}

// If no validation errors so far, check uniqueness of email and username
if ($canInsert && empty($errors)) {
  try {
    $sql = "SELECT COUNT(*) FROM users WHERE ({$emailColumn} = :email OR {$usernameColumn} = :username)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':email' => $email, ':username' => $username]);
    $count = (int)$stmt->fetchColumn();
    if ($count > 0) {
      $errors[] = 'An account with that email or username already exists.';
    }
  } catch (Exception $e) {
    $errors[] = 'Error checking existing users: ' . $e->getMessage();
  }
}

// Determine password column name if possible
$passwordColumn = 'password';
try {
  $pwdStmt = $pdo->prepare(
    "SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'users' AND COLUMN_NAME IN ('password','pass','passwd')"
  );
  $pwdStmt->execute([$db]);
  $pwdCols = $pwdStmt->fetchAll(PDO::FETCH_COLUMN);
  if (!empty($pwdCols)) {
    $passwordColumn = $pwdCols[0];
  }
} catch (Exception $e) {
  // ignore and default to 'password'
}

// If still OK, insert with hashed password
if ($canInsert && empty($errors)) {
  try {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (first_name, last_name, {$emailColumn}, {$usernameColumn}, {$passwordColumn}) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $ok = $stmt->execute([$first, $last, $email, $username, $hash]);
    if ($ok) {
      // Successfully created account; do not auto-login here — redirect to login page.
    }
  } catch (Exception $e) {
    $ok = false;
    $errors[] = $e->getMessage();
  }
}

// If inserted successfully, respond appropriately
if (!empty($ok)) {
  if ($isAjax) {
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'message' => 'Account created']);
    exit;
  }
  // Redirect to the login page with a success flag so user can sign in
  header('Location: login.php?registered=1');
  exit;
}

// If AJAX caller expects JSON, return structured errors
if ($isAjax) {
  header('Content-Type: application/json');
  echo json_encode(['success' => false, 'errors' => $errors]);
  exit;
}

// Expose errors as a single string for the HTML view
$error = '';
if (!empty($errors)) {
  $error = implode('<br>', array_map('htmlspecialchars', $errors));
}

?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registration Result</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="styles.css" rel="stylesheet">
  </head>
  <body class="bg-light">
    <?php include_once __DIR__ . '/includes/navbar.php'; ?>
    <div class="container py-5">
      <div class="row justify-content-center">
        <div class="col-md-6">
          <div class="card">
            <div class="card-body text-center">
              <?php if (!empty($ok)) : ?>
                <h4 class="text-success">Account created</h4>
                <p class="mb-3">Your account has been created successfully.</p>
                <a href="home.php" class="btn btn-primary">Return to Home</a>
              <?php else: ?>
                <h4 class="text-danger">Registration failed</h4>
                <?php if (!empty($errors)): ?>
                  <div class="text-start small text-muted mb-3">
                    <strong>Errors encountered:</strong>
                    <ul>
                      <?php foreach ($errors as $err): ?>
                        <li><?php echo htmlspecialchars($err); ?></li>
                      <?php endforeach; ?>
                    </ul>
                  </div>
                <?php else: ?>
                  <p class="text-muted small">An error occurred while creating your account.</p>
                <?php endif; ?>
                <a href="home.php" class="btn btn-secondary">Back</a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </div>

    <?php include_once __DIR__ . '/includes/modals.php'; ?>
    <?php include_once __DIR__ . '/includes/footer.php'; ?>

  </body>
</html>
