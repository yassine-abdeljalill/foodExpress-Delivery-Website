<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FoodExpress — My Products</title>
  <meta name="description" content="Manage restaurant products on FoodExpress.">
  <link rel="stylesheet" href="../css/global.css">
  <link rel="stylesheet" href="../css/pages/restaurant-produits.css">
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
      <header class="dash-topbar">
        <h1 class="dash-title">MY PRODUCTS</h1>
        
        <div style="display:flex; align-items:center; gap:20px;">
          <!-- Grid/Table toggle buttons -->
          <div class="view-controls">
            <button class="toggle-view-btn active" id="btn-grid-view">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="3" width="7" height="7"></rect>
                <rect x="14" y="3" width="7" height="7"></rect>
                <rect x="14" y="14" width="7" height="7"></rect>
                <rect x="3" y="14" width="7" height="7"></rect>
              </svg>
            </button>
            <button class="toggle-view-btn" id="btn-table-view">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="8" y1="6" x2="21" y2="6"></line>
                <line x1="8" y1="12" x2="21" y2="12"></line>
                <line x1="8" y1="18" x2="21" y2="18"></line>
                <line x1="3" y1="6" x2="3.01" y2="6"></line>
                <line x1="3" y1="12" x2="3.01" y2="12"></line>
                <line x1="3" y1="18" x2="3.01" y2="18"></line>
              </svg>
            </button>
          </div>

          <a href="produit_form.html" class="btn-dark magnetic">ADD PRODUCT</a>
        </div>
      </header>

      <!-- Products Grid/Table Container -->
      <div class="products-container grid-layout" id="products-list">
        
        <!-- Product item 1 -->
        <div class="product-card reveal" data-delay="0">
          <img src="../images/hero_burger.png" alt="Cheese Burger">
          <div class="product-body">
            <div class="product-category">Burgers</div>
            <h3 class="product-name">Double Cheddar Burger</h3>
            <p style="font-size:13px; color:#64748B; line-height:1.4; height:36px; overflow:hidden;">Double beef patty with melted aged cheddar, lettuce, onions, and house sauce.</p>
            <div class="product-footer">
              <span class="product-price">$12.50</span>
              <div class="product-actions">
                <a href="produit_form.html?id=1" class="action-btn action-edit">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                </a>
                <button class="action-btn action-delete delete-trigger">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Product item 2 -->
        <div class="product-card reveal" data-delay="100">
          <img src="../images/hero_burger.png" alt="Spicy Burger">
          <div class="product-body">
            <div class="product-category">Burgers</div>
            <h3 class="product-name">Spicy Jalapeño Burger</h3>
            <p style="font-size:13px; color:#64748B; line-height:1.4; height:36px; overflow:hidden;">Flame grilled patty with pepper jack, jalapeños, and chipotle mayo.</p>
            <div class="product-footer">
              <span class="product-price">$13.00</span>
              <div class="product-actions">
                <a href="produit_form.html?id=2" class="action-btn action-edit">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                </a>
                <button class="action-btn action-delete delete-trigger">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Product item 3 -->
        <div class="product-card reveal" data-delay="200">
          <img src="../images/hero_burger.png" alt="Onion Rings">
          <div class="product-body">
            <div class="product-category">Sides</div>
            <h3 class="product-name">Crispy Onion Rings</h3>
            <p style="font-size:13px; color:#64748B; line-height:1.4; height:36px; overflow:hidden;">Hand-battered sweet onion rings fried till perfect golden brown.</p>
            <div class="product-footer">
              <span class="product-price">$5.25</span>
              <div class="product-actions">
                <a href="produit_form.html?id=3" class="action-btn action-edit">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                </a>
                <button class="action-btn action-delete delete-trigger">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Product item 4 -->
        <div class="product-card reveal" data-delay="300">
          <img src="../images/hero_burger.png" alt="Waffle Fries">
          <div class="product-body">
            <div class="product-category">Sides</div>
            <h3 class="product-name">Seasoned Waffle Fries</h3>
            <p style="font-size:13px; color:#64748B; line-height:1.4; height:36px; overflow:hidden;">Cross-cut potatoes seasoned with a signature blend of spices.</p>
            <div class="product-footer">
              <span class="product-price">$4.75</span>
              <div class="product-actions">
                <a href="produit_form.html?id=4" class="action-btn action-edit">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                </a>
                <button class="action-btn action-delete delete-trigger">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                </button>
              </div>
            </div>
          </div>
        </div>

      </div>
    </main>
  </div>

  <!-- Confirmation Modal -->
  <div id="modal-overlay">
    <div class="modal-card">
      <div class="modal-icon" style="font-size:40px;">⚠️</div>
      <h2 class="modal-title">Delete Product?</h2>
      <p style="color:#64748B; font-size:14px;">Are you sure you want to delete this item? This action is permanent and cannot be undone.</p>
      <div class="modal-btns">
        <button class="btn-ghost" id="modal-cancel">Cancel</button>
        <button class="btn-dark" style="background:#EF4444;" id="modal-confirm">Delete</button>
      </div>
    </div>
  </div>

  <div id="toast-container"></div>
  <script src="../js/global.js"></script>
  <script>
    // Grid vs Table Toggle Logic
    const btnGrid = document.getElementById('btn-grid-view');
    const btnTable = document.getElementById('btn-table-view');
    const listContainer = document.getElementById('products-list');

    btnGrid.addEventListener('click', () => {
      btnGrid.classList.add('active');
      btnTable.classList.remove('active');
      listContainer.className = 'products-container grid-layout';
    });

    btnTable.addEventListener('click', () => {
      btnTable.classList.add('active');
      btnGrid.classList.remove('active');
      listContainer.className = 'products-container table-layout';
      
      // In table layout, style is handled, but we can verify if custom table structures are needed.
    });

    // Delete Modal trigger
    let activeCardToDelete = null;
    document.querySelectorAll('.delete-trigger').forEach(btn => {
      btn.addEventListener('click', function() {
        activeCardToDelete = this.closest('.product-card');
        openModal();
      });
    });

    document.getElementById('modal-cancel').addEventListener('click', closeModal);
    document.getElementById('modal-confirm').addEventListener('click', () => {
      if (activeCardToDelete) {
        // Fade out and remove
        activeCardToDelete.style.opacity = '0';
        activeCardToDelete.style.transform = 'scale(0.8)';
        setTimeout(() => {
          activeCardToDelete.remove();
          closeModal();
          showToast('Product Deleted 🗑️', 'Product was successfully removed from your menu.');
        }, 300);
      }
    });
  </script>
</body>
</html>
