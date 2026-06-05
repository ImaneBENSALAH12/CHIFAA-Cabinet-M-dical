<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CHIFAA – Espace Patient</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=DM+Serif+Display&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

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
  .profile-avatar {
    width: 40px; height: 40px; border-radius: 50%;
    background: var(--accent-light);
    display: flex; align-items: center; justify-content: center;
    font-weight: 700; font-size: 15px; color: var(--accent);
    flex-shrink: 0;
  }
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
  .nav-item i { width: 17px; text-align: center; font-size: 15px; }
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
  .search i { font-size: 13px; color: var(--muted); }
  .search input { background: none; border: none; outline: none; font-family: inherit; font-size: 13px; color: var(--text); width: 100%; }
  .search input::placeholder { color: var(--muted); }
  .topbar-right { margin-left: auto; display: flex; align-items: center; gap: 12px; }
  .icon-btn {
    width: 36px; height: 36px; border-radius: 9px; border: 1px solid var(--border);
    background: #fff; cursor: pointer; display: flex; align-items: center; justify-content: center;
    position: relative; transition: background 0.15s; color: var(--muted); font-size: 15px;
  }
  .icon-btn:hover { background: var(--bg); }
  .notif-dot { position: absolute; top: 7px; right: 7px; width: 7px; height: 7px; border-radius: 50%; background: var(--red); border: 1.5px solid #fff; }
  .user-chip { display: flex; align-items: center; gap: 9px; cursor: pointer; }
  .user-avatar {
    width: 34px; height: 34px; border-radius: 50%;
    background: var(--accent-light);
    display: flex; align-items: center; justify-content: center;
    font-weight: 700; font-size: 13px; color: var(--accent);
  }
  .user-name { font-size: 13.5px; font-weight: 600; color: var(--text); }

  /* ═══ PAGE GRID ═══ */
  .page { display: grid; grid-template-columns: 1fr 280px; gap: 0; flex: 1; }
  .col-main  { padding: 28px 22px 28px 30px; display: flex; flex-direction: column; gap: 20px; }
  .col-right { padding: 28px 30px 28px 0;   display: flex; flex-direction: column; gap: 16px; }

  /* ═══ GREETING ═══ */
  .greeting { animation: fadeUp 0.45s ease 0.05s both; }
  .greeting h1 { font-family: 'DM Serif Display', serif; font-size: 30px; font-weight: 400; color: var(--accent); margin-bottom: 4px; }
  .greeting p  { font-size: 13.5px; color: var(--muted); }

  /* ═══ STATS ═══ */
  .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; animation: fadeUp 0.45s ease 0.1s both; }
  .stat-card {
    background: var(--card); border-radius: var(--radius); padding: 18px 20px 16px;
    box-shadow: var(--shadow); display: flex; align-items: center; gap: 14px;
    transition: transform 0.2s, box-shadow 0.2s;
  }
  .stat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-lg); }
  .stat-icon { width: 42px; height: 42px; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 18px; }
  .si-blue  { background: #eff6ff; color: #2563eb; }
  .si-green { background: #f0fdf4; color: #16a34a; }
  .si-amber { background: #fffbeb; color: #d97706; }
  .si-red   { background: #fff1f2; color: #e11d48; }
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

  /* ═══ APPOINTMENTS ═══ */
  .appt-card { background: var(--card); border-radius: var(--radius); box-shadow: var(--shadow); overflow: hidden; animation: fadeUp 0.45s ease 0.2s both; }
  .card-header { display: flex; align-items: center; justify-content: space-between; padding: 16px 22px; border-bottom: 1px solid var(--border); }
  .card-title  { font-size: 11px; font-weight: 700; letter-spacing: 0.09em; text-transform: uppercase; color: var(--muted); }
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
  .appt-action { width: 36px; height: 36px; border-radius: 50%; border: 1px solid var(--border); background: transparent; display: flex; align-items: center; justify-content: center; cursor: pointer; flex-shrink: 0; transition: all 0.2s; color: var(--muted); font-size: 15px; }
  .appt-action:hover { background: var(--sky); border-color: var(--accent); color: var(--accent); }

  /* ═══ ARTICLES ═══ */
  .articles-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; animation: fadeUp 0.45s ease 0.3s both; }
  .article-card { background: var(--card); border-radius: var(--radius); box-shadow: var(--shadow); overflow: hidden; cursor: pointer; transition: transform 0.2s, box-shadow 0.2s; }
  .article-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-lg); }
  .article-img { height: 90px; display: flex; align-items: center; justify-content: center; font-size: 36px; }
  .art-1 { background: linear-gradient(135deg, #bfdbfe, #e0f2fe); }
  .art-2 { background: linear-gradient(135deg, #d1fae5, #a7f3d0); }
  .art-3 { background: linear-gradient(135deg, #fde68a, #fef3c7); }
  .article-body { padding: 13px 16px; }
  .article-tag   { font-size: 11px; font-weight: 700; color: var(--accent); margin-bottom: 4px; }
  .article-title { font-size: 13px; color: var(--text); line-height: 1.45; font-weight: 500; }

  /* ═══ HEALTH CARD ═══ */
  .health-card {
    background: var(--navy);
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
  .health-link { font-size: 12.5px; color: #7dd3fc; cursor: pointer; position: relative; z-index: 1; display: inline-flex; align-items: center; gap: 5px; transition: opacity 0.2s; background: none; border: none; font-family: inherit; text-decoration: none; }
  .health-link:hover { opacity: 0.7; }
  .health-shield { position: absolute; right: 16px; bottom: 14px; font-size: 54px; opacity: 0.07; z-index: 0; }

  /* ═══ PRESCRIPTIONS ═══ */
  .presc-card { background: var(--card); border-radius: var(--radius); box-shadow: var(--shadow); overflow: hidden; animation: fadeUp 0.45s ease 0.2s both; }
  .presc-item { display: flex; align-items: center; gap: 12px; padding: 13px 18px; border-bottom: 1px solid var(--border); transition: background 0.15s; cursor: pointer; }
  .presc-item:last-child { border-bottom: none; }
  .presc-item:hover { background: var(--bg); }
  .presc-icon { width: 36px; height: 36px; border-radius: 9px; background: var(--accent-light); display: flex; align-items: center; justify-content: center; flex-shrink: 0; color: var(--accent); font-size: 15px; }
  .presc-info { flex: 1; }
  .presc-name { font-size: 13.5px; font-weight: 600; color: var(--text); }
  .presc-sub  { font-size: 11.5px; color: var(--muted); margin-top: 2px; }
  .dl-btn { width: 30px; height: 30px; border-radius: 7px; border: 1px solid var(--border); background: #fff; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s; color: var(--muted); font-size: 13px; text-decoration: none; }
  .dl-btn:hover { background: var(--sky); border-color: var(--accent); color: var(--accent); }
  .see-all-row { padding: 12px 18px; text-align: center; font-size: 13px; font-weight: 600; color: var(--accent); cursor: pointer; border-top: 1px solid var(--border); transition: background 0.15s; }
  .see-all-row:hover { background: var(--accent-light); }

  /* ═══ TOAST ═══ */
  #toast {
    position: fixed; bottom: 24px; right: 24px; z-index: 999;
    padding: 14px 20px; border-radius: 12px;
    font-size: 13px; font-weight: 500;
    box-shadow: var(--shadow-lg);
    display: none; align-items: center; gap: 10px;
    color: #fff;
  }
  #toast.show { display: flex; animation: toastIn 0.3s ease both; }
  #toast.success { background: #166534; }
  #toast.error   { background: #b91c1c; }
  #toast.info    { background: var(--navy); }
  @keyframes toastIn { from { opacity:0; transform: translateY(12px); } to { opacity:1; transform: translateY(0); } }

  /* ═══ ANIMATIONS ═══ */
  @keyframes slideRight { from { opacity:0; transform:translateX(-16px); } to { opacity:1; transform:translateX(0); } }
  @keyframes slideDown  { from { opacity:0; transform:translateY(-10px);  } to { opacity:1; transform:translateY(0); } }
  @keyframes fadeUp     { from { opacity:0; transform:translateY(14px);   } to { opacity:1; transform:translateY(0); } }

  /* ═══ RESPONSIVE ═══ */
  @media (max-width: 1100px) {
    .page { grid-template-columns: 1fr; }
    .col-right { padding: 0 30px 28px; }
    .stats-grid { grid-template-columns: repeat(2,1fr); }
    .fields { grid-template-columns: 1fr 1fr; }
  }
  @media (max-width: 700px) {
    .sidebar { display: none; }
    .wrapper { margin-left: 0; }
    .stats-grid { grid-template-columns: 1fr 1fr; }
    .articles-row { grid-template-columns: 1fr; }
  }
</style>
</head>
<body>

<!-- ═══════════════════ SIDEBAR ═══════════════════ -->
<aside class="sidebar">
  <div class="logo">
    <h2>CHIFAA</h2>
    <span>Patient Dashboard</span>
  </div>

  <div class="sidebar-profile">
    <div class="profile-avatar">
      {{ strtoupper(substr(Auth::user()->name ?? 'P', 0, 2)) }}
    </div>
    <div>
      <div class="profile-name">{{ Auth::user()->name ?? 'Patient' }}</div>
      <div class="profile-role">Patient</div>
    </div>
  </div>

  <nav class="nav">
    <div class="nav-section">Menu</div>
    <a class="nav-item active" href="#">
      <i class="fas fa-th-large"></i> Mon Aperçu
    </a>
    <a class="nav-item" href="#">
      <i class="fas fa-calendar-alt"></i> Mes Rendez-vous
    </a>
    <a class="nav-item" href="#">
      <i class="fas fa-file-medical-alt"></i> Consultations
    </a>
    <a class="nav-item" href="#">
      <i class="fas fa-prescription-bottle-alt"></i> Prescriptions
    </a>
    <div class="nav-section" style="margin-top:10px">Compte</div>
    <a class="nav-item" href="#">
      <i class="fas fa-cog"></i> Paramètres
    </a>
  </nav>

  <div class="nav-bottom">
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" class="nav-item logout" style="width:100%;text-align:left">
        <i class="fas fa-sign-out-alt"></i> Déconnexion
      </button>
    </form>
  </div>
</aside>

<!-- ═══════════════════ WRAPPER ═══════════════════ -->
<div class="wrapper">

  <!-- TOPBAR -->
  <header class="topbar">
    <div class="search">
      <i class="fas fa-search"></i>
      <input type="text" placeholder="Rechercher un médecin, un dossier...">
    </div>
    <div class="topbar-right">
      <button class="icon-btn">
        <i class="fas fa-bell"></i>
        <span class="notif-dot"></span>
      </button>
      <button class="icon-btn">
        <i class="fas fa-cog"></i>
      </button>
      <div class="user-chip">
        <div class="user-avatar">
          {{ strtoupper(substr(Auth::user()->name ?? 'P', 0, 2)) }}
        </div>
        <span class="user-name">{{ Auth::user()->name ?? 'Patient' }}</span>
      </div>
    </div>
  </header>

  <!-- PAGE GRID -->
  <div class="page">

    <!-- ── COL MAIN ── -->
    <div class="col-main">

      <!-- Greeting -->
      <div class="greeting">
        @php $prenom = explode(' ', Auth::user()->name ?? 'Patient')[0]; @endphp
        <h1>Bonjour, {{ $prenom }} !</h1>
        <p>Prêt pour votre prochaine étape vers le bien-être ?</p>
      </div>

      <!-- Stats -->
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-icon si-blue"><i class="fas fa-calendar-check"></i></div>
          <div class="stat-info">
            <strong>{{ $stats['rdv'] ?? 3 }}</strong>
            <span>Rendez-vous</span>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon si-green"><i class="fas fa-heartbeat"></i></div>
          <div class="stat-info">
            <strong>98%</strong>
            <span>Santé globale</span>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon si-amber"><i class="fas fa-prescription-bottle-alt"></i></div>
          <div class="stat-info">
            <strong>{{ $stats['prescriptions'] ?? 2 }}</strong>
            <span>Prescriptions</span>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon si-red"><i class="fas fa-file-medical-alt"></i></div>
          <div class="stat-info">
            <strong>{{ $stats['consultations'] ?? 5 }}</strong>
            <span>Consultations</span>
          </div>
        </div>
      </div>

      <!-- Booking -->
      <div class="booking-card">
        <div class="section-label">Réserver un nouveau rendez-vous</div>
        <form method="POST" action="{{ route('rendezvous.store') ?? '#' }}" id="bookingForm">
          @csrf
          <div class="fields">
            <div class="field">
              <label>Spécialité</label>
              <select name="specialite" id="specialite">
                <option>Médecine Générale</option>
                <option>Cardiologie</option>
                <option>Dermatologie</option>
                <option>Pédiatrie</option>
                <option>Neurologie</option>
              </select>
            </div>
            <div class="field">
              <label>Praticien</label>
              <select name="medecin_id" id="praticien">
                @isset($medecins)
                  @foreach($medecins as $m)
                    <option value="{{ $m->id }}">Dr. {{ $m->nom }}</option>
                  @endforeach
                @else
                  <option>Dr. Ahmed Mansour</option>
                  <option>Dr. Sofia Benali</option>
                  <option>Dr. Karim Tahri</option>
                  <option>Dr. Nadia Alaoui</option>
                @endisset
              </select>
            </div>
            <div class="field">
              <label>Date préférée</label>
              <input type="date" name="date" id="dateRdv" min="{{ date('Y-m-d') }}">
            </div>
          </div>
          <button type="button" class="btn-check" id="btnCheck" onclick="verifierDispo()">
            <i class="fas fa-search"></i> Vérifier les disponibilités
          </button>
        </form>
      </div>

      <!-- Appointments -->
      <div class="appt-card">
        <div class="card-header">
          <div class="card-title">Prochaines Consultations</div>
          <a class="see-all" href="{{ route('rendezvous') ?? '#' }}">Voir tout</a>
        </div>

        @isset($rendezvous)
          @forelse($rendezvous as $rdv)
            <div class="appt-item">
              <div class="date-badge">
                <div class="month">{{ strtoupper(\Carbon\Carbon::parse($rdv->date)->format('M')) }}</div>
                <div class="day">{{ \Carbon\Carbon::parse($rdv->date)->format('d') }}</div>
              </div>
              <div class="appt-info">
                <div class="appt-name">
                  Dr. {{ $rdv->medecin->nom ?? 'N/A' }}
                  <span class="badge badge-blue">Confirmé</span>
                </div>
                <div class="appt-sub">{{ $rdv->specialite ?? 'Consultation' }} – {{ \Carbon\Carbon::parse($rdv->date)->format('H:i') }}</div>
              </div>
              <button class="appt-action"><i class="fas fa-ellipsis-h"></i></button>
            </div>
          @empty
            <div style="padding:24px;text-align:center;color:var(--muted);font-size:13px">
              <i class="fas fa-calendar-times" style="font-size:28px;margin-bottom:8px;display:block;opacity:.4"></i>
              Aucun rendez-vous à venir
            </div>
          @endforelse
        @else
          <!-- Données statiques de démo -->
          <div class="appt-item">
            <div class="date-badge">
              <div class="month">OCT</div>
              <div class="day">12</div>
            </div>
            <div class="appt-info">
              <div class="appt-name">Dr. Sofia Benali <span class="badge badge-green">Vidéo</span></div>
              <div class="appt-sub">Cardiologie – 14:30</div>
            </div>
            <button class="appt-action"><i class="fas fa-video"></i></button>
          </div>
          <div class="appt-item">
            <div class="date-badge">
              <div class="month">OCT</div>
              <div class="day">25</div>
            </div>
            <div class="appt-info">
              <div class="appt-name">Dr. Ahmed Mansour <span class="badge badge-yellow">Présentiel</span></div>
              <div class="appt-sub">Suivi Général – 09:00</div>
            </div>
            <button class="appt-action"><i class="fas fa-map-marker-alt"></i></button>
          </div>
          <div class="appt-item">
            <div class="date-badge">
              <div class="month">NOV</div>
              <div class="day">03</div>
            </div>
            <div class="appt-info">
              <div class="appt-name">Dr. Karim Tahri <span class="badge badge-blue">Confirmé</span></div>
              <div class="appt-sub">Dermatologie – 11:15</div>
            </div>
            <button class="appt-action"><i class="fas fa-ellipsis-h"></i></button>
          </div>
        @endisset
      </div>

      <!-- Articles -->
      <div class="articles-row">
        <div class="article-card">
          <div class="article-img art-1">🧘</div>
          <div class="article-body">
            <div class="article-tag">Bien-être</div>
            <div class="article-title">5 astuces pour améliorer votre sommeil.</div>
          </div>
        </div>
        <div class="article-card">
          <div class="article-img art-2">🤸</div>
          <div class="article-body">
            <div class="article-tag">Prévention</div>
            <div class="article-title">Les bienfaits du yoga pour le dos.</div>
          </div>
        </div>
        <div class="article-card">
          <div class="article-img art-3">💧</div>
          <div class="article-body">
            <div class="article-tag">Nutrition</div>
            <div class="article-title">Hydratation : Pourquoi c'est crucial ?</div>
          </div>
        </div>
      </div>

    </div><!-- /col-main -->

    <!-- ── COL RIGHT ── -->
    <div class="col-right">

      <!-- Health Card -->
      <div class="health-card">
        <div class="health-tag">Statut Santé</div>
        <div class="health-status">Parfait</div>
        <div class="health-sub">
          <span class="pulse-dot"></span>
          Dernier check-up : Il y a 2 semaines
        </div>
        <a href="#" class="health-link">
          Voir les détails <i class="fas fa-arrow-right" style="font-size:11px"></i>
        </a>
        <div class="health-shield">🛡</div>
      </div>

      <!-- Prescriptions -->
      <div class="presc-card">
        <div class="card-header" style="padding:14px 18px">
          <div class="card-title">Dernières Prescriptions</div>
        </div>

        @isset($prescriptions)
          @foreach($prescriptions as $p)
            <div class="presc-item">
              <div class="presc-icon"><i class="fas fa-pills"></i></div>
              <div class="presc-info">
                <div class="presc-name">{{ $p->medicament }}</div>
                <div class="presc-sub">{{ $p->posologie }} – Exp. {{ $p->expiration }}</div>
              </div>
              <a href="#" class="dl-btn" title="Télécharger"><i class="fas fa-download"></i></a>
            </div>
          @endforeach
        @else
          <!-- Démo statique -->
          <div class="presc-item">
            <div class="presc-icon"><i class="fas fa-pills"></i></div>
            <div class="presc-info">
              <div class="presc-name">Amoxicilline 500mg</div>
              <div class="presc-sub">2 par jour – Exp. Nov 2025</div>
            </div>
            <button class="dl-btn" title="Télécharger" onclick="showToast('Téléchargement en cours…','info')">
              <i class="fas fa-download"></i>
            </button>
          </div>
          <div class="presc-item">
            <div class="presc-icon"><i class="fas fa-flask"></i></div>
            <div class="presc-info">
              <div class="presc-name">Sirop contre la toux</div>
              <div class="presc-sub">Le soir – Terminé</div>
            </div>
            <button class="dl-btn" title="Télécharger" onclick="showToast('Téléchargement en cours…','info')">
              <i class="fas fa-download"></i>
            </button>
          </div>
        @endisset

        <div class="see-all-row">Voir tout l'historique →</div>
      </div>

    </div><!-- /col-right -->

  </div><!-- /page -->

</div><!-- /wrapper -->

<!-- Toast -->
<div id="toast">
  <i id="toast-icon" class="fas fa-check"></i>
  <span id="toast-msg">Message</span>
</div>

<script>
  /* ─── Toast ─── */
  function showToast(msg, type = 'success') {
    const t    = document.getElementById('toast');
    const icon = document.getElementById('toast-icon');
    document.getElementById('toast-msg').textContent = msg;
    t.className = `show ${type}`;
    icon.className = type === 'success' ? 'fas fa-check' : type === 'error' ? 'fas fa-times' : 'fas fa-info-circle';
    clearTimeout(t._timer);
    t._timer = setTimeout(() => t.className = '', 3500);
  }

  /* ─── Vérifier disponibilités ─── */
  async function verifierDispo() {
    const date = document.getElementById('dateRdv').value;
    if (!date) { showToast('Veuillez sélectionner une date.', 'error'); return; }

    const btn = document.getElementById('btnCheck');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Vérification…';

    try {
      const res  = await fetch('{{ route("disponibilites") ?? "/disponibilites" }}', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
          specialite: document.getElementById('specialite').value,
          praticien:  document.getElementById('praticien').value,
          date
        })
      });
      const data = await res.json();
      showToast(data.message ?? 'Créneaux disponibles !', data.success ? 'success' : 'error');
    } catch {
      showToast('Impossible de contacter le serveur.', 'error');
    } finally {
      btn.disabled = false;
      btn.innerHTML = '<i class="fas fa-search"></i> Vérifier les disponibilités';
    }
  }

  /* ─── Flash Laravel ─── */
  @if(session('success'))
    window.addEventListener('DOMContentLoaded', () => showToast('{{ session("success") }}', 'success'));
  @endif
  @if(session('error'))
    window.addEventListener('DOMContentLoaded', () => showToast('{{ session("error") }}', 'error'));
  @endif
</script>

</body>
</html>