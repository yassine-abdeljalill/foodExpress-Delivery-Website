<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FoodExpress — My Orders</title>
  <meta name="description" content="Access your order history on FoodExpress.">
  <link rel="stylesheet" href="../css/global.css">
  <link rel="stylesheet" href="../css/pages/client-orders.css">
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
        <a href="dashboard.html" class="sidebar-link">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
            <polyline points="9 22 9 12 15 12 15 22"></polyline>
          </svg>
          Dashboard
        </a>
        <a href="orders.html" class="sidebar-link active">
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
      <!-- Printable Header -->
      <div class="print-header">
        <h1>FoodExpress — Order History</h1>
        <p>Client: Ahmed Al-Farsi | Printed on: <span id="print-timestamp">2026-06-22</span></p>
      </div>

      <header class="dash-topbar">
        <h1 class="dash-title">MY ORDERS</h1>
        <button class="print-btn magnetic" onclick="window.print()">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="6 9 6 2 18 2 18 9"></polyline>
            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
            <rect x="6" y="14" width="12" height="8"></rect>
          </svg>
          Print Orders
        </button>
      </header>

      <!-- Filter pills -->
      <div class="filter-pills reveal" data-delay="0">
        <button class="filter-pill active" data-filter="all">All Orders</button>
        <button class="filter-pill" data-filter="transit">In Transit</button>
        <button class="filter-pill" data-filter="delivered">Delivered</button>
        <button class="filter-pill" data-filter="cancelled">Cancelled</button>
      </div>

      <!-- Orders Card -->
      <section class="table-card reveal" data-delay="100">
        <div class="table-card-header">
          <h2 class="table-card-title">ORDER LIST LOG</h2>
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
            <tbody id="orders-tbody">
              <tr data-status="transit">
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#FE-00142</td>
                <td style="font-weight:600;">Burger Palace</td>
                <td>2026-06-22</td>
                <td style="font-weight:700; color:var(--accent);">$38.50</td>
                <td><span class="status-pill status-transit">In Transit</span></td>
                <td style="text-align: right;">
                  <a href="order_detail.html" class="btn-dark" style="padding: 6px 14px; font-size:12px; border-radius:8px;">View</a>
                </td>
              </tr>
              <tr data-status="delivered">
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#FE-00139</td>
                <td style="font-weight:600;">Pizza & Co</td>
                <td>2026-06-18</td>
                <td style="font-weight:700; color:var(--accent);">$24.90</td>
                <td><span class="status-pill status-delivered">Delivered</span></td>
                <td style="text-align: right;">
                  <a href="order_detail.html" class="btn-dark" style="padding: 6px 14px; font-size:12px; border-radius:8px;">View</a>
                </td>
              </tr>
              <tr data-status="delivered">
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#FE-00125</td>
                <td style="font-weight:600;">Sushi Masters</td>
                <td>2026-06-11</td>
                <td style="font-weight:700; color:var(--accent);">$62.00</td>
                <td><span class="status-pill status-delivered">Delivered</span></td>
                <td style="text-align: right;">
                  <a href="order_detail.html" class="btn-dark" style="padding: 6px 14px; font-size:12px; border-radius:8px;">View</a>
                </td>
              </tr>
              <tr data-status="cancelled">
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#FE-00112</td>
                <td style="font-weight:600;">The Salad Bar</td>
                <td>2026-06-05</td>
                <td style="font-weight:700; color:var(--accent);">$19.20</td>
                <td><span class="status-pill status-cancelled">Cancelled</span></td>
                <td style="text-align: right;">
                  <a href="order_detail.html" class="btn-dark" style="padding: 6px 14px; font-size:12px; border-radius:8px;">View</a>
                </td>
              </tr>
              <tr data-status="delivered">
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#FE-00109</td>
                <td style="font-weight:600;">Pasta Mania</td>
                <td>2026-05-29</td>
                <td style="font-weight:700; color:var(--accent);">$33.10</td>
                <td><span class="status-pill status-delivered">Delivered</span></td>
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
    // Set current print date
    document.getElementById('print-timestamp').textContent = new Date().toLocaleString();

    // Filter functionality
    const pills = document.querySelectorAll('.filter-pill');
    const rows = document.querySelectorAll('#orders-tbody tr');

    pills.forEach(pill => {
      pill.addEventListener('click', function() {
        pills.forEach(p => p.classList.remove('active'));
        this.classList.add('active');

        const filter = this.dataset.filter;
        rows.forEach(row => {
          if (filter === 'all' || row.dataset.status === filter) {
            row.style.display = '';
          } else {
            row.style.display = 'none';
          }
        });
      });
    });
  </script>
</body>
</html>
