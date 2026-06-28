<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FoodExpress — Deliveries</title>
  <meta name="description" content="View available and pending deliveries on FoodExpress.">
  <link rel="stylesheet" href="../css/global.css">
  <link rel="stylesheet" href="../css/pages/livreur-livraisons.css">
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
        <a href="livraisons.html" class="sidebar-link active">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"></circle>
            <polyline points="12 6 12 12 16 14"></polyline>
          </svg>
          Deliveries
        </a>
        <a href="historique.html" class="sidebar-link">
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
      <header class="dash-topbar">
        <h1 class="dash-title">DELIVERY JOBS</h1>
      </header>

      <!-- Filter pills -->
      <div class="filter-pills reveal" data-delay="0">
        <button class="filter-pill active" data-filter="all">All Jobs</button>
        <button class="filter-pill" data-filter="pending">Pending Pickups</button>
        <button class="filter-pill" data-filter="transit">In Transit</button>
      </div>

      <!-- Deliveries Card -->
      <section class="table-card reveal" data-delay="100">
        <div class="table-card-header">
          <h2 class="table-card-title">DELIVERY TASK LIST</h2>
        </div>
        
        <div style="overflow-x: auto;">
          <table>
            <thead>
              <tr>
                <th>Order ID</th>
                <th>Restaurant</th>
                <th>Destination</th>
                <th>Amount</th>
                <th>Status</th>
                <th style="text-align: right;">Action</th>
              </tr>
            </thead>
            <tbody id="delivery-tbody">
              <tr data-status="transit">
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#FE-00142</td>
                <td>Burger Palace</td>
                <td>123 Main St, Apt 4B</td>
                <td style="font-weight:700; color:var(--accent);">$38.50</td>
                <td><span class="status-pill status-transit">In Transit</span></td>
                <td style="text-align: right;">
                  <button class="action-eye-btn view-job-details" data-id="FE-00142">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                      <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                  </button>
                </td>
              </tr>
              <tr data-status="pending">
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#FE-00145</td>
                <td>Sushi Masters</td>
                <td>742 Evergreen Terrace</td>
                <td style="font-weight:700; color:var(--accent);">$45.00</td>
                <td><span class="status-pill status-pending">Pending</span></td>
                <td style="text-align: right;">
                  <button class="action-eye-btn view-job-details" data-id="FE-00145">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                      <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                  </button>
                </td>
              </tr>
              <tr data-status="pending">
                <td style="font-family:'Oswald',sans-serif; font-weight:600;">#FE-00146</td>
                <td>Pizza & Co</td>
                <td>89 Ocean Drive, Flat 2</td>
                <td style="font-weight:700; color:var(--accent);">$28.90</td>
                <td><span class="status-pill status-pending">Pending</span></td>
                <td style="text-align: right;">
                  <button class="action-eye-btn view-job-details" data-id="FE-00146">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                      <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
    </main>
  </div>

  <!-- Detail Modal -->
  <div id="modal-overlay">
    <div class="modal-card" style="text-align: left; max-width: 520px;">
      <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #E2E8F0; padding-bottom:14px; margin-bottom:16px;">
        <h2 class="modal-title" style="margin-bottom:0;" id="modal-job-title">Job Details</h2>
        <button id="modal-close" style="background:none; border:none; font-size:24px; cursor:none; color:#94A3B8;">&times;</button>
      </div>
      
      <div id="modal-job-content">
        <!-- Mock Content injected via JS -->
      </div>
      
      <div class="modal-btns" style="justify-content: flex-end; border-top:1px solid #E2E8F0; padding-top:16px; margin-top:20px;">
        <button class="btn-dark" onclick="closeModal()">Close</button>
      </div>
    </div>
  </div>

  <div id="toast-container"></div>
  <script src="../js/global.js"></script>
  <script>
    // Filter logic
    const pills = document.querySelectorAll('.filter-pill');
    const rows = document.querySelectorAll('#delivery-tbody tr');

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

    // Mock Delivery Details Data
    const mockJobs = {
      'FE-00142': {
        client: 'Ahmed Al-Farsi',
        phone: '+968 9988 7766',
        address: '123 Main St, Apartment 4B, Muscat, Oman',
        restaurant: 'Burger Palace',
        items: [
          { name: 'Double Cheddar Burger', qty: 2, price: '$25.00' },
          { name: 'Crispy French Fries', qty: 2, price: '$9.00' },
          { name: 'Coca-Cola Zero', qty: 2, price: '$4.50' }
        ]
      },
      'FE-00145': {
        client: 'Sarah Connor',
        phone: '+1 (555) 019-2831',
        address: '742 Evergreen Terrace, Sector 7G, Springfield',
        restaurant: 'Sushi Masters',
        items: [
          { name: 'Salmon Maki Roll', qty: 2, price: '$22.00' },
          { name: 'Tuna Nigiri Set', qty: 1, price: '$18.00' },
          { name: 'Miso Soup', qty: 2, price: '$5.00' }
        ]
      },
      'FE-00146': {
        client: 'John Connor',
        phone: '+1 (555) 777-8899',
        address: '89 Ocean Drive, Flat 2, Vice City',
        restaurant: 'Pizza & Co',
        items: [
          { name: 'Pepperoni Supreme Pizza (Large)', qty: 1, price: '$22.40' },
          { name: 'Garlic Bread Sticks', qty: 1, price: '$6.50' }
        ]
      }
    };

    // Modal popup logic
    document.querySelectorAll('.view-job-details').forEach(btn => {
      btn.addEventListener('click', function() {
        const id = this.dataset.id;
        const job = mockJobs[id];
        if (!job) return;

        document.getElementById('modal-job-title').textContent = `Order #${id}`;
        
        let itemsHtml = '';
        job.items.forEach(it => {
          itemsHtml += `<tr><td>${it.name}</td><td>x${it.qty}</td><td style="text-align:right;">${it.price}</td></tr>`;
        });

        const html = `
          <div style="margin-bottom: 14px;">
            <strong>Restaurant:</strong> ${job.restaurant}<br>
          </div>
          
          <table class="modal-items-table">
            <thead>
              <tr>
                <th>Item</th>
                <th>Qty</th>
                <th style="text-align:right;">Subtotal</th>
              </tr>
            </thead>
            <tbody>
              ${itemsHtml}
            </tbody>
          </table>
          
          <div style="margin-top:14px; line-height:1.6;">
            <strong>Client:</strong> ${job.client}<br>
            <strong>Phone:</strong> <a href="tel:${job.phone}" class="contact-link">📞 ${job.phone}</a><br>
            <strong>Address:</strong> <span class="contact-link" style="cursor:none;">📍 ${job.address}</span>
          </div>
        `;
        
        document.getElementById('modal-job-content').innerHTML = html;
        openModal();
      });
    });
  </script>
</body>
</html>
