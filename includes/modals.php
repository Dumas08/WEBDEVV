<?php
// Shared modals (cart, account, register)
// Requires includes/auth.php for login state helpers
?>
<!-- Shopping Cart Modal -->
<div class="modal fade" id="cartModal" tabindex="-1" aria-labelledby="cartModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="cartModalLabel">🛒 Shopping Cart</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="emptyCartModal" class="text-center py-4">
          <div class="mb-3"><i class="fas fa-shopping-cart fa-4x text-primary opacity-75"></i></div>
          <h4 class="mb-3">Your cart is empty</h4>
          <p class="text-muted mb-4">Discover our beautiful collection and add your favorite pieces.</p>
          <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Continue Shopping</button>
        </div>
        <div id="cartModalItems" style="display: none;">
          <div class="cart-item-list"></div>
          <div class="cart-summary mt-4 pt-4 border-top">
            <div class="d-flex justify-content-between"><strong>Subtotal: <span class="modal-subtotal">₱0.00</span></strong></div>
          </div>
        </div>
      </div>
      <div class="modal-footer" id="cartFooter">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <a href="cart.php" class="btn btn-success">Proceed to Checkout</a>
      </div>
    </div>
  </div>
</div>

<!-- Account Modal -->
<div class="modal fade" id="accountModal" tabindex="-1" aria-labelledby="accountModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="accountModalLabel">👤 Account</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <?php
        if (!function_exists('init_session')) {
          // include auth helper if not already
          @include_once __DIR__ . '/auth.php';
        }
        init_session();
        if (function_exists('is_logged_in') && is_logged_in()):
          $u = current_user();
          $display = trim(($u['first_name'] ?? '') . ' ' . ($u['last_name'] ?? '')) ?: ($u['username'] ?? $u['email'] ?? '');
        ?>
          <div class="text-center py-3">
            <h5>Signed in as</h5>
            <p class="lead"><?php echo htmlspecialchars($display, ENT_QUOTES, 'UTF-8'); ?></p>
            <div class="d-grid gap-2"><a class="btn btn-outline-secondary" href="logout.php">Sign Out</a></div>
          </div>
        <?php else: ?>
          <form id="loginForm" method="post" action="login_handler.php" novalidate>
            <input type="hidden" name="redirect_to" value="<?php echo htmlspecialchars($_SERVER['REQUEST_URI'] ?? '/', ENT_QUOTES, 'UTF-8'); ?>">
            <div class="mb-3">
              <label for="loginEmail" class="form-label">Email or Username</label>
              <input name="email" type="text" class="form-control" id="loginEmail" placeholder="Enter your email or username" required data-bs-custom-class="custom-validation">
            </div>
            <div class="mb-3">
              <label for="loginPassword" class="form-label">Password</label>
              <div class="input-group">
                <input name="password" type="password" class="form-control" id="loginPassword" placeholder="Enter your password" required autocomplete="current-password">
                <button class="btn btn-outline-secondary toggle-password" type="button" id="toggleLoginPassword">
                  <i class="fas fa-eye"></i>
                </button>
              </div>
            </div>
            <div class="mb-3 form-check"><input type="checkbox" class="form-check-input" id="rememberMe"><label class="form-check-label" for="rememberMe">Remember me</label></div>
            <div class="d-grid gap-2"><button type="submit" class="btn btn-primary">Sign In</button></div>
            <div class="mt-3 text-center small">
              <span class="text-muted">Don't have an account?</span>
              <button type="button" class="btn btn-link btn-sm" data-bs-toggle="modal" data-bs-target="#registerModal" data-bs-dismiss="modal">Create New Account</button>
            </div>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<!-- Registration Modal -->
<div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="registerModalLabel">📝 Create New Account</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
          <form id="registerForm" method="post" action="register.php" novalidate>
          <div id="registerFeedback" class="mb-3" aria-live="polite"></div>
          <div class="row">
            <div class="col-md-6 mb-3"><label for="firstName" class="form-label">First Name</label><input type="text" class="form-control" id="firstName" name="first_name" required></div>
            <div class="col-md-6 mb-3"><label for="lastName" class="form-label">Last Name</label><input type="text" class="form-control" id="lastName" name="last_name" required></div>
          </div>
          <div class="mb-3"><label for="registerEmail" class="form-label">Email Address</label><input type="email" class="form-control" id="registerEmail" name="email" required></div>
          <div class="mb-3"><label for="username" class="form-label">Username</label><input type="text" class="form-control" id="username" name="username" required></div>
          <div class="mb-3">
            <label for="registerPassword" class="form-label">Password</label>
            <div class="input-group">
              <input type="password" class="form-control" id="registerPassword" name="password" required autocomplete="new-password">
              <button type="button" class="btn btn-outline-secondary toggle-password" tabindex="-1">
                <i class="fas fa-eye"></i>
              </button>
            </div>
            <div class="password-requirements mt-2"></div>
            <div class="progress mt-1" style="height: 5px;">
              <div class="progress-bar" role="progressbar" style="width: 0%"></div>
            </div>
          </div>
          <div class="mb-3">
            <label for="confirmPassword" class="form-label">Confirm Password</label>
            <div class="input-group">
              <input type="password" class="form-control" id="confirmPassword" name="confirm_password" required autocomplete="new-password">
              <button type="button" class="btn btn-outline-secondary toggle-password" tabindex="-1">
                <i class="fas fa-eye"></i>
              </button>
            </div>
          </div>
          <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="agreeTerms" required>
            <label class="form-check-label" for="agreeTerms">I agree to the <a href="#">Terms and Conditions</a></label>
          </div>
          <div class="d-grid gap-2"><button type="submit" class="btn btn-success">Create Account</button></div>
          <div class="mt-3 text-center small">
            <span class="text-muted">Already have an account?</span>
            <button type="button" class="btn btn-link btn-sm" data-bs-toggle="modal" data-bs-target="#accountModal" data-bs-dismiss="modal">Sign In</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
