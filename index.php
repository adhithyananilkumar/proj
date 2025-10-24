<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
include __DIR__ . '/includes/header.php';

// Fetch active menu items
$menu = [];
$res = mysqli_query($mysqli, "SELECT id, name, description, price FROM menu_items WHERE is_active = 1 ORDER BY id DESC");
if ($res) {
    while ($row = mysqli_fetch_assoc($res)) { $menu[] = $row; }
}
?>

<!-- Cart Overlay -->
<div class="cart-overlay" id="cartOverlay"></div>

<!-- Floating Cart Button -->
<button class="floating-cart" id="floatingCartBtn" aria-label="Open cart">
  <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor">
    <path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/>
  </svg>
  <span class="cart-badge" id="cartBadge">0</span>
</button>

<!-- Cart Panel -->
<div class="cart-panel" id="cartPanel">
  <div class="cart-header">
    <h5 class="mb-0 fw-bold">Your Cart</h5>
    <button class="cart-close" id="cartCloseBtn" aria-label="Close cart">
      <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor">
        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
      </svg>
    </button>
  </div>
  
  <div class="cart-body" id="cartBody">
    <div class="cart-empty">
      <svg width="64" height="64" viewBox="0 0 24 24" fill="currentColor">
        <path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/>
      </svg>
      <p>Your cart is empty</p>
    </div>
  </div>
  
  <div class="cart-footer" id="cartFooter" style="display: none;">
    <div class="cart-total">
      <span>Total</span>
      <span class="text-danger" id="cartTotal">$0.00</span>
    </div>
    <button class="btn btn-danger w-100" id="checkoutBtn">
      <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor" style="display: inline-block; margin-right: 8px;">
        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
      </svg>
      Checkout
    </button>
  </div>
</div>

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius: 16px; border: none; overflow: hidden;">
      <div class="modal-header" style="background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%); border: none;">
        <h5 class="modal-title fw-bold text-success" id="successModalLabel">
          <svg width="24" height="24" viewBox="0 0 20 20" fill="currentColor" style="display: inline-block; margin-right: 8px;">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
          </svg>
          Order Placed!
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center py-4">
        <p class="mb-3">Your tracking ID is:</p>
        <h3 class="text-danger fw-bold mb-3" id="trackingId"></h3>
        <p class="text-muted small">Save this ID to track your order</p>
      </div>
      <div class="modal-footer border-0">
        <a href="<?php echo h(BASE_PATH); ?>public/track.php" class="btn btn-outline-danger" id="trackNowBtn">
          Track Order
        </a>
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Continue Shopping</button>
      </div>
    </div>
  </div>
</div>

<!-- Checkout Modal -->
<div class="modal fade" id="checkoutModal" tabindex="-1" aria-labelledby="checkoutModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius: 16px; border: none;">
      <div class="modal-header" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); color: white; border: none;">
        <h5 class="modal-title fw-bold" id="checkoutModalLabel">Complete Order</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="checkoutForm">
          <div class="mb-3">
            <label class="form-label fw-semibold">Your Name *</label>
            <input type="text" name="customer_name" id="customerName" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Phone Number *</label>
            <input type="tel" name="customer_phone" id="customerPhone" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Delivery Address (optional)</label>
            <textarea name="customer_address" id="customerAddress" class="form-control" rows="2"></textarea>
          </div>
          <div id="checkoutError" class="alert alert-danger d-none"></div>
        </form>
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-danger" id="placeOrderBtn">
          <span id="placeOrderText">Place Order</span>
          <span id="placeOrderSpinner" class="spinner d-none"></span>
        </button>
      </div>
    </div>
  </div>
</div>

<div class="row g-4">
  <div class="col-12">
    <div class="text-center mb-4 fade-in">
      <h1 class="display-5 fw-bold text-danger mb-2"><?php echo h(APP_NAME); ?></h1>
      <p class="text-muted fs-5">Fresh bites, fast updates. Track your order anytime.</p>
    </div>
  </div>

  <div class="col-12">
    <h2 class="h4 mb-4 fw-bold">Our Menu</h2>
    <div class="row g-3">
      <?php if (empty($menu)): ?>
        <div class="col-12">
          <div class="alert alert-light border fade-in">
            No menu items available yet. Please check back later.
          </div>
        </div>
      <?php endif; ?>
      
      <?php foreach ($menu as $idx => $m): ?>
        <div class="col-12 col-sm-6 col-lg-4 col-xl-3 fade-in" style="animation-delay: <?php echo $idx * 50; ?>ms;">
          <div class="card menu-item-card h-100">
            <div class="card-body d-flex flex-column">
              <h5 class="card-title mb-2 fw-bold"><?php echo h($m['name']); ?></h5>
              <p class="card-text text-muted small mb-3 flex-grow-1"><?php echo h($m['description'] ?: 'Delicious!'); ?></p>
              <div class="d-flex justify-content-between align-items-center">
                <span class="fs-5 fw-bold text-danger">$<?php echo number_format((float)$m['price'], 2); ?></span>
                <button class="btn btn-danger btn-sm add-to-cart-btn" 
                        data-id="<?php echo (int)$m['id']; ?>"
                        data-name="<?php echo h($m['name']); ?>"
                        data-price="<?php echo (float)$m['price']; ?>"
                        data-description="<?php echo h($m['description']); ?>">
                  <svg width="16" height="16" viewBox="0 0 20 20" fill="currentColor" style="margin-right: 4px;">
                    <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd"/>
                  </svg>
                  Add to Cart
                </button>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  // Cart state
  let cart = JSON.parse(localStorage.getItem('redbite_cart') || '[]');

  // DOM elements
  const cartPanel = document.getElementById('cartPanel');
  const cartOverlay = document.getElementById('cartOverlay');
  const floatingCartBtn = document.getElementById('floatingCartBtn');
  const cartCloseBtn = document.getElementById('cartCloseBtn');
  const cartBody = document.getElementById('cartBody');
  const cartFooter = document.getElementById('cartFooter');
  const cartBadge = document.getElementById('cartBadge');
  const cartTotal = document.getElementById('cartTotal');
  const checkoutBtn = document.getElementById('checkoutBtn');
  const checkoutModal = new bootstrap.Modal(document.getElementById('checkoutModal'));
  const successModal = new bootstrap.Modal(document.getElementById('successModal'));
  const checkoutForm = document.getElementById('checkoutForm');
  const placeOrderBtn = document.getElementById('placeOrderBtn');
  const placeOrderText = document.getElementById('placeOrderText');
  const placeOrderSpinner = document.getElementById('placeOrderSpinner');
  const checkoutError = document.getElementById('checkoutError');

  // Open/close cart
  floatingCartBtn.addEventListener('click', () => {
    cartPanel.classList.add('active');
    cartOverlay.classList.add('active');
    document.body.style.overflow = 'hidden';
  });

  const closeCart = () => {
    cartPanel.classList.remove('active');
    cartOverlay.classList.remove('active');
    document.body.style.overflow = '';
  };

  cartCloseBtn.addEventListener('click', closeCart);
  cartOverlay.addEventListener('click', closeCart);

  // Add to cart
  document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.stopPropagation();
      const button = e.currentTarget;
      
      const item = {
        id: parseInt(button.dataset.id),
        name: button.dataset.name,
        price: parseFloat(button.dataset.price),
        description: button.dataset.description || ''
      };
      
      const existing = cart.find(it => it.id === item.id);
      if (existing) {
        existing.quantity++;
      } else {
        cart.push({ ...item, quantity: 1 });
      }
      
      saveCart();
      renderCart();
      
      // Visual feedback
      const originalHTML = button.innerHTML;
      button.innerHTML = '<svg width="16" height="16" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg> Added!';
      button.classList.add('btn-success');
      button.classList.remove('btn-danger');
      
      setTimeout(() => {
        button.innerHTML = originalHTML;
        button.classList.remove('btn-success');
        button.classList.add('btn-danger');
      }, 1000);
    });
  });

  // Render cart
  function renderCart() {
    const itemCount = cart.reduce((sum, it) => sum + it.quantity, 0);
    const total = cart.reduce((sum, it) => sum + (it.price * it.quantity), 0);
    
    cartBadge.textContent = itemCount;
    cartTotal.textContent = '$' + total.toFixed(2);
    
    if (cart.length === 0) {
      cartBody.innerHTML = `
        <div class="cart-empty">
          <svg width="64" height="64" viewBox="0 0 24 24" fill="currentColor">
            <path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/>
          </svg>
          <p>Your cart is empty</p>
        </div>`;
      cartFooter.style.display = 'none';
    } else {
      cartBody.innerHTML = cart.map(item => `
        <div class="cart-item">
          <div class="cart-item-info">
            <div class="cart-item-name">${escapeHtml(item.name)}</div>
            <div class="cart-item-price">$${item.price.toFixed(2)} each</div>
          </div>
          <div class="cart-qty-controls">
            <button class="qty-btn" data-action="dec" data-id="${item.id}">−</button>
            <span class="cart-qty">${item.quantity}</span>
            <button class="qty-btn" data-action="inc" data-id="${item.id}">+</button>
          </div>
          <button class="cart-remove" data-id="${item.id}" title="Remove">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor">
              <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
          </button>
        </div>
      `).join('');
      cartFooter.style.display = 'block';
      
      // Attach event listeners
      document.querySelectorAll('.qty-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
          const id = parseInt(e.target.dataset.id);
          const action = e.target.dataset.action;
          const item = cart.find(it => it.id === id);
          
          if (action === 'inc') {
            item.quantity++;
          } else if (action === 'dec') {
            item.quantity--;
            if (item.quantity <= 0) {
              cart = cart.filter(it => it.id !== id);
            }
          }
          
          saveCart();
          renderCart();
        });
      });
      
      document.querySelectorAll('.cart-remove').forEach(btn => {
        btn.addEventListener('click', (e) => {
          const id = parseInt(e.target.closest('.cart-remove').dataset.id);
          cart = cart.filter(it => it.id !== id);
          saveCart();
          renderCart();
        });
      });
    }
  }

  function saveCart() {
    localStorage.setItem('redbite_cart', JSON.stringify(cart));
  }

  function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
  }

  // Checkout
  checkoutBtn.addEventListener('click', () => {
    closeCart();
    checkoutModal.show();
    checkoutError.classList.add('d-none');
  });

  placeOrderBtn.addEventListener('click', async () => {
    const name = document.getElementById('customerName').value.trim();
    const phone = document.getElementById('customerPhone').value.trim();
    const address = document.getElementById('customerAddress').value.trim();
    
    if (!name || !phone) {
      checkoutError.textContent = 'Name and phone are required';
      checkoutError.classList.remove('d-none');
      return;
    }
    
    if (cart.length === 0) {
      checkoutError.textContent = 'Cart is empty';
      checkoutError.classList.remove('d-none');
      return;
    }
    
    // Show loading
    placeOrderBtn.disabled = true;
    placeOrderText.classList.add('d-none');
    placeOrderSpinner.classList.remove('d-none');
    checkoutError.classList.add('d-none');
    
    try {
      const response = await fetch('<?php echo h(BASE_PATH); ?>public/api/place_order.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          customer_name: name,
          customer_phone: phone,
          customer_address: address,
          items: cart.map(it => ({ id: it.id, quantity: it.quantity }))
        })
      });
      
      const data = await response.json();
      
      if (data.success) {
        // Clear cart
        cart = [];
        saveCart();
        renderCart();
        
        // Show success modal
        document.getElementById('trackingId').textContent = data.tracking_id;
        document.getElementById('trackNowBtn').href = '<?php echo h(BASE_PATH); ?>public/track.php?tid=' + data.tracking_id;
        
        checkoutModal.hide();
        successModal.show();
        
        // Reset form
        checkoutForm.reset();
      } else {
        checkoutError.textContent = data.error || 'Failed to place order';
        checkoutError.classList.remove('d-none');
      }
    } catch (err) {
      checkoutError.textContent = 'Network error. Please try again.';
      checkoutError.classList.remove('d-none');
    } finally {
      placeOrderBtn.disabled = false;
      placeOrderText.classList.remove('d-none');
      placeOrderSpinner.classList.add('d-none');
    }
  });

  // Initialize
  renderCart();
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
