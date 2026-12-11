<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GreenCart · grocery checkout</title>
  <!-- Font Awesome 6 (free icons) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <!-- Google Font: Inter (clean, modern) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
  <style>
    /* ----- RESET & BASE ----- */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      background: #f6f8f6;
      color: #1f2e1f;
      line-height: 1.5;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem 1rem;
    }

    /* ----- MAIN CONTAINER (checkout card) ----- */
    .checkout-container {
      max-width: 1200px;
      width: 100%;
      background: #ffffff;
      border-radius: 2.5rem;
      box-shadow: 0 25px 50px -12px rgba(0, 20, 0, 0.15), 0 4px 18px 0 rgba(0, 0, 0, 0.05);
      overflow: hidden;
      display: grid;
      grid-template-columns: 1.1fr 0.9fr;
      transition: all 0.2s;
    }

    /* ----- LEFT SIDE: CART & ITEMS (light bg) ----- */
    .cart-panel {
      background: #ffffff;
      padding: 2.5rem 2rem 2.5rem 2.5rem;
      display: flex;
      flex-direction: column;
      border-right: 1px solid #e9efe8;
    }

    .store-header {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      margin-bottom: 2rem;
    }

    .store-icon {
      background: #2b6e3b;
      color: white;
      width: 44px;
      height: 44px;
      border-radius: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.6rem;
    }

    .store-header h1 {
      font-size: 1.8rem;
      font-weight: 700;
      letter-spacing: -0.02em;
      color: #1a2e1a;
    }

    .store-header span {
      font-size: 0.9rem;
      font-weight: 400;
      color: #5e6f5e;
      display: block;
      margin-top: 0.1rem;
    }

    .cart-items {
      flex: 1;
      margin-bottom: 2rem;
    }

    .cart-item {
      display: grid;
      grid-template-columns: 64px 1fr auto;
      gap: 1rem;
      align-items: center;
      padding: 1rem 0;
      border-bottom: 1px solid #eef3ed;
    }

    .cart-item:last-child {
      border-bottom: none;
    }

    .item-img {
      width: 64px;
      height: 64px;
      background: #f0f5ef;
      border-radius: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.8rem;
      color: #2b6e3b;
    }

    .item-details h3 {
      font-weight: 600;
      font-size: 1.05rem;
      color: #1a2e1a;
      margin-bottom: 0.2rem;
    }

    .item-details p {
      font-size: 0.85rem;
      color: #6b7e6b;
    }

    .item-price {
      font-weight: 700;
      font-size: 1.1rem;
      color: #1f3b1f;
      text-align: right;
    }

    .item-price small {
      font-weight: 400;
      font-size: 0.8rem;
      color: #7d927d;
      display: block;
    }

    /* quantity controls (only visible in cart, but we keep simple) */
    .qty-control {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      margin-top: 0.4rem;
    }

    .qty-btn {
      background: #f0f5ef;
      border: none;
      width: 26px;
      height: 26px;
      border-radius: 8px;
      font-weight: 600;
      color: #2b6e3b;
      font-size: 1rem;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      cursor: default; /* non‑interactive – just display */
      opacity: 0.9;
    }

    .qty-value {
      font-weight: 600;
      font-size: 0.95rem;
      color: #1f2e1f;
      min-width: 20px;
      text-align: center;
    }

    .cart-summary {
      background: #f7faf6;
      padding: 1.5rem;
      border-radius: 1.5rem;
      margin-top: 0.5rem;
    }

    .summary-row {
      display: flex;
      justify-content: space-between;
      font-size: 0.95rem;
      color: #3a4f3a;
      margin-bottom: 0.75rem;
    }

    .summary-row.total {
      font-weight: 700;
      font-size: 1.3rem;
      color: #1a2e1a;
      margin-top: 0.75rem;
      padding-top: 0.75rem;
      border-top: 2px dashed #cbd9cb;
    }

    .summary-row.total span:last-child {
      color: #2b6e3b;
    }

    /* ----- RIGHT SIDE: CHECKOUT FORM (green panel) ----- */
    .payment-panel {
      background: #1c3a24;
      background-image: radial-gradient(circle at 20% 30%, #2b5a36 0%, #1c3a24 90%);
      padding: 2.5rem 2rem;
      color: #eaf3ea;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .payment-panel h2 {
      font-size: 1.6rem;
      font-weight: 600;
      letter-spacing: -0.02em;
      display: flex;
      align-items: center;
      gap: 0.75rem;
      margin-bottom: 0.5rem;
    }

    .payment-panel h2 i {
      font-size: 1.6rem;
      opacity: 0.9;
    }

    .payment-subhead {
      font-size: 0.95rem;
      color: #b8d0b8;
      margin-bottom: 2rem;
      font-weight: 400;
      border-left: 3px solid #6f9e7a;
      padding-left: 1rem;
    }

    .payment-form {
      display: flex;
      flex-direction: column;
      gap: 1.5rem;
    }

    .input-group {
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
    }

    .input-group label {
      font-size: 0.85rem;
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 0.03em;
      color: #bdd6bd;
    }

    .input-group input {
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 14px;
      padding: 1rem 1.2rem;
      font-size: 1rem;
      color: white;
      font-weight: 500;
      transition: 0.2s;
      outline: none;
      font-family: 'Inter', sans-serif;
    }

    .input-group input::placeholder {
      color: #96b396;
      font-weight: 400;
      opacity: 0.8;
    }

    .input-group input:focus {
      border-color: #9ed6a8;
      background: rgba(255, 255, 255, 0.15);
      box-shadow: 0 0 0 3px rgba(158, 214, 168, 0.2);
    }

    .input-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1rem;
    }

    .payment-btn {
      background: #f3c94e;
      border: none;
      border-radius: 16px;
      padding: 1.2rem;
      font-size: 1.2rem;
      font-weight: 700;
      color: #1f3b1f;
      margin-top: 1.5rem;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.75rem;
      cursor: pointer;
      transition: all 0.2s;
      box-shadow: 0 15px 30px -8px rgba(0, 0, 0, 0.3);
      border: 1px solid rgba(255, 255, 255, 0.2);
      letter-spacing: -0.01em;
      font-family: 'Inter', sans-serif;
    }

    .payment-btn i {
      font-size: 1.3rem;
      color: #1f3b1f;
    }

    .payment-btn:hover {
      background: #ffd966;
      transform: scale(1.01);
      box-shadow: 0 20px 35px -8px rgba(0, 0, 0, 0.4);
    }

    .payment-btn:active {
      transform: scale(0.99);
    }

    .secure-note {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 0.5rem;
      margin-top: 1.5rem;
      color: #aac5aa;
      font-size: 0.8rem;
    }

    .secure-note i {
      color: #b3d9b3;
    }

    /* ----- RESPONSIVE ----- */
    @media (max-width: 850px) {
      .checkout-container {
        grid-template-columns: 1fr;
        border-radius: 2rem;
      }

      .cart-panel {
        padding: 2rem 1.5rem;
        border-right: none;
        border-bottom: 1px solid #e9efe8;
      }

      .payment-panel {
        padding: 2rem 1.5rem;
      }

      .input-row {
        grid-template-columns: 1fr;
      }

      .store-header h1 {
        font-size: 1.6rem;
      }
    }

    @media (max-width: 480px) {
      body {
        padding: 1rem 0.5rem;
      }

      .cart-item {
        grid-template-columns: 48px 1fr auto;
        gap: 0.75rem;
      }

      .item-img {
        width: 48px;
        height: 48px;
        font-size: 1.5rem;
      }

      .item-price {
        font-size: 1rem;
      }

      .payment-panel h2 {
        font-size: 1.4rem;
      }
    }

    /* fine touches */
    .badge {
      background: #2b6e3b15;
      color: #2b6e3b;
      font-size: 0.7rem;
      font-weight: 600;
      padding: 0.2rem 0.7rem;
      border-radius: 30px;
      letter-spacing: 0.02em;
      margin-left: 0.5rem;
    }

    i.fa-regular, i.fas, i.far {
      pointer-events: none;
    }
  </style>
</head>
<body>

<div class="checkout-container">

  <!-- LEFT: CART (items and totals) -->
  <div class="cart-panel">
    <div class="store-header">
      <div class="store-icon">
        <i class="fas fa-leaf"></i>
      </div>
      <div>
        <h1>GreenCart <span class="badge">organic & fresh</span></h1>
        <span>fresh groceries delivered</span>
      </div>
    </div>

    <div class="cart-items">
      <!-- Item 1 -->
      <div class="cart-item">
        <div class="item-img">
          <i class="fas fa-apple-alt"></i>
        </div>
        <div class="item-details">
          <h3>Honeycrisp Apples</h3>
          <p>1 lb · organic</p>
          <div class="qty-control">
            <span class="qty-btn">−</span>
            <span class="qty-value">2</span>
            <span class="qty-btn">+</span>
          </div>
        </div>
        <div class="item-price">
          $5.98
          <small>$2.99 ea</small>
        </div>
      </div>

      <!-- Item 2 -->
      <div class="cart-item">
        <div class="item-img">
          <i class="fas fa-carrot"></i>
        </div>
        <div class="item-details">
          <h3>Organic Carrots</h3>
          <p>1 bunch · local</p>
          <div class="qty-control">
            <span class="qty-btn">−</span>
            <span class="qty-value">1</span>
            <span class="qty-btn">+</span>
          </div>
        </div>
        <div class="item-price">
          $2.49
        </div>
      </div>

      <!-- Item 3 -->
      <div class="cart-item">
        <div class="item-img">
          <i class="fas fa-bread-slice"></i>
        </div>
        <div class="item-details">
          <h3>Sourdough Loaf</h3>
          <p>artisan · 500g</p>
          <div class="qty-control">
            <span class="qty-btn">−</span>
            <span class="qty-value">1</span>
            <span class="qty-btn">+</span>
          </div>
        </div>
        <div class="item-price">
          $6.75
        </div>
      </div>

      <!-- Item 4 -->
      <div class="cart-item">
        <div class="item-img">
          <i class="fas fa-egg"></i>
        </div>
        <div class="item-details">
          <h3>Free-Range Eggs</h3>
          <p>dozen · large</p>
          <div class="qty-control">
            <span class="qty-btn">−</span>
            <span class="qty-value">1</span>
            <span class="qty-btn">+</span>
          </div>
        </div>
        <div class="item-price">
          $4.99
        </div>
      </div>
    </div>

    <!-- Cart summary -->
    <div class="cart-summary">
      <div class="summary-row">
        <span>Subtotal</span>
        <span>$20.21</span>
      </div>
      <div class="summary-row">
        <span>Delivery</span>
        <span>$2.99</span>
      </div>
      <div class="summary-row">
        <span>Tax (estimated)</span>
        <span>$1.62</span>
      </div>
      <div class="summary-row total">
        <span>Total</span>
        <span>$24.82</span>
      </div>
    </div>
  </div>

  <!-- RIGHT: PAYMENT / CHECKOUT FORM (no database, just front-end) -->
  <div class="payment-panel">
    <h2>
      <i class="fas fa-credit-card"></i> Checkout
    </h2>
    <div class="payment-subhead">
      Secure payment · 256-bit SSL
    </div>

    <form class="payment-form" onsubmit="event.preventDefault(); alert('✨ Demo checkout — no payment processed. Front‑end only.')">
      <!-- Full name -->
      <div class="input-group">
        <label>Full name</label>
        <input type="text" placeholder="Alex Green" value="Alex Green" autocomplete="name">
      </div>

      <!-- Email -->
      <div class="input-group">
        <label>Email address</label>
        <input type="email" placeholder="alex@greencart.com" value="alex.green@example.com" autocomplete="email">
      </div>

      <!-- Card number (fake) -->
      <div class="input-group">
        <label>Card number</label>
        <input type="text" placeholder="4242 4242 4242 4242" value="4242 4242 4242 4242">
      </div>

      <!-- Expiry & CVC row -->
      <div class="input-row">
        <div class="input-group">
          <label>Expiry</label>
          <input type="text" placeholder="MM/YY" value="08/28">
        </div>
        <div class="input-group">
          <label>CVC</label>
          <input type="text" placeholder="123" value="123">
        </div>
      </div>

      <!-- Address (just to fill the layout, no backend) -->
      <div class="input-group">
        <label>Delivery address</label>
        <input type="text" placeholder="123 Garden St" value="221B Orchard Lane">
      </div>

      <!-- Pay button -->
      <button class="payment-btn" type="submit">
        <i class="fas fa-lock"></i> Pay $24.82
      </button>

      <div class="secure-note">
        <i class="fas fa-shield-alt"></i> Your payment info is encrypted
      </div>
    </form>
  </div>

</div>

<!-- optional small note — this is pure front-end, no DB, no real processing -->
</body>
</html>