<!DOCTYPE html>
<title>Service Network</title>
<style>
  :root {
    --bg: #f6f8fb;
    --surface: #ffffff;
    --text: #0f1b2d;
    --muted: #5b6b82;
    --line: #e3e8ef;
    --brand: #1d4ed8;
    --brand-2: #0ea5e9;
    --accent-bg: #eaf1ff;
    color-scheme: light;
    box-sizing: border-box;
    padding-top: env(safe-area-inset-top, 0px);
    padding-bottom: env(safe-area-inset-bottom, 0px);
  }
  @media (prefers-color-scheme: dark) {
    :root:not([data-theme="light"]) {
      --bg: #0b1220; --surface: #111a2c; --text: #e8eefc; --muted: #9db0cf;
      --line: #22304a; --brand: #6ea0ff; --brand-2: #38bdf8; --accent-bg: #172742;
      color-scheme: dark;
    }
  }
  :root[data-theme="dark"] {
    --bg: #0b1220; --surface: #111a2c; --text: #e8eefc; --muted: #9db0cf;
    --line: #22304a; --brand: #6ea0ff; --brand-2: #38bdf8; --accent-bg: #172742;
    color-scheme: dark;
  }
  html { scroll-padding-top: env(safe-area-inset-top, 0px); }
  * { box-sizing: border-box; }
  body {
    margin: 0; background: var(--bg); color: var(--text);
    font-family: "Inter", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
    line-height: 1.5;
  }

  /* ---------- Header ---------- */
  .site-header {
    position: sticky; top: env(safe-area-inset-top, 0px); z-index: 20;
    background: var(--surface); border-bottom: 1px solid var(--line);
  }
  .header-inner {
    max-width: 1200px; margin: 0 auto; padding: 0 20px;
    height: 68px; display: flex; align-items: center; justify-content: space-between; gap: 24px;
  }

  .brand { display: flex; align-items: center; gap: 12px; text-decoration: none; color: var(--text); }
  .logo {
    width: 42px; height: 42px; border-radius: 12px; display: grid; place-items: center;
    background: linear-gradient(135deg, var(--brand), var(--brand-2));
    color: #fff; font-weight: 800; font-size: 17px; letter-spacing: .5px;
    box-shadow: 0 4px 12px rgba(29, 78, 216, .3);
  }
  .brand-name { font-weight: 700; font-size: 18px; letter-spacing: -.2px; }
  .brand-name small { display: block; font-weight: 500; font-size: 11px; color: var(--muted); letter-spacing: .6px; text-transform: uppercase; }

  .nav { display: flex; align-items: center; gap: 4px; }
  .nav a {
    position: relative; padding: 10px 14px; border-radius: 10px;
    text-decoration: none; color: var(--muted); font-weight: 500; font-size: 15px;
    transition: background .15s, color .15s;
  }
  .nav a:hover { background: var(--accent-bg); color: var(--brand); }
  .nav a.active { color: var(--brand); background: var(--accent-bg); }

  .actions { display: flex; align-items: center; gap: 10px; }
  .btn {
    padding: 10px 18px; border-radius: 10px; border: 0; cursor: pointer;
    font: inherit; font-weight: 600; font-size: 14px; text-decoration: none;
    background: linear-gradient(135deg, var(--brand), var(--brand-2)); color: #fff;
    transition: transform .15s, box-shadow .15s;
  }
  .btn:hover { transform: translateY(-1px); box-shadow: 0 6px 16px rgba(29, 78, 216, .3); }

  .menu-toggle {
    display: none; width: 42px; height: 42px; border-radius: 10px;
    border: 1px solid var(--line); background: var(--surface); color: var(--text); cursor: pointer;
    align-items: center; justify-content: center;
  }
  .menu-toggle svg { width: 22px; height: 22px; }

  /* ---------- Mobile ---------- */
  @media (max-width: 860px) {
    .menu-toggle { display: inline-flex; }
    .actions .btn { display: none; }
    .nav {
      position: absolute; left: 0; right: 0; top: 100%;
      flex-direction: column; align-items: stretch; gap: 2px;
      background: var(--surface); border-bottom: 1px solid var(--line);
      padding: 10px 20px 16px; display: none;
    }
    .nav.open { display: flex; }
    .nav a { padding: 14px; font-size: 16px; }
    .nav .mobile-cta { display: block; margin-top: 8px; text-align: center; }
  }
  @media (min-width: 861px) { .mobile-cta { display: none; } }

  /* ---------- Demo content ---------- */
  .hero { max-width: 1200px; margin: 0 auto; padding: 72px 20px; }
  .hero h1 { font-size: clamp(28px, 5vw, 44px); margin: 0 0 12px; letter-spacing: -.5px; }
  .hero p { color: var(--muted); max-width: 560px; margin: 0; }
</style>
</head>
<body>

<header class="site-header">
  <div class="header-inner">
    <a class="brand" href="#home" aria-label="Service Network home">
      <span class="logo">SN</span>
      <span class="brand-name">Service Network<small>Travel &amp; Stay</small></span>
    </a>

    <nav class="nav" id="nav" aria-label="Main">
      <a href="#stay" class="active">Stay</a>
      <a href="#vehicle-rental">Vehicle Rental</a>
      <a href="#offers">Offers</a>
      <a href="#attractions">Attractions</a>
      <a href="#packages">Packages</a>
      <a href="#book" class="btn mobile-cta">Book Now</a>
    </nav>

    <div class="actions">
      <a href="#book" class="btn">Book Now</a>
      <button class="menu-toggle" id="menuBtn" aria-label="Toggle menu" aria-expanded="false">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
          <path d="M4 7h16M4 12h16M4 17h16"/>
        </svg>
      </button>
    </div>
  </div>
</header>

<main class="hero" id="home">
  <h1>Everything you need, in one network.</h1>
  <p>Placeholder content so you can see the sticky header in action. Scroll and resize the window to try the mobile menu.</p>
</main>

<script>
  const btn = document.getElementById('menuBtn');
  const nav = document.getElementById('nav');
  btn.addEventListener('click', () => {
    const open = nav.classList.toggle('open');
    btn.setAttribute('aria-expanded', open);
  });
  nav.querySelectorAll('a').forEach(a => a.addEventListener('click', () => {
    nav.querySelectorAll('a').forEach(x => x.classList.remove('active'));
    if (!a.classList.contains('btn')) a.classList.add('active');
    nav.classList.remove('open');
    btn.setAttribute('aria-expanded', 'false');
  }));
</script>
</body>

