<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FoodExpress — Add/Edit Product</title>
  <meta name="description" content="Add or edit restaurant products on FoodExpress.">
  <link rel="stylesheet" href="../css/global.css">
  <link rel="stylesheet" href="../css/pages/restaurant-produit_form.css">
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
        <div class="sidebar-avatar">R</div>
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
        <a href="produits.html" class="sidebar-link active">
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
        <a href="profile.html" class="sidebar-link">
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
      <header class="dash-topbar" style="display:none;"></header>

      <!-- Product Form Card -->
      <section class="form-card reveal" style="margin-top: 20px;" data-delay="0">
        <h1 class="form-card-title" id="page-form-title">ADD NEW PRODUCT</h1>
        
        <form id="product-form">
          <div class="form-group">
            <label class="form-label">Product Name</label>
            <div class="input-wrap">
              <span class="input-icon">🍔</span>
              <input type="text" class="form-input" id="prod-name" placeholder="Enter product name" required>
            </div>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Category</label>
              <select class="form-input" id="prod-category" style="padding-left:14px; cursor:none;" required>
                <option value="">Select category</option>
                <option value="Burgers">Burgers</option>
                <option value="Sides">Sides</option>
                <option value="Drinks">Drinks</option>
                <option value="Desserts">Desserts</option>
              </select>
            </div>
            
            <div class="form-group">
              <label class="form-label">Price ($)</label>
              <div class="input-wrap">
                <span class="input-icon">$</span>
                <input type="number" step="0.01" min="0" class="form-input" id="prod-price" placeholder="10.99" required>
              </div>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">Description</label>
            <textarea class="form-input" id="prod-desc" rows="4" placeholder="Describe the ingredients, size, prep options..." style="resize:none; padding-left:16px;"></textarea>
          </div>

          <div class="form-group">
            <label class="form-label">Product Photo</label>
            <div class="upload-zone" id="product-upload-zone">
              <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#F97316" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom: 12px;">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                <polyline points="17 8 12 3 7 8"></polyline>
                <line x1="12" y1="3" x2="12" y2="15"></line>
              </svg>
              <span class="upload-label">Upload Product Image</span>
              <span class="upload-hint">PNG, JPG up to 5MB</span>
              <input type="file" id="prod-img-file" accept="image/*" style="display:none;">
              <button type="button" class="btn-dark" style="padding: 8px 18px; font-size:12px;" onclick="document.getElementById('prod-img-file').click();">Choose File</button>
            </div>
            <div class="preview-wrap">
              <div class="preview-circle" id="prod-preview-circle">
                <img id="prod-preview-img" src="" alt="Product Preview">
              </div>
              <span id="prod-file-name" style="font-size:13px; color:#64748B;">No file selected</span>
            </div>
          </div>

          <div class="modal-btns" style="justify-content: flex-start; margin-top:32px;">
            <button type="submit" class="btn-dark magnetic">SAVE PRODUCT</button>
            <a href="produits.html" class="btn-ghost" style="text-decoration:none; text-align:center;">Cancel</a>
          </div>
        </form>
      </section>
    </main>
  </div>

  <div id="toast-container"></div>
  <script src="../js/global.js"></script>
  <script>
    // File upload previewing
    const fileInput = document.getElementById('prod-img-file');
    const previewCircle = document.getElementById('prod-preview-circle');
    const previewImg = document.getElementById('prod-preview-img');
    const fileNameText = document.getElementById('prod-file-name');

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

    // Check if editing mode
    const urlParams = new URLSearchParams(window.location.search);
    const productId = urlParams.get('id');
    if (productId) {
      document.getElementById('page-form-title').textContent = 'EDIT PRODUCT';
      // Fill mockup data
      if (productId === '1') {
        document.getElementById('prod-name').value = 'Double Cheddar Burger';
        document.getElementById('prod-category').value = 'Burgers';
        document.getElementById('prod-price').value = '12.50';
        document.getElementById('prod-desc').value = 'Double beef patty with melted aged cheddar, lettuce, onions, and house sauce.';
      } else if (productId === '2') {
        document.getElementById('prod-name').value = 'Spicy Jalapeño Burger';
        document.getElementById('prod-category').value = 'Burgers';
        document.getElementById('prod-price').value = '13.00';
        document.getElementById('prod-desc').value = 'Flame grilled patty with pepper jack, jalapeños, and chipotle mayo.';
      }
    }

    // Submit mockup
    document.getElementById('product-form').addEventListener('submit', function(e) {
      e.preventDefault();
      showToast(productId ? 'Product Updated! 📝' : 'Product Created! 🎉', 'Your changes have been saved to the menu.');
      
      setTimeout(() => {
        window.location.href = 'produits.html';
      }, 1500);
    });
  </script>
</body>
</html>
