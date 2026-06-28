<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FoodExpress — Track Order</title>
  <meta name="description" content="Track your gourmet delivery in real-time.">
  <link rel="stylesheet" href="css/global.css">
  <link rel="stylesheet" href="css/pages/tracking.css">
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

  <!-- Header -->
  <header class="track-header" id="hero" data-dark="true">
    <h1 class="track-header-title">TRACK ORDER #00142</h1>
    <div class="track-header-wave">
      <svg viewBox="0 0 1440 120" fill="none" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0 64L48 58.7C96 53.3 192 42.7 288 48C384 53.3 480 74.7 576 80C672 85.3 768 74.7 864 64C960 53.3 1056 42.7 1152 42.7C1248 42.7 1344 53.3 1392 58.7L1440 64V120H1392C1344 120 1248 120 1152 120C1056 120 960 120 864 120C768 120 672 120 576 120C480 120 384 120 288 120C192 120 96 120 48 120H0V64Z" fill="#FAF7F4"/>
      </svg>
    </div>
  </header>

  <!-- Body -->
  <section class="track-body">
    <!-- Progress Tracker Panel -->
    <div class="tracker-card reveal">
      <div class="tracker-steps">
        <div class="tracker-line">
          <div class="tracker-line-fill"></div>
        </div>

        <div class="step-node completed">
          <div class="step-circle">✓</div>
          <span class="step-label">Confirmed</span>
          <span class="step-time">12:05 PM</span>
        </div>

        <div class="step-node completed">
          <div class="step-circle">🔥</div>
          <span class="step-label">Preparing</span>
          <span class="step-time">12:15 PM</span>
        </div>

        <div class="step-node active">
          <div class="step-circle">🚚</div>
          <span class="step-label">On the Way</span>
          <span class="step-time">12:28 PM</span>
        </div>

        <div class="step-node pending">
          <div class="step-circle">🏠</div>
          <span class="step-label">Delivered</span>
          <span class="step-time">Pending</span>
        </div>
      </div>
    </div>

    <!-- Details/Map Layout -->
    <div class="track-cols">
      <!-- Left Map Column -->
      <div class="map-col reveal">
        <div class="map-card">
          <div class="map-placeholder">
            <div class="map-pin">📍</div>
            <div style="margin-top:20px; font-family:'Oswald',sans-serif; color:#fff; font-size:18px;">LIVE ORDER TRACKING</div>
            <div style="color:var(--muted); font-size:14px; margin-top:4px;">Live tracking map simulation coming soon</div>
            
            <svg class="map-route-line" width="200" height="100" viewBox="0 0 200 100" fill="none">
              <path d="M10,90 Q100,0 190,90" stroke="#F97316" stroke-width="3" stroke-linecap="round" fill="none"/>
            </svg>
          </div>
        </div>
      </div>

      <!-- Right Column Details -->
      <div class="details-col reveal">
        <!-- Driver Details -->
        <div class="driver-card">
          <div class="driver-avatar">MK</div>
          <h3 style="font-family:'Oswald',sans-serif; font-size:18px; margin-bottom:4px;">Marcus K.</h3>
          <p style="font-size:13px; color:#94A3B8; margin-bottom:20px;">Your Delivery Partner</p>
          <a href="#" class="btn-dark magnetic" style="width:100%; justify-content:center;" onclick="event.preventDefault(); showToast('Calling Driver...', 'Dialing Marcus (+1 234 567 890)...');">
            📞 CALL DRIVER
          </a>
        </div>

        <!-- Order details -->
        <div class="driver-card" style="text-align:left;">
          <h3 style="font-family:'Oswald',sans-serif; font-size:18px; margin-bottom:16px; border-bottom:1px solid #F1F5F9; padding-bottom:8px;">ITEMS</h3>
          <div style="display:flex; justify-content:space-between; font-size:14px; margin-bottom:8px; color:#64748B;">
            <span>1x Truffle Tagliatelle</span>
            <span>$22.00</span>
          </div>
          <div style="display:flex; justify-content:space-between; font-size:14px; margin-bottom:16px; color:#64748B;">
            <span>1x Express Burger</span>
            <span>$15.00</span>
          </div>
          <div style="display:flex; justify-content:space-between; font-family:'Oswald',sans-serif; font-weight:700; font-size:18px; color:var(--accent); border-top:1px solid #F1F5F9; padding-top:12px;">
            <span>TOTAL Paid</span>
            <span>$45.70</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <div id="toast-container"></div>
  <script src="js/global.js"></script>
</body>
</html>
