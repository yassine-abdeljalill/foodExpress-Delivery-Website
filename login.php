<?php
session_start();
include 'connection.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FoodExpress — Login</title>
  <meta name="description" content="Access your FoodExpress account.">
  <link rel="stylesheet" href="css/global.css">
  <link rel="stylesheet" href="css/pages/login.css">
</head>
<body>
  <?php include 'header.php'; ?>

  <div id="cursor-dot"></div>
  <div id="cursor-glow"></div>

  <!-- Main Split Layout -->
  <div class="split-layout">
    
    <!-- Left Column Panel -->
    <div class="left-panel">
      <img src="images/hero_burger.png" class="left-bg" id="left-bg-img" alt="Gourmet Food">
      <div class="left-overlay"></div>
      <div class="poly-decor"></div>
      
      <div class="left-content">
        <div class="brand-title"><span class="w">Food</span><span class="o">Express</span></div>
        <h2 class="brand-tagline">SATISFY YOUR CRAVINGS</h2>
        <p class="brand-subtext">Access your customized gourmet experience, manage orders, and track your food deliveries in real-time.</p>

        <div class="stat-row">
          <div>
            <div class="stat-val">12K+</div>
            <div class="stat-lbl">Active Users</div>
          </div>
          <div class="reviews-wrap">
            <div class="avatar-circles">
              <div class="avatar-circle">JD</div>
              <div class="avatar-circle">AS</div>
            </div>
            <div class="stat-lbl" style="margin-left: 8px;">500+ Reviews</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Right Form Panel -->
    <div class="right-panel">
      <div class="login-card reveal">
        <h1 class="login-title">WELCOME BACK</h1>
        <p class="login-subtext">Select your role and sign in to your dashboard.</p>

        <!-- Role tab selectors -->
        <div class="role-tabs">
          <button class="role-tab-btn active" data-role="client">Client</button>
          <button class="role-tab-btn" data-role="restaurant">Restaurant</button>
          <button class="role-tab-btn" data-role="livreur">Livreur</button>
          <button class="role-tab-btn" data-role="admin">Admin</button>
        </div>

        <!-- Form fields -->
        <form id="login-form">
          <div class="form-group">
            <label class="form-label">Email Address</label>
            <div class="input-wrap">
              <span class="input-icon">✉</span>
              <input type="email" class="form-input" id="email" placeholder="name@domain.com" required>
            </div>
          </div>

          <div class="form-group" style="margin-bottom: 12px;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
              <label class="form-label" style="margin-bottom:0;">Password</label>
              <a href="#" class="forgot-link" style="color:var(--accent); font-size:13px; text-decoration:none;" onclick="event.preventDefault(); showToast('Reset link sent!', 'Check your email inbox.');">Forgot Password?</a>
            </div>
            <div class="input-wrap">
              <span class="input-icon">🔒</span>
              <input type="password" class="form-input" id="password" placeholder="••••••••" required>
              <span class="input-icon" id="toggle-pwd" style="left:auto; right:14px; cursor:none;">👁</span>
            </div>
          </div>

          <button type="submit" class="btn-dark magnetic" style="width:100%; text-align:center; justify-content:center; margin-top:24px; padding:14px; font-size:16px;">LOGIN</button>
        </form>

        <div style="text-align:center; margin-top:24px; font-size:14px; color:#64748B;">
          New to FoodExpress? <a href="register.html" style="color:var(--accent); text-decoration:none; font-weight:700;">Register here</a>
        </div>
      </div>
    </div>

  </div>

  <div id="toast-container"></div>
  <script src="js/global.js"></script>
  <script>
    // Tab active switcher
    let currentRole = 'client';
    document.querySelectorAll('.role-tab-btn').forEach(btn => {
      btn.addEventListener('click', function() {
        document.querySelectorAll('.role-tab-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        currentRole = this.dataset.role;
      });
    });

    // Toggle Password Visibility
    const pwdInput = document.getElementById('password');
    const togglePwd = document.getElementById('toggle-pwd');
    togglePwd.addEventListener('click', () => {
      const type = pwdInput.getAttribute('type') === 'password' ? 'text' : 'password';
      pwdInput.setAttribute('type', type);
    });

    // Form submit mockup redirection
    document.getElementById('login-form').addEventListener('submit', function(e) {
      e.preventDefault();
      showToast('Logged In Successfully! 👋', 'Redirecting to your dashboard...');
      
      setTimeout(() => {
        if (currentRole === 'client') {
          window.location.href = 'client/dashboard.html';
        } else if (currentRole === 'restaurant') {
          window.location.href = 'restaurant/dashboard.html';
        } else if (currentRole === 'livreur') {
          window.location.href = 'livreur/dashboard.html';
        } else if (currentRole === 'admin') {
          window.location.href = 'admin/dashboard.html';
        }
      }, 1500);
    });

    // Simple parallax left bg image on mouse move
    const leftPanel = document.querySelector('.left-panel');
    const bgImg = document.getElementById('left-bg-img');
    leftPanel.addEventListener('mousemove', e => {
      const r = leftPanel.getBoundingClientRect();
      const x = (e.clientX - r.left) / r.width - 0.5;
      const y = (e.clientY - r.top) / r.height - 0.5;
      bgImg.style.transform = `scale(1.1) translate(${x * 20}px, ${y * 20}px)`;
    });
    leftPanel.addEventListener('mouseleave', () => {
      bgImg.style.transform = '';
    });
  </script>
  <?php include 'footer.php'; ?>
</body>
</html>
