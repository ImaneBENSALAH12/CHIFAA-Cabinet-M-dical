<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>CHIFAA – Connexion</title>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>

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
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'DM Sans', sans-serif;
      color: var(--text);
      background: var(--gray-500);
      overflow-x: hidden;
    }

    /* ── NAV ── */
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
    .nav-links a.active, .nav-links a:hover { color: var(--navy); }
    .nav-links a.active { border-bottom: 2px solid var(--blue); padding-bottom: 2px; }
    .nav-actions {
      display: flex;
      align-items: center;
      gap: 14px;
    }
    .nav-icon img { width: 20px; height: 20px; object-fit: contain; }
    .nav-icon {
      width: 36px; height: 36px;
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      cursor: pointer;
      font-size: .9rem;
      color: var(--gray-500);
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
    .btn-login:hover { background: var(--white); color: var(--navy); }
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
      text-decoration: none;
      display: inline-flex;
      align-items: center;
    }
    .btn-rdv:hover { background: #243d5e; transform: translateY(-1px); }

    /* ───────── HERO ───────── */
    .login-hero {
      min-height: calc(100vh - 64px);
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      padding: 60px 20px 40px;
      background: var(--gray-50);
    }

    .login-title {
      font-family: 'Playfair Display', serif;
      font-size: 42px;
      font-weight: 700;
      color: var(--navy);
      margin-bottom: 14px;
    }
    .login-subtitle {
      color: var(--gray-500);
      font-size: 1rem;
      max-width: 480px;
      line-height: 1.7;
      margin-bottom: 50px;
    }

    /* ───────── CARDS ───────── */
    .roles-container {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px;
      width: 90%;
      max-width: 1000px;
    }

    .role-card {
      background: var(--white);
      padding: 36px 28px 28px;
      border-radius: 18px;
      box-shadow: 0 4px 20px rgba(0,0,0,.07);
      transition: transform .3s, box-shadow .3s;
      text-align: center;
      border: 1.5px solid var(--gray-100);
    }

    .role-icon-wrap {
      width: 70px; height: 70px;
      background: var(--gray-100);
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      margin: 0 auto 20px;
      font-size: 28px;
      color: var(--gray-500);
      transition: background .3s, color .3s;
    }

    .role-card.featured .role-icon-wrap {
      background: #e0f2fe;
      color: var(--accent);
    }
    .role-card.featured h3 { color: var(--accent); }

    .role-card h3 {
      font-family: 'Playfair Display', serif;
      font-size: 1.25rem;
      color: var(--navy);
      margin-bottom: 10px;
    }
    .role-card p {
      font-size: 14px;
      color: var(--gray-500);
      margin-bottom: 24px;
      line-height: 1.6;
    }

    .role-btn {
      width: 100%;
      padding: 13px 20px;
      border: 1.5px solid var(--navy);
      background: transparent;
      color: var(--navy);
      font-family: 'DM Sans', sans-serif;
      font-weight: 600;
      font-size: .9rem;
      border-radius: 10px;
      cursor: pointer;
      transition: background .25s, color .25s, border-color .25s;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      text-decoration: none;
    }
    .role-card.featured .role-btn {
      background: var(--accent);
      border-color: var(--accent);
      color: var(--white);
    }
    .role-btn:hover {
      background: var(--gray-50);
      color: var(--navy);
    }
    .role-btn:focus { outline: 3px solid var(--blue-light); }

    /* Security note */
    .hero-footer-note {
      margin-top: 40px;
      display: flex;
      align-items: center;
      gap: 20px;
      color: var(--gray-500);
      font-size: .82rem;
    }
    .hero-footer-note span { display: flex; align-items: center; gap: 6px; }
    .hero-footer-note a { color: var(--gray-500); text-decoration: underline; }
    .dot-sep { color: var(--gray-300); }

    /* ───────── FOOTER ───────── */
    .modern-footer {
      font-family: 'DM Sans', sans-serif;
      background: #0f172a;
      color: white;
      padding-top: 70px;
      margin-top: 0;
    }
    .footer-container {
      width: 90%;
      margin: auto;
      font-family: 'DM Sans', sans-serif;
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
      width: 45px; height: 45px;
      display: flex; align-items: center; justify-content: center;
      border-radius: 50%;
      transition: 0.3s;
    }
    .footer-socials img { width: 28px; height: 28px; object-fit: contain; }
    .footer-links h3, .footer-contact h3 {
      font-family: 'DM Sans', sans-serif;
      font-size: 18px;
      margin-bottom: 22px;
      color: white;
    }
    .footer-links { display: flex; flex-direction: column; }
    .footer-links a {
      font-family: 'DM Sans', sans-serif;
      color: #cbd5e1;
      text-decoration: none;
      margin-bottom: 14px;
      transition: 0.3s;
      font-size: 15px;
    }
    .footer-links a:hover { color: #38bdf8; transform: translateX(5px); }
    .contact-item {
      display: flex; align-items: center; gap: 12px;
      margin-bottom: 18px;
      color: #cbd5e1;
      font-size: 15px;
    }
    .contact-item img { width: 18px; height: 18px; object-fit: contain; }
    .footer-bottom {
      border-top: 1px solid rgba(255,255,255,0.08);
      padding: 22px 0;
      text-align: center;
    }
    .footer-bottom p { color: #94a3b8; font-size: 14px; }

    /* ───────── RESPONSIVE ───────── */
    @media (max-width: 900px) {
      .roles-container { grid-template-columns: 1fr; }
      .nav-links { display: none; }
      .footer-container { grid-template-columns: 1fr 1fr; }
      .login-title { font-size: 30px; }
    }
    @media (max-width: 600px) {
      .footer-container { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>

<!-- ── NAV ── -->
<nav>
  <div class="nav-logo">CHIFAA</div>
  <ul class="nav-links">
    <li><a href="{{ url('/') }}">Accueil</a></li>
    <li><a href="{{ route('services') }}">Services</a></li>
    <li><a href="{{ route('specialites') }}">Spécialités</a></li>
    <li><a href="{{ route('tarifs') }}">Tarifs</a></li>
    <li><a href="{{ route('contact') }}">Contact</a></li>
  </ul>
  <div class="nav-actions">
    <a href="{{ route('login') }}" class="btn-login">
      <i class="fas fa-sign-in-alt"></i>
      Se connecter
    </a>
    <a href="{{ route('rendezvous') }}" class="btn-rdv">Prendre Rendez-vous</a>
  </div>
</nav>

<!-- ── HERO ── -->
<section class="login-hero">

  <h1 class="login-title">Bienvenue sur CHIFAA</h1>
  <p class="login-subtitle">
    Veuillez sélectionner votre espace de travail pour commencer<br>votre session médicale sécurisée.
  </p>

  <!-- CARDS ROLES -->
  <div class="roles-container">

    <div class="role-card">
      <div class="role-icon-wrap"><i class="fas fa-briefcase-medical"></i></div>
      <h3>Médecin</h3>
      <p>Accédez à vos consultations, dossiers patients et planning chirurgical en temps réel.</p>
      <a href="{{ route('medecin.dashboard') }}" class="role-btn" data-role="medecin">Entrer</a>
    </div>

    <div class="role-card featured">
      <div class="role-icon-wrap"><i class="fas fa-user-circle"></i></div>
      <h3>Patient</h3>
      <p>Consultez vos résultats, prenez rendez-vous et gérez vos informations de santé.</p>
      <a href="{{ route('patient.dashboard') }}" class="role-btn" data-role="patient">Entrer</a>
    </div>

    <div class="role-card">
      <div class="role-icon-wrap"><i class="fas fa-clipboard-list"></i></div>
      <h3>Secrétaire</h3>
      <p>Gérez les rendez-vous, l'accueil des patients et la facturation administrative.</p>
      <a href="#" class="role-btn" data-role="secretaire">Entrer</a>
    </div>

  </div>

  <!-- Note sécurité -->
  <div class="hero-footer-note">
    <span><i class="fas fa-lock" style="font-size:11px"></i> Connexion chiffrée SSL 256-bits</span>
    <span class="dot-sep">•</span>
    <span><i class="fas fa-question-circle" style="font-size:11px"></i> <a href="#">Besoin d'aide pour accéder ?</a></span>
  </div>

</section>

<!-- ── FOOTER ── -->
<footer class="modern-footer">
  <div class="footer-container">

    <div class="footer-brand">
      <h2>CHIFAA</h2>
      <p>
        Votre plateforme médicale moderne dédiée à la prise de rendez-vous,
        aux consultations en ligne et au suivi des patients.
      </p>
      <div class="footer-socials">
        <a href="#"><img src="image/facebook.png" alt="Facebook"></a>
        <a href="#"><img src="image/instagram.png" alt="Instagram"></a>
        <a href="#"><img src="image/linkedin.png" alt="LinkedIn"></a>
        <a href="#"><img src="image/website.png" alt="Website"></a>
      </div>
    </div>

    <div class="footer-links">
      <h3>Navigation</h3>
      <a href="{{ url('/') }}">Accueil</a>
      <a href="#">Services</a>
      <a href="{{ route('medecins') }}">Médecins</a>
      <a href="{{ route('contact') }}">Contact</a>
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
        <img src="image/location.png" alt="">
        <span>Taza, Maroc</span>
      </div>
      <div class="contact-item">
        <img src="image/phone.png" alt="">
        <span>+212 6 00 00 00 00</span>
      </div>
      <div class="contact-item">
        <img src="image/mail.png" alt="">
        <span>contact@chifaa.ma</span>
      </div>
    </div>

  </div>

  <div class="footer-bottom">
    <p>© 2026 CHIFAA Medical — Tous droits réservés.</p>
  </div>
</footer>

</body>
</html>
