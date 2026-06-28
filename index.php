<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FoodExpress — Gourmet Food Delivery</title>
  <meta name="description" content="Cinematic food delivery experience to your doorstep within an hour. Order today!">
  <link rel="stylesheet" href="css/global.css">
  <link rel="stylesheet" href="css/pages/index.css">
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

  <!-- Custom Cursor Elements -->
  <div id="cursor-dot"></div>
  <div id="cursor-glow"></div>

  <!-- Navbar -->
  <?php include 'header.php'; ?>

  <!-- Mobile Menu overlay -->
  <div id="mobile-menu">
    <button id="mobile-menu-close">&times;</button>
    <a href="index.php">Home</a>
    <a href="restaurants.php">Order</a>
    <a href="#popular-dishes">Promotion</a>
    <a href="login.php">Login</a>
    <a href="register.php">Sign Up</a>
  </div>

  <!-- Hero Section -->
  <header class="hero" id="hero" data-dark="true">
    <div class="hero-bg-wrap">
      <img src="images/hero_burger.png" id="hero-bg" alt="Delicious Gourmet Burger">
    </div>
    <div class="hero-overlay"></div>
    <div class="hero-content reveal">
      <div class="hero-label">FIND YOUR FAVORITE DISH</div>
      <h1 class="hero-title" id="typewriter" data-text="ORDER FOOD TO YOUR DOOR">ORDER FOOD TO YOUR DOOR</h1>
      <p class="hero-desc">Experience local premium restaurants delivered right to your table. Hot, fresh, and within the hour.</p>
      <a href="restaurants.html" class="btn-white magnetic">Explore Menu</a>
    </div>

    <div class="hero-stat-wrap">
      <div class="hero-stat-divider"></div>
      <div class="hero-stat-num counter">12K+</div>
      <div class="hero-stat-lbl">Users using our<br>Services</div>
    </div>

    <div class="hero-footer-text">
      With FoodExpress, get your food delivered to your doorstep within an hour!
    </div>

    <div class="hero-wave">
      <svg viewBox="0 0 1440 120" fill="none" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0 64L48 58.7C96 53.3 192 42.7 288 48C384 53.3 480 74.7 576 80C672 85.3 768 74.7 864 64C960 53.3 1056 42.7 1152 42.7C1248 42.7 1344 53.3 1392 58.7L1440 64V120H1392C1344 120 1248 120 1152 120C1056 120 960 120 864 120C768 120 672 120 576 120C480 120 384 120 288 120C192 120 96 120 48 120H0V64Z" fill="#FAF7F4"/>
      </svg>
    </div>
  </header>

  <!-- How It Works Section -->
  <section class="how-it-works">
    <div class="two-col-layout reveal">
      <div class="col-left-40">
        <h2 class="section-headline-dark">GET YOUR FOOD IN LESS THAN AN HOUR</h2>
        <p class="section-desc-muted">Our streamlined ordering process and fast delivery network guarantee your meals arrive hot and fresh, just the way you like them.</p>
        <a href="restaurants.html" class="btn-dark magnetic">Explore Menu</a>
      </div>
      <div class="col-right-55">
        <div class="step-list">
          <div class="step-item reveal" data-delay="100">
            <div class="step-num">01</div>
            <div class="step-content">
              <h4>Sign Up & Explore</h4>
              <p>Create an account on our website to unlock premium culinary choices, track order status, and save favorites.</p>
              <a href="register.html" class="step-link">Register Now &rarr;</a>
            </div>
          </div>
          <div class="step-item reveal" data-delay="200">
            <div class="step-num">02</div>
            <div class="step-content">
              <h4>Choose Your Favorite Meals</h4>
              <p>Browse local curated menus, customize ingredients, and add mouthwatering dishes to your cart.</p>
            </div>
          </div>
          <div class="step-item reveal" data-delay="300">
            <div class="step-num">03</div>
            <div class="step-content">
              <h4>Real-time Tracking & Delivery</h4>
              <p>Sit back and relax as our delivery partner routes the freshest dishes directly to your location.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Wave Divider: Light to Dark -->
  <div class="wave-divider wave-para" style="background: #FAF7F4;">
    <svg viewBox="0 0 1440 120" fill="none" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M0 64L48 58.7C96 53.3 192 42.7 288 48C384 53.3 480 74.7 576 80C672 85.3 768 74.7 864 64C960 53.3 1056 42.7 1152 42.7C1248 42.7 1344 53.3 1392 58.7L1440 64V120H1392C1344 120 1248 120 1152 120C1056 120 960 120 864 120C768 120 672 120 576 120C480 120 384 120 288 120C192 120 96 120 48 120H0V64Z" fill="#1A0A00"/>
    </svg>
  </div>

  <!-- Promo Banner Section -->
  <section class="promo-banner" data-dark="true">
    <img src="images/hero_burger.png" class="promo-bg" alt="Promo Burger background">
    <div class="promo-content reveal">
      <div class="promo-tag">Best Buy</div>
      <h2 class="promo-title">8 BURGERS+<br>FRENCH FRIES</h2>
      <a href="restaurants.html" class="btn-white magnetic" style="margin-top: 30px;">Explore Menu</a>
    </div>

  </section>

  <!-- Wave Divider: Dark to White -->
  <div class="wave-divider">
    <svg viewBox="0 0 1440 120" fill="none" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M0 64L48 58.7C96 53.3 192 42.7 288 48C384 53.3 480 74.7 576 80C672 85.3 768 74.7 864 64C960 53.3 1056 42.7 1152 42.7C1248 42.7 1344 53.3 1392 58.7L1440 64V120H1392C1344 120 1248 120 1152 120C1056 120 960 120 864 120C768 120 672 120 576 120C480 120 384 120 288 120C192 120 96 120 48 120H0V64Z" fill="#FFFFFF"/>
    </svg>
  </div>

  <!-- Today's Best Deals Section -->
  <section class="best-deals">
    <h2 class="centered-title reveal">SEE TODAY'S BEST DEAL !!!</h2>
    <div class="deals-scroll-row reveal">
      <div class="deal-card tilt-card">
        <img src="images/hero_burger.png" alt="Deal 1">
      </div>
      <div class="deal-card tilt-card">
        <img src="images/food_salad.png" alt="Deal 2">
      </div>
      <div class="deal-card tilt-card">
        <img src="images/food_pizza.png" alt="Deal 3">
      </div>
      <div class="deal-card tilt-card">
        <img src="images/food_sushi.png" alt="Deal 4">
      </div>
      <div class="deal-card tilt-card">
        <img src="images/food_pasta.png" alt="Deal 5">
      </div>
    </div>
    <div class="deals-actions reveal">
      <a href="restaurants.html" class="btn-dark magnetic">See All</a>
    </div>
  </section>

  <!-- Wave Divider: White to Dark -->
  <div class="wave-divider">
    <svg viewBox="0 0 1440 120" fill="none" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M0 64L48 58.7C96 53.3 192 42.7 288 48C384 53.3 480 74.7 576 80C672 85.3 768 74.7 864 64C960 53.3 1056 42.7 1152 42.7C1248 42.7 1344 53.3 1392 58.7L1440 64V120H1392C1344 120 1248 120 1152 120C1056 120 960 120 864 120C768 120 672 120 576 120C480 120 384 120 288 120C192 120 96 120 48 120H0V64Z" fill="#0D0D0D"/>
    </svg>
  </div>

  <!-- Partner Section -->
  <section class="partner-section" data-dark="true">
    <div class="two-col-layout reveal">
      <div class="col-left-40">
        <div style="font-family: 'Oswald', sans-serif; font-style: italic; color: var(--accent); font-size: 18px; margin-bottom: 8px;">Join Us</div>
        <h2 class="section-headline-dark" style="color: #fff;">PARTNER FOR SHARED SUCCESS</h2>
        <p class="section-desc-muted" style="color: var(--muted);">We offer the infrastructure, audience, and support to grow your business or earn on your schedule.</p>
        <a href="register.html" class="btn-white magnetic">Join Now</a>
      </div>
      <div class="col-right-55">
        <div class="partner-cards">
          <div class="partner-card">
            <img src="images/restaurant_cover.png" alt="Got a Restaurant?">
            <h3>Got a Restaurant?</h3>
            <p>Grow your business with our delivery platform and reach thousands of hungry clients.</p>
            <a href="register.php">Read More &rarr;</a>
          </div>
          <div class="partner-card">
            <img src="images/hero_burger.png" alt="Got a Bike or Cycle?">
            <h3>Got a Bike or Cycle?</h3>
            <p>Earn money on your own schedule with our driver program. Fast payments, great support.</p>
            <a href="register.php">Read More &rarr;</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Wave Divider: Dark to White -->
  <div class="wave-divider">
    <svg viewBox="0 0 1440 120" fill="none" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M0 64L48 58.7C96 53.3 192 42.7 288 48C384 53.3 480 74.7 576 80C672 85.3 768 74.7 864 64C960 53.3 1056 42.7 1152 42.7C1248 42.7 1344 53.3 1392 58.7L1440 64V120H1392C1344 120 1248 120 1152 120C1056 120 960 120 864 120C768 120 672 120 576 120C480 120 384 120 288 120C192 120 96 120 48 120H0V64Z" fill="#FFFFFF"/>
    </svg>
  </div>

  <!-- Why We Are Best -->
  <section class="why-best">
    <div class="two-col-layout reveal">
      <div class="col-left-40">
        <h2 class="section-headline-dark">WHY WE ARE BEST</h2>
        <div class="features-list">
          <div class="feature-item reveal" data-delay="100">
            <div class="feature-num">01</div>
            <div>
              <h4>Wide Culinary Selection</h4>
              <p>From local favorites to top international gourmet dishes.</p>
            </div>
          </div>
          <div class="feature-item reveal" data-delay="200">
            <div class="feature-num">02</div>
            <div>
              <h4>Fast Delivery</h4>
              <p>Hot food delivered to your door in under 45 minutes.</p>
            </div>
          </div>
          <div class="feature-item reveal" data-delay="300">
            <div class="feature-num">03</div>
            <div>
              <h4>Easy Payment</h4>
              <p>Multiple secure online payment options + cash on delivery.</p>
            </div>
          </div>
        </div>
      </div>
      <div class="col-right-55">
        <img src="images/food_salad.png" class="why-best-img tilt-card" alt="Cinematic food salad">
      </div>
    </div>
  </section>

  <!-- Popular Dishes Section -->
  <section class="popular-dishes" id="popular-dishes">
    <h2 class="centered-title reveal">OUR POPULAR DISHES</h2>
    <p style="text-align: center; color: #64748B; margin-top: -20px;" class="reveal">Top picks ordered by our customers this week</p>
    
    <div class="dishes-grid">
      <!-- Dish 1 -->
      <div class="dish-card reveal" data-delay="100">
        <button class="heart-btn">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
        </button>
        <div class="dish-img-wrap">
          <img src="images/hero_burger.png" alt="Gourmet Burger">
        </div>
        <div class="dish-body">
          <div class="dish-header">
            <span class="dish-name">Signature Burger</span>
            <span class="dish-price">$14.99</span>
          </div>
          <div class="dish-meta">
            <div class="dish-stars">
              <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
              <span class="dish-rating">4.9 (1.2K)</span>
            </div>
            <button class="btn-dark add-to-cart" data-name="Signature Burger" style="padding: 8px 20px; font-size: 13px;">Buy Now</button>
          </div>
        </div>
      </div>
      
      <!-- Dish 2 -->
      <div class="dish-card reveal" data-delay="200">
        <button class="heart-btn">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
        </button>
        <div class="dish-img-wrap">
          <img src="images/food_salad.png" alt="Fresh Salad">
        </div>
        <div class="dish-body">
          <div class="dish-header">
            <span class="dish-name">Avocado Salad</span>
            <span class="dish-price">$11.50</span>
          </div>
          <div class="dish-meta">
            <div class="dish-stars">
              <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
              <span class="dish-rating">4.8 (850)</span>
            </div>
            <button class="btn-dark add-to-cart" data-name="Avocado Salad" style="padding: 8px 20px; font-size: 13px;">Buy Now</button>
          </div>
        </div>
      </div>

      <!-- Dish 3 -->
      <div class="dish-card reveal" data-delay="300">
        <button class="heart-btn">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
        </button>
        <div class="dish-img-wrap">
          <img src="images/food_pizza.png" alt="Margherita Pizza">
        </div>
        <div class="dish-body">
          <div class="dish-header">
            <span class="dish-name">Margherita Pizza</span>
            <span class="dish-price">$16.00</span>
          </div>
          <div class="dish-meta">
            <div class="dish-stars">
              <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
              <span class="dish-rating">4.7 (950)</span>
            </div>
            <button class="btn-dark add-to-cart" data-name="Margherita Pizza" style="padding: 8px 20px; font-size: 13px;">Buy Now</button>
          </div>
        </div>
      </div>

      <!-- Dish 4 -->
      <div class="dish-card reveal" data-delay="400">
        <button class="heart-btn">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
        </button>
        <div class="dish-img-wrap">
          <img src="images/food_sushi.png" alt="Sushi platter">
        </div>
        <div class="dish-body">
          <div class="dish-header">
            <span class="dish-name">Luxury Sushi Set</span>
            <span class="dish-price">$24.00</span>
          </div>
          <div class="dish-meta">
            <div class="dish-stars">
              <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
              <span class="dish-rating">4.9 (720)</span>
            </div>
            <button class="btn-dark add-to-cart" data-name="Luxury Sushi Set" style="padding: 8px 20px; font-size: 13px;">Buy Now</button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats Counter Section -->
  <section class="stats-section" data-dark="true">
    <div class="stats-flex reveal">
      <div class="stat-item">
        <div class="stat-number counter">12000+</div>
        <div class="stat-lbl">Happy Customers</div>
      </div>
      <div class="stat-item">
        <div class="stat-number counter">120+</div>
        <div class="stat-lbl">Premium Restaurants</div>
      </div>
      <div class="stat-item">
        <div class="stat-number counter">20+</div>
        <div class="stat-lbl">Cities Served</div>
      </div>
    </div>
  </section>

  <!-- Featured Restaurants Section -->
  <section class="featured-restaurants">
    <h2 class="section-headline-dark reveal">TOP RESTAURANTS</h2>
    <div class="restaurants-scroll reveal">
      <!-- Card 1 -->
      <div class="restaurant-card">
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
            <a href="restaurant_detail.php" class="btn-dark" style="padding: 8px 20px; font-size: 13px;">View Menu</a>
          </div>
        </div>
      </div>
      
      <!-- Card 2 -->
      <div class="restaurant-card">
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
            <a href="restaurant_detail.html" class="btn-dark" style="padding: 8px 20px; font-size: 13px;">View Menu</a>
          </div>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="restaurant-card">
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
            <a href="restaurant_detail.html" class="btn-dark" style="padding: 8px 20px; font-size: 13px;">View Menu</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Testimonials Section -->
  <section class="testimonials">  
    <h2 class="centered-title reveal">WHAT THEY SAY</h2>
    <div class="testimonials-grid">
      <div class="testimonial-card reveal" data-delay="100">
        <div class="testi-stars">★ ★ ★ ★ ★</div>
        <p class="testi-quote">"The delivery was incredibly fast and the food arrived piping hot! FoodExpress has completely transformed my dinner routine."</p>
        <div class="testi-user">
          <div class="testi-avatar">JD</div>
          <div>
            <div class="testi-name">John Doe</div>
          </div>
        </div>
      </div>
      <div class="testimonial-card reveal" data-delay="200">
        <div class="testi-stars">★ ★ ★ ★ ★</div>
        <p class="testi-quote">"Amazing variety of local premium restaurants. The website interface is stunning and the checkout was seamless."</p>
        <div class="testi-user">
          <div class="testi-avatar">AS</div>
          <div>
            <div class="testi-name">Alice Smith</div>
          </div>
        </div>
      </div>
      <div class="testimonial-card reveal" data-delay="300">
        <div class="testi-stars">★ ★ ★ ★ ★</div>
        <p class="testi-quote">"I love tracking my delivery partner in real-time. Exceptional support and friendly drivers every single time."</p>
        <div class="testi-user">
          <div class="testi-avatar">MR</div>
          <div>
            <div class="testi-name">Mark Ruffalo</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <?php include 'footer.php'; ?>

  <!-- Drawer (Cart Slide In) -->
  <div id="drawer-overlay"></div>
  <div id="cart-drawer">
    <div class="drawer-header">
      <h3>Your Cart</h3>
      <button class="drawer-close" id="drawer-close">&times;</button>
    </div>
    <div class="drawer-body">
      <!-- Static items for presentation or dynamic cart -->
      <div class="drawer-item">
        <img src="images/hero_burger.png" alt="Burger">
        <div>
          <div class="drawer-item-name">Signature Burger</div>
          <div class="drawer-item-price">$14.99</div>
        </div>
      </div>
    </div>
    <div class="drawer-footer">
      <a href="cart.html" class="btn-dark magnetic" style="width: 100%; text-align: center; justify-content: center;">Go to Checkout</a>
    </div>
  </div>

  <div id="toast-container"></div>

  <!-- Modal overlay example -->
  <div id="modal-overlay">
    <div class="modal-card">
      <div class="modal-title">Welcome to FoodExpress</div>
      <p>Confirm access or register to place your first gourmet order.</p>
      <div class="modal-btns">
        <button class="btn-ghost" id="modal-close">Close</button>
        <a href="login.html" class="btn-orange">Sign In</a>
      </div>
    </div>
  </div>

  <script src="js/global.js"></script>
</body>
</html>
