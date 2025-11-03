console.debug('[validation.js] loaded');

document.addEventListener('DOMContentLoaded', function() {
  console.debug('[validation.js] DOMContentLoaded');
  // Disable browser validation on all forms
  document.querySelectorAll('form').forEach(form => {
    // set both attribute and property to be sure across browsers
    form.setAttribute('novalidate', 'novalidate');
    form.noValidate = true;
  });

  // Initialize our custom validation (idempotent)
  initializeValidation();

  // Setup password toggles (uses delegation so safe to call once)
  setupPasswordToggles();

  // Re-initialize validation for forms that may be inserted/moved when modals open
  // Listen for Bootstrap modal show event and re-run initialization (idempotent)
  document.addEventListener('shown.bs.modal', function (e) {
    console.debug('[validation.js] shown.bs.modal detected for', e && e.target ? e.target.id : e);
    initializeValidation();
  });
});

/**
 * Initialize validation on all forms
 */
function initializeValidation() {
  const forms = document.querySelectorAll('form');
  
  forms.forEach(form => {
    // Skip forms we've already initialized
    if (form.dataset && form.dataset.customValidationInitialized === 'true') return;

    // Attach submit handler only for forms NOT handled by dedicated JS (login/register)
    // The modal login/register forms use custom AJAX in js/auth.js; avoid double-binding
    if (!(form.id === 'loginForm' || form.id === 'registerForm')) {
      form.addEventListener('submit', function(event) {
        event.preventDefault(); // Always prevent default submission

        // Clear any previous form-level errors
        const formFeedback = form.querySelector('[id$="Feedback"]');
        if (formFeedback) {
          formFeedback.innerHTML = '';
          formFeedback.classList.remove('alert', 'alert-danger');
        }

        if (validateForm(form)) {
          // If validation passes, submit the form programmatically
          const formData = new FormData(form);
          fetch(form.action, {
            method: form.method || 'POST',
            body: formData,
            headers: {
              'X-Requested-With': 'XMLHttpRequest'
            }
          })
          .then(response => response.json())
          .then(data => {
            if (data.success) {
              window.location.href = data.redirect || window.location.href;
            } else {
              // Show error in feedback element
              if (formFeedback) {
                formFeedback.innerHTML = data.message || 'An error occurred. Please try again.';
                formFeedback.classList.add('alert', 'alert-danger');
              }
            }
          })
          .catch(error => {
            console.error('Error:', error);
            if (formFeedback) {
              formFeedback.innerHTML = 'An error occurred. Please try again.';
              formFeedback.classList.add('alert', 'alert-danger');
            }
          });
        }
      });
    }
    
  // Real-time validation on input
    const inputs = form.querySelectorAll('input, select, textarea');
    inputs.forEach(input => {
      // Validate on input with delay
      let timeout;
      input.addEventListener('input', function() {
        clearTimeout(timeout);
        timeout = setTimeout(() => validateInput(input), 300);
      });
      
      // Validate immediately on blur
      input.addEventListener('blur', function() {
        validateInput(input);
      });
      
      // Special handling for confirm password
      if (input.id === 'confirmPassword') {
        const password = form.querySelector('#registerPassword');
        if (password) {
          password.addEventListener('input', function() {
            if (input.value) {
              validateInput(input);
            }
          });
        }
      }
    });

    // mark this form initialized so we don't double-bind handlers
    if (form.dataset) form.dataset.customValidationInitialized = 'true';
  });
}

/**
 * Validate an entire form
 * @param {HTMLFormElement} form - The form to validate
 * @returns {boolean} - Whether the form is valid
 */
function validateForm(form) {
  let isValid = true;
  const inputs = form.querySelectorAll('input, select, textarea');
  
  inputs.forEach(input => {
    if (!validateInput(input)) {
      isValid = false;
    }
  });
  
  return isValid;
}

/**
 * Validate a single input field
 * @param {HTMLElement} input - The input to validate
 * @returns {boolean} - Whether the input is valid
 */
function validateInput(input) {
  let isValid = true;
  let errorMessage = '';
  
  // Clear previous validation state
  clearErrorFor(input);
  
  // Skip empty optional fields
  if (!input.required && !input.value.trim()) {
    return true;
  }
  
  // Clear previous error messages and icons
  clearErrorFor(input);
  
  // Remove any existing validation icons
  const passwordGroup = input.closest('.password-group');
  if (passwordGroup) {
    const existingIcon = passwordGroup.querySelector('.invalid-icon');
    if (existingIcon) {
      existingIcon.remove();
    }
    passwordGroup.classList.remove('is-invalid');
  }
  
  // Skip validation for non-required fields that are empty
  if (!input.hasAttribute('required') && !input.value.trim()) {
    return true;
  }
  
  // Validate based on input type
  switch(input.type) {
    case 'email':
      isValid = validateEmail(input.value);
      errorMessage = 'Please enter a valid email address';
      break;
    case 'password':
      isValid = validatePassword(input.value);
      errorMessage = 'Password must be at least 6 characters';
      break;
    case 'tel':
      isValid = validatePhone(input.value);
      errorMessage = 'Please enter a valid phone number';
      break;
    default:
      if (input.hasAttribute('required') && !input.value.trim()) {
        isValid = false;
        errorMessage = 'This field is required';
      }
  }
  
  // Handle custom validations based on id or name
  if (input.id === 'confirmPassword' || input.name === 'confirmPassword') {
    // Prefer the password inside the same form (register flow)
    let password = null;
    if (input.form) {
      password = input.form.querySelector('#registerPassword') || input.form.querySelector('input[name="password"]');
    }
    // Fallback to global selectors if not found in form
    password = password || document.querySelector('#registerPassword') || document.querySelector('input[name="password"]');
    if (password) {
      const pwVal = password.value.trim();
      const confirmVal = input.value.trim();
      console.log('[DEBUG] Comparing password and confirm:', JSON.stringify(pwVal), JSON.stringify(confirmVal));
      if (pwVal !== confirmVal) {
        isValid = false;
        errorMessage = 'Passwords do not match';
      }
    }
  }
  
  // Show error if invalid
  if (!isValid) {
    showErrorFor(input, errorMessage);
  }
  
  // If this is a password field, re-validate the confirm password in the same form
  if (input.type === 'password' && input.form) {
    const confirm = input.form.querySelector('#confirmPassword') || input.form.querySelector('input[name="confirm_password"]');
    if (confirm && confirm.value) {
      // small timeout to avoid re-entrancy while user types
      setTimeout(() => validateInput(confirm), 0);
    }
  }

  return isValid;
}

/**
 * Email validation
 * @param {string} email - The email to validate
 * @returns {boolean} - Whether the email is valid
 */
function validateEmail(email) {
  const re = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
  return re.test(String(email).toLowerCase());
}

/**
 * Password validation
 * @param {string} password - The password to validate
 * @returns {boolean} - Whether the password is valid
 */
function validatePassword(password) {
  const requirements = {
    length: password.length >= 8,
    uppercase: /[A-Z]/.test(password),
    lowercase: /[a-z]/.test(password),
    number: /[0-9]/.test(password),
    special: /[!@#$%^&*(),.?":{}|<>]/.test(password)
  };

  // Update password requirements display if it exists
  const requirementsList = document.querySelector('.password-requirements');
  if (requirementsList) {
    requirementsList.innerHTML = `
      <div class="requirement ${requirements.length ? 'text-success' : ''}" data-requirement="length">
        <i class="fas ${requirements.length ? 'fa-check' : 'fa-times'}"></i> At least 8 characters
      </div>
      <div class="requirement ${requirements.uppercase ? 'text-success' : ''}" data-requirement="uppercase">
        <i class="fas ${requirements.uppercase ? 'fa-check' : 'fa-times'}"></i> One uppercase letter
      </div>
      <div class="requirement ${requirements.lowercase ? 'text-success' : ''}" data-requirement="lowercase">
        <i class="fas ${requirements.lowercase ? 'fa-check' : 'fa-times'}"></i> One lowercase letter
      </div>
      <div class="requirement ${requirements.number ? 'text-success' : ''}" data-requirement="number">
        <i class="fas ${requirements.number ? 'fa-check' : 'fa-times'}"></i> One number
      </div>
      <div class="requirement ${requirements.special ? 'text-success' : ''}" data-requirement="special">
        <i class="fas ${requirements.special ? 'fa-check' : 'fa-times'}"></i> One special character
      </div>
    `;

    // Update progress bar
    const progress = document.querySelector('.progress-bar');
    if (progress) {
      const score = Object.values(requirements).filter(Boolean).length;
      const percentage = (score / 5) * 100;
      progress.style.width = `${percentage}%`;
      
      if (percentage <= 20) {
        progress.className = 'progress-bar bg-danger';
      } else if (percentage <= 60) {
        progress.className = 'progress-bar bg-warning';
      } else {
        progress.className = 'progress-bar bg-success';
      }
    }
  }

  // Return true only if all requirements are met
  return Object.values(requirements).every(Boolean);
}

/**
 * Phone validation
 * @param {string} phone - The phone number to validate
 * @returns {boolean} - Whether the phone number is valid
 */
function validatePhone(phone) {
  const re = /^[\+]?[(]?[0-9]{3}[)]?[-\s\.]?[0-9]{3}[-\s\.]?[0-9]{4,6}$/;
  return re.test(String(phone));
}

/**
 * Show error message for an input
 * @param {HTMLElement} input - The input with an error
 * @param {string} message - The error message
 */
function showErrorFor(input, message) {
  const formGroup = input.closest('.mb-3') || input.parentElement;
  const passwordGroup = input.closest('.password-group');
  const inputGroup = input.closest('.input-group');

  // Create error message element
  const errorElement = document.createElement('div');
  errorElement.className = 'invalid-feedback d-block';
  errorElement.innerText = message;
  errorElement.style.display = 'block'; // Ensure visibility

  // Add invalid class to input
  input.classList.add('is-invalid');

  // If input is inside a password-group, just add the invalid class without exclamation icon
  if (passwordGroup) {
    passwordGroup.classList.add('is-invalid');

    // Place the textual feedback immediately after the password group
    if (!passwordGroup.nextElementSibling || !passwordGroup.nextElementSibling.classList.contains('invalid-feedback')) {
      passwordGroup.insertAdjacentElement('afterend', errorElement);
    }
    return;
  }

  // If input is inside a generic input-group, just add the invalid class without exclamation icon
  if (inputGroup) {
    inputGroup.classList.add('is-invalid');

    if (!inputGroup.nextElementSibling || !inputGroup.nextElementSibling.classList.contains('invalid-feedback')) {
      inputGroup.insertAdjacentElement('afterend', errorElement);
    }
    return;
  }

  // Fallback: append inside the form group
  if (!formGroup.querySelector('.invalid-feedback')) {
    formGroup.appendChild(errorElement);
  }
}

/**
 * Clear error message for an input
 * @param {HTMLElement} input - The input to clear errors for
 */
function clearErrorFor(input) {
  const formGroup = input.closest('.mb-3') || input.parentElement;
  const passwordGroup = input.closest('.password-group');
  const inputGroup = input.closest('.input-group');

  input.classList.remove('is-invalid');
  input.classList.remove('is-valid');

  // Remove invalid icon from password group
  if (passwordGroup) {
    const icon = passwordGroup.querySelector('.invalid-icon');
    if (icon) icon.remove();
  }

  // Remove feedback message
  if (inputGroup || passwordGroup) {
    const next = (inputGroup || passwordGroup).nextElementSibling;
    if (next && next.classList && next.classList.contains('invalid-feedback')) {
      next.remove();
    }
    return;
  }

  const errorElement = formGroup.querySelector('.invalid-feedback');
  if (errorElement) {
    errorElement.remove();
  }
}

/**
 * Setup password toggle visibility
 */
function setupPasswordToggles() {
  // Direct event listeners for each toggle button
  const toggleButtons = document.querySelectorAll('.toggle-password');
  toggleButtons.forEach(button => {
    button.onclick = function(e) {
      e.preventDefault();
      const input = this.previousElementSibling;
      if (input && (input.type === 'password' || input.type === 'text')) {
        // Toggle type
        input.type = input.type === 'password' ? 'text' : 'password';
        
        // Toggle icon
        const icon = this.querySelector('i');
        if (icon) {
          icon.className = input.type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
        }
      }
    };
  });
  
  // For dynamically added elements
  document.addEventListener('click', function(e) {
    if (e.target.closest('.toggle-password:not([data-initialized])')) {
      const button = e.target.closest('.toggle-password');
      button.setAttribute('data-initialized', 'true');
      
      button.onclick = function(e) {
        e.preventDefault();
        const input = this.previousElementSibling;
        if (input && (input.type === 'password' || input.type === 'text')) {
          // Toggle type
          input.type = input.type === 'password' ? 'text' : 'password';
          
          // Toggle icon
          const icon = this.querySelector('i');
          if (icon) {
            icon.className = input.type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
          }
        }
      };
      
      // Trigger the click
      button.click();
    }
  });
  
  // Set up a mutation observer to handle dynamically added password fields
  const observer = new MutationObserver(function(mutations) {
    mutations.forEach(function(mutation) {
      if (mutation.addedNodes && mutation.addedNodes.length > 0) {
        // Check if any new toggle buttons were added
        let hasNewToggleButtons = false;
        mutation.addedNodes.forEach(function(node) {
          if (node.nodeType === 1 && (node.classList?.contains('toggle-password') || 
              node.querySelector?.('.toggle-password'))) {
            hasNewToggleButtons = true;
          }
        });
        
        // If new toggle buttons were added, reinitialize
        if (hasNewToggleButtons) {
          initializePasswordToggles();
        }
      }
    });
  });
  
  // Start observing the document with the configured parameters
  observer.observe(document.body, { childList: true, subtree: true });
}
