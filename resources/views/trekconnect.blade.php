<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TrekConnect — Nepal Trekking Portal</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
      background-color: #f0f6ff;
      color: #0f172a;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* Top Bar */
    .top-bar {
      background-color: #0c2d57;
      color: #dbeafe;
      font-size: 12px;
      padding: 8px 20px;
    }
    .top-bar-inner {
      max-width: 1140px;
      margin: 0 auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 8px;
    }
    .role-badge {
      color: #93c5fd;
      font-weight: 600;
    }

    /* Navbar */
    header {
      background-color: #ffffff;
      border-bottom: 1px solid #bfdbfe;
      position: sticky;
      top: 0;
      z-index: 20;
      box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
    }
    .nav-inner {
      max-width: 1140px;
      margin: 0 auto;
      padding: 12px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 12px;
    }
    .brand {
      display: flex;
      align-items: center;
      gap: 10px;
      background: none;
      border: none;
      cursor: pointer;
      text-align: left;
    }
    .brand-icon {
      width: 38px;
      height: 38px;
      border-radius: 10px;
      background-color: #1d4ed8;
      color: #ffffff;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
    }
    .brand-title {
      font-size: 20px;
      font-weight: 700;
      color: #0f172a;
    }
    .brand-title span {
      color: #2563eb;
    }
    .brand-sub {
      font-size: 11px;
      color: #64748b;
    }

    .nav-links {
      display: flex;
      gap: 8px;
      background-color: #eff6ff;
      padding: 4px;
      border-radius: 10px;
      border: 1px solid #dbeafe;
    }
    .nav-btn {
      padding: 8px 16px;
      border-radius: 8px;
      border: none;
      background: transparent;
      color: #1e3a8a;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
    }
    .nav-btn.active {
      background-color: #2563eb;
      color: #ffffff;
    }

    /* Main Container */
    main {
      flex: 1;
      max-width: 1140px;
      width: 100%;
      margin: 0 auto;
      padding: 28px 20px;
    }
    .hidden {
      display: none !important;
    }

    /* Hero */
    .hero {
      background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #0284c7 100%);
      color: #ffffff;
      border-radius: 16px;
      padding: 36px 28px;
      box-shadow: 0 10px 24px rgba(37, 99, 235, 0.18);
      margin-bottom: 28px;
    }
    .hero-tag {
      display: inline-block;
      background-color: rgba(255, 255, 255, 0.18);
      color: #ffffff;
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      padding: 4px 12px;
      border-radius: 999px;
      margin-bottom: 12px;
    }
    .hero h1 {
      font-size: 30px;
      font-weight: 800;
      line-height: 1.2;
      max-width: 680px;
    }
    .hero p {
      margin-top: 10px;
      color: #dbeafe;
      font-size: 15px;
      max-width: 640px;
      line-height: 1.5;
    }
    .hero-actions {
      margin-top: 22px;
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
    }
    .btn-white {
      background-color: #ffffff;
      color: #1d4ed8;
      border: none;
      padding: 10px 20px;
      border-radius: 10px;
      font-size: 14px;
      font-weight: 700;
      cursor: pointer;
    }
    .btn-outline-white {
      background-color: rgba(15, 23, 42, 0.25);
      color: #ffffff;
      border: 1px solid rgba(255, 255, 255, 0.45);
      padding: 10px 20px;
      border-radius: 10px;
      font-size: 14px;
      font-weight: 700;
      cursor: pointer;
    }

    .user-banner {
      margin-top: 20px;
      background-color: rgba(255, 255, 255, 0.16);
      border: 1px solid rgba(255, 255, 255, 0.35);
      border-radius: 10px;
      padding: 12px 16px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
      font-size: 14px;
    }

    /* Route Cards */
    .section-title {
      font-size: 18px;
      font-weight: 700;
      color: #0f172a;
      margin-bottom: 14px;
    }
    .cards-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
      gap: 16px;
    }
    .card {
      background-color: #ffffff;
      border: 1px solid #bfdbfe;
      border-radius: 14px;
      padding: 18px;
      box-shadow: 0 4px 12px rgba(37, 99, 235, 0.05);
    }
    .card-top {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      gap: 8px;
      margin-bottom: 10px;
    }
    .card h3 {
      font-size: 15px;
      font-weight: 700;
      color: #0f172a;
    }
    .pill-blue {
      background-color: #dbeafe;
      color: #1d4ed8;
      font-size: 11px;
      font-weight: 700;
      padding: 3px 9px;
      border-radius: 999px;
      white-space: nowrap;
    }
    .card p {
      font-size: 13px;
      color: #475569;
      margin-top: 4px;
    }

    /* Auth Forms */
    .auth-box {
      max-width: 440px;
      margin: 0 auto;
      background-color: #ffffff;
      border: 1px solid #bfdbfe;
      border-radius: 16px;
      padding: 28px;
      box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
    }
    .auth-header {
      text-align: center;
      margin-bottom: 20px;
    }
    .auth-header h2 {
      font-size: 24px;
      font-weight: 800;
      color: #0f172a;
    }
    .auth-header p {
      font-size: 13px;
      color: #64748b;
      margin-top: 4px;
    }
    .form-group {
      margin-bottom: 14px;
    }
    .form-group label {
      display: block;
      font-size: 12px;
      font-weight: 700;
      color: #1e3a8a;
      text-transform: uppercase;
      margin-bottom: 6px;
    }
    .form-group input,
    .form-group select {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #93c5fd;
      border-radius: 9px;
      font-size: 14px;
      color: #0f172a;
      background-color: #ffffff;
    }
    .form-group input:focus,
    .form-group select:focus {
      outline: none;
      border-color: #2563eb;
      box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }
    .btn-primary {
      width: 100%;
      padding: 11px 16px;
      background-color: #2563eb;
      color: #ffffff;
      border: none;
      border-radius: 10px;
      font-size: 14px;
      font-weight: 700;
      cursor: pointer;
      margin-top: 4px;
    }
    .btn-primary:hover {
      background-color: #1d4ed8;
    }
    .status-box {
      margin-top: 14px;
      padding: 10px 12px;
      border-radius: 9px;
      font-size: 13px;
      font-weight: 600;
      text-align: center;
    }
    .status-success {
      background-color: #eff6ff;
      color: #1d4ed8;
      border: 1px solid #93c5fd;
    }
    .status-error {
      background-color: #fef2f2;
      color: #b91c1c;
      border: 1px solid #fca5a5;
    }
    .auth-switch {
      margin-top: 16px;
      text-align: center;
      font-size: 13px;
      color: #475569;
    }
    .link-btn {
      background: none;
      border: none;
      color: #2563eb;
      font-weight: 700;
      cursor: pointer;
      text-decoration: underline;
    }

    /* Footer */
    footer {
      background-color: #ffffff;
      border-top: 1px solid #bfdbfe;
      padding: 14px 20px;
      text-align: center;
      font-size: 12px;
      color: #64748b;
    }
  </style>
</head>
<body>

  <div class="top-bar">
    <div class="top-bar-inner">
      <span><i class="fa-solid fa-mountain-sun"></i> TrekConnect — Nepal Trekking Portal</span>
      <span id="session-indicator" class="role-badge">Role: Unauthorized Visitor</span>
    </div>
  </div>

  <header>
    <div class="nav-inner">
      <button type="button" class="brand" onclick="switchPage('landing')">
        <div class="brand-icon"><i class="fa-solid fa-person-hiking"></i></div>
        <div>
          <div class="brand-title">Trek<span>Connect</span></div>
          <div class="brand-sub">Landing, Login &amp; Registration</div>
        </div>
      </button>

      <nav class="nav-links">
        <button id="nav-landing" type="button" class="nav-btn active" onclick="switchPage('landing')">Landing</button>
        <button id="nav-login" type="button" class="nav-btn" onclick="switchPage('login')">Login</button>
        <button id="nav-register" type="button" class="nav-btn" onclick="switchPage('register')">Register</button>
      </nav>
    </div>
  </header>

  <main>
    <!-- LANDING PAGE -->
    <section id="page-landing">
      <div class="hero">
        <span class="hero-tag">Blue &amp; White Theme</span>
        <h1>Plan Safe, Acclimatization-Aware Treks Across Nepal</h1>
        <p>Explore trekking routes, prepare itineraries with altitude &amp; budget constraints, and connect with guides.</p>

        <div id="landing-user-banner" class="user-banner hidden">
          <span id="landing-user-text"></span>
          <button type="button" class="btn-white" onclick="logoutUser()">Logout</button>
        </div>

        <div id="landing-cta-buttons" class="hero-actions">
          <button type="button" class="btn-white" onclick="switchPage('register')">Register</button>
          <button type="button" class="btn-outline-white" onclick="switchPage('login')">Login</button>
        </div>
      </div>

      <h2 class="section-title">Featured Trekking Routes</h2>
      <div id="trek-cards" class="cards-grid"></div>
    </section>

    <!-- LOGIN PAGE -->
    <section id="page-login" class="hidden">
      <div class="auth-box">
        <div class="auth-header">
          <h2>Login</h2>
          <p>Sign in to your TrekConnect account</p>
        </div>

        <form onsubmit="handleLogin(event)">
          <div class="form-group">
            <label>Email Address</label>
            <input id="login-email" type="email" required placeholder="anish@example.com" />
          </div>

          <div class="form-group">
            <label>Password</label>
            <input id="login-password" type="password" required placeholder="••••••••" />
          </div>

          <div class="form-group">
            <label>Role</label>
            <select id="login-role">
              <option value="Trekker">Trekker</option>
              <option value="Trekking Guide">Trekking Guide</option>
              <option value="Administrator">Administrator</option>
            </select>
          </div>

          <button type="submit" class="btn-primary">Login</button>
        </form>

        <div id="login-message" class="status-box status-success hidden"></div>

        <div class="auth-switch">
          Need an account?
          <button type="button" class="link-btn" onclick="switchPage('register')">Register</button>
        </div>
      </div>
    </section>

    <!-- REGISTRATION PAGE -->
    <section id="page-register" class="hidden">
      <div class="auth-box">
        <div class="auth-header">
          <h2>Register</h2>
          <p>Create a new TrekConnect account</p>
        </div>

        <form onsubmit="handleRegister(event)">
          <div class="form-group">
            <label>Full Name</label>
            <input id="reg-name" type="text" required placeholder="Anish Karki" />
          </div>

          <div class="form-group">
            <label>Email Address</label>
            <input id="reg-email" type="email" required placeholder="anish@example.com" />
          </div>

          <div class="form-group">
            <label>Role</label>
            <select id="reg-role">
              <option value="Trekker">Trekker</option>
              <option value="Trekking Guide">Trekking Guide</option>
            </select>
          </div>

          <div class="form-group">
            <label>Password</label>
            <input id="reg-password" type="password" required minlength="6" placeholder="At least 6 characters" />
          </div>

          <div class="form-group">
            <label>Confirm Password</label>
            <input id="reg-confirm" type="password" required minlength="6" placeholder="Repeat password" />
          </div>

          <button type="submit" class="btn-primary">Register</button>
        </form>

        <div id="register-message" class="status-box hidden"></div>

        <div class="auth-switch">
          Already have an account?
          <button type="button" class="link-btn" onclick="switchPage('login')">Login</button>
        </div>
      </div>
    </section>
  </main>

  <footer>
    TrekConnect — Landing, Login &amp; Registration
  </footer>

  <script>
    const ROUTES = [
      { name: 'Everest Base Camp', days: '12–14 Days', maxAlt: '5,364m', grade: 'Moderate–Strenuous' },
      { name: 'Annapurna Circuit', days: '12–16 Days', maxAlt: '5,416m', grade: 'Moderate–Strenuous' },
      { name: 'Langtang Valley', days: '7–9 Days', maxAlt: '4,984m', grade: 'Moderate' },
      { name: 'Mardi Himal Trek', days: '5–7 Days', maxAlt: '4,500m', grade: 'Easy–Moderate' }
    ];

    let activeUser = null;

    function renderRoutes() {
      const container = document.getElementById('trek-cards');
      container.innerHTML = ROUTES.map(r => `
        <div class="card">
          <div class="card-top">
            <h3>${r.name}</h3>
            <span class="pill-blue">${r.days}</span>
          </div>
          <p>Max Elevation: <strong>${r.maxAlt}</strong></p>
          <p>Difficulty: ${r.grade}</p>
        </div>
      `).join('');
    }

    function updateSessionUI() {
      const indicator = document.getElementById('session-indicator');
      const banner = document.getElementById('landing-user-banner');
      const bannerText = document.getElementById('landing-user-text');
      const ctas = document.getElementById('landing-cta-buttons');

      if (activeUser) {
        indicator.textContent = `Signed in: ${activeUser.name} (${activeUser.role})`;
        bannerText.innerHTML = `Signed in as <strong>${activeUser.name}</strong> (${activeUser.role} • ${activeUser.email})`;
        banner.classList.remove('hidden');
        ctas.classList.add('hidden');
      } else {
        indicator.textContent = 'Role: Unauthorized Visitor';
        banner.classList.add('hidden');
        ctas.classList.remove('hidden');
      }
    }

    function switchPage(page) {
      ['landing', 'login', 'register'].forEach(p => {
        document.getElementById(`page-${p}`).classList.toggle('hidden', p !== page);
        document.getElementById(`nav-${p}`).classList.toggle('active', p === page);
      });
    }

    function handleLogin(e) {
      e.preventDefault();
      const email = document.getElementById('login-email').value.trim();
      const role = document.getElementById('login-role').value;
      const name = email.split('@')[0];
      activeUser = { name, email, role };
      updateSessionUI();

      const msg = document.getElementById('login-message');
      msg.textContent = `Logged in as ${name} (${role}).`;
      msg.classList.remove('hidden');

      setTimeout(() => {
        msg.classList.add('hidden');
        switchPage('landing');
      }, 700);
    }

    function handleRegister(e) {
      e.preventDefault();
      const name = document.getElementById('reg-name').value.trim();
      const email = document.getElementById('reg-email').value.trim();
      const role = document.getElementById('reg-role').value;
      const password = document.getElementById('reg-password').value;
      const confirm = document.getElementById('reg-confirm').value;
      const msg = document.getElementById('register-message');

      if (password !== confirm) {
        msg.className = 'status-box status-error';
        msg.textContent = 'Passwords do not match.';
        return;
      }

      activeUser = { name, email, role };
      updateSessionUI();

      msg.className = 'status-box status-success';
      msg.textContent = `Account created for ${name} (${role}).`;

      setTimeout(() => {
        msg.classList.add('hidden');
        msg.className = 'status-box hidden';
        switchPage('landing');
      }, 700);
    }

    function logoutUser() {
      activeUser = null;
      updateSessionUI();
    }

    renderRoutes();
    updateSessionUI();
  </script>
</body>
</html>