<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FoodExpress — Manage Restaurants</title>
  <link rel="stylesheet" href="../css/global.css">
  <link rel="stylesheet" href="../css/pages/admin-restaurants.css">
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
        <a href="restaurants.html" class="sidebar-link active">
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
        <h1 class="dash-title">MANAGE RESTAURANTS</h1>
        <div class="dash-date" id="current-date">Loading...</div>
      </header>

      <!-- Search and Add Restaurant -->
      <div class="search-bar-wrap">
        <div class="search-input-container">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"></circle>
            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
          </svg>
          <input type="text" id="search-box" placeholder="Search restaurants..." class="form-input">
        </div>
        <button class="btn-dark" id="add-restaurant-btn">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="12" y1="5" x2="12" y2="19"></line>
            <line x1="5" y1="12" x2="19" y2="12"></line>
          </svg>
          Add Restaurant
        </button>
      </div>

      <!-- Restaurants Table Card -->
      <section class="table-card reveal">
        <div style="overflow-x: auto;">
          <table id="restaurants-table">
            <thead>
              <tr>
                <th>ID</th>
                <th>Logo</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Status</th>
                <th style="text-align: right;">Actions</th>
              </tr>
            </thead>
            <tbody>
              <!-- Row 1 -->
              <tr data-id="1">
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#RST-01</td>
                <td><img src="../images/restaurant_cover.png" alt="The Gourmet Kitchen" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;"></td>
                <td class="res-name" style="font-family:'Oswald',sans-serif; font-weight:600; font-size:16px;">The Gourmet Kitchen</td>
                <td class="res-email" style="color: #64748B;">kitchen@gourmet.com</td>
                <td class="res-phone">+1 234 567 890</td>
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
              <!-- Row 2 -->
              <tr data-id="2">
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#RST-02</td>
                <td><img src="../images/hero_burger.png" alt="Burger Lounge" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;"></td>
                <td class="res-name" style="font-family:'Oswald',sans-serif; font-weight:600; font-size:16px;">Burger Lounge</td>
                <td class="res-email" style="color: #64748B;">lounge@burgers.com</td>
                <td class="res-phone">+1 987 654 321</td>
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
              <!-- Row 3 -->
              <tr data-id="3">
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#RST-03</td>
                <td><img src="../images/food_sushi.png" alt="Sushi Master" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;"></td>
                <td class="res-name" style="font-family:'Oswald',sans-serif; font-weight:600; font-size:16px;">Sushi Master</td>
                <td class="res-email" style="color: #64748B;">master@sushi.com</td>
                <td class="res-phone">+1 456 789 123</td>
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

  <!-- Add/Edit Restaurant Modal -->
  <div id="modal-overlay">
    <div class="modal-card" style="text-align: left; max-width: 500px;">
      <h2 class="modal-title" id="modal-title-text" style="font-family:'Oswald',sans-serif; margin-bottom: 20px;">Add New Restaurant</h2>
      <form id="restaurant-form" onsubmit="event.preventDefault(); saveRestaurant();">
        <input type="hidden" id="edit-id">
        <div class="form-group">
          <label class="form-label">Restaurant Name</label>
          <input type="text" id="form-name" required class="form-input" placeholder="e.g. Pizza Palace">
        </div>
        <div class="form-group">
          <label class="form-label">Email Address</label>
          <input type="email" id="form-email" required class="form-input" placeholder="e.g. info@pizza.com">
        </div>
        <div class="form-group">
          <label class="form-label">Phone Number</label>
          <input type="text" id="form-phone" required class="form-input" placeholder="e.g. +1 555 123 456">
        </div>
        <div class="modal-btns" style="justify-content: flex-end; margin-top: 24px;">
          <button type="button" class="btn-ghost" onclick="closeModal()">Cancel</button>
          <button type="submit" class="btn-orange">Save Restaurant</button>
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
      const rows = document.querySelectorAll('#restaurants-table tbody tr');
      rows.forEach(row => {
        const name = row.querySelector('.res-name').textContent.toLowerCase();
        const email = row.querySelector('.res-email').textContent.toLowerCase();
        if (name.includes(query) || email.includes(query)) {
          row.style.display = '';
        } else {
          row.style.display = 'none';
        }
      });
    });

    // Delete restaurant
    document.querySelectorAll('.btn-delete').forEach(btn => {
      btn.addEventListener('click', function() {
        const row = this.closest('tr');
        const name = row.querySelector('.res-name').textContent;
        if(confirm(`Are you sure you want to delete ${name}?`)) {
          row.style.opacity = '0';
          setTimeout(() => {
            row.remove();
            showToast('Restaurant Deleted', `${name} has been removed successfully.`);
          }, 300);
        }
      });
    });

    // Edit Restaurant Modal trigger
    let editingRow = null;
    document.querySelectorAll('.btn-edit').forEach(btn => {
      btn.addEventListener('click', function() {
        editingRow = this.closest('tr');
        const id = editingRow.dataset.id;
        const name = editingRow.querySelector('.res-name').textContent;
        const email = editingRow.querySelector('.res-email').textContent;
        const phone = editingRow.querySelector('.res-phone').textContent;

        document.getElementById('edit-id').value = id;
        document.getElementById('form-name').value = name;
        document.getElementById('form-email').value = email;
        document.getElementById('form-phone').value = phone;

        document.getElementById('modal-title-text').textContent = 'Edit Restaurant';
        openModal();
      });
    });

    // Add Restaurant modal trigger
    document.getElementById('add-restaurant-btn').addEventListener('click', () => {
      editingRow = null;
      document.getElementById('restaurant-form').reset();
      document.getElementById('edit-id').value = '';
      document.getElementById('modal-title-text').textContent = 'Add New Restaurant';
      openModal();
    });

    // Save Restaurant (Handles Add & Edit)
    function saveRestaurant() {
      const name = document.getElementById('form-name').value;
      const email = document.getElementById('form-email').value;
      const phone = document.getElementById('form-phone').value;
      
      if (editingRow) {
        // Edit flow
        editingRow.querySelector('.res-name').textContent = name;
        editingRow.querySelector('.res-email').textContent = email;
        editingRow.querySelector('.res-phone').textContent = phone;
        showToast('Restaurant Updated', `${name} has been updated successfully.`);
      } else {
        // Add flow
        const tbody = document.querySelector('#restaurants-table tbody');
        const nextId = tbody.children.length + 1;
        
        const newRow = document.createElement('tr');
        newRow.dataset.id = nextId;
        newRow.innerHTML = `
          <td style="font-family:'Oswald',sans-serif; font-weight:600;">#RST-0${nextId}</td>
          <td><img src="../images/restaurant_cover.png" alt="${name}" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;"></td>
          <td class="res-name" style="font-family:'Oswald',sans-serif; font-weight:600; font-size:16px;">${name}</td>
          <td class="res-email" style="color: #64748B;">${email}</td>
          <td class="res-phone">${phone}</td>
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
        
        // Re-attach delete listener
        newRow.querySelector('.btn-delete').addEventListener('click', function() {
          if(confirm(`Are you sure you want to delete ${name}?`)) {
            newRow.style.opacity = '0';
            setTimeout(() => {
              newRow.remove();
              showToast('Restaurant Removed', `${name} has been removed successfully.`);
            }, 300);
          }
        });
        
        // Re-attach edit listener
        newRow.querySelector('.btn-edit').addEventListener('click', function() {
          editingRow = newRow;
          document.getElementById('edit-id').value = nextId;
          document.getElementById('form-name').value = name;
          document.getElementById('form-email').value = email;
          document.getElementById('form-phone').value = phone;
          document.getElementById('modal-title-text').textContent = 'Edit Restaurant';
          openModal();
        });

        // Re-attach status listener
        newRow.querySelector('.status-toggle').addEventListener('change', function() {
          const status = this.checked ? 'Active' : 'Inactive';
          showToast('Status Updated', `${name} status set to ${status}.`);
        });

        tbody.appendChild(newRow);
        showToast('Restaurant Added', `${name} has been added successfully.`);
      }
      closeModal();
    }

    // Toggle Status Toast
    document.querySelectorAll('.status-toggle').forEach(toggle => {
      toggle.addEventListener('change', function() {
        const row = this.closest('tr');
        const name = row.querySelector('.res-name').textContent;
        const status = this.checked ? 'Active' : 'Inactive';
        showToast('Status Updated', `${name} status set to ${status}.`);
      });
    });
  </script>
</body>
</html>
