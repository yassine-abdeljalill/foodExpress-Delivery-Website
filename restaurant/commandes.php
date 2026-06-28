<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FoodExpress — Manage Orders</title>
  <meta name="description" content="Manage customer orders on FoodExpress.">
  <link rel="stylesheet" href="../css/global.css">
  <link rel="stylesheet" href="../css/pages/restaurant-commandes.css">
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
        <a href="produits.html" class="sidebar-link">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="3" width="7" height="7"></rect>
            <rect x="14" y="3" width="7" height="7"></rect>
            <rect x="14" y="14" width="7" height="7"></rect>
            <rect x="3" y="14" width="7" height="7"></rect>
          </svg>
          My Products
        </a>
        <a href="commandes.html" class="sidebar-link active">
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
        <h1 class="dash-title">MANAGE ORDERS</h1>
      </header>

      <!-- Orders expandable table -->
      <section class="table-card reveal" data-delay="0">
        <div class="table-card-header">
          <h2 class="table-card-title">INCOMING ORDER QUEUE</h2>
        </div>
        
        <div style="overflow-x: auto;">
          <table>
            <thead>
              <tr>
                <th style="width: 50px;"></th>
                <th>Order ID</th>
                <th>Client</th>
                <th>Date / Time</th>
                <th>Total</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              
              <!-- Order 1 -->
              <tr class="master-row" data-id="FE-00142">
                <td style="text-align: center;">
                  <svg class="chevron-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 12 15 18 9"></polyline>
                  </svg>
                </td>
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#FE-00142</td>
                <td style="font-weight:600;">Ahmed Al-Farsi</td>
                <td>2026-06-22 13:15</td>
                <td style="font-weight:700; color:var(--accent);">$38.50</td>
                <td><span class="status-pill status-pending">Pending</span></td>
              </tr>
              <tr class="details-row">
                <td colspan="6">
                  <div class="details-container">
                    <div class="detail-items-list">
                      <strong style="font-family:'Oswald',sans-serif; text-transform:uppercase;">Items Purchased:</strong>
                      <ul>
                        <li><span>Gourmet Cheese Burger (x2)</span> <span>$25.00</span></li>
                        <li><span>Crispy French Fries (x2)</span> <span>$9.00</span></li>
                        <li><span>Coca-Cola Zero (x2)</span> <span>$4.50</span></li>
                      </ul>
                    </div>
                    <div class="detail-delivery-info">
                      <strong style="font-family:'Oswald',sans-serif; text-transform:uppercase;">Delivery Address:</strong>
                      <p style="margin-top:6px; color:#64748B; line-height:1.5;">123 Main St, Apartment 4B, City</p>
                      <p style="margin-top:6px;"><strong>Phone:</strong> +968 9988 7766</p>
                    </div>
                    <div class="detail-actions">
                      <strong style="font-family:'Oswald',sans-serif; text-transform:uppercase; align-self: flex-start;">Update Status:</strong>
                      <div style="display:flex; gap:8px;">
                        <select class="form-input status-select" style="width:130px; padding:6px 12px; font-size:13px; height:34px;">
                          <option value="pending" selected>Pending</option>
                          <option value="preparing">Preparing</option>
                          <option value="transit">In Transit</option>
                          <option value="delivered">Delivered</option>
                          <option value="cancelled">Cancelled</option>
                        </select>
                        <button class="btn-dark update-status-btn" style="padding: 6px 14px; font-size:12px; border-radius:8px;">Update</button>
                      </div>
                    </div>
                  </div>
                </td>
              </tr>

              <!-- Order 2 -->
              <tr class="master-row" data-id="FE-00140">
                <td style="text-align: center;">
                  <svg class="chevron-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 12 15 18 9"></polyline>
                  </svg>
                </td>
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#FE-00140</td>
                <td style="font-weight:600;">Sarah Connor</td>
                <td>2026-06-22 12:40</td>
                <td style="font-weight:700; color:var(--accent);">$15.50</td>
                <td><span class="status-pill status-preparing">Preparing</span></td>
              </tr>
              <tr class="details-row">
                <td colspan="6">
                  <div class="details-container">
                    <div class="detail-items-list">
                      <strong style="font-family:'Oswald',sans-serif; text-transform:uppercase;">Items Purchased:</strong>
                      <ul>
                        <li><span>Classic Beef Burger (x1)</span> <span>$10.25</span></li>
                        <li><span>Crispy Onion Rings (x1)</span> <span>$5.25</span></li>
                      </ul>
                    </div>
                    <div class="detail-delivery-info">
                      <strong style="font-family:'Oswald',sans-serif; text-transform:uppercase;">Delivery Address:</strong>
                      <p style="margin-top:6px; color:#64748B; line-height:1.5;">742 Evergreen Terrace, Sector 7G</p>
                      <p style="margin-top:6px;"><strong>Phone:</strong> +1 (555) 019-2831</p>
                    </div>
                    <div class="detail-actions">
                      <strong style="font-family:'Oswald',sans-serif; text-transform:uppercase; align-self: flex-start;">Update Status:</strong>
                      <div style="display:flex; gap:8px;">
                        <select class="form-input status-select" style="width:130px; padding:6px 12px; font-size:13px; height:34px;">
                          <option value="pending">Pending</option>
                          <option value="preparing" selected>Preparing</option>
                          <option value="transit">In Transit</option>
                          <option value="delivered">Delivered</option>
                          <option value="cancelled">Cancelled</option>
                        </select>
                        <button class="btn-dark update-status-btn" style="padding: 6px 14px; font-size:12px; border-radius:8px;">Update</button>
                      </div>
                    </div>
                  </div>
                </td>
              </tr>

              <!-- Order 3 -->
              <tr class="master-row" data-id="FE-00135">
                <td style="text-align: center;">
                  <svg class="chevron-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 12 15 18 9"></polyline>
                  </svg>
                </td>
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#FE-00135</td>
                <td style="font-weight:600;">John Connor</td>
                <td>2026-06-21 20:05</td>
                <td style="font-weight:700; color:var(--accent);">$55.00</td>
                <td><span class="status-pill status-delivered">Delivered</span></td>
              </tr>
              <tr class="details-row">
                <td colspan="6">
                  <div class="details-container">
                    <div class="detail-items-list">
                      <strong style="font-family:'Oswald',sans-serif; text-transform:uppercase;">Items Purchased:</strong>
                      <ul>
                        <li><span>Bacon Double Burger (x3)</span> <span>$45.00</span></li>
                        <li><span>Coca-Cola Zero (x4)</span> <span>$9.00</span></li>
                        <li><span>Crispy French Fries (x1)</span> <span>$4.50</span></li>
                      </ul>
                    </div>
                    <div class="detail-delivery-info">
                      <strong style="font-family:'Oswald',sans-serif; text-transform:uppercase;">Delivery Address:</strong>
                      <p style="margin-top:6px; color:#64748B; line-height:1.5;">89 Ocean Drive, Flat 2A</p>
                      <p style="margin-top:6px;"><strong>Phone:</strong> +1 (555) 777-8899</p>
                    </div>
                    <div class="detail-actions">
                      <strong style="font-family:'Oswald',sans-serif; text-transform:uppercase; align-self: flex-start;">Update Status:</strong>
                      <div style="display:flex; gap:8px;">
                        <select class="form-input status-select" style="width:130px; padding:6px 12px; font-size:13px; height:34px;">
                          <option value="pending">Pending</option>
                          <option value="preparing">Preparing</option>
                          <option value="transit">In Transit</option>
                          <option value="delivered" selected>Delivered</option>
                          <option value="cancelled">Cancelled</option>
                        </select>
                        <button class="btn-dark update-status-btn" style="padding: 6px 14px; font-size:12px; border-radius:8px;">Update</button>
                      </div>
                    </div>
                  </div>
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
    // Expandable row toggle logic
    document.querySelectorAll('.master-row').forEach(row => {
      row.addEventListener('click', function(e) {
        // Prevent expand if clicking direct inputs or actions inside row
        if (e.target.closest('button') || e.target.closest('select') || e.target.closest('a')) return;

        this.classList.toggle('expanded');
        const detailsRow = this.nextElementSibling;
        if (detailsRow.style.display === 'table-row') {
          detailsRow.style.display = 'none';
        } else {
          detailsRow.style.display = 'table-row';
        }
      });
    });

    // Update status logic
    document.querySelectorAll('.update-status-btn').forEach(btn => {
      btn.addEventListener('click', function() {
        const detailsRow = this.closest('.details-row');
        const masterRow = detailsRow.previousElementSibling;
        const select = detailsRow.querySelector('.status-select');
        const newStatus = select.value;

        const pill = masterRow.querySelector('.status-pill');
        
        // Remove existing status classes
        pill.className = 'status-pill';
        
        // Set new text and class
        pill.textContent = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);
        
        if (newStatus === 'pending') pill.classList.add('status-pending');
        else if (newStatus === 'preparing') pill.classList.add('status-preparing');
        else if (newStatus === 'transit') pill.classList.add('status-transit');
        else if (newStatus === 'delivered') pill.classList.add('status-delivered');
        else if (newStatus === 'cancelled') pill.classList.add('status-cancelled');

        showToast('Status Updated! 🔄', `Order ${masterRow.dataset.id} is now ${newStatus.toUpperCase()}.`);
      });
    });
  </script>
</body>
</html>
