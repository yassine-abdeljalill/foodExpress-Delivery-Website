<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FoodExpress — All Restaurants</title>
  <meta name="description" content="Browse all culinary selections and top premium local restaurants.">
  <link rel="stylesheet" href="css/global.css">
  <link rel="stylesheet" href="css/pages/restaurants.css">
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

  <!-- Mobile Menu -->
  <div id="mobile-menu">
    <button id="mobile-menu-close">&times;</button>
    <a href="index.html">Home</a>
    <a href="restaurants.html">Order</a>
    <a href="login.html">Login</a>
    <a href="register.html">Sign Up</a>
  </div>

  <!-- Header Banner -->
  <header class="page-header" id="hero" data-dark="true">
    <img src="images/restaurant_cover.png" class="page-header-bg" alt="Gourmet Restaurant Interior">
    <div class="page-header-overlay"></div>
    <div class="page-header-content reveal">
      <h1 class="page-header-title">ALL RESTAURANTS</h1>
      <div class="breadcrumb">
        <a href="index.html">Home</a> &nbsp;/&nbsp; Restaurants
      </div>
    </div>
    <div class="page-header-wave">
      <svg viewBox="0 0 1440 120" fill="none" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0 64L48 58.7C96 53.3 192 42.7 288 48C384 53.3 480 74.7 576 80C672 85.3 768 74.7 864 64C960 53.3 1056 42.7 1152 42.7C1248 42.7 1344 53.3 1392 58.7L1440 64V120H1392C1344 120 1248 120 1152 120C1056 120 960 120 864 120C768 120 672 120 576 120C480 120 384 120 288 120C192 120 96 120 48 120H0V64Z" fill="#FAF7F4"/>
      </svg>
    </div>
  </header>

  <!-- Main section -->
  <section class="main-section">
    <div class="layout-cols">
      
      <!-- Sidebar -->
      <aside class="sidebar-col">
        <div class="filter-card">
          <div class="filter-title">FILTERS</div>
          
          <div class="filter-group">
            <div class="form-group" style="margin-bottom: 0;">
              <input type="text" placeholder="Search restaurant..." class="form-input" id="search-input">
            </div>
          </div>

          <div class="filter-group">
            <h4>Cuisines</h4>
            <label class="checkbox-wrap">
              <input type="checkbox" name="cuisine" value="Italian"> Italian
            </label>
            <label class="checkbox-wrap">
              <input type="checkbox" name="cuisine" value="American"> American
            </label>
            <label class="checkbox-wrap">
              <input type="checkbox" name="cuisine" value="Japanese"> Japanese
            </label>
          </div>

          <div class="filter-group">
            <h4>Rating</h4>
            <div class="star-rating-wrap">
              <label class="star-radio">
                <input type="radio" name="rating" value="4.8"> 4.8★ &amp; above
              </label>
              <label class="star-radio">
                <input type="radio" name="rating" value="4.5"> 4.5★ &amp; above
              </label>
              <label class="star-radio">
                <input type="radio" name="rating" value="all" checked> All ratings
              </label>
            </div>
          </div>

          <div class="filter-group">
            <h4>Delivery Time</h4>
            <div class="time-pills">
              <button class="time-pill" data-time="30">&lt; 30 mins</button>
              <button class="time-pill" data-time="45">&lt; 45 mins</button>
              <button class="time-pill" data-time="all">All</button>
            </div>
          </div>

          <div class="filter-actions">
            <button class="btn-dark" style="padding: 10px 24px; font-size: 13px;" id="apply-btn">Apply</button>
            <a href="#" class="reset-btn" id="reset-btn">Reset</a>
          </div>
        </div>
      </aside>

      <!-- Right Main Content -->
      <main class="content-col">
        <div class="sort-bar">
          <div class="results-count"><span id="count-num">3</span> Restaurants Found</div>
          <select class="sort-select">
            <option value="popularity">Sort by Popularity</option>
            <option value="rating">Sort by Rating</option>
            <option value="time">Sort by Delivery Time</option>
          </select>
        </div>

        <div class="restaurants-grid" id="restaurants-grid">
          <!-- Restaurant 1 -->
          <div class="restaurant-card reveal" data-cuisine="Italian" data-rating="4.9" data-time="30">
            <div class="restaurant-cover-wrap">
              <img src="images/restaurant_cover.png" alt="The Gourmet Kitchen">
            </div>
            <div class="restaurant-body">
              <h3 class="restaurant-name">The Gourmet Kitchen</h3>
              <p class="restaurant-cuisine">Italian, French, Seafood</p>
              <div class="restaurant-meta">
                <div class="restaurant-stars">
                  <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                  <span>4.9 (450)</span>
                </div>
                <div style="font-size: 13px; color: var(--muted);">30 mins</div>
              </div>
              <a href="restaurant_detail.html" class="btn-dark" style="padding: 8px 20px; font-size: 13px; margin-top: 14px; width: 100%; text-align: center; justify-content: center;">View Menu</a>
            </div>
          </div>

          <!-- Restaurant 2 -->
          <div class="restaurant-card reveal" data-cuisine="American" data-rating="4.7" data-time="20">
            <div class="restaurant-cover-wrap">
              <img src="images/hero_burger.png" alt="Burger Lounge">
            </div>
            <div class="restaurant-body">
              <h3 class="restaurant-name">Burger Lounge</h3>
              <p class="restaurant-cuisine">American, Burgers, Fast Food</p>
              <div class="restaurant-meta">
                <div class="restaurant-stars">
                  <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                  <span>4.7 (890)</span>
                </div>
                <div style="font-size: 13px; color: var(--muted);">20 mins</div>
              </div>
              <a href="restaurant_detail.html" class="btn-dark" style="padding: 8px 20px; font-size: 13px; margin-top: 14px; width: 100%; text-align: center; justify-content: center;">View Menu</a>
            </div>
          </div>

          <!-- Restaurant 3 -->
          <div class="restaurant-card reveal" data-cuisine="Japanese" data-rating="4.8" data-time="40">
            <div class="restaurant-cover-wrap">
              <img src="images/food_sushi.png" alt="Sushi Master">
            </div>
            <div class="restaurant-body">
              <h3 class="restaurant-name">Sushi Master</h3>
              <p class="restaurant-cuisine">Japanese, Sushi, Asian</p>
              <div class="restaurant-meta">
                <div class="restaurant-stars">
                  <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                  <span>4.8 (320)</span>
                </div>
                <div style="font-size: 13px; color: var(--muted);">40 mins</div>
              </div>
              <a href="restaurant_detail.html" class="btn-dark" style="padding: 8px 20px; font-size: 13px; margin-top: 14px; width: 100%; text-align: center; justify-content: center;">View Menu</a>
            </div>
          </div>
        </div>

        <!-- Pagination -->
        <div class="pagination">
          <button class="page-btn active">1</button>
          <button class="page-btn">2</button>
          <button class="page-btn">3</button>
        </div>
      </main>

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
          <a href="login.html">Login</a>
          <a href="register.html">Register</a>
        </div>
      </div>
      <div class="footer-col">
        <h4>Contact Us</h4>
        <div class="footer-contact-row">
          <span>📍</span> 123 Gourmet Ave, Food City
        </div>
      </div>
      <div class="footer-col">
        <h4>Newsletter</h4>
        <form class="footer-newsletter-form" onsubmit="event.preventDefault(); showToast('Subscribed!', 'Thank you for subscribing to our newsletter.');">
          <input type="email" placeholder="Your email..." class="footer-newsletter-input" required>
          <button type="submit" class="footer-newsletter-btn">Subscribe</button>
        </form>
      </div>
    </div>
    <div class="footer-bottom">
      &copy; 2026 FoodExpress. All rights reserved.
    </div>
  </footer>

  <div id="toast-container"></div>
  <script src="js/global.js"></script>
  <script>
    // Filtering logic
    const applyBtn = document.getElementById('apply-btn');
    const resetBtn = document.getElementById('reset-btn');
    const searchInput = document.getElementById('search-input');
    const cards = document.querySelectorAll('.restaurant-card');
    const countNum = document.getElementById('count-num');
    
    let selectedTimeLimit = 'all';

    document.querySelectorAll('.time-pill').forEach(pill => {
      pill.addEventListener('click', function(e) {
        e.preventDefault();
        document.querySelectorAll('.time-pill').forEach(p => p.classList.remove('active'));
        this.classList.add('active');
        selectedTimeLimit = this.dataset.time;
      });
    });

    function applyFilters() {
      const query = searchInput.value.toLowerCase();
      
      const selectedCuisines = Array.from(document.querySelectorAll('input[name="cuisine"]:checked')).map(cb => cb.value);
      
      const ratingChecked = document.querySelector('input[name="rating"]:checked');
      const minRating = ratingChecked ? ratingChecked.value : 'all';

      let visibleCount = 0;

      cards.forEach(card => {
        const name = card.querySelector('.restaurant-name').textContent.toLowerCase();
        const cuisine = card.dataset.cuisine;
        const rating = parseFloat(card.dataset.rating);
        const time = parseInt(card.dataset.time);

        let matchQuery = !query || name.includes(query);
        let matchCuisine = selectedCuisines.length === 0 || selectedCuisines.includes(cuisine);
        let matchRating = minRating === 'all' || rating >= parseFloat(minRating);
        let matchTime = selectedTimeLimit === 'all' || time <= parseInt(selectedTimeLimit);

        if (matchQuery && matchCuisine && matchRating && matchTime) {
          card.classList.remove('hidden');
          visibleCount++;
        } else {
          card.classList.add('hidden');
        }
      });

      countNum.textContent = visibleCount;
      showToast('Filters Applied!', `${visibleCount} restaurants match your criteria.`);
    }

    applyBtn.addEventListener('click', applyFilters);
    resetBtn.addEventListener('click', function(e) {
      e.preventDefault();
      searchInput.value = '';
      document.querySelectorAll('input[name="cuisine"]').forEach(cb => cb.checked = false);
      document.querySelector('input[name="rating"][value="all"]').checked = true;
      document.querySelectorAll('.time-pill').forEach(p => p.classList.remove('active'));
      document.querySelector('.time-pill[data-time="all"]').classList.add('active');
      selectedTimeLimit = 'all';
      cards.forEach(card => card.classList.remove('hidden'));
      countNum.textContent = cards.length;
      showToast('Filters Reset!', 'Showing all restaurants.');
    });
  </script>
</body>
</html>
