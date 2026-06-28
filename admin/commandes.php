<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FoodExpress — Manage Orders</title>
  <link rel="stylesheet" href="../css/global.css">
  <link rel="stylesheet" href="../css/pages/admin-commandes.css">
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
        <a href="livreurs.html" class="sidebar-link">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="1" y="3" width="15" height="13"></rect>
            <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
            <circle cx="5.5" cy="18.5" r="2.5"></circle>
            <circle cx="18.5" cy="18.5" r="2.5"></circle>
          </svg>
          Manage Livreurs
        </a>
        <a href="commandes.html" class="sidebar-link active">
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
        <h1 class="dash-title">MANAGE ORDERS</h1>
        <div class="dash-date" id="current-date">Loading...</div>
      </header>

      <!-- Filter Tabs -->
      <div class="tab-filters">
        <button class="tab-btn active" data-filter="all">All Orders</button>
        <button class="tab-btn" data-filter="pending">Pending</button>
        <button class="tab-btn" data-filter="preparing">Preparing</button>
        <button class="tab-btn" data-filter="transit">In Transit</button>
        <button class="tab-btn" data-filter="delivered">Delivered</button>
        <button class="tab-btn" data-filter="cancelled">Cancelled</button>
      </div>

      <!-- Orders Table -->
      <section class="table-card reveal">
        <div style="overflow-x: auto;">
          <table id="orders-table">
            <thead>
              <tr>
                <th>Order ID</th>
                <th>Client</th>
                <th>Restaurant</th>
                <th>Amount</th>
                <th>Date</th>
                <th>Status</th>
                <th style="text-align: right;">Action</th>
              </tr>
            </thead>
            <tbody>
              <!-- Order 1 -->
              <tr data-id="FE-00142" data-status="transit" 
                  data-client-name="Ahmed Al-Farsi" data-client-phone="+966 50 123 4567" data-client-address="742 Evergreen Terrace, Food City"
                  data-res-name="Burger Lounge" data-res-phone="+1 987 654 321"
                  data-driver-name="Karim Sajid" data-driver-phone="+212 600 112233"
                  data-items='[{"name":"Signature Burger","qty":2,"price":14.99},{"name":"French Fries","qty":1,"price":4.52},{"name":"Coca Cola","qty":2,"price":2.00}]'>
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#FE-00142</td>
                <td style="font-weight:600;">Ahmed Al-Farsi</td>
                <td>Burger Lounge</td>
                <td style="font-weight:700; color:var(--accent);">$38.50</td>
                <td>2026-06-22</td>
                <td><span class="status-pill status-transit">In Transit</span></td>
                <td style="text-align: right;">
                  <button class="btn-view">View Details</button>
                </td>
              </tr>

              <!-- Order 2 -->
              <tr data-id="FE-00143" data-status="pending" 
                  data-client-name="Jane Doe" data-client-phone="+1 555 987 6543" data-client-address="456 Main St, Apt 2B, Food City"
                  data-res-name="The Gourmet Kitchen" data-res-phone="+1 234 567 890"
                  data-driver-name="" data-driver-phone=""
                  data-items='[{"name":"Margherita Pizza","qty":1,"price":16.00},{"name":"Avocado Salad","qty":1,"price":11.50}]'>
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#FE-00143</td>
                <td style="font-weight:600;">Jane Doe</td>
                <td>The Gourmet Kitchen</td>
                <td style="font-weight:700; color:var(--accent);">$27.50</td>
                <td>2026-06-23</td>
                <td><span class="status-pill status-pending">Pending</span></td>
                <td style="text-align: right;">
                  <button class="btn-view">View Details</button>
                </td>
              </tr>

              <!-- Order 3 -->
              <tr data-id="FE-00144" data-status="preparing" 
                  data-client-name="Mark Ruffalo" data-client-phone="+1 321 456 7890" data-client-address="89 Avengers Tower, NY"
                  data-res-name="Sushi Master" data-res-phone="+1 456 789 123"
                  data-driver-name="" data-driver-phone=""
                  data-items='[{"name":"Luxury Sushi Set","qty":2,"price":24.00}]'>
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#FE-00144</td>
                <td style="font-weight:600;">Mark Ruffalo</td>
                <td>Sushi Master</td>
                <td style="font-weight:700; color:var(--accent);">$48.00</td>
                <td>2026-06-23</td>
                <td><span class="status-pill status-preparing">Preparing</span></td>
                <td style="text-align: right;">
                  <button class="btn-view">View Details</button>
                </td>
              </tr>

              <!-- Order 4 -->
              <tr data-id="FE-00139" data-status="delivered" 
                  data-client-name="Ahmed Al-Farsi" data-client-phone="+966 50 123 4567" data-client-address="742 Evergreen Terrace, Food City"
                  data-res-name="Pizza & Co" data-res-phone="+1 444 888 999"
                  data-driver-name="Youssef Benali" data-driver-phone="+212 655 445566"
                  data-items='[{"name":"Pepperoni Large Pizza","qty":1,"price":19.90},{"name":"Garlic Bread","qty":1,"price":5.00}]'>
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#FE-00139</td>
                <td style="font-weight:600;">Ahmed Al-Farsi</td>
                <td>Pizza & Co</td>
                <td style="font-weight:700; color:var(--accent);">$24.90</td>
                <td>2026-06-18</td>
                <td><span class="status-pill status-delivered">Delivered</span></td>
                <td style="text-align: right;">
                  <button class="btn-view">View Details</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
    </main>
  </div>

  <!-- Detailed Order Breakdown Modal -->
  <div id="modal-overlay">
    <div class="modal-card" style="text-align: left; max-width: 600px;">
      <h2 class="modal-title" style="font-family:'Oswald',sans-serif; margin-bottom: 20px;">Order Detail Breakdown</h2>
      
      <!-- Order ID and Status Controls -->
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 16px; background:#FAF7F4; padding:12px 16px; border-radius:12px;">
        <span style="font-family:'Oswald',sans-serif; font-size:18px; font-weight:700;" id="modal-order-id">#FE-00142</span>
        <div style="display:flex; align-items:center; gap:8px;">
          <select id="modal-status-select" class="form-input" style="padding:6px 12px; font-size:13px; width:130px; cursor:none;">
            <option value="pending">Pending</option>
            <option value="preparing">Preparing</option>
            <option value="transit">In Transit</option>
            <option value="delivered">Delivered</option>
            <option value="cancelled">Cancelled</option>
          </select>
          <button class="btn-dark" style="padding: 8px 16px; font-size:12px; border-radius:8px;" onclick="updateOrderStatus()">Update</button>
        </div>
      </div>

      <!-- Items Table -->
      <div class="modal-section-title">Order Items</div>
      <div style="overflow-x: auto; margin-bottom:20px;">
        <table style="width:100%;">
          <thead>
            <tr style="background:none; border-bottom:1.5px solid #F1F5F9;">
              <th style="padding:8px 0; color:#475569;">Item</th>
              <th style="padding:8px 0; text-align:center; color:#475569;">Qty</th>
              <th style="padding:8px 0; text-align:right; color:#475569;">Price</th>
              <th style="padding:8px 0; text-align:right; color:#475569;">Total</th>
            </tr>
          </thead>
          <tbody id="modal-items-tbody">
            <!-- Populated via JS -->
          </tbody>
        </table>
        <div style="text-align:right; font-family:'Oswald',sans-serif; font-size:18px; font-weight:700; margin-top:12px;">
          Total: <span id="modal-total-amount" style="color:var(--accent);">$38.50</span>
        </div>
      </div>

      <!-- Parties details -->
      <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
        <div>
          <div class="modal-section-title" style="margin-top:0;">Client Info</div>
          <p><strong>Name:</strong> <span id="modal-client-name">Ahmed Al-Farsi</span></p>
          <p><strong>Phone:</strong> <span id="modal-client-phone">+966 50 123 4567</span></p>
          <p><strong>Address:</strong> <span id="modal-client-address" style="font-size:12px;">742 Evergreen Terrace, Food City</span></p>
        </div>
        <div>
          <div class="modal-section-title" style="margin-top:0;">Restaurant Info</div>
          <p><strong>Name:</strong> <span id="modal-res-name">Burger Lounge</span></p>
          <p><strong>Phone:</strong> <span id="modal-res-phone">+1 987 654 321</span></p>
        </div>
      </div>

      <div class="modal-section-title">Assigned Livreur</div>
      <div id="modal-driver-info">
        <!-- Populated via JS (or shows "Not assigned" if blank) -->
      </div>

      <div class="modal-btns" style="justify-content: flex-end; margin-top:28px;">
        <button class="btn-dark" onclick="closeModal()">Close Window</button>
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

    // Tab Filters
    document.querySelectorAll('.tab-btn').forEach(btn => {
      btn.addEventListener('click', function() {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        const filter = this.dataset.filter;
        
        document.querySelectorAll('#orders-table tbody tr').forEach(row => {
          if (filter === 'all' || row.dataset.status === filter) {
            row.style.display = '';
          } else {
            row.style.display = 'none';
          }
        });
      });
    });

    // View Order Detail Modal
    let activeRow = null;
    document.querySelectorAll('.btn-view').forEach(btn => {
      btn.addEventListener('click', function() {
        activeRow = this.closest('tr');
        const orderId = activeRow.dataset.id;
        const status = activeRow.dataset.status;
        const clientName = activeRow.dataset.clientName;
        const clientPhone = activeRow.dataset.clientPhone;
        const clientAddress = activeRow.dataset.clientAddress;
        const resName = activeRow.dataset.resName;
        const resPhone = activeRow.dataset.resPhone;
        const driverName = activeRow.dataset.driverName;
        const driverPhone = activeRow.dataset.driverPhone;
        const items = JSON.parse(activeRow.dataset.items);

        // Set Text Contents
        document.getElementById('modal-order-id').textContent = '#' + orderId;
        document.getElementById('modal-status-select').value = status;
        document.getElementById('modal-client-name').textContent = clientName;
        document.getElementById('modal-client-phone').textContent = clientPhone;
        document.getElementById('modal-client-address').textContent = clientAddress;
        document.getElementById('modal-res-name').textContent = resName;
        document.getElementById('modal-res-phone').textContent = resPhone;

        // Draw items
        const tbody = document.getElementById('modal-items-tbody');
        tbody.innerHTML = '';
        let total = 0;
        items.forEach(item => {
          const subtotal = item.qty * item.price;
          total += subtotal;
          const tr = document.createElement('tr');
          tr.style.borderBottom = '1px solid #FAF7F4';
          tr.innerHTML = `
            <td style="padding:8px 0; font-weight:500;">${item.name}</td>
            <td style="padding:8px 0; text-align:center;">${item.qty}</td>
            <td style="padding:8px 0; text-align:right;">$${item.price.toFixed(2)}</td>
            <td style="padding:8px 0; text-align:right; font-weight:600;">$${subtotal.toFixed(2)}</td>
          `;
          tbody.appendChild(tr);
        });
        document.getElementById('modal-total-amount').textContent = '$' + total.toFixed(2);

        // Driver assignment
        const driverInfoDiv = document.getElementById('modal-driver-info');
        if (driverName) {
          driverInfoDiv.innerHTML = `
            <p><strong>Driver Name:</strong> ${driverName}</p>
            <p><strong>Phone Number:</strong> ${driverPhone}</p>
          `;
        } else {
          driverInfoDiv.innerHTML = `<span class="not-assigned">Not assigned yet</span>`;
        }

        openModal();
      });
    });

    // Update Status Flow
    function updateOrderStatus() {
      if(!activeRow) return;
      const select = document.getElementById('modal-status-select');
      const newStatus = select.value;
      const orderId = activeRow.dataset.id;
      
      activeRow.dataset.status = newStatus;
      
      // Update Table Cell Pill
      const pillCell = activeRow.cells[5];
      const capitalStatus = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);
      
      let classMap = {
        'pending': 'status-pending',
        'preparing': 'status-preparing',
        'transit': 'status-transit',
        'delivered': 'status-delivered',
        'cancelled': 'status-cancelled'
      };
      
      pillCell.innerHTML = `<span class="status-pill ${classMap[newStatus]}">${capitalStatus === 'Transit' ? 'In Transit' : capitalStatus}</span>`;
      
      showToast('Order Status Updated', `Order #${orderId} status set to ${capitalStatus}.`);
      closeModal();
    }
  </script>
</body>
</html>
