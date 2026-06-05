<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Prendre Rendez-vous | CHIFAA Cabinet Médical</title>
  <meta name="description" content="Formulaire de prise de rendez-vous au cabinet CHIFAA avec spécialité, médecin, date, heure et motif de consultation." />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

  <style>
    :root {
      --navy: #1a2e4a;
      --blue: #2563eb;
      --blue-light: #bfdbfe;
      --sky: #e0f2fe;
      --accent: #0ea5e9;
      --white: #ffffff;
      --gray-50: #f8fafc;
      --gray-100: #f1f5f9;
      --gray-300: #cbd5e1;
      --gray-500: #64748b;
      --gray-700: #334155;
      --text: #0f172a;
      --radius: 14px;
      --shadow: 0 20px 50px rgba(26,46,74,.1);
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'DM Sans', sans-serif;
      color: var(--text);
      background: var(--white);
      overflow-x: hidden;
    }

    nav {
      position: sticky;
      top: 0;
      z-index: 100;
      background: var(--white);
      border-bottom: 1px solid var(--gray-100);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 5%;
      height: 64px;
      box-shadow: 0 1px 12px rgba(0,0,0,.06);
    }

    .nav-logo {
      font-family: 'Playfair Display', serif;
      font-size: 1.2rem;
      font-weight: 700;
      color: var(--navy);
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .nav-logo span { color: var(--accent); }

    .nav-links {
      display: flex;
      gap: 32px;
      list-style: none;
      justify-content: center;
      align-items: center;
      flex: 1;
    }
    .nav-links a {
      text-decoration: none;
      font-size: .9rem;
      font-weight: 500;
      color: var(--gray-700);
      transition: color .2s;
    }
    .nav-links a.active,
    .nav-links a:hover { color: var(--navy); }
    .nav-links a.active {
      border-bottom: 2px solid var(--blue);
      padding-bottom: 2px;
      color: var(--navy);
    }

    .nav-actions {
      display: flex;
      align-items: center;
      gap: 14px;
    }

    .btn-login {
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 10px 16px;
      color: var(--navy);
      border-radius: 8px;
      text-decoration: none;
      font-weight: 600;
      font-size: .88rem;
      transition: all .2s;
      cursor: pointer;
      background: transparent;
      border: none;
    }
    .btn-login:hover {
      background: var(--gray-100);
      color: var(--navy);
    }
    .btn-login i { font-size: 16px; }

    .btn-rdv {
      background: var(--navy);
      color: var(--white);
      border: none;
      border-radius: 8px;
      padding: 10px 20px;
      font-family: 'DM Sans', sans-serif;
      font-size: .88rem;
      font-weight: 600;
      cursor: pointer;
      transition: background .2s, transform .15s;
      white-space: nowrap;
    }
    .btn-rdv a {
      text-decoration: none;
      color: var(--white);
    }
    .btn-rdv:hover { background: #0f1e32; transform: translateY(-1px); }

    .page-hero {
      background: linear-gradient(135deg, var(--navy) 0%, #1e3f6f 60%, #0f2b4d 100%);
      padding: 72px 5% 80px;
      position: relative;
      overflow: hidden;
    }
    .page-hero::before {
      content: '';
      position: absolute;
      inset: 0;
      background: radial-gradient(ellipse at 80% 50%, rgba(14,165,233,.2), transparent 60%);
      pointer-events: none;
    }
    .page-hero::after {
      content: '';
      position: absolute;
      bottom: -1px;
      left: 0;
      right: 0;
      height: 60px;
      background: var(--white);
      clip-path: ellipse(60% 100% at 50% 100%);
    }
    .page-hero-inner {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 60px;
      align-items: center;
      position: relative;
      z-index: 1;
      max-width: 1200px;
      margin: 0 auto;
    }
    .hero-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: rgba(255,255,255,.12);
      border: 1px solid rgba(255,255,255,.25);
      color: #7dd3fc;
      font-size: .78rem;
      font-weight: 600;
      padding: 5px 14px;
      border-radius: 20px;
      margin-bottom: 20px;
      letter-spacing: .05em;
      text-transform: uppercase;
    }
    .page-hero h1 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(2rem, 3vw, 2.8rem);
      color: var(--white);
      line-height: 1.25;
      margin-bottom: 18px;
    }
    .page-hero h1 em {
      font-style: normal;
      color: #7dd3fc;
    }
    .page-hero p {
      font-size: .97rem;
      color: rgba(255,255,255,.7);
      line-height: 1.75;
      max-width: 440px;
    }
    .hero-features {
      display: flex;
      gap: 14px;
      flex-wrap: wrap;
      margin-top: 30px;
    }
    .feature-chip {
      display: flex;
      align-items: center;
      gap: 7px;
      background: rgba(255,255,255,.1);
      border: 1px solid rgba(255,255,255,.15);
      padding: 8px 14px;
      border-radius: 30px;
      font-size: .82rem;
      color: rgba(255,255,255,.85);
      font-weight: 500;
    }
    .feature-chip i {
      color: #7dd3fc;
      font-size: .85rem;
    }

    .hero-visual-card {
      background: rgba(255,255,255,.08);
      backdrop-filter: blur(12px);
      border: 1px solid rgba(255,255,255,.15);
      border-radius: 20px;
      padding: 32px;
    }
    .info-steps {
      display: flex;
      flex-direction: column;
      gap: 18px;
    }
    .step-item {
      display: flex;
      align-items: flex-start;
      gap: 16px;
    }
    .step-num {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      background: var(--accent);
      color: white;
      font-size: .82rem;
      font-weight: 700;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }
    .step-content h4 {
      font-size: .9rem;
      font-weight: 700;
      color: white;
      margin-bottom: 3px;
    }
    .step-content p {
      font-size: .82rem;
      color: rgba(255,255,255,.6);
      line-height: 1.5;
    }
    .step-divider {
      width: 1px;
      height: 16px;
      background: rgba(255,255,255,.15);
      margin-left: 18px;
    }

    .main-content {
      max-width: 1200px;
      margin: 0 auto;
      padding: 60px 5% 80px;
      display: grid;
      grid-template-columns: 1fr 360px;
      gap: 32px;
      align-items: start;
    }

    .form-card {
      background: var(--white);
      border: 1px solid var(--gray-100);
      border-radius: 20px;
      box-shadow: var(--shadow);
      overflow: hidden;
    }
    .form-header {
      background: var(--gray-50);
      border-bottom: 1px solid var(--gray-100);
      padding: 28px 36px;
      display: flex;
      align-items: center;
      gap: 16px;
    }
    .form-header-icon {
      width: 48px;
      height: 48px;
      background: var(--navy);
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 1.1rem;
      flex-shrink: 0;
    }
    .form-header h2 {
      font-family: 'Playfair Display', serif;
      font-size: 1.25rem;
      color: var(--navy);
      margin-bottom: 2px;
    }
    .form-header p {
      font-size: .82rem;
      color: var(--gray-500);
    }

    .form-body {
      padding: 36px;
    }

    .form-section-title {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: .78rem;
      font-weight: 700;
      letter-spacing: .08em;
      text-transform: uppercase;
      color: var(--accent);
      margin-bottom: 20px;
      margin-top: 32px;
    }
    .form-section-title:first-child { margin-top: 0; }
    .form-section-title::after {
      content: '';
      flex: 1;
      height: 1px;
      background: var(--gray-100);
    }

    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
    }
    .form-grid.full { grid-template-columns: 1fr; }

    .field-group {
      display: flex;
      flex-direction: column;
      gap: 6px;
    }
    .field-group.span2 { grid-column: 1 / -1; }

    label {
      font-size: .82rem;
      font-weight: 600;
      color: var(--gray-700);
    }

    .field-wrap {
      position: relative;
    }
    .field-wrap i {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--gray-500);
      font-size: .85rem;
      pointer-events: none;
    }
    .field-wrap.textarea-wrap i {
      top: 16px;
      transform: none;
    }

    input, select, textarea {
      width: 100%;
      padding: 12px 14px 12px 40px;
      border: 1.5px solid var(--gray-300);
      border-radius: 10px;
      font-family: 'DM Sans', sans-serif;
      font-size: .9rem;
      color: var(--text);
      background: var(--white);
      transition: border-color .2s, box-shadow .2s;
      outline: none;
      appearance: none;
    }
    input:focus, select:focus, textarea:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(14,165,233,.12);
    }
    input::placeholder, textarea::placeholder { color: var(--gray-300); }
    textarea { resize: vertical; min-height: 110px; line-height: 1.6; }

    select {
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 14px center;
      padding-right: 38px;
      cursor: pointer;
    }

    .was-validated input:invalid,
    .was-validated select:invalid,
    .was-validated textarea:invalid {
      border-color: #ef4444;
      box-shadow: 0 0 0 3px rgba(239,68,68,.1);
    }
    .was-validated input:valid,
    .was-validated select:valid,
    .was-validated textarea:valid {
      border-color: #10b981;
    }
    .invalid-feedback {
      font-size: .78rem;
      color: #ef4444;
      display: none;
      margin-top: 4px;
    }
    .was-validated .field-group input:invalid ~ .invalid-feedback,
    .was-validated .field-group select:invalid ~ .invalid-feedback,
    .was-validated .field-group textarea:invalid ~ .invalid-feedback {
      display: block;
    }
    .was-validated .field-group input:invalid,
    .was-validated .field-group select:invalid,
    .was-validated .field-group textarea:invalid {
      border-color: #ef4444;
    }

    .form-actions {
      display: flex;
      gap: 12px;
      margin-top: 32px;
      flex-wrap: wrap;
    }
    .btn-submit {
      background: var(--navy);
      color: var(--white);
      border: none;
      border-radius: 10px;
      padding: 14px 28px;
      font-family: 'DM Sans', sans-serif;
      font-size: .92rem;
      font-weight: 600;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 10px;
      transition: background .2s, transform .15s, box-shadow .2s;
      flex: 1;
      justify-content: center;
    }
    .btn-submit:hover {
      background: #0f1e32;
      transform: translateY(-2px);
      box-shadow: 0 8px 24px rgba(26,46,74,.25);
    }
    .btn-reset {
      background: transparent;
      color: var(--gray-500);
      border: 1.5px solid var(--gray-300);
      border-radius: 10px;
      padding: 13px 22px;
      font-family: 'DM Sans', sans-serif;
      font-size: .9rem;
      font-weight: 500;
      cursor: pointer;
      transition: all .2s;
    }
    .btn-reset:hover {
      background: var(--gray-50);
      border-color: var(--gray-500);
      color: var(--gray-700);
    }

    .rdv-success {
      display: none;
      background: #ecfdf5;
      border: 1.5px solid #6ee7b7;
      border-radius: 12px;
      padding: 20px 24px;
      margin-top: 24px;
      gap: 14px;
      align-items: flex-start;
    }
    .rdv-success.show { display: flex; }
    .success-icon {
      width: 40px;
      height: 40px;
      background: #10b981;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 1rem;
      flex-shrink: 0;
    }
    .success-text h4 {
      font-size: .95rem;
      font-weight: 700;
      color: #065f46;
      margin-bottom: 4px;
    }
    .success-text p {
      font-size: .85rem;
      color: #047857;
      line-height: 1.5;
    }

    .sidebar {
      display: flex;
      flex-direction: column;
      gap: 20px;
      position: sticky;
      top: 84px;
    }

    .info-card {
      background: var(--white);
      border: 1px solid var(--gray-100);
      border-radius: 18px;
      box-shadow: 0 4px 20px rgba(0,0,0,.05);
      padding: 28px;
    }
    .info-card h3 {
      font-family: 'Playfair Display', serif;
      font-size: 1rem;
      color: var(--navy);
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .info-card h3 i {
      color: var(--accent);
      font-size: .9rem;
    }

    .contact-list {
      display: flex;
      flex-direction: column;
      gap: 14px;
    }
    .contact-row {
      display: flex;
      align-items: flex-start;
      gap: 12px;
    }
    .contact-row-icon {
      width: 34px;
      height: 34px;
      border-radius: 8px;
      background: var(--sky);
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--accent);
      font-size: .82rem;
      flex-shrink: 0;
    }
    .contact-row-text strong {
      display: block;
      font-size: .82rem;
      font-weight: 700;
      color: var(--navy);
      margin-bottom: 1px;
    }
    .contact-row-text span {
      font-size: .8rem;
      color: var(--gray-500);
    }

    .divider {
      height: 1px;
      background: var(--gray-100);
      margin: 18px 0;
    }

    .tip-box {
      background: linear-gradient(135deg, var(--navy), #1e3f6f);
      border-radius: 14px;
      padding: 24px;
      color: white;
    }
    .tip-box h4 {
      font-size: .9rem;
      font-weight: 700;
      color: #7dd3fc;
      margin-bottom: 8px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .tip-box p {
      font-size: .83rem;
      color: rgba(255,255,255,.75);
      line-height: 1.65;
    }

    .docs-list {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }
    .doc-item {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: .83rem;
      color: var(--gray-700);
    }
    .doc-item i {
      color: var(--accent);
      font-size: .8rem;
      width: 14px;
    }

    .modern-footer {
      font-family: 'DM Sans', sans-serif;
      background: #0f172a;
      color: white;
      padding-top: 70px;
      margin-top: 80px;
    }
    .footer-container {
      width: 90%;
      margin: auto;
      display: grid;
      grid-template-columns: 2fr 1fr 1fr 1.3fr;
      gap: 50px;
      padding-bottom: 50px;
    }
    .footer-brand h2 {
      font-family: 'Playfair Display', serif;
      font-size: 32px;
      margin-bottom: 18px;
      font-weight: 700;
      color: white;
    }
    .footer-brand span { color: #38bdf8; }
    .footer-brand p {
      color: #cbd5e1;
      line-height: 1.8;
      font-size: 15px;
      margin-bottom: 25px;
      max-width: 350px;
    }
    .footer-socials { display: flex; gap: 12px; }
    .footer-socials a {
      width: 45px;
      height: 45px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      background: rgba(255,255,255,.08);
      color: #cbd5e1;
      font-size: 1rem;
      text-decoration: none;
      transition: .3s;
    }
    .footer-socials a:hover {
      background: var(--accent);
      color: white;
      transform: translateY(-3px);
    }
    .footer-links h3,
    .footer-contact h3 {
      font-family: 'DM Sans', sans-serif;
      font-size: 18px;
      margin-bottom: 22px;
      color: white;
    }
    .footer-links {
      display: flex;
      flex-direction: column;
    }
    .footer-links a {
      color: #cbd5e1;
      text-decoration: none;
      margin-bottom: 14px;
      transition: .3s;
      font-size: 15px;
    }
    .footer-links a:hover {
      color: #38bdf8;
      transform: translateX(5px);
      display: inline-block;
    }
    .contact-item {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 18px;
      color: #cbd5e1;
      font-size: 15px;
    }
    .contact-item img {
      width: 18px;
      height: 18px;
      object-fit: contain;
    }
    .contact-item i {
      color: #38bdf8;
      width: 18px;
      font-size: .9rem;
    }
    .footer-bottom {
      border-top: 1px solid rgba(255,255,255,.08);
      padding: 22px 0;
      text-align: center;
    }
    .footer-bottom p { color: #94a3b8; font-size: 14px; }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(24px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    .fade-up { animation: fadeUp .6s ease both; }
    .fade-up-2 { animation: fadeUp .6s ease .1s both; }
    .fade-up-3 { animation: fadeUp .6s ease .2s both; }

    @media (max-width: 960px) {
      .page-hero-inner { grid-template-columns: 1fr; }
      .hero-visual-card { display: none; }
      .main-content { grid-template-columns: 1fr; }
      .sidebar { position: static; }
    }
    @media (max-width: 680px) {
      .form-grid { grid-template-columns: 1fr; }
      .form-grid .field-group.span2 { grid-column: 1; }
      .form-body { padding: 24px 20px; }
      .form-header { padding: 20px 24px; }
      .nav-links { display: none; }
      .footer-container { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 480px) {
      .footer-container { grid-template-columns: 1fr; gap: 40px; }
    }
  </style>
</head>
<body>

<nav>
  <div class="nav-logo">CHIFAA</div>
  <ul class="nav-links">
    <li><a href="{{ url('/') }}">Accueil</a></li>
    <li><a href="{{ url('/service') }}">Services</a></li>
    <li><a href="/Specialites.php">Spécialités</a></li>
    <li><a href="{{ url('/contact') }}">Contact</a></li>
  </ul>
  <div class="nav-actions">
    <a href="{{ route('login') }}" class="btn-login">
      <i class="fas fa-sign-in-alt"></i>
      Se connecter
    </a>
    <a href="{{ route('rdv') }}" class="btn-rdv">Prendre Rendez-vous</a>
  </div>
</nav>

<section class="page-hero">
  <div class="page-hero-inner">
    <div class="fade-up">
      <div class="hero-badge">
        <i class="fas fa-shield-alt"></i>
        Formulaire Sécurisé
      </div>
      <h1>Réservez votre consultation <em>en ligne</em></h1>
      <p>Choisissez votre spécialité, votre médecin, votre créneau — notre équipe confirmera votre rendez-vous dans les 24h.</p>
      <div class="hero-features">
        <div class="feature-chip"><i class="fas fa-clock"></i> Réponse sous 24h</div>
        <div class="feature-chip"><i class="fas fa-lock"></i> Données sécurisées</div>
        <div class="feature-chip"><i class="fas fa-check-circle"></i> Confirmation par SMS</div>
      </div>
    </div>
    <div class="hero-visual-card fade-up-2">
      <div class="info-steps">
        <div class="step-item">
          <div class="step-num">1</div>
          <div class="step-content">
            <h4>Remplissez le formulaire</h4>
            <p>Vos coordonnées, spécialité et motif de consultation.</p>
          </div>
        </div>
        <div class="step-divider"></div>
        <div class="step-item">
          <div class="step-num">2</div>
          <div class="step-content">
            <h4>Choisissez votre créneau</h4>
            <p>Sélectionnez le médecin, la date et l'heure souhaitées.</p>
          </div>
        </div>
        <div class="step-divider"></div>
        <div class="step-item">
          <div class="step-num">3</div>
          <div class="step-content">
            <h4>Confirmation rapide</h4>
            <p>Nous vous contactons pour valider votre rendez-vous.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<main class="main-content">
  <div class="form-card fade-up">
    <div class="form-header">
      <div class="form-header-icon"><i class="fas fa-calendar-check"></i></div>
      <div>
        <h2>Formulaire de Rendez-vous</h2>
        <p>Tous les champs marqués sont requis pour traiter votre demande.</p>
      </div>
    </div>
    <div class="form-body">
      <form id="rdvForm" novalidate>
        <div class="form-section-title">
          <i class="fas fa-user"></i>
          Informations Patient
        </div>
        <div class="form-grid">
          <div class="field-group">
            <label for="fullName">Nom complet</label>
            <div class="field-wrap">
              <i class="fas fa-user"></i>
              <input type="text" id="fullName" name="fullName" placeholder="Votre nom complet" required />
            </div>
            <span class="invalid-feedback">Veuillez entrer votre nom complet.</span>
          </div>
          <div class="field-group">
            <label for="phone">Téléphone</label>
            <div class="field-wrap">
              <i class="fas fa-phone"></i>
              <input type="tel" id="phone" name="phone" placeholder="+212 6X XX XX XX" required />
            </div>
            <span class="invalid-feedback">Veuillez entrer un numéro valide.</span>
          </div>
          <div class="field-group span2">
            <label for="email">Adresse email</label>
            <div class="field-wrap">
              <i class="fas fa-envelope"></i>
              <input type="email" id="email" name="email" placeholder="votre@email.com" required />
            </div>
            <span class="invalid-feedback">Veuillez entrer une adresse email valide.</span>
          </div>
        </div>

        <div class="form-section-title">
          <i class="fas fa-stethoscope"></i>
          Détails de la Consultation
        </div>
        <div class="form-grid">
          <div class="field-group">
            <label for="speciality">Spécialité</label>
            <div class="field-wrap">
              <i class="fas fa-notes-medical"></i>
              <select id="speciality" name="speciality" required>
                <option value="">Choisissez une spécialité</option>
                <option>Consultation générale</option>
                <option>Cardiologie</option>
                <option>Pédiatrie</option>
                <option>Gynécologie</option>
                <option>Dermatologie</option>
                <option>Radiologie</option>
                <option>Analyses médicales</option>
                <option>Urgences</option>
              </select>
            </div>
            <span class="invalid-feedback">Veuillez sélectionner une spécialité.</span>
          </div>
          <div class="field-group">
            <label for="doctor">Médecin</label>
            <div class="field-wrap">
              <i class="fas fa-user-md"></i>
              <select id="doctor" name="doctor" required>
                <option value="">Choisissez un médecin</option>
                <option>Dr Salima Benali</option>
                <option>Dr Youssef Alaoui</option>
                <option>Dr Miriam El Haddad</option>
                <option>Dr Amine Rachid</option>
              </select>
            </div>
            <span class="invalid-feedback">Veuillez sélectionner un médecin.</span>
          </div>
          <div class="field-group">
            <label for="date">Date souhaitée</label>
            <div class="field-wrap">
              <i class="fas fa-calendar-alt"></i>
              <input type="date" id="date" name="date" required />
            </div>
            <span class="invalid-feedback">Veuillez indiquer une date.</span>
          </div>
          <div class="field-group">
            <label for="time">Heure souhaitée</label>
            <div class="field-wrap">
              <i class="fas fa-clock"></i>
              <input type="time" id="time" name="time" required />
            </div>
            <span class="invalid-feedback">Veuillez indiquer une heure.</span>
          </div>
        </div>

        <div class="form-section-title">
          <i class="fas fa-comment-medical"></i>
          Motif de Consultation
        </div>
        <div class="form-grid full">
          <div class="field-group">
            <label for="reason">Décrivez brièvement votre motif</label>
            <div class="field-wrap textarea-wrap">
              <i class="fas fa-comment-dots"></i>
              <textarea id="reason" name="reason" rows="4" placeholder="Ex: douleurs thoraciques depuis 2 jours, bilan annuel, renouvellement d'ordonnance…" required></textarea>
            </div>
            <span class="invalid-feedback">Veuillez préciser le motif de consultation.</span>
          </div>
        </div>

        <div class="form-actions">
          <button class="btn-submit" type="submit">
            <i class="fas fa-calendar-check"></i>
            Envoyer ma demande
          </button>
          <button class="btn-reset" type="reset">
            <i class="fas fa-undo"></i>
            Réinitialiser
          </button>
        </div>
      </form>

      <div class="rdv-success" id="rdvSuccess">
        <div class="success-icon"><i class="fas fa-check"></i></div>
        <div class="success-text">
          <h4>Demande envoyée avec succès !</h4>
          <p>Merci. Votre demande de rendez-vous a été enregistrée. Notre équipe vous contactera dans les <strong>24 heures</strong> pour confirmer votre créneau.</p>
        </div>
      </div>
    </div>
  </div>

  <aside class="sidebar fade-up-3">
    <div class="info-card">
      <h3><i class="fas fa-headset"></i> Nous Contacter</h3>
      <div class="contact-list">
        <div class="contact-row">
          <div class="contact-row-icon"><i class="fas fa-phone-alt"></i></div>
          <div class="contact-row-text">
            <strong>Secrétariat</strong>
            <span>+212 6 55 00 00 00</span>
          </div>
        </div>
        <div class="contact-row">
          <div class="contact-row-icon"><i class="fas fa-clock"></i></div>
          <div class="contact-row-text">
            <strong>Horaires d'ouverture</strong>
            <span>Lun–Sam · 08h00 – 19h00</span>
          </div>
        </div>
        <div class="contact-row">
          <div class="contact-row-icon"><i class="fas fa-envelope"></i></div>
          <div class="contact-row-text">
            <strong>Email</strong>
            <span>contact@chifaa.ma</span>
          </div>
        </div>
      </div>
      <div class="divider"></div>
      <div class="docs-list">
        <div class="doc-item"><i class="fas fa-check-circle"></i> Carte Nationale d'Identité</div>
        <div class="doc-item"><i class="fas fa-check-circle"></i> Carnet de santé (si disponible)</div>
        <div class="doc-item"><i class="fas fa-check-circle"></i> Attestation d'assurance maladie</div>
        <div class="doc-item"><i class="fas fa-check-circle"></i> Ordonnances précédentes</div>
      </div>
    </div>

    <div class="tip-box">
      <h4><i class="fas fa-lightbulb"></i> Bon à savoir</h4>
      <p>Pour un rendez-vous avec un spécialiste, pensez à sélectionner la spécialité correspondante afin que nous vous orientions vers le médecin le plus adapté à votre situation.</p>
    </div>

    <div class="info-card">
      <h3><i class="fas fa-credit-card"></i> Modes de Paiement</h3>
      <div class="docs-list">
        <div class="doc-item"><i class="fas fa-money-bill-wave"></i> Espèces</div>
        <div class="doc-item"><i class="fas fa-credit-card"></i> Carte bancaire</div>
        <div class="doc-item"><i class="fas fa-file-medical"></i> Assurance maladie</div>
        <div class="doc-item"><i class="fas fa-handshake"></i> Mutuelle partenaire</div>
      </div>
    </div>

  </aside>
</main>

<footer class="modern-footer">
  <div class="footer-container">
    <div class="footer-brand">
      <h2>CHIFAA</h2>
      <p>Votre plateforme médicale moderne dédiée à la prise de rendez-vous, aux consultations en ligne et au suivi des patients.</p>
      <div class="footer-socials">
        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
        <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
        <a href="#" aria-label="Website"><i class="fas fa-globe"></i></a>
      </div>
    </div>
    <div class="footer-links">
      <h3>Navigation</h3>
      <a href="{{ url('/') }}">Accueil</a>
      <a href="{{ url('/service') }}">Services</a>
      <a href="{{ url('/specialites') }}">Spécialités</a>
      <a href="{{ url('/contact') }}">Contact</a>
    </div>
    <div class="footer-links">
      <h3>Services</h3>
      <a href="#">Consultation</a>
      <a href="#">Urgences</a>
      <a href="#">Radiologie</a>
      <a href="#">Analyses</a>
    </div>
    <div class="footer-contact">
      <h3>Contact</h3>
      <div class="contact-item">
        <img src="{{ asset('image/location.png') }}" alt="">
        <span>Taza, Maroc</span>
      </div>
      <div class="contact-item">
        <img src="{{ asset('image/phone.png') }}" alt="">
        <span>+212 6 00 00 00 00</span>
      </div>
      <div class="contact-item">
        <img src="{{ asset('image/mail.png') }}" alt="">
        <span>contact@chifaa.ma</span>
      </div>
    </div>
  </div>
  <div class="footer-bottom">
    <p>© 2026 CHIFAA Medical — Tous droits réservés.</p>
  </div>
</footer>

<script>
  const dateInput = document.getElementById('date');
  const today = new Date().toISOString().split('T')[0];
  dateInput.setAttribute('min', today);

  const rdvForm = document.getElementById('rdvForm');
  const rdvSuccess = document.getElementById('rdvSuccess');

  rdvForm.addEventListener('submit', function(e) {
    e.preventDefault();
    if (!rdvForm.checkValidity()) {
      rdvForm.classList.add('was-validated');
      const firstInvalid = rdvForm.querySelector(':invalid');
      if (firstInvalid) firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
      return;
    }
    rdvSuccess.classList.add('show');
    rdvSuccess.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    rdvForm.reset();
    rdvForm.classList.remove('was-validated');
  });

  rdvForm.addEventListener('reset', function() {
    rdvSuccess.classList.remove('show');
    rdvForm.classList.remove('was-validated');
  });
</script>
</body>
</html>
