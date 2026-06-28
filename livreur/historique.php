<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FoodExpress — Delivery History</title>
  <meta name="description" content="View past delivery logs on FoodExpress.">
  <link rel="stylesheet" href="../css/global.css">
  <link rel="stylesheet" href="../css/pages/livreur-historique.css">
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
        <a href="dashboard.html" class="sidebar-link">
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
        <a href="historique.html" class="sidebar-link active">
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
      <!-- Printable Header -->
      <div class="print-header">
        <h1>FoodExpress — Delivery Log Report</h1>
        <p>Courier: Karim Bens | Printed on: <span id="print-timestamp">2026-06-22</span></p>
      </div>

      <header class="dash-topbar">
        <h1 class="dash-title">DELIVERY HISTORY</h1>
        <button class="print-btn magnetic" onclick="window.print()">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="6 9 6 2 18 2 18 9"></polyline>
            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
            <rect x="6" y="14" width="12" height="8"></rect>
          </svg>
          Print Logs
        </button>
      </header>

      <!-- Date filters row -->
      <div class="filter-card reveal" data-delay="0">
        <div style="flex: 1; min-width: 140px;">
          <label class="form-label">Start Date</label>
          <input type="date" class="form-input" id="start-date" style="cursor:none;">
        </div>
        <div style="flex: 1; min-width: 140px;">
          <label class="form-label">End Date</label>
          <input type="date" class="form-input" id="end-date" style="cursor:none;">
        </div>
        <div>
          <button class="btn-dark magnetic" style="height:44px;" id="filter-btn">Apply Filter</button>
        </div>
      </div>

      <!-- History logs card -->
      <section class="table-card reveal" data-delay="100">
        <div class="table-card-header">
          <h2 class="table-card-title">COMPLETED DELIVERIES</h2>
        </div>
        
        <div style="overflow-x: auto;">
          <table>
            <thead>
              <tr>
                <th>Order ID</th>
                <th>Client</th>
                <th>Restaurant</th>
                <th>Destination</th>
                <th>Earnings</th>
                <th>Delivery Date</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody id="history-tbody">
              <tr data-date="2026-06-22">
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#FE-00139</td>
                <td>Pizza & Co</td>
                <td>742 Evergreen Terrace</td>
                <td>89 Ocean Drive</td>
                <td style="font-weight:700; color:#22C55E;">+$6.00</td>
                <td>2026-06-22</td>
                <td><span class="status-pill status-delivered">Delivered</span></td>
              </tr>
              <tr data-date="2026-06-21">
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#FE-00125</td>
                <td>Sushi Masters</td>
                <td>Ahmed Al-Farsi</td>
                <td>123 Main St, Apt 4B</td>
                <td style="font-weight:700; color:#22C55E;">+$8.50</td>
                <td>2026-06-21</td>
                <td><span class="status-pill status-delivered">Delivered</span></td>
              </tr>
              <tr data-date="2026-06-18">
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#FE-00112</td>
                <td>The Salad Bar</td>
                <td>Sarah Connor</td>
                <td>742 Evergreen Terrace</td>
                <td style="font-weight:700; color:#22C55E;">+$4.00</td>
                <td>2026-06-18</td>
                <td><span class="status-pill status-delivered">Delivered</span></td>
              </tr>
              <tr data-date="2026-06-12">
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#FE-00109</td>
                <td>Pasta Mania</td>
                <td>John Connor</td>
                <td>89 Ocean Drive</td>
                <td style="font-weight:700; color:#22C55E;">+$5.50</td>
                <td>2026-06-12</td>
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
    document.getElementById('print-timestamp').textContent = new Date().toLocaleString();

    // Date filtering logic
    document.getElementById('filter-btn').addEventListener('click', () => {
      const start = document.getElementById('start-date').value;
      const end = document.getElementById('end-date').value;
      const rows = document.querySelectorAll('#history-tbody tr');

      rows.forEach(row => {
        const rowDate = row.dataset.date;
        let show = true;
        
        if (start && rowDate < start) show = false;
        if (end && rowDate > end) show = false;

        row.style.display = show ? '' : 'none';
      });

      showToast('Filters Applied 🔍', 'Log files have been updated.');
    });
  </script>
</body>
</html>
