<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FoodExpress — Admin Dashboard</title>
  <meta name="description" content="FoodExpress administrative control panel.">
  <link rel="stylesheet" href="../css/global.css">
  <link rel="stylesheet" href="../css/pages/admin-dashboard.css">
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
        <a href="dashboard.html" class="sidebar-link active">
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
        <h1 class="dash-title">ADMIN CONTROL PANEL</h1>
        <div class="dash-date" id="current-date">Loading...</div>
      </header>

      <!-- Stats Grid (5 Cards) -->
      <section class="stats-grid cols-5">
        <!-- Revenue Card -->
        <div class="stat-card reveal" data-delay="0">
          <div class="stat-icon" style="background: rgba(34,197,94,0.15); color: #22C55E;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <line x1="12" y1="1" x2="12" y2="23"></line>
              <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
            </svg>
          </div>
          <div class="stat-num">$<span class="counter" data-target="148250">0</span></div>
          <div class="stat-label">Total Revenue</div>
        </div>

        <!-- Active Orders Card -->
        <div class="stat-card reveal" data-delay="100">
          <div class="stat-icon" style="background: rgba(249,115,22,0.15); color: var(--accent);">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="10"></circle>
              <polyline points="12 6 12 12 16 14"></polyline>
            </svg>
          </div>
          <div class="stat-num"><span class="counter" data-target="24">0</span></div>
          <div class="stat-label">Active Orders</div>
        </div>

        <!-- Restaurants Card -->
        <div class="stat-card reveal" data-delay="200">
          <div class="stat-icon" style="background: rgba(59,130,246,0.15); color: #3B82F6;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M3 21h18"></path>
              <path d="M3 7v1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1H3"></path>
              <path d="M19 21V11H5v10"></path>
            </svg>
          </div>
          <div class="stat-num"><span class="counter" data-target="48">0</span></div>
          <div class="stat-label">Total Restaurants</div>
        </div>

        <!-- Clients Card -->
        <div class="stat-card reveal" data-delay="300">
          <div class="stat-icon" style="background: rgba(168,85,247,0.15); color: #A855F7;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
              <circle cx="9" cy="7" r="4"></circle>
              <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
              <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
            </svg>
          </div>
          <div class="stat-num"><span class="counter" data-target="1200">0</span>+</div>
          <div class="stat-label">Active Clients</div>
        </div>

        <!-- Livreurs Card -->
        <div class="stat-card reveal" data-delay="400">
          <div class="stat-icon" style="background: rgba(236,72,153,0.15); color: #EC4899;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="1" y="3" width="15" height="13"></rect>
              <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
              <circle cx="5.5" cy="18.5" r="2.5"></circle>
              <circle cx="18.5" cy="18.5" r="2.5"></circle>
            </svg>
          </div>
          <div class="stat-num"><span class="counter" data-target="32">0</span></div>
          <div class="stat-label">Active Livreurs</div>
        </div>
      </section>

      <!-- Charts Row -->
      <div class="charts-grid">
        <!-- Weekly Orders Bar Chart -->
        <div class="chart-card reveal" data-delay="200">
          <h2 class="chart-title">Orders This Week</h2>
          <div class="bars-container">
            <div class="bar-wrapper">
              <div class="bar" style="height: 60%;"></div>
              <span class="bar-label">MON</span>
            </div>
            <div class="bar-wrapper">
              <div class="bar" style="height: 45%;"></div>
              <span class="bar-label">TUE</span>
            </div>
            <div class="bar-wrapper">
              <div class="bar" style="height: 80%;"></div>
              <span class="bar-label">WED</span>
            </div>
            <div class="bar-wrapper">
              <div class="bar" style="height: 70%;"></div>
              <span class="bar-label">THU</span>
            </div>
            <div class="bar-wrapper">
              <div class="bar" style="height: 95%;"></div>
              <span class="bar-label">FRI</span>
            </div>
            <div class="bar-wrapper">
              <div class="bar" style="height: 85%;"></div>
              <span class="bar-label">SAT</span>
            </div>
            <div class="bar-wrapper">
              <div class="bar" style="height: 50%;"></div>
              <span class="bar-label">SUN</span>
            </div>
          </div>
        </div>

        <!-- Revenue Overview SVG Line Chart -->
        <div class="chart-card reveal" data-delay="350">
          <h2 class="chart-title">Revenue Overview</h2>
          <div class="svg-chart-container">
            <div class="chart-tooltip" id="chart-tooltip"></div>
            <svg class="svg-chart" viewBox="0 0 500 200" preserveAspectRatio="none">
              <!-- Grid lines -->
              <line x1="0" y1="50" x2="500" y2="50" stroke="#E2E8F0" stroke-width="1" stroke-dasharray="4" />
              <line x1="0" y1="100" x2="500" y2="100" stroke="#E2E8F0" stroke-width="1" stroke-dasharray="4" />
              <line x1="0" y1="150" x2="500" y2="150" stroke="#E2E8F0" stroke-width="1" stroke-dasharray="4" />
              
              <!-- Sparkline Polyline -->
              <polyline 
                fill="none" 
                stroke="#F97316" 
                stroke-width="3" 
                points="20,160 90,130 160,145 230,85 300,98 370,45 450,55 480,30" 
              />
              
              <!-- Data Points (Circles) -->
              <circle cx="20" cy="160" r="5" fill="#F97316" class="chart-point" data-value="$12,400" data-day="Mon" />
              <circle cx="90" cy="130" r="5" fill="#F97316" class="chart-point" data-value="$16,800" data-day="Tue" />
              <circle cx="160" cy="145" r="5" fill="#F97316" class="chart-point" data-value="$15,100" data-day="Wed" />
              <circle cx="230" cy="85" r="5" fill="#F97316" class="chart-point" data-value="$24,200" data-day="Thu" />
              <circle cx="300" cy="98" r="5" fill="#F97316" class="chart-point" data-value="$21,500" data-day="Fri" />
              <circle cx="370" cy="45" r="5" fill="#F97316" class="chart-point" data-value="$31,900" data-day="Sat" />
              <circle cx="450" cy="55" r="5" fill="#F97316" class="chart-point" data-value="$29,800" data-day="Sun" />
            </svg>
          </div>
        </div>
      </div>
    </main>
  </div>

  <div id="toast-container"></div>
  <script src="../js/global.js"></script>
  <script>
    // Set Current Date
    const dateEl = document.getElementById('current-date');
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    dateEl.textContent = new Date().toLocaleDateString('en-US', options);

    // Interactive Tooltip for SVG chart
    const tooltip = document.getElementById('chart-tooltip');
    document.querySelectorAll('.chart-point').forEach(point => {
      point.addEventListener('mousemove', e => {
        const val = point.dataset.value;
        const day = point.dataset.day;
        tooltip.innerHTML = `<strong>${day}</strong>: ${val}`;
        tooltip.style.opacity = '1';
        
        const container = point.closest('.svg-chart-container');
        const rect = container.getBoundingClientRect();
        tooltip.style.left = (e.clientX - rect.left + 15) + 'px';
        tooltip.style.top = (e.clientY - rect.top - 30) + 'px';
      });
      
      point.addEventListener('mouseleave', () => {
        tooltip.style.opacity = '0';
      });
    });
  </script>
</body>
</html>
