<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CHIFAA – Patient Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=DM+Serif+Display&display=swap" rel="stylesheet">

<!-- React + Babel CDN -->
<script src="https://unpkg.com/react@18/umd/react.development.js" crossorigin></script>
<script src="https://unpkg.com/react-dom@18/umd/react-dom.development.js" crossorigin></script>
<script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>

<style>
  :root {
    --bg:           #f0f2f7;
    --sidebar-bg:   #ffffff;
    --card:         #ffffff;
    --navy:         #1a2540;
    --accent:       #2563eb;
    --accent-light: #eff4ff;
    --green:        #22c55e;
    --orange:       #f97316;
    --red:          #ef4444;
    --amber:        #f59e0b;
    --text:         #1e293b;
    --muted:        #64748b;
    --border:       #e2e8f0;
    --sky:          #e0f2fe;
    --radius:       14px;
    --radius-sm:    8px;
    --shadow:       0 2px 14px rgba(30,41,59,0.07);
    --shadow-lg:    0 8px 32px rgba(30,41,59,0.12);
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

  /* ═══ SIDEBAR ═══ */
  .sidebar {
    width: 210px; min-height: 100vh;
    background: var(--sidebar-bg);
    display: flex; flex-direction: column;
    padding: 28px 0 24px;
    border-right: 1px solid var(--border);
    position: fixed; top: 0; left: 0; z-index: 10;
    animation: slideRight 0.45s ease both;
  }
  .logo { padding: 0 22px 20px; border-bottom: 1px solid var(--border); margin-bottom: 16px; }
  .logo h2 { font-family: 'DM Serif Display', serif; font-size: 22px; font-weight: 400; color: var(--navy); }
  .logo span { font-size: 10px; font-weight: 600; letter-spacing: 0.12em; color: var(--muted); text-transform: uppercase; }
  .sidebar-profile {
    display: flex; align-items: center; gap: 11px;
    padding: 12px 22px 18px;
    border-bottom: 1px solid var(--border); margin-bottom: 10px;
  }
  .profile-avatar img { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; }
  .profile-name { font-size: 13px; font-weight: 600; color: var(--text); }
  .profile-role { font-size: 11px; color: var(--muted); margin-top: 1px; }
  .nav { flex: 1; display: flex; flex-direction: column; gap: 2px; padding: 0 12px; }
  .nav-section { font-size: 10px; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: var(--muted); padding: 8px 10px 4px; }
  .nav-item {
    display: flex; align-items: center; gap: 10px;
    padding: 10px 12px; border-radius: var(--radius-sm);
    color: var(--muted); font-size: 13.5px; font-weight: 500;
    cursor: pointer; transition: all 0.18s; text-decoration: none;
    border: none; background: transparent; font-family: 'DM Sans', sans-serif; width: 100%;
  }
  .nav-item:hover { background: var(--bg); color: var(--text); }
  .nav-item.active { background: var(--accent-light); color: var(--accent); font-weight: 600; }
  .nav-item svg { width: 17px; height: 17px; stroke: currentColor; fill: none; stroke-width: 1.8; flex-shrink: 0; }
  .nav-item.logout { color: #ef4444; }
  .nav-item.logout:hover { background: #fef2f2; }
  .nav-bottom { padding: 12px; border-top: 1px solid var(--border); margin-top: auto; display: flex; flex-direction: column; gap: 2px; }

  /* ═══ WRAPPER ═══ */
  .wrapper { margin-left: 210px; flex: 1; display: flex; flex-direction: column; }

  /* ═══ TOPBAR ═══ */
  .topbar {
    background: #fff; border-bottom: 1px solid var(--border);
    padding: 13px 30px; display: flex; align-items: center; gap: 14px;
    position: sticky; top: 0; z-index: 5;
    animation: slideDown 0.4s ease both;
  }
  .search {
    display: flex; align-items: center; gap: 9px;
    background: var(--bg); border: 1px solid var(--border);
    border-radius: 10px; padding: 9px 14px; width: 300px;
    transition: border-color 0.2s, box-shadow 0.2s;
  }
  .search:focus-within { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(37,99,235,0.08); }
  .search svg { width: 15px; height: 15px; stroke: var(--muted); fill: none; stroke-width: 2; flex-shrink: 0; }
  .search input { background: none; border: none; outline: none; font-family: inherit; font-size: 13px; color: var(--text); width: 100%; }
  .search input::placeholder { color: var(--muted); }
  .topbar-right { margin-left: auto; display: flex; align-items: center; gap: 12px; }
  .icon-btn {
    width: 36px; height: 36px; border-radius: 9px; border: 1px solid var(--border);
    background: #fff; cursor: pointer; display: flex; align-items: center; justify-content: center;
    position: relative; transition: background 0.15s;
  }
  .icon-btn:hover { background: var(--bg); }
  .icon-btn svg { width: 17px; height: 17px; stroke: var(--muted); fill: none; stroke-width: 1.8; }
  .notif-dot { position: absolute; top: 7px; right: 7px; width: 7px; height: 7px; border-radius: 50%; background: var(--red); border: 1.5px solid #fff; }
  .user-chip { display: flex; align-items: center; gap: 9px; cursor: pointer; }
  .user-avatar img { width: 34px; height: 34px; border-radius: 50%; object-fit: cover; }
  .user-name { font-size: 13.5px; font-weight: 600; color: var(--text); }

  /* ═══ PAGE GRID ═══ */
  .page { display: grid; grid-template-columns: 1fr 280px; gap: 0; flex: 1; }
  .col-main { padding: 28px 22px 28px 30px; display: flex; flex-direction: column; gap: 20px; }
  .col-right { padding: 28px 30px 28px 0; display: flex; flex-direction: column; gap: 16px; }

  /* ═══ GREETING ═══ */
  .greeting { animation: fadeUp 0.45s ease 0.05s both; }
  .greeting h1 { font-family: 'DM Serif Display', serif; font-size: 30px; font-weight: 400; color: var(--accent); margin-bottom: 4px; }
  .greeting p { font-size: 13.5px; color: var(--muted); }

  /* ═══ STATS ═══ */
  .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; animation: fadeUp 0.45s ease 0.1s both; }
  .stat-card {
    background: var(--card); border-radius: var(--radius); padding: 18px 20px 16px;
    box-shadow: var(--shadow); display: flex; align-items: center; gap: 14px;
    transition: transform 0.2s, box-shadow 0.2s;
  }
  .stat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-lg); }
  .stat-icon { width: 42px; height: 42px; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
  .si-blue  { background: #eff6ff; } .si-blue svg  { stroke: #2563eb; }
  .si-green { background: #f0fdf4; } .si-green svg { stroke: #16a34a; }
  .si-amber { background: #fffbeb; } .si-amber svg { stroke: #d97706; }
  .si-red   { background: #fff1f2; } .si-red svg   { stroke: #e11d48; }
  .stat-icon svg { width: 20px; height: 20px; fill: none; stroke-width: 1.8; }
  .stat-info strong { font-size: 22px; font-weight: 700; font-family: 'DM Serif Display', serif; color: var(--navy); display: block; line-height: 1; }
  .stat-info span   { font-size: 11.5px; color: var(--muted); margin-top: 3px; display: block; }

  /* ═══ BOOKING ═══ */
  .booking-card { background: var(--card); border-radius: var(--radius); box-shadow: var(--shadow); padding: 22px 24px; animation: fadeUp 0.45s ease 0.15s both; }
  .section-label { font-size: 11px; font-weight: 700; letter-spacing: 0.09em; text-transform: uppercase; color: var(--muted); margin-bottom: 18px; }
  .fields { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 14px; margin-bottom: 18px; }
  .field label { font-size: 12px; color: var(--muted); font-weight: 500; display: block; margin-bottom: 6px; }
  .field select, .field input[type="date"] {
    width: 100%; padding: 10px 12px; border: 1px solid var(--border);
    border-radius: var(--radius-sm); font-family: inherit; font-size: 13px;
    color: var(--text); background: var(--bg); outline: none; appearance: none;
    transition: border-color 0.2s, box-shadow 0.2s;
  }
  .field select:focus, .field input[type="date"]:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(37,99,235,0.08); }
  .btn-check {
    width: 100%; padding: 14px; background: var(--navy); color: #fff;
    border: none; border-radius: 10px; font-family: inherit; font-size: 13px;
    font-weight: 700; cursor: pointer; transition: background 0.2s, transform 0.15s;
    display: flex; align-items: center; justify-content: center; gap: 8px;
  }
  .btn-check:hover { background: #243d5e; transform: translateY(-1px); }
  .btn-check:disabled { opacity: 0.7; cursor: not-allowed; transform: none; }

  /* ═══ APPOINTMENTS ═══ */
  .appt-card { background: var(--card); border-radius: var(--radius); box-shadow: var(--shadow); overflow: hidden; animation: fadeUp 0.45s ease 0.2s both; }
  .card-header { display: flex; align-items: center; justify-content: space-between; padding: 16px 22px; border-bottom: 1px solid var(--border); }
  .card-title { font-size: 11px; font-weight: 700; letter-spacing: 0.09em; text-transform: uppercase; color: var(--muted); }
  .see-all { font-size: 13px; font-weight: 600; color: var(--accent); cursor: pointer; text-decoration: none; transition: opacity 0.15s; }
  .see-all:hover { opacity: 0.7; }
  .appt-item {
    display: flex; align-items: center; gap: 16px; padding: 14px 22px;
    border-bottom: 1px solid var(--border); transition: background 0.15s; cursor: pointer;
  }
  .appt-item:last-child { border-bottom: none; }
  .appt-item:hover { background: var(--accent-light); }
  .date-badge { width: 50px; text-align: center; background: var(--sky); border-radius: var(--radius-sm); padding: 7px 4px; flex-shrink: 0; }
  .date-badge .month { font-size: 10px; font-weight: 700; color: var(--accent); text-transform: uppercase; }
  .date-badge .day   { font-size: 22px; font-weight: 800; font-family: 'DM Serif Display', serif; color: var(--navy); line-height: 1.1; }
  .appt-info { flex: 1; }
  .appt-name { font-size: 14px; font-weight: 600; color: var(--text); display: flex; align-items: center; gap: 8px; margin-bottom: 3px; }
  .appt-sub  { font-size: 12px; color: var(--muted); }
  .badge { display: inline-flex; align-items: center; padding: 3px 9px; border-radius: 20px; font-size: 11px; font-weight: 600; }
  .badge-green  { background: #dcfce7; color: #166534; }
  .badge-yellow { background: #fef9c3; color: #854d0e; }
  .badge-blue   { background: #dbeafe; color: #1d4ed8; }
  .appt-action { width: 36px; height: 36px; border-radius: 50%; border: 1px solid var(--border); background: transparent; display: flex; align-items: center; justify-content: center; cursor: pointer; flex-shrink: 0; transition: all 0.2s; }
  .appt-action svg { width: 16px; height: 16px; stroke: var(--muted); fill: none; stroke-width: 1.8; }
  .appt-action:hover { background: var(--sky); border-color: var(--accent); }
  .appt-action:hover svg { stroke: var(--accent); }

  /* ═══ ARTICLES ═══ */
  .articles-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; animation: fadeUp 0.45s ease 0.3s both; }
  .article-card { background: var(--card); border-radius: var(--radius); box-shadow: var(--shadow); overflow: hidden; cursor: pointer; transition: transform 0.2s, box-shadow 0.2s; }
  .article-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-lg); }
  .article-img { height: 90px; overflow: hidden; display: flex; align-items: center; justify-content: center; }
  .article-img img { width: 100%; height: 100%; object-fit: cover; }
  .art-1 { background: linear-gradient(135deg, #bfdbfe, #e0f2fe); }
  .art-2 { background: linear-gradient(135deg, #d1fae5, #a7f3d0); }
  .art-3 { background: linear-gradient(135deg, #fde68a, #fef3c7); }
  .article-body { padding: 13px 16px; }
  .article-tag   { font-size: 11px; font-weight: 700; color: var(--accent); margin-bottom: 4px; }
  .article-title { font-size: 13px; color: var(--text); line-height: 1.45; font-weight: 500; }

  /* ═══ HEALTH CARD ═══ */
  .health-card {
    background: linear-gradient(145deg, var(--navy) 0%, #1e3f6e 100%);
    border-radius: var(--radius); padding: 22px 20px; color: #fff;
    position: relative; overflow: hidden; box-shadow: var(--shadow-lg);
    animation: fadeUp 0.45s ease 0.1s both;
  }
  .health-card::before { content: ''; position: absolute; right: -30px; top: -30px; width: 140px; height: 140px; border-radius: 50%; background: rgba(14,165,233,0.12); }
  .health-card::after  { content: ''; position: absolute; right: 20px; bottom: -20px; width: 90px; height: 90px; border-radius: 50%; background: rgba(14,165,233,0.08); }
  .health-tag    { font-size: 10px; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: #bfdbfe; margin-bottom: 6px; position: relative; z-index: 1; }
  .health-status { font-family: 'DM Serif Display', serif; font-size: 38px; font-weight: 400; margin-bottom: 4px; position: relative; z-index: 1; }
  .health-sub    { font-size: 12px; color: #bfdbfe; margin-bottom: 18px; position: relative; z-index: 1; display: flex; align-items: center; gap: 6px; }
  .pulse-dot     { width: 7px; height: 7px; border-radius: 50%; background: #4ade80; flex-shrink: 0; animation: pulseDot 2s ease infinite; }
  @keyframes pulseDot { 0%,100%{ opacity:1; } 50%{ opacity:0.4; } }
  .health-link { font-size: 12.5px; color: #7dd3fc; cursor: pointer; position: relative; z-index: 1; display: inline-flex; align-items: center; gap: 5px; transition: opacity 0.2s; background: none; border: none; font-family: inherit; }
  .health-link:hover { opacity: 0.7; }
  .health-link svg { width: 13px; height: 13px; stroke: #7dd3fc; fill: none; stroke-width: 2; }
  .health-shield { position: absolute; right: 16px; bottom: 14px; font-size: 54px; color: rgba(255,255,255,0.06); z-index: 0; }

  /* ═══ PRESCRIPTIONS ═══ */
  .presc-card { background: var(--card); border-radius: var(--radius); box-shadow: var(--shadow); overflow: hidden; animation: fadeUp 0.45s ease 0.2s both; }
  .presc-item { display: flex; align-items: center; gap: 12px; padding: 13px 18px; border-bottom: 1px solid var(--border); transition: background 0.15s; cursor: pointer; }
  .presc-item:last-child { border-bottom: none; }
  .presc-item:hover { background: var(--bg); }
  .presc-icon { width: 36px; height: 36px; border-radius: 9px; background: var(--accent-light); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
  .presc-icon svg { width: 18px; height: 18px; stroke: var(--accent); fill: none; stroke-width: 1.8; }
  .presc-info { flex: 1; }
  .presc-name { font-size: 13.5px; font-weight: 600; color: var(--text); }
  .presc-sub  { font-size: 11.5px; color: var(--muted); margin-top: 2px; }
  .dl-btn { width: 30px; height: 30px; border-radius: 7px; border: 1px solid var(--border); background: #fff; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s; }
  .dl-btn svg { width: 14px; height: 14px; stroke: var(--muted); fill: none; stroke-width: 2; }
  .dl-btn:hover { background: var(--sky); border-color: var(--accent); }
  .dl-btn:hover svg { stroke: var(--accent); }
  .see-all-row { padding: 12px 18px; text-align: center; font-size: 13px; font-weight: 600; color: var(--accent); cursor: pointer; border-top: 1px solid var(--border); transition: background 0.15s; }
  .see-all-row:hover { background: var(--accent-light); }

  /* ═══ TOAST ═══ */
  .toast {
    position: fixed; bottom: 24px; right: 24px; z-index: 999;
    background: var(--navy); color: #fff;
    padding: 14px 20px; border-radius: 12px;
    font-size: 13px; font-weight: 500;
    box-shadow: var(--shadow-lg);
    display: flex; align-items: center; gap: 10px;
    animation: toastIn 0.3s ease both;
  }
  .toast.success { background: #166534; }
  .toast.error   { background: #b91c1c; }
  @keyframes toastIn { from { opacity:0; transform: translateY(12px); } to { opacity:1; transform: translateY(0); } }

  /* ═══ ANIMATIONS ═══ */
  @keyframes slideRight { from { opacity:0; transform:translateX(-16px); } to { opacity:1; transform:translateX(0); } }
  @keyframes slideDown  { from { opacity:0; transform:translateY(-10px);  } to { opacity:1; transform:translateY(0); } }
  @keyframes fadeUp     { from { opacity:0; transform:translateY(14px);   } to { opacity:1; transform:translateY(0); } }
</style>
</head>
<body>

<!-- ═══ SIDEBAR (HTML statique) ═══ -->
<aside class="sidebar">
  <div class="logo">
    <h2>CHIFAA</h2>
    <span>Patient Dashboard</span>
  </div>
  <div class="sidebar-profile">
    <div class="profile-avatar"><img src="image/image13.jpg" alt="Avatar"></div>
    <div>
      <div class="profile-name">{{ $patient->name ?? 'Karim Lahlou' }}</div>
      <div class="profile-role">Patient</div>
    </div>
  </div>
  <nav class="nav">
    <div class="nav-section">Menu</div>
    <a class="nav-item active" href="#">
      <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
      Mon Aperçu
    </a>
    <a class="nav-item" href="#">
      <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
      Mes Rendez-vous
    </a>
    <a class="nav-item" href="#">
      <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
      Consultations
    </a>
    <a class="nav-item" href="#">
      <svg viewBox="0 0 24 24"><path d="M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2v-4M9 21H5a2 2 0 0 1-2-2v-4m0 0h18"/></svg>
      Prescriptions
    </a>
    <div class="nav-section" style="margin-top:10px;">Compte</div>
    <a class="nav-item" href="#">
      <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93A10 10 0 0 0 4.93 19.07M4.93 4.93a10 10 0 0 0 14.14 14.14"/></svg>
      Settings
    </a>
  </nav>
  <div class="nav-bottom">
    <form method="POST" action="{{ route('logout') }}" style="width:100%;">
      @csrf
      <button type="submit" class="nav-item logout" style="width:100%;text-align:left;border:none;background:none;padding-left:16px;cursor:pointer;">
        <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        Déconnexion
      </button>
    </form>
  </div>
</aside>

<!-- ═══ WRAPPER ═══ -->
<div class="wrapper">

  <!-- TOPBAR (HTML statique) -->
  <header class="topbar">
    <div class="search">
      <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      <input type="text" placeholder="Rechercher un médecin, un dossier...">
    </div>
    <div class="topbar-right">
      <button class="icon-btn">
        <svg viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
        <span class="notif-dot"></span>
      </button>
      <button class="icon-btn">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93A10 10 0 0 0 4.93 19.07M4.93 4.93a10 10 0 0 0 14.14 14.14"/></svg>
      </button>
      <div class="user-chip">
        <div class="user-avatar"><img src="image/image13.jpg" alt="{{ $patient->name ?? 'Avatar' }}"></div>
        <span class="user-name">{{ $patient->name ?? 'Karim Lahlou' }}</span>
      </div>
    </div>
  </header>

  <!-- ═══ Conteneur React ═══ -->
  <div id="dashboard-root"></div>

</div><!-- /wrapper -->

<!-- ══════════════════════════════════════════════
     COMPOSANT REACT – Dashboard Patient CHIFAA
     ══════════════════════════════════════════════ -->
<script type="text/babel">
  const { useState } = React;

  /* ══ Données statiques ══ */
  const STATS = [
    { value: '3',   label: 'Rendez-vous',  iconClass: 'si-blue',
      icon: <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg> },
    { value: '98%', label: 'Santé globale', iconClass: 'si-green',
      icon: <svg viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg> },
    { value: '2',   label: 'Prescriptions', iconClass: 'si-amber',
      icon: <svg viewBox="0 0 24 24"><path d="M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2v-4M9 21H5a2 2 0 0 1-2-2v-4m0 0h18"/></svg> },
    { value: '5',   label: 'Consultations', iconClass: 'si-red',
      icon: <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg> },
  ];

  const APPOINTMENTS = [
    { month: 'OCT', day: '12', name: 'Dr. Sofia Benali',  badge: { text: 'Vidéo',      cls: 'badge-green'  }, sub: 'Cardiologie – 14:30',
      actionIcon: <svg viewBox="0 0 24 24"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2"/></svg> },
    { month: 'OCT', day: '25', name: 'Dr. Ahmed Mansour', badge: { text: 'Présentiel',  cls: 'badge-yellow' }, sub: 'Suivi Général – 09:00',
      actionIcon: <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg> },
    { month: 'NOV', day: '03', name: 'Dr. Karim Tahri',   badge: { text: 'Confirmé',    cls: 'badge-blue'   }, sub: 'Dermatologie – 11:15',
      actionIcon: <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/></svg> },
  ];

  const ARTICLES = [
    { tag: 'Bien-être',  title: '5 astuces pour améliorer votre sommeil.', imgSrc: 'image/Bien.png',       artClass: 'art-1' },
    { tag: 'Prévention', title: 'Les bienfaits du yoga pour le dos.',       imgSrc: 'image/Prévention.png', artClass: 'art-2' },
    { tag: 'Nutrition',  title: 'Hydratation : Pourquoi c\'est crucial ?',  imgSrc: 'image/Nutrition.png',  artClass: 'art-3' },
  ];

  const PRESCRIPTIONS = [
    { name: 'Amoxicilline 500mg', sub: '2 par jour – Exp. Nov 2025',
      icon: <svg viewBox="0 0 24 24"><path d="M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2v-4M9 21H5a2 2 0 0 1-2-2v-4m0 0h18"/></svg> },
    { name: 'Sirop contre la toux', sub: 'Le soir – Terminé',
      icon: <svg viewBox="0 0 24 24"><path d="M10 2v7.31"/><path d="M14 9.3V1.99"/><path d="M8.5 2h7"/><path d="M14 9.3a6.5 6.5 0 1 1-4 0"/></svg> },
  ];

  /* ══ Toast ══ */
  function Toast({ msg, type, onClose }) {
    React.useEffect(() => {
      const t = setTimeout(onClose, 3000);
      return () => clearTimeout(t);
    }, []);
    return (
      <div className={`toast ${type}`}>
        <svg viewBox="0 0 24 24" style=@{{width:16,height:16,stroke:'#fff',fill:'none',strokeWidth:2,flexShrink:0}}>
          {type === 'success'
            ? <polyline points="20 6 9 17 4 12"/>
            : <><line x1="12" y1="8" x2="12" y2="12"/><circle cx="12" cy="16" r="0.5" fill="#fff"/></>}
        </svg>
        {msg}
      </div>
    );
  }

  /* ══ Booking Form ══ */
  const MEDICINS = @json($medecins->map(fn($med) => 'Dr. '.$med->nom.' '.$med->prenom));

  function BookingForm({ onToast }) {
    const [specialite, setSpecialite] = useState('Médecine Générale');
    const [praticien,  setPraticien]  = useState(MEDICINS.length ? MEDICINS[0] : '');
    const [date,       setDate]       = useState('');
    const [loading,    setLoading]    = useState(false);

    const handleCheck = async () => {
      if (!date) { onToast('Veuillez sélectionner une date.', 'error'); return; }
      setLoading(true);
      try {
        /* Appel PHP backend */
        const res  = await fetch('disponibilites.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ specialite, praticien, date }),
        });
        const data = await res.json();
        onToast(data.message || 'Créneaux disponibles trouvés !', data.success ? 'success' : 'error');
      } catch {
        onToast('Impossible de contacter le serveur.', 'error');
      } finally {
        setLoading(false);
      }
    };

    return (
      <div className="booking-card">
        <div className="section-label">Réserver un nouveau rendez-vous</div>
        <div className="fields">
          <div className="field">
            <label>Spécialité</label>
            <select value={specialite} onChange={e => setSpecialite(e.target.value)}>
              <option>Médecine Générale</option>
              <option>Cardiologie</option>
              <option>Dermatologie</option>
              <option>Pédiatrie</option>
              <option>Neurologie</option>
            </select>
          </div>
          <div className="field">
            <label>Praticien</label>
            <select value={praticien} onChange={e => setPraticien(e.target.value)}>
              {MEDICINS.map((doc, index) => (
                <option key={index} value={doc}>{doc}</option>
              ))}
            </select>
          </div>
          <div className="field">
            <label>Date Préférée</label>
            <input type="date" value={date} onChange={e => setDate(e.target.value)} />
          </div>
        </div>
        <button className="btn-check" onClick={handleCheck} disabled={loading}>
          {loading
            ? <><svg viewBox="0 0 24 24" style=@{{width:16,height:16,stroke:'#fff',fill:'none',strokeWidth:2,animation:'spin 1s linear infinite'}}><circle cx="12" cy="12" r="9" strokeDasharray="28 56"/></svg> Vérification...</>
            : <>Vérifier les Disponibilités</>
          }
        </button>
      </div>
    );
  }

  /* ══ Composant Principal ══ */
  function Dashboard() {
    const [toast, setToast] = useState(null);

    const showToast = (msg, type = 'success') => setToast({ msg, type });

    return (
      <>
        <div className="page">
          {/* COL MAIN */}
          <div className="col-main">

            {/* Greeting */}
            <div className="greeting">
              <h1>Bonjour, {{ $patient->name ?? 'Karim' }} !</h1>
              <p>Prêt pour votre prochaine étape vers le bien-être ?</p>
            </div>

            {/* Stats */}
            <div className="stats-grid">
              {STATS.map((s, i) => (
                <div className="stat-card" key={i}>
                  <div className={`stat-icon ${s.iconClass}`}>{s.icon}</div>
                  <div className="stat-info">
                    <strong>{s.value}</strong>
                    <span>{s.label}</span>
                  </div>
                </div>
              ))}
            </div>

            {/* Booking */}
            <BookingForm onToast={showToast} />

            {/* Appointments */}
            <div className="appt-card">
              <div className="card-header">
                <div className="card-title">Prochaines Consultations</div>
                <a className="see-all" href="#">Voir tout</a>
              </div>
              {APPOINTMENTS.map((a, i) => (
                <div className="appt-item" key={i}>
                  <div className="date-badge">
                    <div className="month">{a.month}</div>
                    <div className="day">{a.day}</div>
                  </div>
                  <div className="appt-info">
                    <div className="appt-name">
                      {a.name}
                      <span className={`badge ${a.badge.cls}`}>{a.badge.text}</span>
                    </div>
                    <div className="appt-sub">{a.sub}</div>
                  </div>
                  <button className="appt-action">{a.actionIcon}</button>
                </div>
              ))}
            </div>

            {/* Articles */}
            <div className="articles-row">
              {ARTICLES.map((art, i) => (
                <div className="article-card" key={i}>
                  <div className={`article-img ${art.artClass}`}>
                    <img src={art.imgSrc} alt={art.tag} />
                  </div>
                  <div className="article-body">
                    <div className="article-tag">{art.tag}</div>
                    <div className="article-title">{art.title}</div>
                  </div>
                </div>
              ))}
            </div>

          </div>{/* /col-main */}

          {/* COL RIGHT */}
          <div className="col-right">

            {/* Health Card */}
            <div className="health-card">
              <div className="health-tag">Statut Santé</div>
              <div className="health-status">Parfait</div>
              <div className="health-sub">
                <span className="pulse-dot"></span>
                Dernier check-up : Il y a 2 semaines
              </div>
              <button className="health-link">
                Voir les détails
                <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
              </button>
              <div className="health-shield">🛡</div>
            </div>

            {/* Prescriptions */}
            <div className="presc-card">
              <div className="card-header" style=@{{padding:'14px 18px'}}>
                <div className="card-title">Dernières Prescriptions</div>
              </div>
              {PRESCRIPTIONS.map((p, i) => (
                <div className="presc-item" key={i}>
                  <div className="presc-icon">{p.icon}</div>
                  <div className="presc-info">
                    <div className="presc-name">{p.name}</div>
                    <div className="presc-sub">{p.sub}</div>
                  </div>
                  <button className="dl-btn" title="Télécharger" onClick={() => showToast(`Téléchargement de ${p.name}…`)}>
                    <svg viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                  </button>
                </div>
              ))}
              <div className="see-all-row">Voir tout l'historique →</div>
            </div>

          </div>{/* /col-right */}
        </div>

        {/* Toast */}
        {toast && <Toast msg={toast.msg} type={toast.type} onClose={() => setToast(null)} />}

        <style>{`@keyframes spin { to { transform: rotate(360deg); } }`}</style>
      </>
    );
  }

  /* ══ Montage React ══ */
  const root = ReactDOM.createRoot(document.getElementById('dashboard-root'));
  root.render(<Dashboard />);
</script>

</body>
</html>
