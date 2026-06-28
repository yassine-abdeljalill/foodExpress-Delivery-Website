<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FoodExpress — Delivery History</title>
  <link rel="stylesheet" href="../css/global.css">
  <link rel="stylesheet" href="../css/pages/admin-historique.css">
</head>
<body>

  <div id="cursor-dot"></div>
  <div id="cursor-glow"></div>

  <!-- Hidden header to show only during printing -->
  <div class="print-header">
    <h1>FoodExpress — Delivery History</h1>
    <p>Generated Archive Report | Date: <span id="print-report-date">June 23, 2026</span></p>
  </div>

  <div class="dashboard-layout">
    <!-- Sidebar Navigation -->
    <aside class="sidebar" style="width: 280px;">
      <a href="../index.html" class="sidebar-logo">
        <span class="w">Food</span><span class="o">Express</span>
      </a>
      <span class="admin-logo-sub">ADMIN PANEL</span>
      
      <div style="display:flex; flex-direction:column; align-items:center;">
        <div class="sidebar-avatar" style="background: var(--primary);">A</div>
        <div class="sidebar-name">Admin Director</div>
        <span class="sidebar-badge admin">Admin</span>
      </div>
      
      <div class="sidebar-divider"></div>
      
      <nav class="sidebar-nav">
        <a href="dashboard.html" class="sidebar-link">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="3" width="7" height="9"></rect>
            <rect x="14" y="3" width="7" height="5"></rect>
            <rect x="14" y="12" width="7" height="9"></rect>
            <rect x="3" y="16" width="7" height="5"></rect>
          </svg>
          Dashboard
        </a>
        <a href="restaurants.html" class="sidebar-link">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 21h18"></path>
            <path d="M3 7v1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1H3"></path>
            <path d="M19 21V11H5v10"></path>
          </svg>
          Manage Restaurants
        </a>
        <a href="clients.html" class="sidebar-link">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
            <circle cx="9" cy="7" r="4"></circle>
            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
          </svg>
          Manage Clients
        </a>
        <a href="livreurs.html" class="sidebar-link">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="1" y="3" width="15" height="13"></rect>
            <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
            <circle cx="5.5" cy="18.5" r="2.5"></circle>
            <circle cx="18.5" cy="18.5" r="2.5"></circle>
          </svg>
          Manage Livreurs
        </a>
        <a href="commandes.html" class="sidebar-link">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
            <polyline points="14 2 14 8 20 8"></polyline>
            <line x1="16" y1="13" x2="8" y2="13"></line>
            <line x1="16" y1="17" x2="8" y2="17"></line>
            <polyline points="10 9 9 9 8 9"></polyline>
          </svg>
          Manage Orders
        </a>
        <a href="historique.html" class="sidebar-link active">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"></circle>
            <polyline points="12 6 12 12 16 14"></polyline>
          </svg>
          Delivery History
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
        <h1 class="dash-title">DELIVERY HISTORY</h1>
        <div class="dash-date" id="current-date">Loading...</div>
      </header>

      <!-- Date Filters Row -->
      <div class="filter-row">
        <div class="filter-item">
          <label class="form-label">From Date</label>
          <input type="date" id="from-date" class="form-input" style="cursor:none;">
        </div>
        <div class="filter-item">
          <label class="form-label">To Date</label>
          <input type="date" id="to-date" class="form-input" style="cursor:none;">
        </div>
        <button class="btn-dark" style="height:44px;" id="apply-filters-btn">Filter Report</button>
        <button class="btn-ghost" style="height:44px;" id="reset-filters-btn">Reset</button>
        
        <!-- Printer button -->
        <div class="print-btn-container">
          <button class="btn-print" id="print-report-btn" title="Print Delivery History Report">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="6 9 6 2 18 2 18 9"></polyline>
              <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
              <rect x="6" y="14" width="12" height="8"></rect>
            </svg>
          </button>
        </div>
      </div>

      <!-- History Table -->
      <section class="table-card reveal">
        <div style="overflow-x: auto;">
          <table id="history-table">
            <thead>
              <tr>
                <th>Order ID</th>
                <th>Client</th>
                <th>Restaurant</th>
                <th>Livreur</th>
                <th>Date</th>
                <th>Amount</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <tr data-date="2026-06-22">
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#FE-00139</td>
                <td style="font-weight:600;">Ahmed Al-Farsi</td>
                <td>Pizza & Co</td>
                <td>Youssef Benali</td>
                <td>2026-06-22</td>
                <td style="font-weight:700; color:var(--accent);">$24.90</td>
                <td><span class="status-pill status-delivered">Delivered</span></td>
              </tr>
              <tr data-date="2026-06-21">
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#FE-00135</td>
                <td style="font-weight:600;">Jane Doe</td>
                <td>Burger Lounge</td>
                <td>Karim Sajid</td>
                <td>2026-06-21</td>
                <td style="font-weight:700; color:var(--accent);">$18.20</td>
                <td><span class="status-pill status-delivered">Delivered</span></td>
              </tr>
              <tr data-date="2026-06-18">
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#FE-00128</td>
                <td style="font-weight:600;">Mark Ruffalo</td>
                <td>Sushi Master</td>
                <td>Samira Alami</td>
                <td>2026-06-18</td>
                <td style="font-weight:700; color:var(--accent);">$55.00</td>
                <td><span class="status-pill status-delivered">Delivered</span></td>
              </tr>
              <tr data-date="2026-06-15">
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#FE-00121</td>
                <td style="font-weight:600;">Jane Doe</td>
                <td>The Gourmet Kitchen</td>
                <td>Youssef Benali</td>
                <td>2026-06-15</td>
                <td style="font-weight:700; color:var(--accent);">$32.40</td>
                <td><span class="status-pill status-delivered">Delivered</span></td>
              </tr>
              <tr data-date="2026-06-12">
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#FE-00115</td>
                <td style="font-weight:600;">Ahmed Al-Farsi</td>
                <td>Sushi Master</td>
                <td>Karim Sajid</td>
                <td>2026-06-12</td>
                <td style="font-weight:700; color:var(--accent);">$74.10</td>
                <td><span class="status-pill status-cancelled">Cancelled</span></td>
              </tr>
              <tr data-date="2026-06-10">
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#FE-00110</td>
                <td style="font-weight:600;">Alice Smith</td>
                <td>Burger Lounge</td>
                <td>Samira Alami</td>
                <td>2026-06-10</td>
                <td style="font-weight:700; color:var(--accent);">$15.00</td>
                <td><span class="status-pill status-delivered">Delivered</span></td>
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
    // Set Current Date
    const dateEl = document.getElementById('current-date');
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    const dateString = new Date().toLocaleDateString('en-US', options);
    dateEl.textContent = dateString;
    document.getElementById('print-report-date').textContent = dateString;

    // Trigger Print
    document.getElementById('print-report-btn').addEventListener('click', () => {
      window.print();
    });

    // Date Range Filtering
    const applyBtn = document.getElementById('apply-filters-btn');
    const resetBtn = document.getElementById('reset-filters-btn');
    const fromInput = document.getElementById('from-date');
    const toInput = document.getElementById('to-date');

    applyBtn.addEventListener('click', () => {
      const fromVal = fromInput.value;
      const toVal = toInput.value;
      
      if (!fromVal && !toVal) {
        showToast('Info', 'Please select a date range first.', 'error');
        return;
      }

      const fromDate = fromVal ? new Date(fromVal) : null;
      const toDate = toVal ? new Date(toVal) : null;

      let visibleCount = 0;
      const rows = document.querySelectorAll('#history-table tbody tr');

      rows.forEach(row => {
        const rowDateStr = row.dataset.date;
        const rowDate = new Date(rowDateStr);
        let visible = true;

        if (fromDate && rowDate < fromDate) {
          visible = false;
        }
        if (toDate && rowDate > toDate) {
          visible = false;
        }

        if (visible) {
          row.style.display = '';
          visibleCount++;
        } else {
          row.style.display = 'none';
        }
      });

      showToast('Filter Applied', `Found ${visibleCount} records matching date range.`);
    });

    resetBtn.addEventListener('click', () => {
      fromInput.value = '';
      toInput.value = '';
      const rows = document.querySelectorAll('#history-table tbody tr');
      rows.forEach(row => {
        row.style.display = '';
      });
      showToast('Filters Reset', 'Showing all archived records.');
    });
  </script>
</body>
</html>
