// Cart management functions with session persistence
function getCart() {
  try {
    // Try to get cart from localStorage first
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    
    // If cart is empty, check sessionStorage as fallback
    if (cart.length === 0) {
      const sessionCart = JSON.parse(sessionStorage.getItem('cart')) || [];
      if (sessionCart.length > 0) {
        cart = sessionCart;
        // Save to localStorage for persistence
        localStorage.setItem('cart', JSON.stringify(cart));
      }
    }
    
    return cart;
  } catch (e) {
    console.error('Error loading cart:', e);
    return [];
  }
}

function saveCart(cart) {
  localStorage.setItem('cart', JSON.stringify(cart));
  // Also save to sessionStorage for cross-tab persistence
  sessionStorage.setItem('cart', JSON.stringify(cart));
  updateCartModalDisplay();
  
  // If we're on the cart page, update it too
  if (window.location.pathname.includes('cart.php')) {
    renderCartPage();
  }
}

function addToCart(product) {
  const cart = getCart();
  
  // Check if product already exists in cart
  const existingIndex = cart.findIndex(item => item.id === product.id);
  
  if (existingIndex >= 0) {
    // Update quantity if product exists
    cart[existingIndex].quantity = (cart[existingIndex].quantity || 1) + 1;
  } else {
    // Add new product with quantity 1
    product.quantity = 1;
    cart.push(product);
  }
  
  saveCart(cart);
  
  // Animation effect - flash the cart icon
  const cartIcon = document.querySelector('.nav-link[href="#cartModal"], .nav-link[href="cart.php"]');
  if (cartIcon) {
    cartIcon.classList.add('cart-pulse');
    setTimeout(() => {
      cartIcon.classList.remove('cart-pulse');
    }, 700);
  }
  
  // Show success toast
  const toast = document.createElement('div');
  toast.className = 'position-fixed bottom-0 end-0 p-3';
  toast.style.zIndex = '11';
  toast.innerHTML = `
    <div class="toast show" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="toast-header bg-success text-white">
        <strong class="me-auto">Added to Cart</strong>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
      <div class="toast-body">
        ${product.name} has been added to your cart.
      </div>
    </div>
  `;
  document.body.appendChild(toast);
  
  // Remove toast after 3 seconds
  setTimeout(() => {
    toast.remove();
  }, 3000);
}

function updateQuantity(index, change, newValue = null) {
  const cart = getCart();
  if (index < 0 || index >= cart.length) return;
  
  if (newValue !== null) {
    // Set to specific value
    cart[index].quantity = parseInt(newValue) || 1;
  } else {
    // Increment/decrement
    cart[index].quantity = Math.max(1, (cart[index].quantity || 1) + change);
  }
  
  saveCart(cart);
}

function removeFromCart(index) {
  const cart = getCart();
  if (index < 0 || index >= cart.length) return;
  
  cart.splice(index, 1);
  saveCart(cart);
}

// Function to update the cart modal display
function updateCartModalDisplay() {
  const cart = getCart();
  
  // Update cart count in navbar
  const cartCountBadge = document.querySelector('.cart-count');
  if (cartCountBadge) {
    cartCountBadge.textContent = cart.length;
    cartCountBadge.style.display = cart.length > 0 ? '' : 'none';
  }
  
  // Update modal content
  const modalList = document.querySelector('#cartModal .cart-item-list');
  if (!modalList) return;
  
  if (cart.length === 0) {
    document.querySelector('#cartModal #emptyCartModal').style.display = '';
    document.querySelector('#cartModal #cartModalItems').style.display = 'none';
    document.querySelector('#cartModal #cartFooter').style.display = 'none';
    return;
  }
  
  document.querySelector('#cartModal #emptyCartModal').style.display = 'none';
  document.querySelector('#cartModal #cartModalItems').style.display = '';
  document.querySelector('#cartModal #cartFooter').style.display = '';
  
  modalList.innerHTML = '';
  let subtotal = 0;
  
  cart.forEach((item, idx) => {
    subtotal += (item.price || 0) * (item.quantity || 1);
    const itemRow = document.createElement('div');
    itemRow.className = 'd-flex justify-content-between align-items-center mb-2';
    itemRow.innerHTML = `
      <div class="d-flex align-items-center">
        <img src="${item.image}" alt="${item.name}" class="me-2" style="width:50px;height:50px;object-fit:cover;">
        <div>
          <h6 class="mb-0">${item.name}</h6>
          <small>₱${(item.price || 0).toFixed(2)} × ${item.quantity || 1}</small>
        </div>
      </div>
      <div>
        <span class="fw-bold me-2">₱${((item.price || 0) * (item.quantity || 1)).toFixed(2)}</span>
        <button class="btn btn-sm btn-outline-danger" onclick="removeFromCart(${idx})">
          <i class="fas fa-trash"></i>
        </button>
      </div>
    `;
    modalList.appendChild(itemRow);
  });
  
  const modalSubtotal = document.querySelector('#cartModal .modal-subtotal');
  if (modalSubtotal) {
    modalSubtotal.textContent = '₱' + subtotal.toFixed(2);
  }
}

// Function to render the cart page (separate from modal)
window.renderCartPage = function() {
  const cart = getCart();
  const list = document.querySelector('.cart-item-list:not(#cartModal .cart-item-list)');
  if (!list) return;
  
  if (cart.length === 0) {
    document.getElementById('emptyCart').style.display = '';
    document.getElementById('cartItems').style.display = 'none';
    return;
  }
  
  document.getElementById('emptyCart').style.display = 'none';
  document.getElementById('cartItems').style.display = '';
  
  // Clear and populate the cart items
  list.innerHTML = '';
  let subtotal = 0;
  
  cart.forEach((item, idx) => {
    subtotal += (item.price || 0) * (item.quantity || 1);
    const itemRow = document.createElement('div');
    itemRow.className = 'd-flex justify-content-between align-items-center mb-3 p-3 border rounded';
    itemRow.innerHTML = `
      <div class="d-flex align-items-center">
        <img src="${item.image}" alt="${item.name}" class="me-3" style="width:80px;height:80px;object-fit:cover;">
        <div>
          <h5 class="mb-1">${item.name}</h5>
          <p class="mb-1">₱${(item.price||0).toFixed(2)}</p>
          <div class="quantity-controls">
            <button class="btn btn-sm btn-outline-secondary" onclick="updateQuantity(${idx}, -1)">-</button>
            <span class="mx-2">${item.quantity}</span>
            <button class="btn btn-sm btn-outline-secondary" onclick="updateQuantity(${idx}, 1)">+</button>
          </div>
        </div>
      </div>
      <div class="text-end">
        <h6 class="mb-2">₱${((item.price||0) * (item.quantity||1)).toFixed(2)}</h6>
        <button class="btn btn-sm btn-danger" onclick="removeFromCart(${idx})">
          <i class="fas fa-trash"></i> Remove
        </button>
      </div>
    `;
    list.appendChild(itemRow);
  });
  
  // Update totals
  const itemCountEl = document.getElementById('cartItemCount');
  if (itemCountEl) {
    itemCountEl.textContent = cart.length;
  }
  
  const subtotalEl = document.getElementById('cartSubtotal');
  if (subtotalEl) {
    subtotalEl.textContent = '₱' + subtotal.toFixed(2);
  }
  
  const shippingEl = document.getElementById('cartShipping');
  if (shippingEl) {
    shippingEl.textContent = '₱150.00';
  }
  
  const totalEl = document.getElementById('cartTotal');
  if (totalEl) {
    // Add shipping cost of ₱150
    const total = subtotal + 150;
    totalEl.textContent = '₱' + total.toFixed(2);
  }
};

// Initialize cart display on page load
document.addEventListener('DOMContentLoaded', function() {
  updateCartModalDisplay();
  
  // If we're on the cart page, render it
  if (document.querySelector('.cart-item-list:not(#cartModal .cart-item-list)')) {
    renderCartPage();
  }
  
  // Handle checkout form submission
  const checkoutForm = document.getElementById('checkoutForm');
  if (checkoutForm) {
    checkoutForm.addEventListener('submit', function(e) {
      e.preventDefault();
      
      // Clear cart
      localStorage.removeItem('cart');
      
      // Show success message
      alert('Order placed successfully! Thank you for your purchase.');
      
      // Redirect to home page
      window.location.href = 'index.php';
    });
  }
});

// Initialize add-to-cart buttons
(function() {
  document.addEventListener('DOMContentLoaded', function() {
    const addToCartButtons = document.querySelectorAll('.add-to-cart');
    addToCartButtons.forEach(button => {
      button.addEventListener('click', function() {
        const productCard = this.closest('.product-card');
        if (!productCard) return;
        
        const product = {
          id: productCard.dataset.id,
          name: productCard.dataset.name,
          price: parseFloat(productCard.dataset.price),
          image: productCard.dataset.image,
          sku: productCard.dataset.sku
        };
        
        addToCart(product);
      });
    });
  });
})();
