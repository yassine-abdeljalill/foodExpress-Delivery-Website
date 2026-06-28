<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FoodExpress — Order Confirmed</title>
  <meta name="description" content="Your order has been successfully placed!">
  <link rel="stylesheet" href="css/global.css">
  <link rel="stylesheet" href="css/pages/order_confirmation.css">
</head>
<body>

  <!-- Confetti Elements -->
  <div class="confetti" style="left: 10%; animation-delay: 0s;"></div>
  <div class="confetti white" style="left: 25%; animation-delay: 1.5s; width: 6px; height: 6px;"></div>
  <div class="confetti" style="left: 45%; animation-delay: 0.5s;"></div>
  <div class="confetti white" style="left: 65%; animation-delay: 2s;"></div>
  <div class="confetti" style="left: 80%; animation-delay: 1s; width: 10px; height: 10px;"></div>
  <div class="confetti white" style="left: 90%; animation-delay: 2.5s;"></div>

  <div class="confirm-card">
    <!-- Success Checkmark -->
    <div class="success-checkmark">
      <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
        <circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none"/>
        <path class="checkmark__check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
      </svg>
    </div>

    <h1 class="confirm-title">ORDER PLACED!</h1>
    <p class="confirm-subtitle">Thank you for ordering with FoodExpress.</p>

    <div class="order-id-badge">ORDER #00142</div>

    <div class="delivery-time-row">
      <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
      <span>Estimated: 30–45 minutes</span>
    </div>

    <div class="confirm-divider"></div>

    <div class="items-list">
      <div class="item-row">
        <span>1x Truffle Tagliatelle</span>
        <span>$22.00</span>
      </div>
      <div class="item-row">
        <span>1x Express Burger</span>
        <span>$15.00</span>
      </div>
      <div class="confirm-divider"></div>
      <div class="total-row">
        <span>Total paid:</span>
        <span>$45.70</span>
      </div>
    </div>

    <div style="display:flex; flex-direction:column; gap:12px; margin-top:32px;">
      <a href="tracking.html" class="btn-white magnetic" style="justify-content:center;">TRACK MY ORDER</a>
      <a href="index.html" style="color:var(--muted); text-decoration:none; font-size:14px; font-weight:600;">Back to Home</a>
    </div>
  </div>

  <script src="js/global.js"></script>
</body>
</html>
