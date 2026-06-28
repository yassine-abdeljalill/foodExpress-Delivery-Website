<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FoodExpress — Your Cart</title>
  <meta name="description" content="Review your gourmet selections.">
  <link rel="stylesheet" href="css/global.css">
  <link rel="stylesheet" href="css/pages/cart.css">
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

  <!-- Main Cart Section -->
  <section class="cart-section">
    <h1 class="cart-title reveal">YOUR CART</h1>

    <div class="cart-layout" id="cart-layout">
      <!-- Left Items Column -->
      <div class="cart-items-col">
        <!-- Item 1 -->
        <div class="cart-item-card reveal" data-price="22.00">
          <img src="images/food_pasta.png" class="cart-item-img" alt="Pasta">
          <div class="cart-item-details">
            <h3 class="cart-item-name">Truffle Tagliatelle</h3>
            <span class="cart-item-rest">The Gourmet Kitchen</span>
          </div>
          <div class="stepper">
            <button class="stepper-btn dec-btn">-</button>
            <span class="stepper-val">1</span>
            <button class="stepper-btn inc-btn">+</button>
          </div>
          <div class="cart-item-price">$22.00</div>
          <button class="trash-btn">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
          </button>
        </div>

        <!-- Item 2 -->
        <div class="cart-item-card reveal" data-price="15.00">
          <img src="images/hero_burger.png" class="cart-item-img" alt="Burger">
          <div class="cart-item-details">
            <h3 class="cart-item-name">Express Burger</h3>
            <span class="cart-item-rest">Burger Lounge</span>
          </div>
          <div class="stepper">
            <button class="stepper-btn dec-btn">-</button>
            <span class="stepper-val">1</span>
            <button class="stepper-btn inc-btn">+</button>
          </div>
          <div class="cart-item-price">$15.00</div>
          <button class="trash-btn">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
          </button>
        </div>
      </div>

      <!-- Right Summary Column -->
      <div class="cart-summary-col reveal">
        <div class="summary-card">
          <h2 class="summary-title">ORDER SUMMARY</h2>
          
          <div class="summary-row">
            <span>Subtotal</span>
            <span id="subtotal-val">$37.00</span>
          </div>
          <div class="summary-row">
            <span>Delivery Fee</span>
            <span>$5.00</span>
          </div>
          <div class="summary-row">
            <span>Tax (10%)</span>
            <span id="tax-val">$3.70</span>
          </div>

          <div class="summary-total">
            <span>Total:</span>
            <span id="total-val">$45.70</span>
          </div>

          <a href="checkout.html" class="btn-dark checkout-btn magnetic">Proceed to Checkout</a>

          <div style="display:flex; justify-content:center; align-items:center; gap:8px; margin-top:20px; color:#94A3B8; font-size:12px;">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
            Secure Checkout Guaranteed
          </div>
        </div>
      </div>
    </div>

    <!-- Empty State -->
    <div class="empty-state" id="empty-state">
      <div class="empty-icon">
        <svg width="72" height="72" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><path d="M8 14s1.5 2 4 2 4-2 4-2"></path><line x1="9" y1="9" x2="9.01" y2="9"></line><line x1="15" y1="9" x2="15.01" y2="9"></line></svg>
      </div>
      <h2 class="empty-title">YOUR CART IS EMPTY</h2>
      <a href="restaurants.html" class="btn-dark">Browse Restaurants</a>
    </div>

  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="footer-grid">
      <div class="footer-col">
        <div class="footer-logo"><span class="w">Food</span><span class="o">Express</span></div>
        <p class="footer-tagline">Satisfying your gourmet cravings within minutes.</p>
      </div>
      <div class="footer-col">
        <h4>Quick Links</h4>
        <div class="footer-links">
          <a href="index.html">Home</a>
          <a href="restaurants.html">Restaurants</a>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      &copy; 2026 FoodExpress. All rights reserved.
    </div>
  </footer>

  <div id="toast-container"></div>
  <script src="js/global.js"></script>
  <script>
    // Calculations logic
    const subtotalVal = document.getElementById('subtotal-val');
    const taxVal = document.getElementById('tax-val');
    const totalVal = document.getElementById('total-val');
    const cartLayout = document.getElementById('cart-layout');
    const emptyState = document.getElementById('empty-state');

    function calculateTotal() {
      const items = document.querySelectorAll('.cart-item-card:not(.removing)');
      if (items.length === 0) {
        cartLayout.style.display = 'none';
        emptyState.style.display = 'block';
        document.getElementById('cart-badge').textContent = '0';
        return;
      }

      let subtotal = 0;
      items.forEach(card => {
        const price = parseFloat(card.dataset.price);
        const qty = parseInt(card.querySelector('.stepper-val').textContent);
        subtotal += price * qty;
      });

      const tax = subtotal * 0.1;
      const total = subtotal + 5.00 + tax;

      subtotalVal.textContent = `$${subtotal.toFixed(2)}`;
      taxVal.textContent = `$${tax.toFixed(2)}`;
      totalVal.textContent = `$${total.toFixed(2)}`;
      document.getElementById('cart-badge').textContent = items.length;
    }

    // Stepper Handlers
    document.querySelectorAll('.cart-item-card').forEach(card => {
      const dec = card.querySelector('.dec-btn');
      const inc = card.querySelector('.inc-btn');
      const val = card.querySelector('.stepper-val');
      const priceText = card.querySelector('.cart-item-price');
      const basePrice = parseFloat(card.dataset.price);

      dec.addEventListener('click', () => {
        let count = parseInt(val.textContent);
        if (count > 1) {
          count--;
          val.textContent = count;
          priceText.textContent = `$${(basePrice * count).toFixed(2)}`;
          calculateTotal();
        }
      });

      inc.addEventListener('click', () => {
        let count = parseInt(val.textContent);
        count++;
        val.textContent = count;
        priceText.textContent = `$${(basePrice * count).toFixed(2)}`;
        calculateTotal();
      });

      // Trash action
      card.querySelector('.trash-btn').addEventListener('click', () => {
        card.classList.add('removing');
        setTimeout(() => {
          card.remove();
          calculateTotal();
          showToast('Item Removed', 'Your cart has been updated.');
        }, 400);
      });
    });

    calculateTotal();
  </script>
</body>
</html>
