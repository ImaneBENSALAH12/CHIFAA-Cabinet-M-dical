<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>CHIFAA – Cabinet Médical</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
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
      background: var(--white);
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
    .nav-logo::before {
      font-family: 'DM Sans', sans-serif;
      font-size: .9rem;
      color: var(--gray-500);
    }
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
    .nav-icon img{
      width: 20px;
      height: 20px;
      object-fit: contain;
    }
    .nav-icon {
      width: 36px; height: 36px;
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      cursor: pointer;
      font-size: .9rem;
      color: var(--gray-500);
    }
   
    /* ── BOUTON SE CONNECTER ── */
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
    }
    .btn-login:hover { 
      background: var(--white);
      color: var(--navy);
    }
    .btn-login i {
      font-size: 16px;
    }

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
    .btn-rdv:hover { background: var(--navy); transform: translateY(-1px); }

    /* ── HERO ── */
    .hero {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 40px;
      align-items: center;
      padding: 72px 5% 80px;
      background: var(--white);
      min-height: 85vh;
    }
    .hero-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: #ecfdf5;
      border: 1px solid #6ee7b7;
      color: #059669;
      font-size: .78rem;
      font-weight: 600;
      padding: 5px 12px;
      border-radius: 20px;
      margin-bottom: 24px;
      letter-spacing: .03em;
      text-transform: uppercase;
    }
    .hero-badge::before { content: '✔'; }
    .hero h1 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(2rem, 3.5vw, 3rem);
      font-weight: 700;
      line-height: 1.2;
      color: var(--navy);
      margin-bottom: 20px;
    }
    .hero h1 em {
      font-style: normal;
      color: var(--accent);
    }
    .hero p {
      font-size: .97rem;
      color: var(--gray-500);
      line-height: 1.7;
      max-width: 440px;
      margin-bottom: 32px;
    }
    .hero-btns {
      display: flex;
      gap: 14px;
      flex-wrap: wrap;
      margin-bottom: 36px;
    }
    .btn-primary {
      background: var(--navy);
      color: var(--white);
      border: none;
      border-radius: 10px;
      padding: 14px 24px;
      font-family: 'DM Sans', sans-serif;
      font-size: .92rem;
      font-weight: 600;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 8px;
      transition: background .2s, transform .15s, box-shadow .2s;
    }
    .btn-primary a {
      text-decoration: none;
      color: var(--white);
      display: flex; align-items: center; gap: 8px;
    }
    .btn-primary:hover {
      background: var(--navy);
      transform: translateY(-2px);
      box-shadow: 0 8px 24px;
    }
    .btn-secondary {
      background: transparent;
      color: var(--navy);
      border: 2px solid var(--navy);
      border-radius: 10px;
      padding: 13px 24px;
      font-family: 'DM Sans', sans-serif;
      font-size: .92rem;
      font-weight: 600;
      cursor: pointer;
      transition: background .2s, color .2s;
    }
    .btn-secondary a{
      text-decoration: none;
      color: var(--navy);
      display: flex; align-items: center; gap: 8px;
    }
    .btn-secondary:hover { background: var(--white); color: var(--navy); }
    .hero-practitioners {
      display: flex;
      align-items: center;
      gap: 12px;
    }
    .avatars {
      display: flex;
    }
    .avatar img{
      width: 36px; height: 36px;
      border-radius: 50%;
      border: 2px solid var(--white);
      margin-left: -10px;
      background: linear-gradient(135deg, var(--blue-light), var(--accent));
      display: flex; align-items: center; justify-content: center;
      font-size: .7rem;
      font-weight: 700;
      color: var(--navy);
    }
    .avatars .avatar:first-child { margin-left: 0; }
    .practitioners-text {
      font-size: .82rem;
      color: var(--gray-500);
      line-height: 1.4;
    }
    .practitioners-text strong { color: var(--navy); font-size: .88rem; }

    /* Hero image card */
    .hero-visual {
      position: relative;
      display: flex;
      justify-content: flex-end;
    }
    .hero-image-card {
      width: 100%;
      max-width: 460px;
      border-radius: 20px;
      overflow: hidden;
      position: relative;
      box-shadow: 0 20px 60px rgba(26,46,74,.18);
      background: linear-gradient(135deg, #bae6fd, #dbeafe, #e0f2fe);
      aspect-ratio: 4/5;
    }

    .hero-image-placeholder{
      width: 100%;
      height: 100%;
    }

    .hero-image-placeholder img{
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }
    .hero-live-badge {
      position: absolute;
      bottom: 24px;
      left: 24px;
      background: rgba(255,255,255,.95);
      backdrop-filter: blur(8px);
      border-radius: 12px;
      padding: 12px 18px;
      box-shadow: 0 4px 20px rgba(0,0,0,.12);
    }
    .live-dot {
      display: flex;
      align-items: center;
      gap: 6px;
      font-size: .78rem;
      font-weight: 600;
      color: var(--accent);
      margin-bottom: 2px;
    }
    .live-dot::before {
      content: '';
      width: 7px; height: 7px;
      border-radius: 50%;
      background: var(--accent);
      animation: pulse 1.5s infinite;
    }
    @keyframes pulse {
      0%, 100% { opacity: 1; }
      50% { opacity: .4; }
    }
    .live-text { font-size: .88rem; font-weight: 700; color: var(--navy); }
    .live-sub { font-size: .75rem; color: var(--gray-500); }

    /* ── STATS ── */
    .stats {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
      padding: 0 5% 80px;
    }
    .stat-card {
      border-radius: var(--radius);
      padding: 32px 28px;
      animation: fadeUp .6s ease both;
    }
    .stat-card:nth-child(1) { background: var(--navy); color: var(--white); animation-delay: .1s; }
    .stat-card:nth-child(2) { background: var(--sky); color: var(--navy); animation-delay: .2s; }
    .stat-card:nth-child(3) { background: var(--gray-50); border: 1px solid var(--gray-100); color: var(--navy); animation-delay: .3s; }
    .stat-icon img{
       width: 27px;
       height: 27px;
    }
    .stat-value {
      font-family: 'Playfair Display', serif;
      font-size: 2rem;
      font-weight: 700;
      margin-bottom: 8px;
    }
    .stat-card:nth-child(1) .stat-value { color: var(--white); }
    .stat-label {
      font-size: .85rem;
      line-height: 1.5;
      opacity: .8;
    }

    /* ── ABOUT ── */
    .about {
      padding: 80px 5%;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 60px;
      align-items: center;
    }
    .section-label {
      font-size: .75rem;
      font-weight: 700;
      letter-spacing: .1em;
      text-transform: uppercase;
      color: var(--accent);
      margin-bottom: 14px;
    }
    .about h2 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(1.6rem, 2.5vw, 2.2rem);
      color: var(--navy);
      line-height: 1.3;
      margin-bottom: 20px;
    }
    .about p {
      font-size: .95rem;
      color: var(--gray-500);
      line-height: 1.8;
      margin-bottom: 24px;
    }
    .checklist {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }
    .checklist li {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: .92rem;
      color: var(--gray-700);
    }
    .checklist li::before {
      content: '✔';
      color: var(--accent);
      font-weight: 700;
      flex-shrink: 0;
    }
    .about-images {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
    }
    .about-img {
      border-radius: var(--radius);
      overflow: hidden;
      aspect-ratio: 3/4;
      background: linear-gradient(135deg, #0f2b4d, #1e3f6f);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2.5rem;
    }
    .about-img:first-child { margin-top: 30px; }

    /* ── SPECIALTIES ── */
    .specialties {
      padding: 80px 5%;
      text-align: center;
      background: var(--gray-50);
    }

    .specialties h2 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(1.6rem, 2.5vw, 2.2rem);
      color: var(--navy);
      margin-bottom: 12px;
    }

    .specialties > p {
      font-size: .95rem;
      color: var(--gray-500);
      max-width: 500px;
      margin: 0 auto 48px;
      line-height: 1.7;
    }

    .spec-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 24px;
    }

    .spec-card {
      background: var(--white);
      border-radius: var(--radius);
      padding: 32px 24px;
      text-align: center;
      border: 1px solid var(--gray-100);
      transition: transform .25s, box-shadow .25s;
      cursor: pointer;
    }

    .spec-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 16px 40px rgba(26,46,74,.1);
    }

    .spec-icon {
      display: flex;
      justify-content: center;
      margin-bottom: 16px;
    }

    .spec-icon img {
      width: 30px;
      height: 30px;
      object-fit: contain;
    }

    .spec-card h3 {
      font-size: 1rem;
      font-weight: 700;
      color: var(--navy);
      margin-bottom: 10px;
    }

    .spec-card p {
      font-size: .84rem;
      color: var(--gray-500);
      line-height: 1.6;
    }

    /* ── TESTIMONIALS ── */
    .testimonials {
      padding: 80px 5%;
    }
    .testimonials-header {
      display: flex;
      align-items: flex-end;
      justify-content: space-between;
      margin-bottom: 40px;
    }
    .testimonials-header h2 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(1.6rem, 2.5vw, 2.2rem);
      color: var(--navy);
    }
    .testi-nav {
      display: flex;
      gap: 10px;
    }
    .testi-btn {
      width: 38px; height: 38px;
      border-radius: 50%;
      border: 1px solid var(--gray-300);
      background: transparent;
      cursor: pointer;
      font-size: .9rem;
      display: flex; align-items: center; justify-content: center;
      transition: background .2s, border-color .2s, color .2s;
    }
    .testi-btn:hover { background: var(--navy); border-color: var(--navy); color: var(--white); }
    .testi-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
    }
    .testi-card {
      background: var(--white);
      border: 1px solid var(--gray-100);
      border-radius: var(--radius);
      padding: 28px;
      transition: box-shadow .25s;
    }
    .testi-card:hover { box-shadow: 0 8px 30px rgba(0,0,0,.07); }
    .stars {
      color: #fbbf24;
      font-size: .9rem;
      letter-spacing: 2px;
      margin-bottom: 16px;
    }
    .testi-text {
      font-size: .88rem;
      color: var(--gray-700);
      line-height: 1.7;
      font-style: italic;
      margin-bottom: 20px;
    }
    .testi-author {
      display: flex;
      align-items: center;
      gap: 12px;
    }
    .author-avatar img{
      width: 30px; height: 30px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--blue-light), var(--accent));
      display: flex; align-items: center; justify-content: center;
      font-size: .8rem;
      font-weight: 700;
      color: var(--navy);
      flex-shrink: 0;
    }
    .author-name { font-size: .9rem; font-weight: 700; color: var(--navy); }
    .author-role { font-size: .78rem; color: var(--gray-500); }

    /* ── CTA ── */
    .cta {
      margin: 0 5% 80px;
      background: var(--navy);
      border-radius: 24px;
      padding: 72px 48px;
      text-align: center;
      position: relative;
      overflow: hidden;
    }
    .cta::before {
      content: '';
      position: absolute;
      inset: 0;
      background: radial-gradient(ellipse at 70% 50%, rgba(14,165,233,.2), transparent 60%);
      pointer-events: none;
    }
    .cta h2 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(1.8rem, 3vw, 2.6rem);
      color: var(--white);
      margin-bottom: 14px;
      position: relative;
    }
    .cta p {
      font-size: .95rem;
      color: rgba(255,255,255,.65);
      max-width: 440px;
      margin: 0 auto 36px;
      line-height: 1.7;
      position: relative;
    }
    .cta-btns {
      display: flex;
      gap: 16px;
      justify-content: center;
      flex-wrap: wrap;
      position: relative;
    }
    .btn-cta-primary a {
      text-decoration: none;
      color: var(--navy);
      display: flex; align-items: center; gap: 8px;
    }
    .btn-cta-primary {
      background: var(--white);
      color: var(--navy);
      border: none;
      border-radius: 10px;
      padding: 14px 28px;
      font-family: 'DM Sans', sans-serif;
      font-size: .92rem;
      font-weight: 700;
      cursor: pointer;
      transition: transform .2s, box-shadow .2s;
    }
    .btn-cta-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,.2); }
    .btn-cta-secondary a{
      text-decoration: none;
      color: var(--white);
      display: flex; align-items: center; gap: 8px;
    }
    .btn-cta-secondary {
      text-decoration: none;
      background: transparent;
      color: var(--white);
      border: 2px solid rgba(255,255,255,.4);
      border-radius: 10px;
      padding: 13px 28px;
      font-family: 'DM Sans', sans-serif;
      font-size: .92rem;
      font-weight: 600;
      cursor: pointer;
      display: flex; align-items: center; gap: 8px;
      transition: border-color .2s, background .2s;
    }
    .btn-cta-secondary:hover { border-color: var(--white); background: rgba(255,255,255,.08); }

    /* ── FOOTER ── */
    .modern-footer{
      font-family: 'DM Sans', sans-serif;
      background: #0f172a;
      color: white;
      padding-top: 70px;
      margin-top: 80px;
    }

    .footer-container{
      width: 90%;
      margin: auto;
      font-family: 'DM Sans', sans-serif;
      display: grid;
      grid-template-columns: 2fr 1fr 1fr 1.3fr;
      gap: 50px;
      padding-bottom: 50px;
    }

    .footer-brand h2{
      font-family: 'Playfair Display', serif;
      font-size: 32px;
      margin-bottom: 18px;
      font-weight: 700;
      color: white;
    }

    .footer-brand span{
      color: #38bdf8;
    }

    .footer-brand p{
      color: #cbd5e1;
      line-height: 1.8;
      font-size: 15px;
      margin-bottom: 25px;
      max-width: 350px;
    }

    .footer-socials{
      display: flex;
      gap: 12px;
    }

    .footer-socials a{
      width: 45px;
      height: 45px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      transition: 0.3s;
    }

    .footer-socials img{
      width: 28px;
      height: 28px;
      object-fit: contain;
    }

    .footer-links h3,
    .footer-contact h3{
      font-family: 'DM Sans', sans-serif;
      font-size: 18px;
      margin-bottom: 22px;
      color: white;
    }

    .footer-links{
      display: flex;
      flex-direction: column;
    }

    .footer-links a{
      font-family: 'DM Sans', sans-serif;
      color: #cbd5e1;
      text-decoration: none;
      margin-bottom: 14px;
      transition: 0.3s;
      font-size: 15px;
    }

    .footer-links a:hover{
      color: #38bdf8;
      transform: translateX(5px);
    }

    .contact-item{
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 18px;
      color: #cbd5e1;
      font-size: 15px;
    }

    .contact-item img{
      width: 18px;
      height: 18px;
      object-fit: contain;
    }

    .footer-bottom{
      border-top: 1px solid rgba(255,255,255,0.08);
      padding: 22px 0;
      text-align: center;
    }

    .footer-bottom p{
      color: #94a3b8;
      font-size: 14px;
    }

    /* RESPONSIVE */
    @media(max-width: 900px){
      .footer-container{
        grid-template-columns: 1fr 1fr;
      }
    }

    @media(max-width: 600px){
      .footer-container{
        grid-template-columns: 1fr;
        gap: 40px;
      }

      .footer-brand p{
        max-width: 100%;
      }
    }

    /* ── ANIMATIONS ── */
    @keyframes fadeUp {
      from {
        opacity: 0;
        transform: translateY(24px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .hero-left {
      animation: fadeUp .7s ease both;
    }

    .hero-visual {
      animation: fadeUp .7s ease .15s both;
    }

    .stat-card {
      animation: fadeUp .6s ease both;
    }

    /* ================= RESPONSIVE ================= */
    @media (max-width: 900px) {
      .hero {
        grid-template-columns: 1fr;
        padding: 50px 5%;
        min-height: auto;
        text-align: center;
      }

      .hero p{
        margin: auto;
        margin-bottom: 30px;
      }

      .hero-btns{
        justify-content: center;
      }

      .hero-practitioners{
        justify-content: center;
      }

      .hero-visual {
        justify-content: center;
        margin-top: 40px;
      }

      .stats {
        grid-template-columns: 1fr;
      }

      .about {
        grid-template-columns: 1fr;
        gap: 40px;
      }

      .about-images {
        grid-template-columns: 1fr 1fr;
      }

      .spec-grid {
        grid-template-columns: repeat(2, 1fr);
      }

      .testi-grid {
        grid-template-columns: 1fr;
      }

      .footer-container {
        grid-template-columns: 1fr 1fr;
      }

      .nav-links {
        display: none;
      }
    }

    @media (max-width: 600px) {
      .hero h1{
        font-size: 2rem;
      }

      .hero-btns{
        flex-direction: column;
        align-items: center;
      }

      .btn-primary,
      .btn-secondary{
        width: 100%;
        justify-content: center;
      }

      .about-images {
        grid-template-columns: 1fr;
      }

      .spec-grid {
        grid-template-columns: 1fr;
      }

      .footer-container {
        grid-template-columns: 1fr;
        gap: 40px;
      }

      .cta {
        padding: 50px 24px;
        margin: 0 0 60px;
        border-radius: 0;
      }

      .cta-btns{
        flex-direction: column;
      }

      .btn-cta-primary,
      .btn-cta-secondary{
        width: 100%;
        justify-content: center;
      }
    }
  </style>
</head>
<body>

<!-- NAV -->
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
    <!-- BOUTON SE CONNECTER -->
    <a href="{{ route('login') }}" class="btn-login">
      <i class="fas fa-sign-in-alt"></i>
      Se connecter
    </a>
    <!-- BOUTON PRENDRE RDV -->
    <button class="btn-rdv"><a href="{{ route('rendezvous') }}">Prendre Rendez-vous</a></button>
  </div>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="hero-left">
    <div class="hero-badge">Clinique Agréée</div>
    <h1>Votre santé, notre priorité <em>absolue</em> au quotidien.</h1>
    <p>CHIFAA Cabinet Médical allie expertise clinique et technologies de pointe pour vous offrir une expérience de soin personnalisée et sans friction.</p>
    <div class="hero-btns">
      <button class="btn-primary"><a href="RDV.php">Prendre Rendez-vous </a></button>
      <button class="btn-secondary"><a href="{{ route('services') }}">Nos Services</a></button>
    </div>
    <div class="hero-practitioners">
      <div class="avatars">
        <div class="avatar"><img src="image/avatar1.png" alt="Praticien 1"></div>
        <div class="avatar"><img src="image/avatar2.png" alt="Praticien 2"></div>
        <div class="avatar"><img src="image/avatar3.png" alt="Praticien 3"></div>
      </div>
      <div class="practitioners-text">
        <strong>+15 Praticiens</strong><br>
        Experts à votre service
      </div>
    </div>
  </div>
  <div class="hero-visual">
    <div class="hero-image-card">
      <div class="hero-image-placeholder"><img src="image/image2.png" alt="Hero Image"></div>
      <div class="hero-live-badge">
        <div class="live-dot">Consultation Live</div>
        <div class="live-text">24/7</div>
        <div class="live-sub">Accès prioritaire</div>
      </div>
    </div>
  </div>
</section>

<!-- STATS -->
<section class="stats">
  <div class="stat-card">
    <span class="stat-icon"><img src="image/image3.png" alt="Praticien 1"></span>
    <div class="stat-value">12 000+</div>
    <div class="stat-label">Patients satisfaits chaque année à travers le pays.</div>
  </div>
  <div class="stat-card">
    <span class="stat-icon"><img src="image/image4.png" alt="Praticien 2"></span>
    <div class="stat-value">15 Min</div>
    <div class="stat-label">Temps d'attente moyen pour une consultation sans rendez-vous.</div>
  </div>
  <div class="stat-card">
    <span class="stat-icon"><img src="image/image5.png" alt="Praticien 3"></span>
    <div class="stat-value">4.9/5</div>
    <div class="stat-label">Note moyenne basée sur plus de 2 500 avis vérifiés.</div>
  </div>
</section>

<!-- ABOUT -->
<section class="about">
  <div>
    <div class="section-label">Qui sommes-nous</div>
    <h2>Un héritage de soins, une vision moderne.</h2>
    <p>CHIFAA n'est pas seulement un cabinet médical ; c'est un écosystème de santé dédié à votre bien-être global. Fondé sur des valeurs d'empathie et de précision, nous utilisons les dernières avancées médicales pour diagnostiquer et traiter avec une efficacité inégalée.</p>
    <ul class="checklist">
      <li>Équipements de diagnostic de dernière génération</li>
      <li>Équipe pluridisciplinaire coordonnée</li>
      <li>Suivi numérique personnalisé via notre application</li>
    </ul>
  </div>
  <div class="about-images">
    <div class="about-img"><img src="image/image6.png" alt="About Image 1"></div>
    <div class="about-img" style="margin-top:0; margin-bottom:30px;"><img src="image/image7.png" alt="About Image 2"></div>
  </div>
</section>

<!-- SPECIALTIES -->
<section class="specialties">
  <div class="section-label">Nos Spécialités</div>
  <h2>Services Médicaux Complets</h2>
  <p>Nous couvrons un large éventail de besoins médicaux pour assurer une prise en charge globale de votre famille.</p>
  <div class="spec-grid">
    <div class="spec-card">
      <span class="spec-icon"><img src="image/image8.png" alt="Spec Icon 1"></span>
      <h3>Médecine Générale</h3>
      <p>Consultations quotidiennes, bilans de santé et suivi préventif complet.</p>
    </div>
    <div class="spec-card">
      <span class="spec-icon"><img src="image/image9.png" alt="Spec Icon 2"></span>
      <h3>Cardiologie</h3>
      <p>Expertise pointue du système cardiovasculaire avec tests d'effort.</p>
    </div>
    <div class="spec-card">
      <span class="spec-icon"><img src="image/image10.png" alt="Spec Icon 3"></span>
      <h3>Pédiatrie</h3>
      <p>Soins attentionnés pour le développement et la santé de vos enfants.</p>
    </div>
    <div class="spec-card">
      <span class="spec-icon"><img src="image/image11.png" alt="Spec Icon 4"></span>
      <h3>Imagerie</h3>
      <p>Radiographie et échographie ultra-précises avec résultats rapides.</p>
    </div>
  </div>
</section>

<!-- TESTIMONIALS -->
<section class="testimonials">
  <div class="testimonials-header">
    <div>
      <div class="section-label">Témoignages</div>
      <h2>Ce que nos patients disent</h2>
    </div>
    <div class="testi-nav">
      <button class="testi-btn">‹</button>
      <button class="testi-btn">›</button>
    </div>
  </div>
  <div class="testi-grid">
    <div class="testi-card">
      <div class="stars">☆ ☆ ☆ ☆ ☆</div>
      <p class="testi-text">« L'accueil est chaleureux et le Dr. s'est montré très à l'écoute. La plateforme de prise de rendez-vous est incroyablement fluide. Je recommande vivement ! »</p>
      <div class="testi-author">
        <div class="author-avatar"><img src="image/image12.png" alt="Author Avatar"></div>
        <div>
          <div class="author-name">Sarah Belkaid</div>
          <div class="author-role">Patient régulier</div>
        </div>
      </div>
    </div>
    <div class="testi-card">
      <div class="stars">☆ ☆ ☆ ☆ ☆</div>
      <p class="testi-text">« Un service d'exception. J'ai pu obtenir mes résultats d'analyses directement sur mon téléphone en moins de 24h. CHIFAA est à la pointe du progrès. »</p>
      <div class="testi-author">
        <div class="author-avatar"><img src="image/image13.jpg" alt="Author Avatar"></div>
        <div>
          <div class="author-name">Omar Mansour</div>
          <div class="author-role">Consultation Spécialisée</div>
        </div>
      </div>
    </div>
    <div class="testi-card">
      <div class="stars">☆ ☆ ☆ ☆ ☆</div>
      <p class="testi-text">« Cabinet très propre et moderne. L'équipe infirmière est d'une grande douceur avec les enfants. Une expérience très rassurante pour toute ma famille. »</p>
      <div class="testi-author">
        <div class="author-avatar"><img src="image/image14.jpg" alt="Author Avatar"></div>
        <div>
          <div class="author-name">Lila Younes</div>
          <div class="author-role">Maman de 3 enfants</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<div class="cta">
  <h2>Prêt à prendre soin de votre santé&nbsp;?</h2>
  <p>Réservez votre créneau en quelques clics et bénéficiez d'une prise en charge rapide et experte.</p>
  <div class="cta-btns">
    <button class="btn-cta-primary"><a href="RDV.php">Prendre Rendez-vous en ligne</a></button>
    <button class="btn-cta-secondary"><a href="{{ route('contact') }}"> Nous Appeler · +212 (0) 555 00 00 00</a></button>
  </div>
</div>

<!-- FOOTER -->
<footer class="modern-footer">

  <div class="footer-container">

    <div class="footer-brand">

      <h2>CHIFAA</h2>

      <p>
        Votre plateforme médicale moderne dédiée à la prise de rendez-vous,
        aux consultations en ligne et au suivi des patients.
      </p>

      <div class="footer-socials">
        <a href="#">
          <img src="image/facebook.png" alt="Facebook">
        </a>
        <a href="#">
          <img src="image/instagram.png" alt="Instagram">
        </a>
        <a href="#">
          <img src="image/linkedin.png" alt="LinkedIn">
        </a>
        <a href="#">
          <img src="image/website.png" alt="Website">
        </a>
      </div>
    </div>

    <div class="footer-links">
      <h3>Navigation</h3>
      <a href="{{ url('/') }}">Accueil</a>
      <a href="#">Services</a>
      <a href="#">Spécialités</a>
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

<script>
  // Détection du statut de connexion et mise à jour dynamique de la navbar
</script>
</body>
</html>
