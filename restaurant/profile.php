<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FoodExpress — Restaurant Profile</title>
  <meta name="description" content="Update your restaurant details on FoodExpress.">
  <link rel="stylesheet" href="../css/global.css">
  <link rel="stylesheet" href="../css/pages/restaurant-profile.css">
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
        <div class="sidebar-avatar" id="sidebar-avatar-logo">R</div>
        <div class="sidebar-name">Gourmet Burger Bistro</div>
        <span class="sidebar-badge">Restaurant</span>
      </div>
      
      <div class="sidebar-divider"></div>
      
      <nav class="sidebar-nav">
        <a href="dashboard.html" class="sidebar-link">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 22V8l9-6 9 6v14H3z"></path>
            <path d="M3 8h18M10 22V14h4v8"></path>
          </svg>
          Dashboard
        </a>
        <a href="produits.html" class="sidebar-link">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="3" width="7" height="7"></rect>
            <rect x="14" y="3" width="7" height="7"></rect>
            <rect x="14" y="14" width="7" height="7"></rect>
            <rect x="3" y="14" width="7" height="7"></rect>
          </svg>
          My Products
        </a>
        <a href="commandes.html" class="sidebar-link">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="8" y1="6" x2="21" y2="6"></line>
            <line x1="8" y1="12" x2="21" y2="12"></line>
            <line x1="8" y1="18" x2="21" y2="18"></line>
            <line x1="3" y1="6" x2="3.01" y2="6"></line>
            <line x1="3" y1="12" x2="3.01" y2="12"></line>
            <line x1="3" y1="18" x2="3.01" y2="18"></line>
          </svg>
          Manage Orders
        </a>
        <a href="profile.html" class="sidebar-link active">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
            <circle cx="12" cy="7" r="4"></circle>
          </svg>
          My Profile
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
        <h1 class="dash-title">RESTAURANT PROFILE</h1>
      </header>

      <!-- Profile Card -->
      <section class="profile-card reveal" data-delay="0">
        <form id="profile-form">
          
          <div class="form-group">
            <label class="form-label">Restaurant Logo</label>
            <div class="upload-zone" id="logo-upload-zone">
              <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#F97316" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15v4a2 2 0 0 1-2-2H5a2 2 0 0 1-2-2v-4"></path>
                <polyline points="17 8 12 3 7 8"></polyline>
                <line x1="12" y1="3" x2="12" y2="15"></line>
              </svg>
              <span class="upload-label">Upload Your Logo</span>
              <span class="upload-hint">PNG, JPG up to 5MB</span>
              <input type="file" id="logo-file-input" accept="image/*" style="display:none;">
              <button type="button" class="btn-dark" style="padding: 8px 18px; font-size:12px;" onclick="document.getElementById('logo-file-input').click();">Choose File</button>
            </div>
            <div class="preview-wrap">
              <div class="preview-circle" id="logo-preview-circle">
                <img id="logo-preview-img" src="" alt="Logo Preview">
              </div>
              <span id="logo-file-name" style="font-size:13px; color:#64748B;">No file selected</span>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">Restaurant Name</label>
            <div class="input-wrap">
              <span class="input-icon">🍴</span>
              <input type="text" class="form-input" id="profile-name" value="Gourmet Burger Bistro" required>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">Email Address</label>
            <div class="input-wrap">
              <span class="input-icon">✉</span>
              <input type="email" class="form-input" id="profile-email" value="contact@gourmetburger.com" required>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">Phone Number</label>
            <div class="input-wrap">
              <span class="input-icon">📞</span>
              <input type="tel" class="form-input" id="profile-phone" value="+1 (555) 123-4567" required>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">Restaurant Address</label>
            <div class="input-wrap">
              <span class="input-icon">📍</span>
              <input type="text" class="form-input" id="profile-address" value="456 Foodie Lane, Flavor Town" required>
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
    const fileInput = document.getElementById('logo-file-input');
    const previewCircle = document.getElementById('logo-preview-circle');
    const previewImg = document.getElementById('logo-preview-img');
    const fileNameText = document.getElementById('logo-file-name');
    const sidebarAvatarLogo = document.getElementById('sidebar-avatar-logo');

    fileInput.addEventListener('change', function() {
      const file = this.files[0];
      if (file) {
        fileNameText.textContent = file.name;
        const reader = new FileReader();
        reader.onload = function(e) {
          previewImg.src = e.target.result;
          previewCircle.style.display = 'flex';

          // Update sidebar avatar to display the logo image
          sidebarAvatarLogo.innerHTML = `<img src="${e.target.result}" style="width:100%; height:100%; object-fit:cover; border-radius:50%;">`;
        };
        reader.readAsDataURL(file);
      }
    });

    // Form submit mockup
    document.getElementById('profile-form').addEventListener('submit', function(e) {
      e.preventDefault();
      
      const newName = document.getElementById('profile-name').value;
      
      // Update sidebar name dynamically
      document.querySelector('.sidebar-name').textContent = newName;
      
      showToast('Profile Saved! 💾', 'Your restaurant profile has been updated.');
    });
  </script>
</body>
</html>
