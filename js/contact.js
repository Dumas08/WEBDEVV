// Contact form validation and behaviour
$(document).ready(function(){
  $('#contactForm').on('submit', function(e){
    e.preventDefault();
    let isValid = true;
    const firstName = $('#contactFirstName').val().trim();
    const lastName = $('#contactLastName').val().trim();
    const email = $('#contactEmail').val().trim();
    const subject = $('#contactSubject').val();
    const message = $('#contactMessage').val().trim();

    $('.is-invalid').removeClass('is-invalid');
    $('.invalid-feedback').remove();

    if(!firstName){ $('#contactFirstName').addClass('is-invalid').after('<div class="invalid-feedback">This field is required</div>'); isValid=false; }
    if(!lastName){ $('#contactLastName').addClass('is-invalid').after('<div class="invalid-feedback">This field is required</div>'); isValid=false; }
    if(!email){ $('#contactEmail').addClass('is-invalid').after('<div class="invalid-feedback">This field is required</div>'); isValid=false; }
    else { const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/; if(!emailRegex.test(email)){ $('#contactEmail').addClass('is-invalid').after('<div class="invalid-feedback">Please enter a valid email address</div>'); isValid=false; } }
    if(!subject){ $('#contactSubject').addClass('is-invalid').after('<div class="invalid-feedback">Please select a subject</div>'); isValid=false; }
    if(!message){ $('#contactMessage').addClass('is-invalid').after('<div class="invalid-feedback">This field is required</div>'); isValid=false; }
    else if(message.length < 10){ $('#contactMessage').addClass('is-invalid').after('<div class="invalid-feedback">Message must be at least 10 characters long</div>'); isValid=false; }
    if(!$('#agreeContact').is(':checked')){ $('#agreeContact').addClass('is-invalid'); if(!$('#agreeContact').siblings('.invalid-feedback').length) $('#agreeContact').after('<div class="invalid-feedback">You must agree to the privacy policy</div>'); isValid=false; }

    if(isValid){
      $('#contactForm button[type="submit"]').text('Sending...').prop('disabled', true);
      setTimeout(()=>{
        alert('Message sent successfully! We will get back to you within 24 hours.');
        $('#contactForm')[0].reset();
        $('#contactForm button[type="submit"]').text('Send Message').prop('disabled', false);
        $('.is-invalid').removeClass('is-invalid'); $('.invalid-feedback').remove();
      }, 1200);
    }
  });

  // Auto-trim spaces on input
  $('input[type="text"], input[type="email"], textarea').on('blur', function(){ $(this).val($(this).val().trim()); });

  // Disable browser validation messages
  $('input[required]').on('invalid', function(e){ e.preventDefault(); });
});
