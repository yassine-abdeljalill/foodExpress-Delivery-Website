<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FoodExpress — Manage Livreurs</title>
  <link rel="stylesheet" href="../css/global.css">
  <link rel="stylesheet" href="../css/pages/admin-livreurs.css">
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
        <a href="clients.html" class="sidebar-link">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
            <circle cx="9" cy="7" r="4"></circle>
            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
          </svg>
          Manage Clients
        </a>
        <a href="livreurs.html" class="sidebar-link active">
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
        <h1 class="dash-title">MANAGE LIVREURS</h1>
        <div class="dash-date" id="current-date">Loading...</div>
      </header>

      <!-- Search and Add buttons -->
      <div class="search-bar-wrap">
        <div class="search-input-container">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"></circle>
            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
          </svg>
          <input type="text" id="search-box" placeholder="Search livreurs..." class="form-input">
        </div>
        <button class="btn-dark" id="add-livreur-btn">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="12" y1="5" x2="12" y2="19"></line>
            <line x1="5" y1="12" x2="19" y2="12"></line>
          </svg>
          Add Livreur
        </button>
      </div>

      <!-- Livreurs Table -->
      <section class="table-card reveal">
        <div style="overflow-x: auto;">
          <table id="livreurs-table">
            <thead>
              <tr>
                <th>ID</th>
                <th>Avatar</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Vehicle</th>
                <th>Status</th>
                <th style="text-align: right;">Actions</th>
              </tr>
            </thead>
            <tbody>
              <!-- Livreur 1 -->
              <tr data-id="1">
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#LIV-01</td>
                <td><div class="liv-avatar">KS</div></td>
                <td class="liv-name" style="font-weight:600;">Karim Sajid</td>
                <td class="liv-email" style="color:#64748B;">karim.sajid@delivery.com</td>
                <td class="liv-phone">+212 600 112233</td>
                <td class="liv-vehicle">Motorcycle</td>
                <td>
                  <label class="toggle">
                    <input type="checkbox" checked class="status-toggle">
                    <span class="toggle-slider"></span>
                  </label>
                </td>
                <td style="text-align: right;">
                  <div class="table-actions" style="justify-content: flex-end;">
                    <button class="action-btn btn-edit" title="Edit">
                      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                        <path d="M18.5 2.5a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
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
              <!-- Livreur 2 -->
              <tr data-id="2">
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#LIV-02</td>
                <td><div class="liv-avatar">YB</div></td>
                <td class="liv-name" style="font-weight:600;">Youssef Benali</td>
                <td class="liv-email" style="color:#64748B;">youssef.b@delivery.com</td>
                <td class="liv-phone">+212 655 445566</td>
                <td class="liv-vehicle">Bicycle</td>
                <td>
                  <label class="toggle">
                    <input type="checkbox" checked class="status-toggle">
                    <span class="toggle-slider"></span>
                  </label>
                </td>
                <td style="text-align: right;">
                  <div class="table-actions" style="justify-content: flex-end;">
                    <button class="action-btn btn-edit" title="Edit">
                      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                        <path d="M18.5 2.5a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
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
              <!-- Livreur 3 -->
              <tr data-id="3">
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#LIV-03</td>
                <td><div class="liv-avatar">SA</div></td>
                <td class="liv-name" style="font-weight:600;">Samira Alami</td>
                <td class="liv-email" style="color:#64748B;">samira.alami@delivery.com</td>
                <td class="liv-phone">+212 611 889900</td>
                <td class="liv-vehicle">Electric Scooter</td>
                <td>
                  <label class="toggle">
                    <input type="checkbox" class="status-toggle">
                    <span class="toggle-slider"></span>
                  </label>
                </td>
                <td style="text-align: right;">
                  <div class="table-actions" style="justify-content: flex-end;">
                    <button class="action-btn btn-edit" title="Edit">
                      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                        <path d="M18.5 2.5a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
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

  <!-- Add/Edit Livreur Modal -->
  <div id="modal-overlay">
    <div class="modal-card" style="text-align: left; max-width: 500px;">
      <h2 class="modal-title" id="modal-title-text" style="font-family:'Oswald',sans-serif; margin-bottom: 20px;">Add New Livreur</h2>
      <form id="livreur-form" onsubmit="event.preventDefault(); saveLivreur();">
        <input type="hidden" id="edit-id">
        <div class="form-group">
          <label class="form-label">Full Name</label>
          <input type="text" id="form-name" required class="form-input" placeholder="e.g. Karim Sajid">
        </div>
        <div class="form-group">
          <label class="form-label">Email Address</label>
          <input type="email" id="form-email" required class="form-input" placeholder="e.g. karim@delivery.com">
        </div>
        <div class="form-group">
          <label class="form-label">Phone Number</label>
          <input type="text" id="form-phone" required class="form-input" placeholder="e.g. +212 600 112233">
        </div>
        <div class="form-group">
          <label class="form-label">Vehicle Type</label>
          <select id="form-vehicle" required class="form-input" style="cursor:none;">
            <option value="Bicycle">Bicycle</option>
            <option value="Motorcycle">Motorcycle</option>
            <option value="Electric Scooter">Electric Scooter</option>
            <option value="Car">Car</option>
          </select>
        </div>
        <div class="modal-btns" style="justify-content: flex-end; margin-top: 24px;">
          <button type="button" class="btn-ghost" onclick="closeModal()">Cancel</button>
          <button type="submit" class="btn-orange">Save Livreur</button>
        </div>
      </form>
    </div>
  </div>

  <div id="toast-container"></div>
  <script src="../js/global.js"></script>
  <script>
    // Set Current Date
    const dateEl = document.getElementById('current-date');
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    dateEl.textContent = new Date().toLocaleDateString('en-US', options);

    // Search function
    const searchBox = document.getElementById('search-box');
    searchBox.addEventListener('input', function() {
      const query = this.value.toLowerCase();
      const rows = document.querySelectorAll('#livreurs-table tbody tr');
      rows.forEach(row => {
        const name = row.querySelector('.liv-name').textContent.toLowerCase();
        const email = row.querySelector('.liv-email').textContent.toLowerCase();
        if (name.includes(query) || email.includes(query)) {
          row.style.display = '';
        } else {
          row.style.display = 'none';
        }
      });
    });

    // Delete Livreur
    document.querySelectorAll('.btn-delete').forEach(btn => {
      btn.addEventListener('click', function() {
        const row = this.closest('tr');
        const name = row.querySelector('.liv-name').textContent;
        if(confirm(`Are you sure you want to remove delivery partner ${name}?`)) {
          row.style.opacity = '0';
          setTimeout(() => {
            row.remove();
            showToast('Livreur Removed', `${name} has been removed successfully.`);
          }, 300);
        }
      });
    });

    // Edit Livreur Modal trigger
    let editingRow = null;
    document.querySelectorAll('.btn-edit').forEach(btn => {
      btn.addEventListener('click', function() {
        editingRow = this.closest('tr');
        const id = editingRow.dataset.id;
        const name = editingRow.querySelector('.liv-name').textContent;
        const email = editingRow.querySelector('.liv-email').textContent;
        const phone = editingRow.querySelector('.liv-phone').textContent;
        const vehicle = editingRow.querySelector('.liv-vehicle').textContent;

        document.getElementById('edit-id').value = id;
        document.getElementById('form-name').value = name;
        document.getElementById('form-email').value = email;
        document.getElementById('form-phone').value = phone;
        document.getElementById('form-vehicle').value = vehicle;

        document.getElementById('modal-title-text').textContent = 'Edit Livreur Details';
        openModal();
      });
    });

    // Add Livreur modal trigger
    document.getElementById('add-livreur-btn').addEventListener('click', () => {
      editingRow = null;
      document.getElementById('livreur-form').reset();
      document.getElementById('edit-id').value = '';
      document.getElementById('modal-title-text').textContent = 'Add New Livreur';
      openModal();
    });

    // Save Livreur (Add & Edit)
    function saveLivreur() {
      const name = document.getElementById('form-name').value;
      const email = document.getElementById('form-email').value;
      const phone = document.getElementById('form-phone').value;
      const vehicle = document.getElementById('form-vehicle').value;
      
      const getInitials = (n) => n.split(' ').map(x => x[0]).join('').substring(0, 2).toUpperCase();

      if (editingRow) {
        // Edit flow
        editingRow.querySelector('.liv-name').textContent = name;
        editingRow.querySelector('.liv-email').textContent = email;
        editingRow.querySelector('.liv-phone').textContent = phone;
        editingRow.querySelector('.liv-vehicle').textContent = vehicle;
        editingRow.querySelector('.liv-avatar').textContent = getInitials(name);
        showToast('Livreur Updated', `${name} details updated.`);
      } else {
        // Add flow
        const tbody = document.querySelector('#livreurs-table tbody');
        const nextId = tbody.children.length + 1;
        
        const newRow = document.createElement('tr');
        newRow.dataset.id = nextId;
        newRow.innerHTML = `
          <td style="font-family:'Oswald',sans-serif; font-weight:600;">#LIV-0${nextId}</td>
          <td><div class="liv-avatar">${getInitials(name)}</div></td>
          <td class="liv-name" style="font-weight:600;">${name}</td>
          <td class="liv-email" style="color: #64748B;">${email}</td>
          <td class="liv-phone">${phone}</td>
          <td class="liv-vehicle">${vehicle}</td>
          <td>
            <label class="toggle">
              <input type="checkbox" checked class="status-toggle">
              <span class="toggle-slider"></span>
            </label>
          </td>
          <td style="text-align: right;">
            <div class="table-actions" style="justify-content: flex-end;">
              <button class="action-btn btn-edit" title="Edit">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                  <path d="M18.5 2.5a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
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
        `;
        
        // Re-attach delete
        newRow.querySelector('.btn-delete').addEventListener('click', function() {
          if(confirm(`Are you sure you want to remove delivery partner ${name}?`)) {
            newRow.style.opacity = '0';
            setTimeout(() => {
              newRow.remove();
              showToast('Livreur Removed', `${name} has been removed successfully.`);
            }, 300);
          }
        });
        
        // Re-attach edit
        newRow.querySelector('.btn-edit').addEventListener('click', function() {
          editingRow = newRow;
          document.getElementById('edit-id').value = nextId;
          document.getElementById('form-name').value = name;
          document.getElementById('form-email').value = email;
          document.getElementById('form-phone').value = phone;
          document.getElementById('form-vehicle').value = vehicle;
          document.getElementById('modal-title-text').textContent = 'Edit Livreur Details';
          openModal();
        });

        // Re-attach status toggle
        newRow.querySelector('.status-toggle').addEventListener('change', function() {
          const status = this.checked ? 'Active' : 'Inactive';
          showToast('Status Updated', `${name} status set to ${status}.`);
        });

        tbody.appendChild(newRow);
        showToast('Livreur Registered', `${name} registered successfully.`);
      }
      closeModal();
    }

    // Toggle Status Toast
    document.querySelectorAll('.status-toggle').forEach(toggle => {
      toggle.addEventListener('change', function() {
        const row = this.closest('tr');
        const name = row.querySelector('.liv-name').textContent;
        const status = this.checked ? 'Active' : 'Inactive';
        showToast('Status Updated', `${name} status set to ${status}.`);
      });
    });
  </script>
</body>
</html>
