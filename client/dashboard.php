<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FoodExpress — Client Dashboard</title>
  <meta name="description" content="Manage your FoodExpress orders and profile.">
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
        <div class="sidebar-avatar">A</div>
        <div class="sidebar-name">Ahmed Al-Farsi</div>
        <span class="sidebar-badge">Client</span>
      </div>
      
      <div class="sidebar-divider"></div>
      
      <nav class="sidebar-nav">
        <a href="dashboard.html" class="sidebar-link active">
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
        <h1 class="dash-title">WELCOME BACK, AHMED!</h1>
        <div class="dash-date" id="current-date">June 22, 2026</div>
      </header>

      <!-- Stats Grid -->
      <section class="stats-grid cols-3">
        <div class="stat-card reveal" data-delay="0">
          <div class="stat-icon" style="background: rgba(249,115,22,0.1); color: var(--accent);">
            🛒
          </div>
          <div class="stat-num counter">24</div>
          <div class="stat-label">Total Orders Placed</div>
        </div>
        <div class="stat-card reveal" data-delay="150">
          <div class="stat-icon" style="background: rgba(59,130,246,0.1); color: #3B82F6;">
            🔥
          </div>
          <div class="stat-num counter">2</div>
          <div class="stat-label">Active Orders</div>
        </div>
        <div class="stat-card reveal" data-delay="300">
          <div class="stat-icon" style="background: rgba(34,197,94,0.1); color: #22C55E;">
            ⭐
          </div>
          <div class="stat-num counter">6</div>
          <div class="stat-label">Favorite Restaurants</div>
        </div>
      </section>

      <!-- Recent Orders Card -->
      <section class="table-card reveal" data-delay="200">
        <div class="table-card-header">
          <h2 class="table-card-title">RECENT ORDERS</h2>
          <a href="orders.html" style="color: var(--accent); text-decoration: none; font-family: 'Oswald', sans-serif; font-weight: 700; font-size: 14px;">View All</a>
        </div>
        
        <div style="overflow-x: auto;">
          <table>
            <thead>
              <tr>
                <th>Order ID</th>
                <th>Restaurant</th>
                <th>Date</th>
                <th>Amount</th>
                <th>Status</th>
                <th style="text-align: right;">Action</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#FE-00142</td>
                <td style="font-weight:600;">Burger Palace</td>
                <td>2026-06-22</td>
                <td style="font-weight:700; color:var(--accent);">$38.50</td>
                <td><span class="status-pill status-transit">In Transit</span></td>
                <td style="text-align: right;">
                  <a href="order_detail.html" class="btn-dark" style="padding: 6px 14px; font-size:12px; border-radius:8px;">View</a>
                </td>
              </tr>
              <tr>
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#FE-00139</td>
                <td style="font-weight:600;">Pizza & Co</td>
                <td>2026-06-18</td>
                <td style="font-weight:700; color:var(--accent);">$24.90</td>
                <td><span class="status-pill status-delivered">Delivered</span></td>
                <td style="text-align: right;">
                  <a href="order_detail.html" class="btn-dark" style="padding: 6px 14px; font-size:12px; border-radius:8px;">View</a>
                </td>
              </tr>
              <tr>
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#FE-00125</td>
                <td style="font-weight:600;">Sushi Masters</td>
                <td>2026-06-11</td>
                <td style="font-weight:700; color:var(--accent);">$62.00</td>
                <td><span class="status-pill status-delivered">Delivered</span></td>
                <td style="text-align: right;">
                  <a href="order_detail.html" class="btn-dark" style="padding: 6px 14px; font-size:12px; border-radius:8px;">View</a>
                </td>
              </tr>
              <tr>
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#FE-00112</td>
                <td style="font-weight:600;">The Salad Bar</td>
                <td>2026-06-05</td>
                <td style="font-weight:700; color:var(--accent);">$19.20</td>
                <td><span class="status-pill status-cancelled">Cancelled</span></td>
                <td style="text-align: right;">
                  <a href="order_detail.html" class="btn-dark" style="padding: 6px 14px; font-size:12px; border-radius:8px;">View</a>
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
    // Format and display current date
    const dateEl = document.getElementById('current-date');
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    dateEl.textContent = new Date().toLocaleDateString('en-US', options);
  </script>
</body>
</html>
