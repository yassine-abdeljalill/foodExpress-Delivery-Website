<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FoodExpress — My Profile</title>
  <meta name="description" content="Update your personal details on FoodExpress.">
  <link rel="stylesheet" href="../css/global.css">
  <link rel="stylesheet" href="../css/pages/client-profile.css">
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
        <div class="sidebar-avatar" id="sidebar-avatar-initial">A</div>
        <div class="sidebar-name">Ahmed Al-Farsi</div>
        <span class="sidebar-badge">Client</span>
      </div>
      
      <div class="sidebar-divider"></div>
      
      <nav class="sidebar-nav">
        <a href="dashboard.html" class="sidebar-link">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
            <polyline points="9 22 9 12 15 12 15 22"></polyline>
          </svg>
          Dashboard
        </a>
        <a href="orders.html" class="sidebar-link">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="8" y1="6" x2="21" y2="6"></line>
            <line x1="8" y1="12" x2="21" y2="12"></line>
            <line x1="8" y1="18" x2="21" y2="18"></line>
            <line x1="3" y1="6" x2="3.01" y2="6"></line>
            <line x1="3" y1="12" x2="3.01" y2="12"></line>
            <line x1="3" y1="18" x2="3.01" y2="18"></line>
          </svg>
          My Orders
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
        <h1 class="dash-title">MY PROFILE</h1>
      </header>

      <!-- Profile Form Card -->
      <section class="profile-card reveal" data-delay="0">
        <form id="profile-form">
          
          <!-- Avatar Switcher -->
          <div class="avatar-upload-wrap">
            <div class="profile-avatar-circle" id="profile-avatar-circle">
              <span id="avatar-initial-text">A</span>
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
              <input type="text" class="form-input" id="profile-name" value="Ahmed Al-Farsi" required>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">Email Address</label>
            <div class="input-wrap">
              <span class="input-icon">✉</span>
              <input type="email" class="form-input" id="profile-email" value="ahmed.alfarsi@gmail.com" required>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">Phone Number</label>
            <div class="input-wrap">
              <span class="input-icon">📞</span>
              <input type="tel" class="form-input" id="profile-phone" value="+968 9988 7766" required>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">Delivery Address</label>
            <div class="input-wrap">
              <span class="input-icon">📍</span>
              <input type="text" class="form-input" id="profile-address" value="123 Main St, Apartment 4B, Muscat, Oman" required>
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

          // Update sidebar avatar too
          sidebarAvatar.innerHTML = `<img src="${e.target.result}" style="width:100%; height:100%; object-fit:cover; border-radius:50%;">`;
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
      
      showToast('Changes Saved! 💾', 'Your profile details have been updated.');
    });
  </script>
</body>
</html>
