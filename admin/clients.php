<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FoodExpress — Manage Clients</title>
  <link rel="stylesheet" href="../css/global.css">
  <link rel="stylesheet" href="../css/pages/admin-clients.css">
</head>
<body>

  <div id="cursor-dot"></div>
  <div id="cursor-glow"></div>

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
        <a href="clients.html" class="sidebar-link active">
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
        <a href="historique.html" class="sidebar-link">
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
        <h1 class="dash-title">MANAGE CLIENTS</h1>
        <div class="dash-date" id="current-date">Loading...</div>
      </header>

      <!-- Search Box -->
      <div class="search-bar-wrap">
        <div class="search-input-container">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"></circle>
            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
          </svg>
          <input type="text" id="search-box" placeholder="Search clients by name or email..." class="form-input">
        </div>
      </div>

      <!-- Clients Table -->
      <section class="table-card reveal">
        <div style="overflow-x: auto;">
          <table id="clients-table">
            <thead>
              <tr>
                <th>ID</th>
                <th>Avatar</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Joined Date</th>
                <th style="text-align: right;">Actions</th>
              </tr>
            </thead>
            <tbody>
              <!-- Client 1 -->
              <tr data-id="1" data-orders="24" data-spend="$542.80" data-cuisine="Italian">
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#CLI-01</td>
                <td><div class="client-avatar-lbl">AA</div></td>
                <td class="cli-name" style="font-weight:600;">Ahmed Al-Farsi</td>
                <td class="cli-email" style="color:#64748B;">ahmed.farsi@gmail.com</td>
                <td>+966 50 123 4567</td>
                <td>2026-01-12</td>
                <td style="text-align: right;">
                  <div class="table-actions" style="justify-content: flex-end;">
                    <button class="action-btn btn-view" title="View Details">
                      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                      </svg>
                    </button>
                    <button class="action-btn btn-delete" title="Delete">
                      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="3 6 5 6 21 6"></polyline>
                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                      </svg>
                    </button>
                  </div>
                </td>
              </tr>
              <!-- Client 2 -->
              <tr data-id="2" data-orders="15" data-spend="$284.10" data-cuisine="Burgers">
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#CLI-02</td>
                <td><div class="client-avatar-lbl" style="background:#3B82F6;">JD</div></td>
                <td class="cli-name" style="font-weight:600;">Jane Doe</td>
                <td class="cli-email" style="color:#64748B;">jane.doe@yahoo.com</td>
                <td>+1 555 987 6543</td>
                <td>2026-02-28</td>
                <td style="text-align: right;">
                  <div class="table-actions" style="justify-content: flex-end;">
                    <button class="action-btn btn-view" title="View Details">
                      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                      </svg>
                    </button>
                    <button class="action-btn btn-delete" title="Delete">
                      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="3 6 5 6 21 6"></polyline>
                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                      </svg>
                    </button>
                  </div>
                </td>
              </tr>
              <!-- Client 3 -->
              <tr data-id="3" data-orders="8" data-spend="$165.50" data-cuisine="Sushi">
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#CLI-03</td>
                <td><div class="client-avatar-lbl" style="background:#22C55E;">MR</div></td>
                <td class="cli-name" style="font-weight:600;">Mark Ruffalo</td>
                <td class="cli-email" style="color:#64748B;">mark.ruffalo@marvel.com</td>
                <td>+1 321 456 7890</td>
                <td>2026-04-05</td>
                <td style="text-align: right;">
                  <div class="table-actions" style="justify-content: flex-end;">
                    <button class="action-btn btn-view" title="View Details">
                      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                      </svg>
                    </button>
                    <button class="action-btn btn-delete" title="Delete">
                      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="3 6 5 6 21 6"></polyline>
                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                      </svg>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
    </main>
  </div>

  <!-- Client Details Modal -->
  <div id="modal-overlay">
    <div class="modal-card" style="text-align: left; max-width: 480px;">
      <h2 class="modal-title" style="font-family:'Oswald',sans-serif; margin-bottom: 20px;">Client Profile Details</h2>
      <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px;">
        <div id="modal-avatar" class="client-avatar-lbl" style="width:64px; height:64px; font-size:24px;">AA</div>
        <div>
          <h3 id="modal-name" style="font-family:'Oswald',sans-serif; font-size:20px;">Ahmed Al-Farsi</h3>
          <p id="modal-email" style="color:#64748B; font-size:14px;">ahmed.farsi@gmail.com</p>
        </div>
      </div>
      <div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px; margin-bottom:24px;">
        <div>
          <span style="font-size:12px; color:#94A3B8; display:block; font-weight:600; text-transform:uppercase;">Phone Number</span>
          <span id="modal-phone" style="font-size:14px; font-weight:500;">+966 50 123 4567</span>
        </div>
        <div>
          <span style="font-size:12px; color:#94A3B8; display:block; font-weight:600; text-transform:uppercase;">Registration Date</span>
          <span id="modal-joined" style="font-size:14px; font-weight:500;">2026-01-12</span>
        </div>
        <div>
          <span style="font-size:12px; color:#94A3B8; display:block; font-weight:600; text-transform:uppercase;">Total Orders</span>
          <span id="modal-orders" style="font-size:14px; font-weight:600; color:var(--accent);">24</span>
        </div>
        <div>
          <span style="font-size:12px; color:#94A3B8; display:block; font-weight:600; text-transform:uppercase;">Total Spend</span>
          <span id="modal-spend" style="font-size:14px; font-weight:600; color:#22C55E;">$542.80</span>
        </div>
        <div style="grid-column: span 2;">
          <span style="font-size:12px; color:#94A3B8; display:block; font-weight:600; text-transform:uppercase;">Favorite Cuisine</span>
          <span id="modal-cuisine" style="font-size:14px; font-weight:500;">Italian</span>
        </div>
      </div>
      <div class="modal-btns" style="justify-content: flex-end;">
        <button class="btn-dark" onclick="closeModal()">Close Details</button>
      </div>
    </div>
  </div>

  <div id="toast-container"></div>
  <script src="../js/global.js"></script>
  <script>
    // Set Current Date
    const dateEl = document.getElementById('current-date');
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    dateEl.textContent = new Date().toLocaleDateString('en-US', options);

    // Search client records
    const searchBox = document.getElementById('search-box');
    searchBox.addEventListener('input', function() {
      const query = this.value.toLowerCase();
      const rows = document.querySelectorAll('#clients-table tbody tr');
      rows.forEach(row => {
        const name = row.querySelector('.cli-name').textContent.toLowerCase();
        const email = row.querySelector('.cli-email').textContent.toLowerCase();
        if (name.includes(query) || email.includes(query)) {
          row.style.display = '';
        } else {
          row.style.display = 'none';
        }
      });
    });

    // Delete client record
    document.querySelectorAll('.btn-delete').forEach(btn => {
      btn.addEventListener('click', function() {
        const row = this.closest('tr');
        const name = row.querySelector('.cli-name').textContent;
        if (confirm(`Are you sure you want to suspend client ${name}?`)) {
          row.style.opacity = '0';
          setTimeout(() => {
            row.remove();
            showToast('Client Deleted', `${name} account suspended.`);
          }, 300);
        }
      });
    });

    // View Details Modal
    document.querySelectorAll('.btn-view').forEach(btn => {
      btn.addEventListener('click', function() {
        const row = this.closest('tr');
        const name = row.querySelector('.cli-name').textContent;
        const email = row.querySelector('.cli-email').textContent;
        const phone = row.cells[4].textContent;
        const joined = row.cells[5].textContent;
        const orders = row.dataset.orders;
        const spend = row.dataset.spend;
        const cuisine = row.dataset.cuisine;
        const avatar = row.querySelector('.client-avatar-lbl').textContent;
        const bg = row.querySelector('.client-avatar-lbl').style.background || 'var(--accent)';

        document.getElementById('modal-avatar').textContent = avatar;
        document.getElementById('modal-avatar').style.background = bg;
        document.getElementById('modal-name').textContent = name;
        document.getElementById('modal-email').textContent = email;
        document.getElementById('modal-phone').textContent = phone;
        document.getElementById('modal-joined').textContent = joined;
        document.getElementById('modal-orders').textContent = orders;
        document.getElementById('modal-spend').textContent = spend;
        document.getElementById('modal-cuisine').textContent = cuisine;

        openModal();
      });
    });
  </script>
</body>
</html>
