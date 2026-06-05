<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CHIFAA – Dr. Slimane</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&family=DM+Serif+Display&display=swap" rel="stylesheet">
<style>
  :root {
    --bg: #f4f6fb;
    --sidebar-bg: #ffffff;
    --card: #ffffff;
    --navy: #1a2540;
    --accent: #2563eb;
    --accent-light: #eff4ff;
    --green: #22c55e;
    --orange: #f97316;
    --red: #ef4444;
    --text: #1e293b;
    --muted: #64748b;
    --border: #e2e8f0;
    --radius: 14px;
    --radius-sm: 8px;
    --shadow: 0 2px 14px rgba(30,41,59,0.07);
    --shadow-lg: 0 8px 32px rgba(30,41,59,0.12);
  }

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: 'DM Sans', sans-serif;
    background: var(--bg);
    color: var(--text);
    display: flex;
    min-height: 100vh;
    font-size: 14px;
  }

  /* ── SIDEBAR ── */
  .sidebar {
    width: 210px;
    min-height: 100vh;
    background: var(--sidebar-bg);
    display: flex;
    flex-direction: column;
    padding: 28px 0 24px;
    border-right: 1px solid var(--border);
    position: fixed;
    top: 0; left: 0;
    z-index: 10;
    animation: slideRight 0.45s ease both;
  }

  .logo {
    padding: 0 22px 32px;
  }

  .logo h2 {
    font-family: 'DM Serif Display', serif;
    font-size: 22px;
    font-weight: 400;
    color: var(--navy);
    letter-spacing: -0.3px;
    line-height: 1;
  }

  .logo span {
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 0.12em;
    color: var(--muted);
    text-transform: uppercase;
  }

  .nav { flex: 1; display: flex; flex-direction: column; gap: 2px; padding: 0 12px; }

  .nav-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 12px;
    border-radius: var(--radius-sm);
    color: var(--muted);
    font-size: 13.5px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.18s;
    text-decoration: none;
  }

  .nav-item:hover { background: var(--bg); color: var(--text); }
  .nav-item.active { background: var(--navy); color: #fff; }

  .nav-item svg {
    width: 17px; height: 17px;
    stroke: currentColor;
    fill: none;
    stroke-width: 1.8;
    flex-shrink: 0;
  }

  .nav-bottom {
    padding: 12px;
    border-top: 1px solid var(--border);
    margin-top: auto;
    display: flex;
    flex-direction: column;
    gap: 2px;
  }

  /* ── WRAPPER ── */
  .wrapper {
    margin-left: 210px;
    flex: 1;
    display: flex;
    flex-direction: column;
  }

  /* ── TOPBAR ── */
  .topbar {
    background: #fff;
    border-bottom: 1px solid var(--border);
    padding: 13px 30px;
    display: flex;
    align-items: center;
    gap: 14px;
    position: sticky;
    top: 0;
    z-index: 5;
    animation: slideDown 0.4s ease both;
  }

  .search {
    display: flex;
    align-items: center;
    gap: 9px;
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 9px 14px;
    width: 280px;
    transition: border-color 0.2s, box-shadow 0.2s;
  }

  .search:focus-within {
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(37,99,235,0.08);
  }

  .search svg { width: 15px; height: 15px; stroke: var(--muted); fill: none; stroke-width: 2; flex-shrink: 0; }
  .search input { background: none; border: none; outline: none; font-family: inherit; font-size: 13px; color: var(--text); width: 100%; }
  .search input::placeholder { color: var(--muted); }

  .action-btn {
    background: var(--navy);
    color: #fff;
    border: none;
    border-radius: 10px;
    padding: 10px 22px;
    font-family: inherit;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
  }

  .action-btn:hover { background: var(--accent); }

  .topbar-right { margin-left: auto; display: flex; align-items: center; gap: 12px; }

  .icon-btn {
    width: 36px; height: 36px;
    border-radius: 9px;
    border: 1px solid var(--border);
    background: #fff;
    cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    position: relative;
    transition: background 0.15s;
  }

  .icon-btn:hover { background: var(--bg); }
  .icon-btn svg { width: 17px; height: 17px; stroke: var(--muted); fill: none; stroke-width: 1.8; }

  .notif-dot {
    position: absolute;
    top: 7px; right: 7px;
    width: 7px; height: 7px;
    border-radius: 50%;
    background: var(--red);
    border: 1.5px solid #fff;
  }

  .user-chip {
    display: flex;
    align-items: center;
    gap: 9px;
    cursor: pointer;
  }

  .user-avatar img{
    width: 34px; height: 34px;
    border-radius: 50%;
    background: linear-gradient(135deg, #64748b, #94a3b8);
    overflow: hidden;
    display: flex; align-items: center; justify-content: center;
    color: #fff;
    font-size: 13px;
    font-weight: 700;
  }

  .user-name { font-size: 13.5px; font-weight: 600; color: var(--text); }

  /* ── PAGE CONTENT ── */
  .page {
    display: grid;
    grid-template-columns: 1fr 280px;
    gap: 0;
    flex: 1;
  }

  .col-main { padding: 28px 22px 28px 30px; display: flex; flex-direction: column; gap: 22px; }
  .col-right { padding: 28px 30px 28px 0; display: flex; flex-direction: column; gap: 16px; }

  /* ── WELCOME ── */
  .welcome { animation: fadeUp 0.45s ease 0.05s both; }

  .welcome h1 {
    font-family: 'DM Serif Display', serif;
    font-size: 30px;
    font-weight: 400;
    color: var(--accent);
    margin-bottom: 4px;
  }

  .welcome p { font-size: 13.5px; color: var(--muted); }

  /* ── STATS ── */
  .stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    animation: fadeUp 0.45s ease 0.1s both;
  }

  .stat-card {
    background: var(--card);
    border-radius: var(--radius);
    padding: 18px 20px 16px;
    box-shadow: var(--shadow);
    transition: transform 0.2s, box-shadow 0.2s;
  }

  .stat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-lg); }

  .stat-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 12px;
  }

  .stat-icon {
    width: 40px; height: 40px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    background: var(--accent-light);
  }

  .stat-icon svg { width: 19px; height: 19px; stroke: var(--accent); fill: none; stroke-width: 1.8; }
  .stat-icon.orange { background: #fff7ed; }
  .stat-icon.orange svg { stroke: var(--orange); }
  .stat-icon.green { background: #f0fdf4; }
  .stat-icon.green svg { stroke: var(--green); }
  .stat-icon.red { background: #fef2f2; }
  .stat-icon.red svg { stroke: var(--red); }

  .stat-badge {
    font-size: 11px;
    font-weight: 600;
    padding: 3px 8px;
    border-radius: 20px;
  }

  .stat-badge.green { background: #dcfce7; color: #166534; }
  .stat-badge.blue { background: #dbeafe; color: #1d4ed8; }
  .stat-badge.gray { background: #f1f5f9; color: var(--muted); }
  .stat-badge.red { background: #fef2f2; color: #991b1b; }

  .stat-label {
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    color: var(--muted);
    margin-bottom: 5px;
  }

  .stat-value {
    font-family: 'DM Serif Display', serif;
    font-size: 32px;
    font-weight: 400;
    color: var(--navy);
    line-height: 1;
  }

  /* ── QUICK ACTIONS ── */
  .quick-actions {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
    animation: fadeUp 0.45s ease 0.15s both;
  }

  .action-card {
    background: var(--card);
    border-radius: var(--radius);
    padding: 18px 20px;
    box-shadow: var(--shadow);
    display: flex;
    align-items: center;
    gap: 14px;
    cursor: pointer;
    border: 1.5px solid transparent;
    transition: all 0.2s;
  }

  .action-card:hover { border-color: var(--accent); transform: translateY(-1px); box-shadow: var(--shadow-lg); }
  .action-card.filled { background: var(--navy); }

  .action-icon {
    width: 42px; height: 42px;
    border-radius: 10px;
    background: rgba(255,255,255,0.12);
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
  }

  .action-card:not(.filled) .action-icon { background: var(--accent-light); }
  .action-icon svg { width: 20px; height: 20px; stroke: #fff; fill: none; stroke-width: 1.8; }
  .action-card:not(.filled) .action-icon svg { stroke: var(--accent); }

  .action-text h3 { font-size: 14px; font-weight: 700; color: var(--navy); }
  .action-card.filled .action-text h3 { color: #fff; }
  .action-text p { font-size: 12px; color: var(--muted); margin-top: 2px; }
  .action-card.filled .action-text p { color: rgba(255,255,255,0.55); }

  /* ── APPOINTMENTS ── */
  .appt-card {
    background: var(--card);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    overflow: hidden;
    animation: fadeUp 0.45s ease 0.2s both;
  }

  .appt-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 16px 22px;
    border-bottom: 1px solid var(--border);
  }

  .appt-title {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.09em;
    text-transform: uppercase;
    color: var(--muted);
  }

  .see-all {
    font-size: 13px;
    font-weight: 600;
    color: var(--accent);
    cursor: pointer;
    text-decoration: none;
    transition: opacity 0.15s;
  }

  .see-all:hover { opacity: 0.7; }

  .appt-item {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 14px 22px;
    border-bottom: 1px solid var(--border);
    transition: background 0.15s;
    cursor: pointer;
  }

  .appt-item:last-child { border-bottom: none; }
  .appt-item:hover { background: var(--accent-light); }

  .appt-avatar {
    width: 38px; height: 38px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 12px;
    font-weight: 700;
    flex-shrink: 0;
  }

  .av-kb { background: #dbeafe; color: #1d4ed8; }
  .av-sm { background: #fce7f3; color: #be185d; }
  .av-yh { background: #f3f4f6; color: #374151; }

  .appt-info { flex: 1; }
  .appt-name { font-size: 14px; font-weight: 600; color: var(--text); }
  .appt-motif { font-size: 12px; color: var(--muted); margin-top: 2px; }

  .appt-right { text-align: right; display: flex; flex-direction: column; align-items: flex-end; gap: 5px; }
  .appt-time { font-size: 14px; font-weight: 700; color: var(--navy); }

  .badge {
    display: inline-flex;
    align-items: center;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
  }

  .badge-blue { background: #dbeafe; color: #1d4ed8; }
  .badge-orange { background: #fff7ed; color: #9a3412; border: 1px solid #fed7aa; }

  /* ── RIGHT COL CARDS ── */

  /* Calendar */
  .cal-card {
    background: var(--card);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    padding: 18px;
    animation: fadeUp 0.45s ease 0.1s both;
  }

  .cal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 14px;
  }

  .cal-month {
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--navy);
  }

  .cal-nav {
    display: flex;
    gap: 6px;
  }

  .cal-arrow {
    width: 26px; height: 26px;
    border-radius: 7px;
    border: 1px solid var(--border);
    background: #fff;
    cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    transition: background 0.15s;
  }

  .cal-arrow:hover { background: var(--bg); }
  .cal-arrow svg { width: 13px; height: 13px; stroke: var(--muted); fill: none; stroke-width: 2; }

  .cal-grid { width: 100%; border-collapse: collapse; }

  .cal-grid th {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.06em;
    color: var(--muted);
    text-align: center;
    padding: 4px 0 8px;
  }

  .cal-grid td {
    text-align: center;
    padding: 5px 2px;
    font-size: 13px;
    color: var(--muted);
    cursor: pointer;
    border-radius: 6px;
    transition: all 0.15s;
  }

  .cal-grid td:hover { background: var(--bg); color: var(--text); }
  .cal-grid td.today { background: var(--accent); color: #fff; border-radius: 8px; font-weight: 700; }
  .cal-grid td.has-dot { position: relative; }
  .cal-grid td.has-dot::after { content: ''; position: absolute; bottom: 1px; left: 50%; transform: translateX(-50%); width: 4px; height: 4px; border-radius: 50%; background: var(--accent); }
  .cal-grid td.today.has-dot::after { background: #fff; }

  /* Stats week */
  .stats-week-card {
    background: var(--navy);
    border-radius: var(--radius);
    padding: 18px;
    box-shadow: var(--shadow-lg);
    animation: fadeUp 0.45s ease 0.2s both;
  }

  .stats-week-card h3 { font-size: 14px; font-weight: 700; color: #fff; margin-bottom: 4px; }
  .stats-week-card p { font-size: 12px; color: rgba(255,255,255,0.55); margin-bottom: 16px; line-height: 1.5; }

  .bar-chart {
    display: flex;
    align-items: flex-end;
    gap: 6px;
    height: 70px;
  }

  .bar-wrap { flex: 1; display: flex; flex-direction: column; align-items: center; gap: 5px; height: 100%; justify-content: flex-end; }

  .bar {
    width: 100%;
    border-radius: 5px 5px 0 0;
    background: rgba(255,255,255,0.18);
    transition: background 0.2s;
    cursor: pointer;
  }

  .bar:hover { background: rgba(255,255,255,0.3); }
  .bar.active { background: var(--accent); }
  .bar-label { font-size: 9px; font-weight: 600; color: rgba(255,255,255,0.4); letter-spacing: 0.05em; }

  /* Dossiers */
  .dossier-card {
    background: var(--card);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    overflow: hidden;
    animation: fadeUp 0.45s ease 0.3s both;
  }

  .dossier-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 18px;
    border-bottom: 1px solid var(--border);
  }

  .dossier-title {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.09em;
    text-transform: uppercase;
    color: var(--muted);
  }

  .fab-sm {
    width: 30px; height: 30px;
    border-radius: 50%;
    background: var(--accent);
    color: #fff;
    border: none;
    cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px;
    box-shadow: 0 2px 10px rgba(37,99,235,0.35);
    transition: transform 0.2s, box-shadow 0.2s;
  }

  .fab-sm:hover { transform: scale(1.1); box-shadow: 0 4px 16px rgba(37,99,235,0.45); }

  .dossier-item {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 13px 18px;
    border-bottom: 1px solid var(--border);
    transition: background 0.15s;
    cursor: pointer;
  }

  .dossier-item:last-child { border-bottom: none; }
  .dossier-item:hover { background: var(--bg); }

  .dot-red { width: 8px; height: 8px; border-radius: 50%; background: var(--red); flex-shrink: 0; margin-top: 4px; }

  .dossier-name { font-size: 13.5px; font-weight: 700; color: var(--text); }
  .dossier-sub { font-size: 11.5px; color: var(--muted); margin-top: 2px; }

  /* ── FOOTER ── */
  .footer {
    margin-left: 210px;
    background: #fff;
    border-top: 1px solid var(--border);
    padding: 15px 30px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 12px;
    color: var(--muted);
  }

  .footer-links { display: flex; gap: 20px; }
  .footer-links a { color: var(--muted); text-decoration: none; transition: color 0.2s; }
  .footer-links a:hover { color: var(--accent); }

  /* ── ANIMATIONS ── */
  @keyframes slideRight {
    from { opacity: 0; transform: translateX(-16px); }
    to { opacity: 1; transform: translateX(0); }
  }

  @keyframes slideDown {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
  }

  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(14px); }
    to { opacity: 1; transform: translateY(0); }
  }
</style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="logo">
    <h2>CHIFAA</h2>
    <span>Clinical Management</span>
  </div>

  <nav class="nav">
    <a class="nav-item active" href="#">
      <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
      Daily Appointments
    </a>
    <a class="nav-item" href="#">
      <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
      Patients
    </a>
    <a class="nav-item" href="#">
      <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      Consultations
    </a>
    <a class="nav-item" href="#">
      <svg viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
      Statistics
    </a>
  </nav>

  <div class="nav-bottom">
    <a class="nav-item" href="#">
      <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93A10 10 0 0 0 4.93 19.07M4.93 4.93a10 10 0 0 0 14.14 14.14"/></svg>
      Settings
    </a>
    <form method="POST" action="{{ route('logout') }}" style="width:100%;">
      @csrf
      <button type="submit" class="nav-item logout" style="width:100%;text-align:left;border:none;background:none;padding-left:16px;">
        <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        Logout
      </button>
    </form>
  </div>
</aside>

<!-- WRAPPER -->
<div class="wrapper">

  <!-- TOPBAR -->
  <header class="topbar">
    <div class="search">
      <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      <input type="text" placeholder="Rechercher un dossier, un patient..">
    </div>
    <button class="action-btn">Nouvelle Consultation</button>
    <div class="topbar-right">
      <button class="icon-btn">
        <svg viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
        <span class="notif-dot"></span>
      </button>
      <button class="icon-btn">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93A10 10 0 0 0 4.93 19.07M4.93 4.93a10 10 0 0 0 14.14 14.14"/></svg>
      </button>
      <div class="user-chip">
        <div class="user-avatar"><img src="image/image2.png" alt="Avatar"></div>
        <span class="user-name">Dr. Slimane</span>
      </div>
    </div>
  </header>

  <!-- PAGE -->
  <div class="page">
    <div class="col-main">

      <!-- WELCOME -->
      <div class="welcome">
        <h1>Bonjour, {{ $medecin->name ?? 'Docteur' }}</h1>
        <p>Voici un aperçu de votre journée à la clinique CHIFAA.</p>
      </div>

      <!-- STATS -->
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-top">
            <div class="stat-icon">
              <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <span class="stat-badge green">+12% vs hier</span>
          </div>
          <div class="stat-label">Patients du Jour</div>
          <div class="stat-value">{{ count($patients) ?? 0 }}</div>
        </div>

        <div class="stat-card">
          <div class="stat-top">
            <div class="stat-icon green">
              <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            </div>
            <span class="stat-badge blue">80% rempli</span>
          </div>
          <div class="stat-label">Rendez-vous Confirmés</div>
          <div class="stat-value">{{ count($rendezVous) ?? 0 }}</div>
        </div>

        <div class="stat-card">
          <div class="stat-top">
            <div class="stat-icon orange">
              <svg viewBox="0 0 24 24"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            </div>
            <span class="stat-badge gray">4 en attente</span>
          </div>
          <div class="stat-label">Consultations Terminées</div>
          <div class="stat-value">14</div>
        </div>

        <div class="stat-card">
          <div class="stat-top">
            <div class="stat-icon red">
              <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><line x1="9" y1="15" x2="15" y2="15"/></svg>
            </div>
            <span class="stat-badge red">Urgent</span>
          </div>
          <div class="stat-label">Dossiers à Réviser</div>
          <div class="stat-value">3</div>
        </div>
      </div>

      <!-- QUICK ACTIONS -->
      <div class="quick-actions">
        <div class="action-card filled">
          <div class="action-icon">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
          </div>
          <div class="action-text">
            <h3>Nouvelle Consultation</h3>
            <p>Ouvrir un dossier médical</p>
          </div>
        </div>
        <div class="action-card">
          <div class="action-icon">
            <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
          </div>
          <div class="action-text">
            <h3>Prescription</h3>
            <p>Générer une ordonnance</p>
          </div>
        </div>
      </div>

      <!-- APPOINTMENTS -->
      <div class="appt-card">
        <div class="appt-header">
          <div class="appt-title">Prochains Rendez-vous</div>
          <a class="see-all" href="#">Voir tout</a>
        </div>

        <div class="appt-item">
          <div class="appt-avatar av-kb">KB</div>
          <div class="appt-info">
            <div class="appt-name">Karim Benali</div>
            <div class="appt-motif">Contrôle Post-opératoire</div>
          </div>
          <div class="appt-right">
            <div class="appt-time">09:30</div>
            <span class="badge badge-blue">Confirmé</span>
          </div>
        </div>

        <div class="appt-item">
          <div class="appt-avatar av-sm">SM</div>
          <div class="appt-info">
            <div class="appt-name">Sara Mansouri</div>
            <div class="appt-motif">Première Consultation</div>
          </div>
          <div class="appt-right">
            <div class="appt-time">10:15</div>
            <span class="badge badge-orange">En attente</span>
          </div>
        </div>

        <div class="appt-item">
          <div class="appt-avatar av-yh">YH</div>
          <div class="appt-info">
            <div class="appt-name">Yacine Hamidi</div>
            <div class="appt-motif">Examen Annuel</div>
          </div>
          <div class="appt-right">
            <div class="appt-time">11:00</div>
            <span class="badge badge-blue">Confirmé</span>
          </div>
        </div>
      </div>

    </div><!-- /col-main -->

    <!-- RIGHT COL -->
    <div class="col-right">

      <!-- CALENDAR -->
      <div class="cal-card">
        <div class="cal-header">
          <div class="cal-month">Juin 2026</div>
          <div class="cal-nav">
            <button class="cal-arrow"><svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg></button>
            <button class="cal-arrow"><svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg></button>
          </div>
        </div>
        <table class="cal-grid">
          <thead>
            <tr>
              <th>L</th><th>M</th><th>M</th><th>J</th><th>V</th><th>S</th><th>D</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>25</td><td>26</td><td>27</td><td>28</td><td>29</td><td>30</td><td>1</td>
            </tr>
            <tr>
              <td>2</td><td>3</td><td>4</td><td class="today has-dot">5</td><td>6</td><td>7</td><td>8</td>
            </tr>
            <tr>
              <td>9</td><td class="has-dot">10</td><td>11</td><td>12</td><td class="has-dot">13</td><td>14</td><td>15</td>
            </tr>
            <tr>
              <td>16</td><td>17</td><td>18</td><td class="has-dot">19</td><td>20</td><td>21</td><td>22</td>
            </tr>
            <tr>
              <td>23</td><td>24</td><td>25</td><td>26</td><td>27</td><td>28</td><td>29</td>
            </tr>
            <tr>
              <td>30</td><td>31</td><td></td><td></td><td></td><td></td><td></td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- STATS SEMAINE -->
      <div class="stats-week-card">
        <h3>Statistiques de la semaine</h3>
        <p>Vous avez traité 15% de patients de plus que la semaine dernière.</p>
        <div class="bar-chart">
          <div class="bar-wrap">
            <div class="bar" style="height:45%"></div>
            <div class="bar-label">L</div>
          </div>
          <div class="bar-wrap">
            <div class="bar" style="height:60%"></div>
            <div class="bar-label">M</div>
          </div>
          <div class="bar-wrap">
            <div class="bar" style="height:38%"></div>
            <div class="bar-label">M</div>
          </div>
          <div class="bar-wrap">
            <div class="bar" style="height:72%"></div>
            <div class="bar-label">J</div>
          </div>
          <div class="bar-wrap">
            <div class="bar active" style="height:90%"></div>
            <div class="bar-label">V</div>
          </div>
          <div class="bar-wrap">
            <div class="bar" style="height:55%"></div>
            <div class="bar-label">S</div>
          </div>
          <div class="bar-wrap">
            <div class="bar" style="height:30%"></div>
            <div class="bar-label">D</div>
          </div>
        </div>
      </div>

      <!-- DOSSIERS À FINALISER -->
      <div class="dossier-card">
        <div class="dossier-header">
          <div class="dossier-title">Dossiers à Finaliser</div>
          <button class="fab-sm">+</button>
        </div>
        <div class="dossier-item">
          <div class="dot-red"></div>
          <div>
            <div class="dossier-name">Rapport d'analyse – Mme. Durand</div>
            <div class="dossier-sub">Dû depuis 2 jours</div>
          </div>
        </div>
        <div class="dossier-item">
          <div class="dot-red"></div>
          <div>
            <div class="dossier-name">Validation Labo – Mr. Kassimi</div>
            <div class="dossier-sub">Arrivé ce matin</div>
          </div>
        </div>
      </div>

    </div><!-- /col-right -->
  </div><!-- /page -->

</div><!-- /wrapper -->

<!-- FOOTER -->


</body>
</html>
