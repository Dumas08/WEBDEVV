// Lightweight auth behavior: preview & inline feedback
$(document).ready(function() {
  // Live preview for non-sensitive fields
  function updatePreview() {
    const first = $('#firstName').val().trim();
    const last = $('#lastName').val().trim();
    const email = $('#registerEmail').val().trim();
    const username = $('#username').val().trim();

    if (first || last || email || username) {
      $('#registerPreview').show();
      $('#previewFirstLast').text((first || '') + (first && last ? ' ' : '') + (last || ''));
      $('#previewEmail').text(email ? 'Email: ' + email : '');
      $('#previewUsername').text(username ? 'Username: ' + username : '');
    } else {
      $('#registerPreview').hide();
    }
  }

  $('#firstName, #lastName, #registerEmail, #username').on('input', updatePreview);

  // Password validation helper functions
  function validatePassword(password) {
    const minLength = 8;
    const hasUpperCase = /[A-Z]/.test(password);
    const hasLowerCase = /[a-z]/.test(password);
    const hasNumbers = /\d/.test(password);
    const hasSpecialChars = /[!@#$%^&*(),.?":{}|<>]/.test(password);
    
    const requirements = [
      { met: password.length >= minLength, text: 'At least 8 characters' },
      { met: hasUpperCase, text: 'One uppercase letter' },
      { met: hasLowerCase, text: 'One lowercase letter' },
      { met: hasNumbers, text: 'One number' },
      { met: hasSpecialChars, text: 'One special character' }
    ];
    
    const score = requirements.filter(r => r.met).length;
    const strength = score < 2 ? 'weak' : (score < 4 ? 'medium' : 'strong');
    
    return { 
      isValid: score >= 3, 
      requirements,
      score,
      strength
    };
  }

  function updatePasswordStrength($input, validation) {
    const $group = $input.closest('.mb-3');
    let $requirements = $group.find('.password-requirements');
    
    if (!$requirements.length) {
      $requirements = $('<div class="password-requirements small mt-2"></div>');
      const $meter = $('<div class="progress" style="height: 5px;"><div class="progress-bar"></div></div>');
      $group.append($requirements).append($meter);
    }

    // Update requirements list
    const reqHtml = validation.requirements.map(r => 
      `<div class="requirement ${r.met ? 'text-success' : 'text-muted'}">
        <i class="fas fa-${r.met ? 'check' : 'circle'} me-1"></i>${r.text}
      </div>`
    ).join('');
    
    $requirements.html(reqHtml);

    // Update strength meter
    const $progress = $group.find('.progress-bar');
    const percentage = (validation.score / validation.requirements.length) * 100;
    const colorClass = validation.strength === 'weak' ? 'bg-danger' : 
                      (validation.strength === 'medium' ? 'bg-warning' : 'bg-success');
                      
    $progress
      .removeClass('bg-danger bg-warning bg-success')
      .addClass(colorClass)
      .css('width', percentage + '%');
  }

  // Show inline feedback messages
  function showFeedback(message, type) {
    // type: 'success' | 'danger' | 'info'
    const cls = type === 'success' ? 'alert-success' : (type === 'danger' ? 'alert-danger' : 'alert-info');
    $('#registerFeedback').html('<div class="alert ' + cls + ' small mb-0">' + message + '</div>');
  }

  // Live password validation
  $('#registerPassword').on('input', function() {
    const $input = $(this);
    const validation = validatePassword($input.val());
    updatePasswordStrength($input, validation);
  });

  // Intercept register form and submit via AJAX to keep user in modal
  $('#registerForm').on('submit', function(e) {
    e.preventDefault();
    const $form = $(this);
    const action = $form.attr('action') || 'register.php';

    // Enhanced client-side validation
    const firstName = $('#firstName').val().trim();
    const lastName = $('#lastName').val().trim();
    const email = $('#registerEmail').val().trim();
    const username = $('#username').val().trim();
    const password = $('#registerPassword').val();
    const confirmPassword = $('#confirmPassword').val();
    // agree checkbox may not exist on modal variant
    const agree = $('#agreeTerms').length ? $('#agreeTerms').is(':checked') : true;

    if (!firstName || !lastName || !email || !username || !password || !confirmPassword) {
      showFeedback('Please fill in all required fields.', 'danger');
      return false;
    }

    // Enhanced password validation
    const validation = validatePassword(password);
    if (!validation.isValid) {
      showFeedback('Please ensure your password meets the minimum requirements.', 'danger');
      return false;
    }

    if (password !== confirmPassword) {
      showFeedback('Passwords do not match.', 'danger');
      return false;
    }

    if (!agree) {
      showFeedback('You must agree to the Terms and Conditions.', 'danger');
      return false;
    }

    // submit via AJAX
    $form.find('button[type="submit"]').prop('disabled', true).text('Creating...');
    $.ajax({
      url: action,
      method: 'POST',
      data: $form.serialize(),
      dataType: 'json'
    }).done(function(resp) {
      if (resp && resp.success) {
        showFeedback('Account created successfully! Please sign in.', 'success');
        $form[0].reset();
        $('#registerPreview').hide();
        // close register modal and open account modal so user can login
        setTimeout(function(){
          var regModal = bootstrap.Modal.getInstance(document.getElementById('registerModal'));
          if (regModal) regModal.hide();
          var accModalEl = document.getElementById('accountModal');
          var accModal = new bootstrap.Modal(accModalEl);
          accModal.show();
        }, 700);
      } else {
        // show errors returned from server (array or message)
        if (resp && resp.errors) {
          const list = $('<ul class="mb-0"></ul>');
          resp.errors.forEach(function(err){ list.append($('<li>').text(err)); });
          $('#registerFeedback').html($('<div class="alert alert-danger small mb-0">').append(list));
        } else {
          const msg = (resp && resp.error) ? resp.error : 'Registration failed';
          showFeedback(msg, 'danger');
        }
      }
    }).fail(function() {
      showFeedback('An error occurred while creating account.', 'danger');
    }).always(function() {
      $form.find('button[type="submit"]').prop('disabled', false).text('Create Account');
    });

    return false;
  });

  // Simple, direct password toggle handlers
  // Password visibility toggles are handled centrally in `js/validation.js` via delegated
  // click listeners on elements with the `.toggle-password` class. Removing local
  // duplicate handlers avoids conflicting behavior between the two scripts.

  // AJAX login: intercept login form if present
  $(document).on('submit', '#loginForm', function(e) {
    e.preventDefault();
    const $form = $(this);
    const url = $form.attr('action') || 'login_handler.php';
    const data = $form.serialize();

    // disable form while submitting
    $form.find('button[type="submit"]').prop('disabled', true).text('Signing in...');

    $.ajax({
      url: url,
      method: 'POST',
      data: data,
      dataType: 'json'
    }).done(function(resp) {
      if (resp && resp.success) {
        // Update modal body to show signed-in UI
        const display = $('<div class="text-center py-3">'
          + '<h5>Signed in as</h5>'
          + '<p class="lead">' + $('<div>').text(resp.user.display).html() + '</p>'
          + '<div class="d-grid gap-2">'
          + '<a class="btn btn-outline-secondary" href="logout.php">Sign Out</a>'
          + '</div>'
          + '</div>');

        const $modalBody = $form.closest('.modal-body');
        $modalBody.html(display);
      } else {
        const msg = (resp && resp.error) ? resp.error : 'Login failed';
        // show small inline alert above form
        $form.prepend('<div class="alert alert-danger small mb-3">' + $('<div>').text(msg).html() + '</div>');
      }
    }).fail(function() {
      $form.prepend('<div class="alert alert-danger small mb-3">An error occurred while signing in.</div>');
    }).always(function() {
      $form.find('button[type="submit"]').prop('disabled', false).text('Sign In');
    });
  });
});
