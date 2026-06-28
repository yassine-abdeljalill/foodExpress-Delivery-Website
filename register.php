<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FoodExpress — Register</title>
  <meta name="description" content="Create your FoodExpress account.">
  <link rel="stylesheet" href="css/global.css">
  <link rel="stylesheet" href="css/pages/register.css">
</head>
<body>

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
      <div class="register-card reveal">
        <h1 class="register-title">Create Account</h1>
        <p class="register-subtext">Select your role and enter your details below.</p>

        <!-- Role tab selectors -->
        <div class="role-tabs">
          <button class="role-tab-btn active" data-role="client">Client</button>
          <button class="role-tab-btn" data-role="restaurant">Restaurant</button>
          <button class="role-tab-btn" data-role="livreur">Livreur</button>
        </div>

        <form id="register-form">
          <!-- Client Fields Section -->
          <div id="client-section" class="role-section active">
            <div class="form-row">
              <div class="form-group">
                <label class="form-label">First Name</label>
                <div class="input-wrap">
                  <span class="input-icon">👤</span>
                  <input type="text" class="form-input" id="client-firstname" placeholder="John">
                </div>
              </div>
              <div class="form-group">
                <label class="form-label">Last Name</label>
                <div class="input-wrap">
                  <span class="input-icon">👤</span>
                  <input type="text" class="form-input" id="client-lastname" placeholder="Doe">
                </div>
              </div>
            </div>
            
            <div class="form-group">
              <label class="form-label">Email Address</label>
              <div class="input-wrap">
                <span class="input-icon">✉</span>
                <input type="email" class="form-input" id="client-email" placeholder="john.doe@domain.com">
              </div>
            </div>
            
            <div class="form-group">
              <label class="form-label">Phone Number</label>
              <div class="input-wrap">
                <span class="input-icon">📞</span>
                <input type="tel" class="form-input" id="client-phone" placeholder="+1 (555) 000-0000">
              </div>
            </div>

            <div class="form-group">
              <label class="form-label">Delivery Address</label>
              <div class="input-wrap">
                <span class="input-icon">📍</span>
                <input type="text" class="form-input" id="client-address" placeholder="123 Main St, City, Country">
              </div>
            </div>
          </div>

          <!-- Restaurant Fields Section -->
          <div id="restaurant-section" class="role-section">
            <div class="form-group">
              <label class="form-label">Restaurant Name</label>
              <div class="input-wrap">
                <span class="input-icon">🍴</span>
                <input type="text" class="form-input" id="rest-name" placeholder="Gourmet Bistro">
              </div>
            </div>
            
            <div class="form-group">
              <label class="form-label">Email Address</label>
              <div class="input-wrap">
                <span class="input-icon">✉</span>
                <input type="email" class="form-input" id="rest-email" placeholder="contact@gourmetbistro.com">
              </div>
            </div>
            
            <div class="form-group">
              <label class="form-label">Phone Number</label>
              <div class="input-wrap">
                <span class="input-icon">📞</span>
                <input type="tel" class="form-input" id="rest-phone" placeholder="+1 (555) 123-4567">
              </div>
            </div>

            <div class="form-group">
              <label class="form-label">Restaurant Address</label>
              <div class="input-wrap">
                <span class="input-icon">📍</span>
                <input type="text" class="form-input" id="rest-address" placeholder="456 Foodie Lane, Flavor Town">
              </div>
            </div>

            <div class="form-group">
              <label class="form-label">Restaurant Logo</label>
              <div class="upload-zone" id="logo-upload-zone">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                  <polyline points="17 8 12 3 7 8"></polyline>
                  <line x1="12" y1="3" x2="12" y2="15"></line>
                </svg>
                <span class="upload-label">Upload Your Logo</span>
                <span class="upload-hint">PNG, JPG up to 5MB</span>
                <input type="file" id="rest-logo-file" accept="image/*" style="display:none;">
                <button type="button" class="btn-dark" style="padding: 8px 18px; font-size:12px;" onclick="document.getElementById('rest-logo-file').click();">Choose File</button>
              </div>
              <div class="preview-wrap">
                <div class="preview-circle" id="logo-preview-circle">
                  <img id="logo-preview-img" src="" alt="Logo Preview">
                </div>
                <span id="logo-file-name" style="font-size:13px; color:#64748B;">No file selected</span>
              </div>
            </div>
          </div>

          <!-- Livreur Fields Section -->
          <div id="livreur-section" class="role-section">
            <div class="form-group">
              <label class="form-label">Full Name</label>
              <div class="input-wrap">
                <span class="input-icon">👤</span>
                <input type="text" class="form-input" id="livreur-name" placeholder="Alex Carter">
              </div>
            </div>
            
            <div class="form-group">
              <label class="form-label">Email Address</label>
              <div class="input-wrap">
                <span class="input-icon">✉</span>
                <input type="email" class="form-input" id="livreur-email" placeholder="alex.c@domain.com">
              </div>
            </div>
            
            <div class="form-group">
              <label class="form-label">Phone Number</label>
              <div class="input-wrap">
                <span class="input-icon">📞</span>
                <input type="tel" class="form-input" id="livreur-phone" placeholder="+1 (555) 789-0123">
              </div>
            </div>
          </div>

          <!-- Shared Password Fields -->
          <div class="form-group">
            <label class="form-label">Password</label>
            <div class="input-wrap">
              <span class="input-icon">🔒</span>
              <input type="password" class="form-input" id="reg-password" placeholder="••••••••" required>
              <span class="input-icon toggle-pwd" style="left:auto; right:14px; cursor:none;">👁</span>
            </div>
            <div class="strength-bar-wrap">
              <div class="strength-bar" id="password-strength-bar"></div>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">Confirm Password</label>
            <div class="input-wrap">
              <span class="input-icon">🔒</span>
              <input type="password" class="form-input" id="reg-confirm-password" placeholder="••••••••" required>
              <span class="input-icon toggle-pwd" style="left:auto; right:14px; cursor:none;">👁</span>
            </div>
          </div>

          <button type="submit" class="btn-dark magnetic" style="width:100%; text-align:center; justify-content:center; margin-top:24px; padding:14px; font-size:16px;">CREATE ACCOUNT</button>
        </form>

        <div style="text-align:center; margin-top:24px; font-size:14px; color:#64748B;">
          Already have an account? <a href="login.html" style="color:var(--accent); text-decoration:none; font-weight:700;">Login here</a>
        </div>
      </div>
    </div>

  </div>

  <div id="toast-container"></div>
  <script src="js/global.js"></script>
  <script>
    let currentRole = 'client';

    // Switch tabs and update field requirement rules
    const roleBtns = document.querySelectorAll('.role-tab-btn');
    const sections = document.querySelectorAll('.role-section');

    function updateFormRequirements() {
      sections.forEach(sec => {
        const inputs = sec.querySelectorAll('.form-input');
        if (sec.classList.contains('active')) {
          inputs.forEach(inp => inp.setAttribute('required', 'true'));
        } else {
          inputs.forEach(inp => inp.removeAttribute('required'));
        }
      });
    }

    roleBtns.forEach(btn => {
      btn.addEventListener('click', function() {
        roleBtns.forEach(b => b.classList.remove('active'));
        sections.forEach(s => s.classList.remove('active'));

        this.classList.add('active');
        currentRole = this.dataset.role;
        document.getElementById(`${currentRole}-section`).classList.add('active');
        
        updateFormRequirements();
      });
    });
    
    // Initialize requirements
    updateFormRequirements();

    // Toggle Password Visibility for all password inputs
    document.querySelectorAll('.toggle-pwd').forEach(toggleBtn => {
      toggleBtn.addEventListener('click', function() {
        const input = this.previousElementSibling;
        const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
        input.setAttribute('type', type);
      });
    });

    // Password strength check
    const pwdInput = document.getElementById('reg-password');
    const strengthBar = document.getElementById('password-strength-bar');
    
    pwdInput.addEventListener('input', function() {
      const val = pwdInput.value;
      let strength = 0;
      if (val.length > 0) strength += 20;
      if (val.length >= 6) strength += 20;
      if (/[A-Z]/.test(val)) strength += 20;
      if (/[0-9]/.test(val)) strength += 20;
      if (/[^A-Za-z0-9]/.test(val)) strength += 20;

      strengthBar.style.width = strength + '%';
      if (strength <= 40) {
        strengthBar.style.backgroundColor = '#EF4444'; // Red
      } else if (strength <= 80) {
        strengthBar.style.backgroundColor = '#F97316'; // Orange
      } else {
        strengthBar.style.backgroundColor = '#22C55E'; // Green
      }
    });

    // Logo image upload preview
    const fileInput = document.getElementById('rest-logo-file');
    const previewCircle = document.getElementById('logo-preview-circle');
    const previewImg = document.getElementById('logo-preview-img');
    const fileNameText = document.getElementById('logo-file-name');

    fileInput.addEventListener('change', function() {
      const file = this.files[0];
      if (file) {
        fileNameText.textContent = file.name;
        const reader = new FileReader();
        reader.onload = function(e) {
          previewImg.src = e.target.result;
          previewCircle.style.display = 'flex';
        };
        reader.readAsDataURL(file);
      } else {
        fileNameText.textContent = 'No file selected';
        previewCircle.style.display = 'none';
        previewImg.src = '';
      }
    });

    // Form submit mockup
    document.getElementById('register-form').addEventListener('submit', function(e) {
      e.preventDefault();

      // Check passwords match
      const p1 = document.getElementById('reg-password').value;
      const p2 = document.getElementById('reg-confirm-password').value;
      if (p1 !== p2) {
        showToast('Error ⚠️', 'Passwords do not match.', 'error');
        return;
      }

      showToast('Registration Successful! 🎉', 'Your account has been created.');
      
      setTimeout(() => {
        window.location.href = 'login.html';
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
</body>
</html>
