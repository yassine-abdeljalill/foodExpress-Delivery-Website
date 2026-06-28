<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FoodExpress — Livreur Dashboard</title>
  <meta name="description" content="Manage deliveries on FoodExpress.">
  <link rel="stylesheet" href="../css/global.css">
  <link rel="stylesheet" href="../css/pages/livreur-dashboard.css">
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
        <div class="sidebar-avatar">L</div>
        <div class="sidebar-name">Karim Bens</div>
        <span class="sidebar-badge">Livreur</span>
      </div>
      
      <div class="sidebar-divider"></div>
      
      <nav class="sidebar-nav">
        <a href="dashboard.html" class="sidebar-link active">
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
        <a href="profile.html" class="sidebar-link">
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
        <h1 class="dash-title">COURIER DASHBOARD</h1>
        <div class="dash-date" id="current-date">June 22, 2026</div>
      </header>

      <!-- Stats Grid -->
      <section class="stats-grid cols-3">
        <div class="stat-card reveal" data-delay="0">
          <div class="stat-icon" style="background: rgba(249,115,22,0.1); color: var(--accent);">
            🚚
          </div>
          <div class="stat-num counter">1</div>
          <div class="stat-label">Active Deliveries</div>
        </div>
        <div class="stat-card reveal" data-delay="150">
          <div class="stat-icon" style="background: rgba(34,197,94,0.1); color: #22C55E;">
            ✓
          </div>
          <div class="stat-num counter">24</div>
          <div class="stat-label">Completed Today</div>
        </div>
        <div class="stat-card reveal" data-delay="300">
          <div class="stat-icon" style="background: rgba(245,158,11,0.1); color: #F59E0B;">
            💵
          </div>
          <div class="stat-num counter" data-suffix="$">145</div>
          <div class="stat-label">Today's Earnings</div>
        </div>
      </section>

      <!-- Active Deliveries Section -->
      <section style="margin-top: 40px;">
        <h2 class="table-card-title" style="margin-bottom: 20px;">ACTIVE DELIVERIES</h2>
        
        <!-- Delivery Card 1 -->
        <div class="delivery-card reveal" id="card-FE-00142" data-delay="100">
          <div style="display:flex; align-items:center;">
            <div class="package-icon-wrap">📦</div>
            <div class="delivery-info">
              <div style="font-family:'Oswald',sans-serif; font-weight:700; font-size:16px;">#FE-00142</div>
              <div style="font-size:13px; color:#64748B; margin-top:2px;">Client: Ahmed Al-Farsi</div>
              <div style="font-size:13px; color:#94A3B8; margin-top:2px; display:flex; align-items:center; gap:4px;">
                📍 123 Main St, Apartment 4B, City
              </div>
            </div>
          </div>
          <div class="action-area">
            <button class="btn-dark mark-delivered-btn magnetic" style="font-size:12px; padding:8px 18px; border-radius:8px;">
              ✓ MARK DELIVERED
            </button>
          </div>
        </div>
      </section>
    </main>
  </div>

  <!-- Confirmation Modal -->
  <div id="modal-overlay">
    <div class="modal-card">
      <div class="modal-icon" style="font-size:40px;">📦</div>
      <h2 class="modal-title">Confirm Delivery?</h2>
      <p style="color:#64748B; font-size:14px;">Are you sure you want to mark order #FE-00142 as delivered?</p>
      <div class="modal-btns">
        <button class="btn-ghost" id="modal-cancel">Cancel</button>
        <button class="btn-dark" id="modal-confirm">Confirm</button>
      </div>
    </div>
  </div>

  <div id="toast-container"></div>
  <script src="../js/global.js"></script>
  <script>
    const dateEl = document.getElementById('current-date');
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    dateEl.textContent = new Date().toLocaleDateString('en-US', options);

    // Mark Delivered confirm logic
    let cardToDeliver = null;
    document.querySelectorAll('.mark-delivered-btn').forEach(btn => {
      btn.addEventListener('click', function() {
        cardToDeliver = this.closest('.delivery-card');
        openModal();
      });
    });

    document.getElementById('modal-cancel').addEventListener('click', closeModal);
    
    document.getElementById('modal-confirm').addEventListener('click', () => {
      if (cardToDeliver) {
        closeModal();
        
        // Apply smooth visual changes
        cardToDeliver.style.borderLeft = '4px solid #22C55E';
        cardToDeliver.style.background = '#FFF';
        
        const actionArea = cardToDeliver.querySelector('.action-area');
        actionArea.innerHTML = `<span class="delivered-text">✓ DELIVERED</span>`;
        
        showToast('Order Delivered! 🛵', 'Status updated and client notified.');
        
        // Remove after a brief delay
        setTimeout(() => {
          cardToDeliver.style.opacity = '0';
          cardToDeliver.style.transform = 'translateY(-20px)';
          setTimeout(() => {
            cardToDeliver.remove();
          }, 400);
        }, 1500);
      }
    });
  </script>
</body>
</html>
