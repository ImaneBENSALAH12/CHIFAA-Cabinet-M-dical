<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CHIFAA Admin – Clinical Management</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=DM+Serif+Display&display=swap" rel="stylesheet">
<style>
  :root {
    --bg: #f0f2f7;
    --sidebar-bg: #ffffff;
    --card: #ffffff;
    --navy: #1a2540;
    --navy-dark: #111827;
    --accent: #2563eb;
    --accent-light: #eff4ff;
    --accent2: #0ea5e9;
    --green: #22c55e;
    --orange: #f97316;
    --red: #ef4444;
    --text: #1e293b;
    --muted: #64748b;
    --border: #e2e8f0;
    --badge-green: #dcfce7;
    --badge-orange: #fff7ed;
    --badge-blue: #dbeafe;
    --badge-gray: #f1f5f9;
    --radius: 14px;
    --radius-sm: 8px;
    --shadow: 0 2px 16px rgba(30,41,59,0.07);
    --shadow-lg: 0 8px 32px rgba(30,41,59,0.13);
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
    animation: fadeSlideRight 0.5s ease both;
  }

  .logo {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 0 22px 28px;
  }

  .logo-icon {
    width: 40px; height: 40px;
    background: var(--navy);
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
  }

  .logo-icon svg { width: 22px; height: 22px; fill: #fff; }

  .logo-text h2 {
    font-family: 'DM Serif Display', serif;
    font-size: 18px;
    font-weight: 400;
    color: var(--navy);
    line-height: 1.1;
  }

  .logo-text span {
    font-size: 11px;
    color: var(--muted);
    font-weight: 400;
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
    transition: all 0.2s;
    text-decoration: none;
  }

  .nav-item:hover { background: var(--bg); color: var(--text); }
  .nav-item.active { background: var(--navy); color: #fff; }
  .nav-item.active svg { stroke: #fff; }

  .nav-item svg {
    width: 18px; height: 18px;
    stroke: currentColor;
    fill: none;
    stroke-width: 1.8;
    flex-shrink: 0;
  }

  .nav-bottom { padding: 12px; border-top: 1px solid var(--border); margin-top: auto; display: flex; flex-direction: column; gap: 2px; }

  /* ── MAIN ── */
  .main {
    margin-left: 210px;
    flex: 1;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
  }

  /* ── TOPBAR ── */
  .topbar {
    background: #fff;
    border-bottom: 1px solid var(--border);
    padding: 14px 28px;
    display: flex;
    align-items: center;
    gap: 16px;
    position: sticky;
    top: 0;
    z-index: 5;
    animation: fadeDown 0.4s ease both;
  }

  .search {
    display: flex;
    align-items: center;
    gap: 10px;
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 9px 14px;
    flex: 1;
    max-width: 400px;
    transition: border-color 0.2s, box-shadow 0.2s;
  }

  .search:focus-within {
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(37,99,235,0.08);
  }

  .search input {
    background: none;
    border: none;
    outline: none;
    font-family: inherit;
    font-size: 13.5px;
    color: var(--text);
    width: 100%;
  }

  .search input::placeholder { color: var(--muted); }

  .search svg { width: 16px; height: 16px; stroke: var(--muted); fill: none; stroke-width: 2; flex-shrink: 0; }

  .topbar-right { margin-left: auto; display: flex; align-items: center; gap: 12px; }

  .icon-btn {
    width: 38px; height: 38px;
    border-radius: 10px;
    border: 1px solid var(--border);
    background: #fff;
    cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    transition: background 0.2s;
  }

  .icon-btn:hover { background: var(--bg); }
  .icon-btn svg { width: 18px; height: 18px; stroke: var(--muted); fill: none; stroke-width: 1.8; }

  .user-chip {
    display: flex;
    align-items: center;
    gap: 10px;
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 6px 12px 6px 6px;
    cursor: pointer;
  }

  .user-avatar img{
    width: 32px; height: 32px;
    border-radius: 50%;
    background: linear-gradient(135deg, #6366f1, #2563eb);
    display: flex; align-items: center; justify-content: center;
    color: #fff;
    font-size: 12px;
    font-weight: 600;
  }

  .user-info { line-height: 1.2; }
  .user-name { font-size: 13px; font-weight: 600; color: var(--text); }
  .user-role { font-size: 11px; color: var(--muted); }

  /* ── CONTENT ── */
  .content {
    display: grid;
    grid-template-columns: 1fr 280px;
    gap: 0;
    flex: 1;
  }

  .content-main { padding: 24px 24px 24px 28px; display: flex; flex-direction: column; gap: 20px; }
  .content-right { padding: 24px 28px 24px 0; display: flex; flex-direction: column; gap: 16px; }

  /* ── STAT CARDS ── */
  .stats-row {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr 1fr;
    gap: 14px;
    animation: fadeUp 0.5s ease 0.1s both;
  }

  .stat-card {
    background: var(--card);
    border-radius: var(--radius);
    padding: 20px;
    box-shadow: var(--shadow);
    display: flex;
    align-items: center;
    justify-content: space-between;
    transition: transform 0.2s, box-shadow 0.2s;
  }

  .stat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-lg); }

  .stat-card.accent { background: var(--navy); color: #fff; }

  .stat-label { font-size: 11.5px; color: var(--muted); font-weight: 500; margin-bottom: 6px; }
  .stat-card.accent .stat-label { color: rgba(255,255,255,0.6); }
  .stat-value { font-size: 30px; font-weight: 700; font-family: 'DM Serif Display', serif; color: var(--navy); }
  .stat-card.accent .stat-value { color: #fff; }

  .stat-icon {
    width: 44px; height: 44px;
    border-radius: 12px;
    background: var(--accent-light);
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
  }

  .stat-icon svg { width: 20px; height: 20px; stroke: var(--accent); fill: none; stroke-width: 1.8; }

  .stat-card.accent .stat-icon { background: rgba(255,255,255,0.12); }
  .stat-card.accent .stat-icon svg { stroke: #fff; }

  .stat-icon.orange { background: #fff7ed; }
  .stat-icon.orange svg { stroke: var(--orange); }
  .stat-icon.gray { background: var(--badge-gray); }
  .stat-icon.gray svg { stroke: var(--muted); }

  .new-patient-content { text-align: center; }
  .new-patient-content .stat-icon { margin: 0 auto 8px; }
  .new-patient-label { font-size: 14px; font-weight: 600; color: #fff; }

  /* ── PLANNING TABLE ── */
  .planning-card {
    background: var(--card);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    overflow: hidden;
    animation: fadeUp 0.5s ease 0.2s both;
  }

  .planning-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px 22px 14px;
    border-bottom: 1px solid var(--border);
  }

  .planning-title {
    font-family: 'DM Serif Display', serif;
    font-size: 20px;
    font-weight: 400;
    color: var(--accent);
  }

  .date-nav {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13px;
    font-weight: 500;
    color: var(--text);
  }

  .nav-arrow {
    width: 30px; height: 30px;
    border-radius: 8px;
    border: 1px solid var(--border);
    background: #fff;
    cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    transition: background 0.15s;
  }

  .nav-arrow:hover { background: var(--bg); }
  .nav-arrow svg { width: 14px; height: 14px; stroke: var(--muted); fill: none; stroke-width: 2; }

  table { width: 100%; border-collapse: collapse; }

  thead th {
    text-align: left;
    font-size: 10.5px;
    font-weight: 600;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--muted);
    padding: 10px 22px;
    background: var(--bg);
  }

  tbody tr {
    border-bottom: 1px solid var(--border);
    transition: background 0.15s;
    cursor: pointer;
  }

  tbody tr:last-child { border-bottom: none; }
  tbody tr:hover { background: var(--accent-light); }
  tbody tr.highlighted { background: #f0f4ff; }

  tbody td { padding: 14px 22px; vertical-align: middle; }

  .time-cell { font-weight: 600; font-size: 14px; color: var(--navy); }
  tbody tr.highlighted .time-cell { font-weight: 700; }

  .patient-cell { display: flex; align-items: center; gap: 10px; }

  .avatar {
    width: 34px; height: 34px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 11px;
    font-weight: 700;
    flex-shrink: 0;
  }

  .av-ab { background: #dbeafe; color: #1d4ed8; }
  .av-sl { background: #fce7f3; color: #be185d; }
  .av-kz { background: #d1fae5; color: #065f46; }
  .av-ml { background: #fef3c7; color: #92400e; }

  .patient-name { font-weight: 500; font-size: 13.5px; }
  tbody tr.highlighted .patient-name { font-weight: 700; }

  .motif-cell { font-size: 13px; color: var(--muted); }

  .badge {
    display: inline-flex;
    align-items: center;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.03em;
  }

  .badge-green { background: var(--badge-green); color: #166534; }
  .badge-blue { background: var(--badge-blue); color: #1d4ed8; border: 1px solid #bfdbfe; }
  .badge-orange { background: #fff3cd; color: #92400e; border: 1px solid #fde68a; }
  .badge-gray { background: var(--badge-gray); color: var(--muted); }

  .play-btn {
    width: 32px; height: 32px;
    border-radius: 50%;
    border: 1px solid var(--border);
    background: #fff;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    transition: all 0.2s;
  }

  .play-btn:hover { background: var(--accent); border-color: var(--accent); }
  .play-btn:hover svg { stroke: #fff; }
  .play-btn svg { width: 14px; height: 14px; stroke: var(--accent); fill: none; stroke-width: 2; }

  /* ── BOTTOM CARDS ── */
  .bottom-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
    animation: fadeUp 0.5s ease 0.3s both;
  }

  .urgence-card {
    background: var(--card);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    padding: 18px 20px;
  }

  .urgence-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 14px;
  }

  .urgence-header span { font-size: 11px; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; color: var(--muted); }

  .badge-red { background: #fee2e2; color: #991b1b; padding: 3px 9px; border-radius: 20px; font-size: 11px; font-weight: 700; }

  .urgence-alert {
    background: #fff5f5;
    border: 1px solid #fecaca;
    border-radius: 10px;
    padding: 14px;
    display: flex;
    align-items: flex-start;
    gap: 12px;
  }

  .alert-icon { width: 32px; height: 32px; border-radius: 8px; background: #fee2e2; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
  .alert-icon svg { width: 16px; height: 16px; stroke: var(--red); fill: none; stroke-width: 2; }

  .alert-name { font-size: 13.5px; font-weight: 700; color: var(--text); }
  .alert-desc { font-size: 12px; color: var(--muted); margin-top: 2px; }

  .perf-card {
    background: var(--card);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    padding: 18px 20px;
    position: relative;
    overflow: hidden;
  }

  .perf-label { font-size: 11px; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; color: var(--muted); margin-bottom: 10px; }

  .perf-percent {
    font-family: 'DM Serif Display', serif;
    font-size: 40px;
    color: var(--navy);
    display: inline;
  }

  .perf-subtitle { font-size: 13px; font-weight: 500; color: var(--text); display: inline; margin-left: 6px; }
  .perf-detail { font-size: 12px; color: var(--muted); margin-top: 6px; }

  .perf-chart {
    position: absolute;
    right: 20px;
    bottom: 14px;
    width: 80px;
    height: 60px;
    opacity: 0.18;
  }

  /* ── RIGHT SIDEBAR ── */
  .right-card {
    background: var(--card);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    overflow: hidden;
    animation: fadeUp 0.5s ease 0.15s both;
  }

  .right-card-header {
    padding: 16px 18px 12px;
    border-bottom: 1px solid var(--border);
  }

  .right-card-title {
    font-family: 'DM Serif Display', serif;
    font-size: 18px;
    font-weight: 400;
    color: var(--navy);
  }

  .queue-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px 18px;
    border-bottom: 1px solid var(--border);
    transition: background 0.15s;
  }

  .queue-item:last-child { border-bottom: none; }
  .queue-item:hover { background: var(--bg); }

  .queue-num {
    font-size: 14px;
    font-weight: 700;
    color: var(--muted);
    width: 22px;
    flex-shrink: 0;
  }

  .queue-info { flex: 1; }
  .queue-name { font-size: 13.5px; font-weight: 600; color: var(--text); }
  .queue-time { font-size: 11px; color: var(--muted); margin-top: 1px; }

  .call-btn {
    background: var(--navy);
    color: #fff;
    border: none;
    border-radius: 7px;
    padding: 6px 12px;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    letter-spacing: 0.04em;
    transition: background 0.2s;
  }

  .call-btn:hover { background: var(--accent); }

  .queue-more { width: 24px; height: 24px; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 3px; cursor: pointer; }
  .queue-more span { width: 3px; height: 3px; border-radius: 50%; background: var(--muted); display: block; }

  .add-manual-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px;
    font-size: 13px;
    font-weight: 600;
    color: var(--muted);
    cursor: pointer;
    border: 1.5px dashed var(--border);
    border-radius: 10px;
    margin: 14px;
    transition: all 0.2s;
  }

  .add-manual-btn:hover { border-color: var(--accent); color: var(--accent); background: var(--accent-light); }

  /* ── FACTURATION CARD ── */
  .fact-card {
    background: var(--navy);
    border-radius: var(--radius);
    box-shadow: var(--shadow-lg);
    overflow: hidden;
    animation: fadeUp 0.5s ease 0.25s both;
  }

  .fact-header {
    padding: 18px 18px 14px;
    border-bottom: 1px solid rgba(255,255,255,0.08);
  }

  .fact-subtitle { font-size: 10px; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; color: rgba(255,255,255,0.5); margin-bottom: 4px; }

  .fact-title {
    font-family: 'DM Serif Display', serif;
    font-size: 22px;
    font-weight: 400;
    color: #fff;
  }

  .fact-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1px;
    background: rgba(255,255,255,0.06);
  }

  .fact-item {
    background: var(--navy);
    padding: 16px 18px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    transition: background 0.2s;
  }

  .fact-item:hover { background: rgba(255,255,255,0.06); }

  .fact-icon {
    width: 36px; height: 36px;
    border-radius: 9px;
    background: rgba(255,255,255,0.1);
    display: flex; align-items: center; justify-content: center;
  }

  .fact-icon svg { width: 18px; height: 18px; stroke: rgba(255,255,255,0.8); fill: none; stroke-width: 1.8; }

  .fact-item-label { font-size: 12px; color: rgba(255,255,255,0.65); font-weight: 500; }

  /* ── NOTIFICATIONS ── */
  .notif-card {
    background: var(--card);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    animation: fadeUp 0.5s ease 0.35s both;
  }

  .notif-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 18px 10px;
    border-bottom: 1px solid var(--border);
  }

  .notif-title { font-size: 12px; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; color: var(--muted); }
  .notif-all { font-size: 12px; color: var(--accent); font-weight: 500; cursor: pointer; }

  .notif-item {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 12px 18px;
    border-bottom: 1px solid var(--border);
    transition: background 0.15s;
  }

  .notif-item:last-child { border-bottom: none; }
  .notif-item:hover { background: var(--bg); }

  .notif-dot { width: 6px; height: 6px; border-radius: 50%; background: var(--accent); flex-shrink: 0; margin-top: 5px; }

  .notif-text { font-size: 12.5px; color: var(--text); line-height: 1.4; }
  .notif-time { font-size: 11px; color: var(--muted); margin-top: 2px; }

  /* ── FAB ── */
  .fab {
    position: fixed;
    bottom: 28px;
    right: 28px;
    width: 50px; height: 50px;
    border-radius: 50%;
    background: var(--accent);
    color: #fff;
    border: none;
    cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    box-shadow: 0 4px 18px rgba(37,99,235,0.4);
    font-size: 26px;
    transition: transform 0.2s, box-shadow 0.2s;
    z-index: 100;
  }

  .fab:hover { transform: scale(1.08); box-shadow: 0 6px 24px rgba(37,99,235,0.5); }

  /* ── FOOTER ── */
  .footer {
    margin-left: 210px;
    background: #fff;
    border-top: 1px solid var(--border);
    padding: 16px 28px;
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
  @keyframes fadeSlideRight {
    from { opacity: 0; transform: translateX(-18px); }
    to { opacity: 1; transform: translateX(0); }
  }

  @keyframes fadeDown {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
  }

  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(16px); }
    to { opacity: 1; transform: translateY(0); }
  }
</style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="logo">
    <div class="logo-text">
      <h2>CHIFAA<br>Admin</h2>
      <span>Clinical Management</span>
    </div>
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
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
      @csrf
    </form>
    <a class="nav-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
      <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
      Logout
    </a>
  </div>
</aside>

<!-- TOPBAR -->
<div class="main">
<header class="topbar">
  <div class="search">
    <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
    <input type="text" placeholder="Rechercher un patient...">
  </div>
  <div class="topbar-right">
    <button class="icon-btn">
      <svg viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
    </button>
    <button class="icon-btn">
      <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93A10 10 0 0 0 4.93 19.07M4.93 4.93a10 10 0 0 0 14.14 14.14"/></svg>
    </button>
    <div class="user-chip">
      <div class="user-avatar"><img src="image/sca.png" alt="Avatar"></div>
      <div class="user-info">
        <div class="user-name">Sarah Mansour</div>
        <div class="user-role">Secrétaire Principale</div>
      </div>
    </div>
  </div>
</header>

<!-- CONTENT -->
<div class="content">
  <div class="content-main">

    <!-- STATS -->
    <div class="stats-row">
      <div class="stat-card">
        <div>
          <div class="stat-label">Rendez-vous Aujourd'hui</div>
          <div class="stat-value">24</div>
        </div>
        <div class="stat-icon">
          <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        </div>
      </div>
      <div class="stat-card">
        <div>
          <div class="stat-label">En Salle d'Attente</div>
          <div class="stat-value">06</div>
        </div>
        <div class="stat-icon orange">
          <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
      </div>
      <div class="stat-card">
        <div>
          <div class="stat-label">Dossiers Créés</div>
          <div class="stat-value">12</div>
        </div>
        <div class="stat-icon gray">
          <svg viewBox="0 0 24 24"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
        </div>
      </div>
      <div class="stat-card accent">
        <div class="new-patient-content">
          <div class="stat-icon" style="background:rgba(255,255,255,0.12); margin:0 auto 8px;">
            <svg viewBox="0 0 24 24" style="stroke:#fff"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
          </div>
          <div class="new-patient-label">Nouveau Patient</div>
        </div>
      </div>
    </div>

    <!-- PLANNING -->
    <div class="planning-card">
      <div class="planning-header">
        <div class="planning-title">Planning du Jour</div>
        <div class="date-nav">
          <button class="nav-arrow"><svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg></button>
          Lundi, 24 Juin 2026
          <button class="nav-arrow"><svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg></button>
        </div>
      </div>
      <table>
        <thead>
          <tr>
            <th>Heure</th>
            <th>Patient</th>
            <th>Motif</th>
            <th>Statut</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="time-cell">09:00</td>
            <td><div class="patient-cell"><div class="avatar av-ab">AB</div><span class="patient-name">Ahmed Benali</span></div></td>
            <td class="motif-cell">Contrôle Post-Op</td>
            <td><span class="badge badge-green">TERMINÉ</span></td>
            <td></td>
          </tr>
          <tr>
            <td class="time-cell">09:30</td>
            <td><div class="patient-cell"><div class="avatar av-sl">SL</div><span class="patient-name">Sofia Lemrani</span></div></td>
            <td class="motif-cell">Première Consultation</td>
            <td><span class="badge badge-blue">EN COURS</span></td>
            <td></td>
          </tr>
          <tr class="highlighted">
            <td class="time-cell">10:00</td>
            <td><div class="patient-cell"><div class="avatar av-kz">KZ</div><span class="patient-name"><strong>Karim Zeroual</strong></span></div></td>
            <td class="motif-cell">Analyse Sanguine</td>
            <td><span class="badge badge-orange">SALLE D'ATTENTE</span></td>
            <td><button class="play-btn"><svg viewBox="0 0 24 24"><polygon points="5 3 19 12 5 21 5 3"/></svg></button></td>
          </tr>
          <tr>
            <td class="time-cell">10:30</td>
            <td><div class="patient-cell"><div class="avatar av-ml">ML</div><span class="patient-name">Myriam Lahlou</span></div></td>
            <td class="motif-cell">Suivi Diabète</td>
            <td><span class="badge badge-gray">PROGRAMMÉ</span></td>
            <td></td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- BOTTOM ROW -->
    <div class="bottom-row">
      <div class="urgence-card">
        <div class="urgence-header">
          <span>URGENCES DU JOUR</span>
          <span class="badge-red">CRITIQUE</span>
        </div>
        <div class="urgence-alert">
          <div class="alert-icon">
            <svg viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
          </div>
          <div>
            <div class="alert-name">Patient: Yanis Belkadi</div>
            <div class="alert-desc">Transfert hôpital requis – 14:00</div>
          </div>
        </div>
      </div>

      <div class="perf-card">
        <div class="perf-label">PERFORMANCE SECRETARY</div>
        <div>
          <span class="perf-percent">98%</span>
          <span class="perf-subtitle">Ponctualité</span>
        </div>
        <div class="perf-detail">Délai d'accueil moyen: 4.2 min</div>
        <svg class="perf-chart" viewBox="0 0 80 50" fill="none">
          <polyline points="0,40 15,30 30,32 45,15 60,18 75,8" stroke="#2563eb" stroke-width="3" fill="none"/>
        </svg>
      </div>
    </div>

  </div><!-- /content-main -->

  <!-- RIGHT SIDEBAR -->
  <div class="content-right">

    <!-- File d'attente -->
    <div class="right-card">
      <div class="right-card-header">
        <div class="right-card-title">File d'Attente</div>
      </div>
      <div class="queue-item">
        <div class="queue-num">01</div>
        <div class="queue-info">
          <div class="queue-name">Karim Zeroual</div>
          <div class="queue-time">Arrivé à 09:45</div>
        </div>
        <button class="call-btn">APPELER</button>
      </div>
      <div class="queue-item">
        <div class="queue-num">02</div>
        <div class="queue-info">
          <div class="queue-name">Mounia Rami</div>
          <div class="queue-time">Arrivé à 09:58</div>
        </div>
        <div class="queue-more"><span></span><span></span><span></span></div>
      </div>
      <div class="queue-item">
        <div class="queue-num">03</div>
        <div class="queue-info">
          <div class="queue-name">Samir Dridi</div>
          <div class="queue-time">Arrivé à 10:10</div>
        </div>
        <div class="queue-more"><span></span><span></span><span></span></div>
      </div>
      <div class="add-manual-btn">+ Ajouter manuellement</div>
    </div>

    <!-- Facturation -->
    <div class="fact-card">
      <div class="fact-header">
        <div class="fact-subtitle">Outils Administratifs</div>
        <div class="fact-title">Facturation &amp; Docs</div>
      </div>
      <div class="fact-grid">
        <div class="fact-item">
          <div class="fact-icon">
            <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
          </div>
          <span class="fact-item-label">Facture</span>
        </div>
        <div class="fact-item">
          <div class="fact-icon">
            <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
          </div>
          <span class="fact-item-label">Certificat</span>
        </div>
        <div class="fact-item">
          <div class="fact-icon">
            <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
          </div>
          <span class="fact-item-label">SMS Rappel</span>
        </div>
        <div class="fact-item">
          <div class="fact-icon">
            <svg viewBox="0 0 24 24"><polyline points="21 8 21 21 3 21 3 8"/><rect x="1" y="3" width="22" height="5"/><line x1="10" y1="12" x2="14" y2="12"/></svg>
          </div>
          <span class="fact-item-label">Archives</span>
        </div>
      </div>
    </div>

    <!-- Notifications -->
    <div class="notif-card">
      <div class="notif-header">
        <div class="notif-title">Notifications</div>
        <div class="notif-all">Tout voir</div>
      </div>
      <div class="notif-item">
        <div class="notif-dot"></div>
        <div>
          <div class="notif-text">Dr. Amine a validé 4 ordonnances.</div>
          <div class="notif-time">Il y a 5 min</div>
        </div>
      </div>
      <div class="notif-item">
        <div class="notif-dot"></div>
        <div>
          <div class="notif-text">Annulation: Mme. Bensaïd (16:30)</div>
          <div class="notif-time">Il y a 14 min</div>
        </div>
      </div>
    </div>

  </div><!-- /content-right -->
</div><!-- /content -->

</div><!-- /main -->

<!-- FOOTER -->

<!-- FAB -->


</body>
</html>
