<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FoodExpress — Restaurant Dashboard</title>
  <meta name="description" content="Manage your restaurant on FoodExpress.">
  <link rel="stylesheet" href="../css/global.css">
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
        <a href="dashboard.html" class="sidebar-link active">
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
        <h1 class="dash-title">RESTAURANT OVERVIEW</h1>
        <div class="dash-date" id="current-date">June 22, 2026</div>
      </header>

      <!-- Stats Grid -->
      <section class="stats-grid cols-4">
        <div class="stat-card reveal" data-delay="0">
          <div class="stat-icon" style="background: rgba(249,115,22,0.1); color: var(--accent);">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="3" width="7" height="7"></rect>
              <rect x="14" y="3" width="7" height="7"></rect>
              <rect x="14" y="14" width="7" height="7"></rect>
              <rect x="3" y="14" width="7" height="7"></rect>
            </svg>
          </div>
          <div class="stat-num counter">18</div>
          <div class="stat-label">Total Products</div>
        </div>
        <div class="stat-card reveal" data-delay="100">
          <div class="stat-icon" style="background: rgba(59,130,246,0.1); color: #3B82F6;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <line x1="8" y1="6" x2="21" y2="6"></line>
              <line x1="8" y1="12" x2="21" y2="12"></line>
              <line x1="8" y1="18" x2="21" y2="18"></line>
              <line x1="3" y1="6" x2="3.01" y2="6"></line>
              <line x1="3" y1="12" x2="3.01" y2="12"></line>
              <line x1="3" y1="18" x2="3.01" y2="18"></line>
            </svg>
          </div>
          <div class="stat-num counter">5</div>
          <div class="stat-label">Active Orders</div>
        </div>
        <div class="stat-card reveal" data-delay="200">
          <div class="stat-icon" style="background: rgba(245,158,11,0.1); color: #F59E0B;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="10"></circle>
              <polyline points="12 6 12 12 16 14"></polyline>
            </svg>
          </div>
          <div class="stat-num counter" data-suffix="m">22</div>
          <div class="stat-label">Avg Prep Time</div>
        </div>
        <div class="stat-card reveal" data-delay="300">
          <div class="stat-icon" style="background: rgba(34,197,94,0.1); color: #22C55E;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
          </div>
          <div class="stat-num counter">142</div>
          <div class="stat-label">Completed Orders</div>
        </div>
      </section>

      <!-- Recent Orders Card -->
      <section class="table-card reveal" data-delay="200">
        <div class="table-card-header">
          <h2 class="table-card-title">PENDING PREPARATIONS</h2>
          <a href="commandes.html" style="color: var(--accent); text-decoration: none; font-family: 'Oswald', sans-serif; font-weight: 700; font-size: 14px;">View All Orders</a>
        </div>
        
        <div style="overflow-x: auto;">
          <table>
            <thead>
              <tr>
                <th>Order ID</th>
                <th>Items Placed</th>
                <th>Amount</th>
                <th>Status</th>
                <th style="text-align: right;">Action</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#FE-00142</td>
                <td>Gourmet Cheese Burger x2, French Fries x2</td>
                <td style="font-weight:700; color:var(--accent);">$38.50</td>
                <td><span class="status-pill status-pending">Pending</span></td>
                <td style="text-align: right;">
                  <a href="commandes.html" class="btn-dark" style="padding: 6px 14px; font-size:12px; border-radius:8px;">Open Board</a>
                </td>
              </tr>
              <tr>
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#FE-00140</td>
                <td>Classic Beef Burger x1, Onion Rings x1</td>
                <td style="font-weight:700; color:var(--accent);">$15.50</td>
                <td><span class="status-pill status-preparing">Preparing</span></td>
                <td style="text-align: right;">
                  <a href="commandes.html" class="btn-dark" style="padding: 6px 14px; font-size:12px; border-radius:8px;">Open Board</a>
                </td>
              </tr>
              <tr>
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#FE-00135</td>
                <td>Bacon Double Burger x3, Soda Cans x3</td>
                <td style="font-weight:700; color:var(--accent);">$55.00</td>
                <td><span class="status-pill status-preparing">Preparing</span></td>
                <td style="text-align: right;">
                  <a href="commandes.html" class="btn-dark" style="padding: 6px 14px; font-size:12px; border-radius:8px;">Open Board</a>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
    </main>
  </div>

  <div id="toast-container"></div>
  <script src="../js/global.js"></script>
  <script>
    const dateEl = document.getElementById('current-date');
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    dateEl.textContent = new Date().toLocaleDateString('en-US', options);
  </script>
</body>
</html>
