<?php
// Footer include: site footer and centralized scripts
?>
<footer class="bg-light text-dark text-center py-3">
  <p class="mb-0">© <?php echo date('Y'); ?> Jeweluxe | Exquisite Jewelry for You</p>
</footer>

<!-- Scripts: jQuery then Bootstrap bundle (includes Popper) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- App scripts -->
<script src="<?php echo asset('js/validation.js'); ?>"></script>
<script src="<?php echo asset('js/auth.js'); ?>"></script>
<script src="<?php echo asset('js/cart.js'); ?>"></script>
<script src="<?php echo asset('js/contact.js'); ?>"></script>
