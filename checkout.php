<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FoodExpress — Checkout</title>
  <meta name="description" content="Enter delivery details and place your gourmet order.">
  <link rel="stylesheet" href="css/global.css">
  <link rel="stylesheet" href="css/pages/checkout.css">
</head>
<body>

  <!-- Loading Screen -->
  <div id="loading-screen">
    <div class="logo">
      <span class="white">Food</span><span class="orange">Express</span>
    </div>
    <div id="loading-bar-wrap">
      <div id="loading-bar"></div>
    </div>
  </div>

  <div id="cursor-dot"></div>
  <div id="cursor-glow"></div>

  <!-- Navbar -->
  <nav id="navbar" class="transparent">
    <div class="nav-links">
      <a href="index.html">Home</a>
      <a href="restaurants.html">Order</a>
    </div>
    <a href="index.html" class="nav-brand">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#F97316" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <line x1="5" y1="12" x2="19" y2="12"></line>
        <polyline points="12 5 19 12 12 19"></polyline>
      </svg>
      <span class="w">Food</span><span class="o">Express</span>
    </a>
    <div class="nav-icons">
      <button class="nav-icon-btn">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="11" cy="11" r="8"></circle>
          <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
      </button>
      <button class="nav-icon-btn" id="cart-btn">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="9" cy="21" r="1"></circle>
          <circle cx="20" cy="21" r="1"></circle>
          <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
        </svg>
        <span class="cart-badge" id="cart-badge">2</span>
      </button>
      <a href="register.html" class="nav-member-btn desktop-only">Be a Member</a>
      <button class="hamburger" id="hamburger-btn">
        <span></span>
        <span></span>
        <span></span>
      </button>
    </div>
  </nav>

  <!-- Checkout Section -->
  <section class="checkout-section">
    <h1 class="checkout-title reveal">CHECKOUT</h1>

    <div class="checkout-layout">
      <!-- Form Area -->
      <div class="form-col reveal">
        <div class="card-panel">
          <h2 class="section-title">DELIVERY DETAILS</h2>
          
          <form id="checkout-form" onsubmit="event.preventDefault(); openModal();">
            <div class="form-group">
              <label class="form-label">Full Name</label>
              <div class="input-wrap">
                <span class="input-icon">👤</span>
                <input type="text" class="form-input" placeholder="Ahmed Ali" required>
              </div>
            </div>

            <div class="form-group">
              <label class="form-label">Delivery Address</label>
              <div class="input-wrap">
                <span class="input-icon">📍</span>
                <input type="text" class="form-input" placeholder="123 Main St, Appt 4" required>
              </div>
            </div>

            <div class="form-group">
              <label class="form-label">Phone Number</label>
              <div class="input-wrap">
                <span class="input-icon">📞</span>
                <input type="tel" class="form-input" placeholder="+1 234 567 890" required>
              </div>
            </div>

            <h2 class="section-title" style="margin-top: 40px;">PAYMENT METHOD</h2>
            
            <div class="payment-options">
              <label class="payment-card selected">
                <input type="radio" name="payment" value="cod" checked>
                <span>💵 Cash On Delivery</span>
              </label>
              <label class="payment-card">
                <input type="radio" name="payment" value="card">
                <span>💳 Credit Card</span>
              </label>
            </div>
          </form>
        </div>
      </div>

      <!-- Summary Area -->
      <div class="summary-col reveal">
        <div class="summary-card">
          <h2 class="summary-title">ORDER SUMMARY</h2>
          
          <div class="summary-item">
            <span>Truffle Tagliatelle</span>
            <span>$22.00</span>
          </div>
          <div class="summary-item">
            <span>Express Burger</span>
            <span>$15.00</span>
          </div>
          <div class="summary-item" style="border-top:1px solid #F1F5F9; padding-top:10px; margin-top:10px;">
            <span>Subtotal</span>
            <span>$37.00</span>
          </div>
          <div class="summary-item">
            <span>Delivery Fee</span>
            <span>$5.00</span>
          </div>
          <div class="summary-item">
            <span>Tax (10%)</span>
            <span>$3.70</span>
          </div>

          <div class="summary-total">
            <span>Total:</span>
            <span>$45.70</span>
          </div>

          <button type="submit" form="checkout-form" class="btn-dark magnetic" style="width: 100%; text-align: center; justify-content: center;">PLACE ORDER</button>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="footer-bottom" style="border:none; padding:0;">
      &copy; 2026 FoodExpress. All rights reserved.
    </div>
  </footer>

  <!-- Confirmation Modal -->
  <div id="modal-overlay">
    <div class="modal-card">
      <div class="modal-icon" style="font-size: 48px;">📋</div>
      <div class="modal-title">CONFIRM ORDER?</div>
      <p>Are you sure you want to place this order? You will be redirected to live tracking.</p>
      <div class="modal-btns">
        <button class="btn-ghost" onclick="closeModal()">Cancel</button>
        <button class="btn-orange magnetic" onclick="confirmOrder()">Confirm</button>
      </div>
    </div>
  </div>

  <div id="toast-container"></div>
  <script src="js/global.js"></script>
  <script>
    // Radio selection cards styling
    document.querySelectorAll('.payment-card').forEach(card => {
      card.addEventListener('click', function() {
        document.querySelectorAll('.payment-card').forEach(c => c.classList.remove('selected'));
        this.classList.add('selected');
        this.querySelector('input').checked = true;
      });
    });

    function confirmOrder() {
      closeModal();
      showToast('Order Confirmed! 🎉', 'Processing your order...');
      setTimeout(() => {
        window.location.href = 'order_confirmation.html';
      }, 1500);
    }
  </script>
</body>
</html>
