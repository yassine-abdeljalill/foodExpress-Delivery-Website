<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FoodExpress — Order Details</title>
  <meta name="description" content="View specific details for FoodExpress order #FE-00142.">
  <link rel="stylesheet" href="../css/global.css">
  <link rel="stylesheet" href="../css/pages/client-order_detail.css">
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
      <a href="orders.html" class="back-btn reveal" data-delay="0">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <line x1="19" y1="12" x2="5" y2="12"></line>
          <polyline points="12 19 5 12 12 5"></polyline>
        </svg>
        Back to My Orders
      </a>

      <header class="dash-topbar" style="margin-bottom:20px;">
        <h1 class="dash-title" style="font-size:32px;">ORDER <span style="color:var(--accent);">#FE-00142</span></h1>
        <div class="dash-date">Placed on June 22, 2026 at 1:15 PM</div>
      </header>

      <!-- Mini tracker -->
      <section class="tracker-card reveal" data-delay="100">
        <div class="tracker-wrap">
          <div class="tracker-line">
            <div class="tracker-line-progress"></div>
          </div>
          
          <div class="tracker-step completed">
            <div class="tracker-dot">✓</div>
            <div class="tracker-label">Placed</div>
            <div class="tracker-time">1:15 PM</div>
          </div>
          
          <div class="tracker-step completed">
            <div class="tracker-dot">✓</div>
            <div class="tracker-label">Preparing</div>
            <div class="tracker-time">1:25 PM</div>
          </div>
          
          <div class="tracker-step active">
            <div class="tracker-dot">🛵</div>
            <div class="tracker-label">In Transit</div>
            <div class="tracker-time">1:40 PM</div>
          </div>
          
          <div class="tracker-step">
            <div class="tracker-dot">🏠</div>
            <div class="tracker-label">Delivered</div>
            <div class="tracker-time">Pending</div>
          </div>
        </div>
      </section>

      <!-- Detail Grid -->
      <div class="detail-grid">
        
        <!-- Left Table -->
        <section class="order-items-card reveal" data-delay="150">
          <div class="table-card-header">
            <h2 class="table-card-title">ORDER ITEMS</h2>
          </div>
          <div style="overflow-x: auto;">
            <table>
              <thead>
                <tr>
                  <th>Thumbnail</th>
                  <th>Product</th>
                  <th>Price</th>
                  <th>Qty</th>
                  <th style="text-align: right;">Subtotal</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td><img src="../images/hero_burger.png" class="item-thumb" alt="Cheese Burger"></td>
                  <td>
                    <div style="font-weight:600;">Gourmet Cheese Burger</div>
                    <div style="font-size:12px; color:#94A3B8;">Double patty, extra cheese</div>
                  </td>
                  <td>$12.50</td>
                  <td>2</td>
                  <td style="text-align: right; font-weight: 600;">$25.00</td>
                </tr>
                <tr>
                  <td><img src="../images/hero_burger.png" class="item-thumb" alt="Fries"></td>
                  <td>
                    <div style="font-weight:600;">Crispy French Fries</div>
                    <div style="font-size:12px; color:#94A3B8;">Large size, spicy seasoning</div>
                  </td>
                  <td>$4.50</td>
                  <td>2</td>
                  <td style="text-align: right; font-weight: 600;">$9.00</td>
                </tr>
                <tr>
                  <td><img src="../images/hero_burger.png" class="item-thumb" alt="Coke"></td>
                  <td>
                    <div style="font-weight:600;">Coca-Cola Zero</div>
                    <div style="font-size:12px; color:#94A3B8;">Can 330ml</div>
                  </td>
                  <td>$2.25</td>
                  <td>2</td>
                  <td style="text-align: right; font-weight: 600;">$4.50</td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <!-- Right Summary Card -->
        <section class="summary-card reveal" data-delay="200">
          <h2 class="table-card-title" style="margin-bottom:20px; border-bottom:1px solid #F1F5F9; padding-bottom:12px;">ORDER SUMMARY</h2>
          
          <div class="summary-row">
            <span style="color:#64748B;">Items Subtotal</span>
            <span style="font-weight:600;">$38.50</span>
          </div>
          <div class="summary-row">
            <span style="color:#64748B;">Delivery Fee</span>
            <span style="font-weight:600;">$3.00</span>
          </div>
          <div class="summary-row" style="color:#22C55E; font-weight:600;">
            <span>Discount (Promo)</span>
            <span>-$3.00</span>
          </div>
          
          <div class="summary-row summary-total">
            <span>Total</span>
            <span style="color:var(--accent);">$38.50</span>
          </div>
          
          <div style="margin-top:24px; border-top:1px solid #F1F5F9; padding-top:20px;">
            <h3 style="font-family:'Oswald',sans-serif; font-size:14px; text-transform:uppercase; margin-bottom:10px;">Delivery Details</h3>
            <p style="font-size:13px; color:#64748B; line-height:1.5;">
              <strong>Courier:</strong> Karim Bens (Livreur #024)<br>
              <strong>Phone:</strong> +1 (555) 303-9099<br>
              <strong>Address:</strong> 123 Main St, Apartment 4B, City
            </p>
          </div>
        </section>

      </div>
    </main>
  </div>

  <div id="toast-container"></div>
  <script src="../js/global.js"></script>
</body>
</html>
