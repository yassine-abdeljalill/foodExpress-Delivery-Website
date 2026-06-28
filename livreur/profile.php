<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FoodExpress — Courier Profile</title>
  <meta name="description" content="Update your courier profile on FoodExpress.">
  <link rel="stylesheet" href="../css/global.css">
  <link rel="stylesheet" href="../css/pages/livreur-profile.css">
</head>
<body>

  <div id="cursor-dot"></div>
  <div id="cursor-glow"></div>

  <div class="dashboard-layout">
    <!-- Sidebar Navigation -->
    <aside class="sidebar">
      <a href="../index.html" class="sidebar-logo">
        <span class="w">Food</span><span class="o">Express</span>
      </a>
      
      <div style="display:flex; flex-direction:column; align-items:center;">
        <div class="sidebar-avatar" id="sidebar-avatar-initial">L</div>
        <div class="sidebar-name">Karim Bens</div>
        <span class="sidebar-badge">Livreur</span>
      </div>
      
      <div class="sidebar-divider"></div>
      
      <nav class="sidebar-nav">
        <a href="dashboard.html" class="sidebar-link">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="1" y="3" width="15" height="13"></rect>
            <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
            <circle cx="5.5" cy="18.5" r="2.5"></circle>
            <circle cx="18.5" cy="18.5" r="2.5"></circle>
          </svg>
          Dashboard
        </a>
        <a href="livraisons.html" class="sidebar-link">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"></circle>
            <polyline points="12 6 12 12 16 14"></polyline>
          </svg>
          Deliveries
        </a>
        <a href="historique.html" class="sidebar-link">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
            <polyline points="14 2 14 8 20 8"></polyline>
            <line x1="16" y1="13" x2="8" y2="13"></line>
            <line x1="16" y1="17" x2="8" y2="17"></line>
          </svg>
          History
        </a>
        <a href="profile.html" class="sidebar-link active">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
            <circle cx="12" cy="7" r="4"></circle>
          </svg>
          Profile
        </a>
        <a href="../login.html" class="sidebar-link logout">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
            <polyline points="16 17 21 12 16 7"></polyline>
            <line x1="21" y1="12" x2="9" y2="12"></line>
          </svg>
          Logout
        </a>
      </nav>
    </aside>

    <!-- Main Content Area -->
    <main class="dashboard-main">
      <header class="dash-topbar">
        <h1 class="dash-title">MY PROFILE</h1>
      </header>

      <!-- Profile Form Card -->
      <section class="profile-card reveal" data-delay="0">
        <form id="profile-form">
          
          <!-- Avatar Switcher -->
          <div class="avatar-upload-wrap">
            <div class="profile-avatar-circle" id="profile-avatar-circle">
              <span id="avatar-initial-text">L</span>
              <img id="avatar-preview-img" src="" alt="Profile Photo">
            </div>
            <input type="file" id="profile-file-input" accept="image/*" style="display:none;">
            <button type="button" class="change-photo-btn magnetic" onclick="document.getElementById('profile-file-input').click();">Change Photo</button>
          </div>

          <!-- Fields -->
          <div class="form-group">
            <label class="form-label">Full Name</label>
            <div class="input-wrap">
              <span class="input-icon">👤</span>
              <input type="text" class="form-input" id="profile-name" value="Karim Bens" required>
            </div>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Email Address</label>
              <div class="input-wrap">
                <span class="input-icon">✉</span>
                <input type="email" class="form-input" id="profile-email" value="karim.bens@foodexpress.com" required>
              </div>
            </div>
            <div class="form-group">
              <label class="form-label">Phone Number</label>
              <div class="input-wrap">
                <span class="input-icon">📞</span>
                <input type="tel" class="form-input" id="profile-phone" value="+1 (555) 303-9099" required>
              </div>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">Vehicle Type</label>
            <select class="form-input" id="profile-vehicle" style="padding-left:14px; cursor:none;">
              <option value="motorcycle" selected>Motorcycle 🏍️</option>
              <option value="bicycle">Bicycle 🚲</option>
              <option value="car">Car 🚗</option>
              <option value="scooter">E-Scooter 🛴</option>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label">Delivery Zone</label>
            <div class="input-wrap">
              <span class="input-icon">📍</span>
              <input type="text" class="form-input" id="profile-zone" value="Downtown, Muscat — Radius 15km" required>
            </div>
          </div>

          <button type="submit" class="btn-dark magnetic" style="width:100%; text-align:center; justify-content:center; margin-top:24px; padding:14px; font-size:16px;">SAVE CHANGES</button>
        </form>
      </section>
    </main>
  </div>

  <div id="toast-container"></div>
  <script src="../js/global.js"></script>
  <script>
    // File upload previewing
    const fileInput = document.getElementById('profile-file-input');
    const avatarCircle = document.getElementById('profile-avatar-circle');
    const avatarImg = document.getElementById('avatar-preview-img');
    const initialText = document.getElementById('avatar-initial-text');
    const sidebarAvatar = document.getElementById('sidebar-avatar-initial');

    fileInput.addEventListener('change', function() {
      const file = this.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
          avatarImg.src = e.target.result;
          avatarImg.style.display = 'block';
          initialText.style.display = 'none';
          sidebarAvatar.innerHTML = `<img src="${e.target.result}" style="width:100%; height:100%; object-fit:cover; border-radius:50%;">`;
        };
        reader.readAsDataURL(file);
      }
    });

    // Form submit
    document.getElementById('profile-form').addEventListener('submit', function(e) {
      e.preventDefault();
      document.querySelector('.sidebar-name').textContent = document.getElementById('profile-name').value;
      showToast('Profile Saved! 💾', 'Your courier profile has been updated.');
    });
  </script>
</body>
</html>
