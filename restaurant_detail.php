<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FoodExpress — Restaurant Detail</title>
  <meta name="description" content="Order directly from our premium menus.">
  <link rel="stylesheet" href="css/global.css">
  <link rel="stylesheet" href="css/pages/restaurant_detail.css">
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
        <span class="cart-badge" id="cart-badge">0</span>
      </button>
      <a href="register.html" class="nav-member-btn desktop-only">Be a Member</a>
      <button class="hamburger" id="hamburger-btn">
        <span></span>
        <span></span>
        <span></span>
      </button>
    </div>
  </nav>

  <!-- Cover Banner -->
  <header class="cover-banner">
    <img src="images/restaurant_cover.png" class="cover-bg" alt="The Gourmet Kitchen">
    <div class="cover-overlay"></div>
    <div class="cover-content reveal">
      <h1 class="restaurant-detail-title">The Gourmet Kitchen</h1>
      <div class="info-pills">
        <span class="info-pill">Italian &amp; French</span>
        <span class="info-pill">★ 4.9 Rating</span>
        <span class="info-pill">30-45 Mins</span>
      </div>
    </div>
    <div class="cover-wave">
      <svg viewBox="0 0 1440 120" fill="none" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0 64L48 58.7C96 53.3 192 42.7 288 48C384 53.3 480 74.7 576 80C672 85.3 768 74.7 864 64C960 53.3 1056 42.7 1152 42.7C1248 42.7 1344 53.3 1392 58.7L1440 64V120H1392C1344 120 1248 120 1152 120C1056 120 960 120 864 120C768 120 672 120 576 120C480 120 384 120 288 120C192 120 96 120 48 120H0V64Z" fill="#FFFFFF"/>
      </svg>
    </div>
  </header>

  <!-- Sticky Tabs Header -->
  <div class="tabs-container">
    <div class="tabs-wrapper" id="tabs-wrapper">
      <button class="tab-btn active" data-target="pasta">PASTA &amp; RISOTTO</button>
      <button class="tab-btn" data-target="pizza">PIZZA</button>
      <button class="tab-btn" data-target="burgers">BURGERS</button>
      <button class="tab-btn" data-target="salads">SALADS</button>
      <div class="tab-indicator" id="tab-indicator"></div>
    </div>
  </div>

  <!-- Detail Content Layout -->
  <section class="detail-layout">
    <!-- Left Product Grid -->
    <main class="product-grid" id="menu-grid">
      <!-- Dish 1 -->
      <div class="product-card reveal" data-category="pasta" data-delay="100">
        <button class="heart-btn">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
        </button>
        <div class="product-img-wrap">
          <img src="images/food_pasta.png" alt="Truffle Tagliatelle">
        </div>
        <div class="product-body">
          <h3 class="product-name">Truffle Tagliatelle</h3>
          <div class="product-price">$22.00</div>
          <button class="btn-dark add-to-cart" data-name="Truffle Tagliatelle" data-price="22.00" style="width:100%; text-align:center; justify-content:center;">Add to Cart</button>
        </div>
      </div>

      <!-- Dish 2 -->
      <div class="product-card reveal" data-category="pizza" data-delay="200">
        <button class="heart-btn">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
        </button>
        <div class="product-img-wrap">
          <img src="images/food_pizza.png" alt="Fiorentina Pizza">
        </div>
        <div class="product-body">
          <h3 class="product-name">Fiorentina Pizza</h3>
          <div class="product-price">$18.50</div>
          <button class="btn-dark add-to-cart" data-name="Fiorentina Pizza" data-price="18.50" style="width:100%; text-align:center; justify-content:center;">Add to Cart</button>
        </div>
      </div>

      <!-- Dish 3 -->
      <div class="product-card reveal" data-category="burgers" data-delay="300">
        <button class="heart-btn">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
        </button>
        <div class="product-img-wrap">
          <img src="images/hero_burger.png" alt="Gourmet Burger">
        </div>
        <div class="product-body">
          <h3 class="product-name">Express Burger</h3>
          <div class="product-price">$15.00</div>
          <button class="btn-dark add-to-cart" data-name="Express Burger" data-price="15.00" style="width:100%; text-align:center; justify-content:center;">Add to Cart</button>
        </div>
      </div>

      <!-- Dish 4 -->
      <div class="product-card reveal" data-category="salads" data-delay="400">
        <button class="heart-btn">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
        </button>
        <div class="product-img-wrap">
          <img src="images/food_salad.png" alt="Mediterranean Caprese">
        </div>
        <div class="product-body">
          <h3 class="product-name">Mediterranean Caprese</h3>
          <div class="product-price">$12.99</div>
          <button class="btn-dark add-to-cart" data-name="Mediterranean Caprese" data-price="12.99" style="width:100%; text-align:center; justify-content:center;">Add to Cart</button>
        </div>
      </div>
    </main>

    <!-- Sticky Cart Right -->
    <aside class="sticky-cart-col">
      <div class="sticky-cart-card">
        <div class="sticky-cart-title">YOUR ORDER</div>
        <div class="cart-items-list" id="cart-list">
          <!-- Dynamically filled items -->
          <div style="color:var(--muted); text-align:center; padding: 20px 0;" id="empty-cart-msg">No items added yet.</div>
        </div>
        <div class="cart-total-row">
          <span>Total:</span>
          <span id="cart-total">$0.00</span>
        </div>
        <a href="cart.html" class="btn-dark magnetic" style="width:100%; text-align:center; justify-content:center;">Checkout</a>
      </div>
    </aside>
  </section>

  <!-- Mobile Fixed Cart Footer -->
  <div class="mobile-cart-fixed">
    <div style="font-family:'Oswald',sans-serif; font-size:16px;">
      Total: <span style="color:var(--accent); font-weight:700;" id="mobile-cart-total">$0.00</span>
    </div>
    <a href="cart.html" class="btn-dark" style="padding: 10px 24px; font-size:13px;">Checkout</a>
  </div>

  <div id="toast-container"></div>
  <script src="js/global.js"></script>
  <script>
    // Tab indicator line movement
    const tabsWrapper = document.getElementById('tabs-wrapper');
    const indicator = document.getElementById('tab-indicator');
    const tabBtns = document.querySelectorAll('.tab-btn');
    const products = document.querySelectorAll('.product-card');

    function updateIndicator(activeTab) {
      indicator.style.left = `${activeTab.offsetLeft}px`;
      indicator.style.width = `${activeTab.offsetWidth}px`;
    }

    tabBtns.forEach(btn => {
      btn.addEventListener('click', function() {
        tabBtns.forEach(t => t.classList.remove('active'));
        this.classList.add('active');
        updateIndicator(this);

        // Filter products
        const target = this.dataset.target;
        products.forEach(p => {
          if (p.dataset.category === target) {
            p.style.display = 'block';
          } else {
            p.style.display = 'none';
          }
        });
      });
    });

    // Initialize position
    window.addEventListener('load', () => {
      const active = document.querySelector('.tab-btn.active');
      if (active) updateIndicator(active);
    });

    // Cart details handling
    let currentCart = [];
    const cartList = document.getElementById('cart-list');
    const cartTotal = document.getElementById('cart-total');
    const mobileCartTotal = document.getElementById('mobile-cart-total');
    const emptyMsg = document.getElementById('empty-cart-msg');

    document.querySelectorAll('.add-to-cart').forEach(btn => {
      btn.addEventListener('click', function() {
        const name = this.dataset.name;
        const price = parseFloat(this.dataset.price);

        const existing = currentCart.find(item => item.name === name);
        if (existing) {
          existing.qty++;
        } else {
          currentCart.push({ name, price, qty: 1 });
        }

        renderCart();
      });
    });

    function renderCart() {
      if (currentCart.length === 0) {
        cartList.innerHTML = `<div style="color:var(--muted); text-align:center; padding: 20px 0;" id="empty-cart-msg">No items added yet.</div>`;
        cartTotal.textContent = '$0.00';
        mobileCartTotal.textContent = '$0.00';
        return;
      }

      cartList.innerHTML = '';
      let sum = 0;
      currentCart.forEach(item => {
        sum += item.price * item.qty;
        const div = document.createElement('div');
        div.className = 'cart-item-row';
        div.innerHTML = `
          <div class="cart-item-details">
            <span class="cart-item-qty-name">${item.qty}x ${item.name}</span>
          </div>
          <span style="font-weight:700; color:var(--accent);">$${(item.price * item.qty).toFixed(2)}</span>
        `;
        cartList.appendChild(div);
      });

      cartTotal.textContent = `$${sum.toFixed(2)}`;
      mobileCartTotal.textContent = `$${sum.toFixed(2)}`;
    }
  </script>
</body>
</html>
