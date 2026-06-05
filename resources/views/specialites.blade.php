<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Spécialités | CHIFAA Cabinet Médical</title>
  <meta name="description" content="Spécialités médicales disponibles au cabinet CHIFAA : cardiologie, pédiatrie, gynécologie, dermatologie et plus encore." />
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

    .nav-links a:hover { color: var(--navy); }
    .nav-links a.active {
      color: var(--navy);
      border-bottom: 2px solid var(--blue);
      padding-bottom: 2px;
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
    }

    .btn-login:hover {
      background: var(--gray-50);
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

    .btn-rdv:hover { background: var(--blue); transform: translateY(-1px); }

    /* ── HERO ── */
    .hero-spec {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 40px;
      align-items: center;
      padding: 72px 5% 60px;
      background: var(--white);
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

    .hero-spec h1 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(2rem, 3.5vw, 3rem);
      font-weight: 700;
      line-height: 1.2;
      color: var(--navy);
      margin-bottom: 20px;
    }

    .hero-spec h1 em {
      font-style: normal;
      color: var(--accent);
    }

    .hero-spec p {
      font-size: .97rem;
      color: var(--gray-500);
      line-height: 1.7;
      max-width: 440px;
      margin-bottom: 32px;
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
      display: inline-flex;
      align-items: center;
      gap: 8px;
      text-decoration: none;
      transition: background .2s, transform .15s, box-shadow .2s;
    }

    .btn-primary:hover {
      background: var(--blue);
      transform: translateY(-2px);
      box-shadow: 0 8px 24px rgba(37,99,235,.25);
    }

    .hero-image-card {
      width: 100%;
      max-width: 460px;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 20px 60px rgba(26,46,74,.18);
      aspect-ratio: 4/3;
      background: linear-gradient(135deg, #bae6fd, #dbeafe);
      display: flex;
      align-items: center;
      justify-content: center;
      margin-left: auto;
    }

    .hero-image-card img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    /* ── SECTION LABEL ── */
    .section-label {
      font-size: .75rem;
      font-weight: 700;
      letter-spacing: .1em;
      text-transform: uppercase;
      color: var(--accent);
      margin-bottom: 14px;
    }

    /* ── SPECIALTIES GRID ── */
    .specialties-section {
      padding: 80px 5%;
      background: var(--gray-50);
    }

    .specialties-section .section-header {
      text-align: center;
      margin-bottom: 56px;
    }

    .specialties-section h2 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(1.6rem, 2.5vw, 2.2rem);
      color: var(--navy);
      margin-bottom: 14px;
    }

    .specialties-section > .section-header > p {
      font-size: .95rem;
      color: var(--gray-500);
      max-width: 500px;
      margin: 0 auto;
      line-height: 1.7;
    }

    .spec-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px;
    }

    .spec-card {
      background: var(--white);
      border-radius: var(--radius);
      padding: 36px 28px;
      border: 1px solid var(--gray-100);
      transition: transform .25s, box-shadow .25s;
      cursor: pointer;
    }

    .spec-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 16px 40px rgba(26,46,74,.1);
    }

    .spec-card-icon {
      width: 52px;
      height: 52px;
      background: var(--sky);
      border-radius: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.4rem;
      color: var(--accent);
      margin-bottom: 20px;
    }

    .spec-card h3 {
      font-family: 'Playfair Display', serif;
      font-size: 1.05rem;
      font-weight: 700;
      color: var(--navy);
      margin-bottom: 10px;
    }

    .spec-card p {
      font-size: .88rem;
      color: var(--gray-500);
      line-height: 1.7;
      margin-bottom: 18px;
    }

    .spec-checklist {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    .spec-checklist li {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: .84rem;
      color: var(--gray-700);
    }

    .spec-checklist li::before {
      content: '✔';
      color: var(--accent);
      font-size: .75rem;
      flex-shrink: 0;
    }

    /* ── DOCTORS ── */
    .doctors-section {
      padding: 80px 5%;
      background: var(--white);
    }

    .doctors-section .section-header {
      text-align: center;
      margin-bottom: 56px;
    }

    .doctors-section h2 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(1.6rem, 2.5vw, 2.2rem);
      color: var(--navy);
      margin-bottom: 14px;
    }

    .doctors-section > .section-header > p {
      font-size: .95rem;
      color: var(--gray-500);
      max-width: 500px;
      margin: 0 auto;
      line-height: 1.7;
    }

    .doctors-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 24px;
    }

    .doctor-card {
      background: var(--white);
      border: 1px solid var(--gray-100);
      border-radius: var(--radius);
      padding: 28px 24px;
      text-align: center;
      transition: transform .25s, box-shadow .25s;
      cursor: pointer;
    }

    .doctor-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 16px 40px rgba(26,46,74,.1);
    }

    .doctor-avatar {
      width: 100px;
      height: 130px;
      border-radius: 20px;
      object-fit: cover;
      margin: 0 auto 16px;
      display: block;
      background: var(--sky);
    }

    .doctor-card h3 {
      font-size: .95rem;
      font-weight: 700;
      color: var(--navy);
      margin-bottom: 4px;
    }

    .doctor-card .spec-tag {
      display: inline-block;
      background: var(--sky);
      color: var(--accent);
      font-size: .78rem;
      font-weight: 600;
      padding: 3px 10px;
      border-radius: 20px;
      margin-bottom: 12px;
    }

    .doctor-card .exp-badge {
      font-size: .8rem;
      color: var(--gray-500);
      margin-bottom: 12px;
    }

    .doctor-card p {
      font-size: .82rem;
      color: var(--gray-500);
      line-height: 1.6;
    }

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
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: transform .2s, box-shadow .2s;
    }

    .btn-cta-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,.2); }

    .btn-cta-secondary {
      background: transparent;
      color: var(--white);
      border: 2px solid rgba(255,255,255,.4);
      border-radius: 10px;
      padding: 13px 28px;
      font-family: 'DM Sans', sans-serif;
      font-size: .92rem;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: border-color .2s, background .2s;
    }

    .btn-cta-secondary:hover { border-color: var(--white); background: rgba(255,255,255,.08); }

    /* ── FOOTER ── */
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

    .footer-brand p {
      color: #cbd5e1;
      line-height: 1.8;
      font-size: 15px;
      margin-bottom: 25px;
      max-width: 350px;
    }

    .footer-socials {
      display: flex;
      gap: 12px;
    }

    .footer-socials a {
      width: 45px;
      height: 45px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      background: rgba(255,255,255,.08);
      transition: 0.3s;
      text-decoration: none;
    }

    .footer-socials a:hover {
      background: rgba(255,255,255,.18);
    }

    .footer-socials a i {
      color: #cbd5e1;
      font-size: 18px;
    }

    .footer-links h3,
    .footer-contact h3 {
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
      transition: 0.3s;
      font-size: 15px;
    }

    .footer-links a:hover {
      color: #38bdf8;
      transform: translateX(5px);
    }

    .contact-item {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 18px;
      color: #cbd5e1;
      font-size: 15px;
    }

    .contact-item i {
      color: var(--accent);
      font-size: 16px;
      flex-shrink: 0;
    }

    .footer-contact-item{display:flex;align-items:center;gap:12px;margin-bottom:18px;color:#cbd5e1;font-size:15px;}
    .footer-contact-item img{width:18px;height:18px;object-fit:contain;}

    .footer-bottom {
      border-top: 1px solid rgba(255,255,255,0.08);
      padding: 22px 0;
      text-align: center;
    }

    .footer-bottom p {
      color: #94a3b8;
      font-size: 14px;
    }

    /* ── ANIMATIONS ── */
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(24px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .hero-left { animation: fadeUp .7s ease both; }
    .hero-visual { animation: fadeUp .7s ease .15s both; }
    .spec-card { animation: fadeUp .5s ease both; }
    .spec-card:nth-child(1) { animation-delay: .05s; }
    .spec-card:nth-child(2) { animation-delay: .1s; }
    .spec-card:nth-child(3) { animation-delay: .15s; }
    .spec-card:nth-child(4) { animation-delay: .2s; }
    .spec-card:nth-child(5) { animation-delay: .25s; }
    .spec-card:nth-child(6) { animation-delay: .3s; }

    /* ── RESPONSIVE ── */
    @media (max-width: 1100px) {
      .doctors-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 900px) {
      .hero-spec { grid-template-columns: 1fr; padding: 50px 5%; text-align: center; }
      .hero-spec p { margin: 0 auto 32px; }
      .hero-image-card { margin: 0 auto; }
      .spec-grid { grid-template-columns: repeat(2, 1fr); }
      .nav-links { display: none; }
      .footer-container { grid-template-columns: 1fr 1fr; }
    }

    @media (max-width: 600px) {
      .spec-grid { grid-template-columns: 1fr; }
      .doctors-grid { grid-template-columns: 1fr; }
      .footer-container { grid-template-columns: 1fr; gap: 40px; }
      .cta { padding: 50px 24px; margin: 0 0 60px; border-radius: 0; }
      .cta-btns { flex-direction: column; }
      .btn-cta-primary, .btn-cta-secondary { width: 100%; justify-content: center; }
    }
  </style>
</head>
<body>

<!-- ── NAV ── -->
<nav>
  <div class="nav-logo">CHIFAA</div>
  <ul class="nav-links">
    <li><a href="{{ route('home') }}">Accueil</a></li>
    <li><a href="{{ route('services') }}">Services</a></li>
    <li><a class="active" href="{{ route('specialites') }}">Spécialités</a></li>
    <li><a href="{{ route('tarifs') }}">Tarifs</a></li>
    <li><a href="{{ route('contact') }}">Contact</a></li>
  </ul>
  <div class="nav-actions">
    <a href="{{ route('login') }}" class="btn-login">
      <i class="fas fa-sign-in-alt"></i>
      Se connecter
    </a>
    <button class="btn-rdv"><a href="{{ route('rdv') }}">Prendre Rendez-vous</a></button>
  </div>
</nav>

<!-- ── HERO ── -->
<section class="hero-spec">
  <div class="hero-left">
    <div class="hero-badge">Soins Spécialisés</div>
    <h1>Des spécialistes dédiés à votre <em>santé</em> au quotidien.</h1>
    <p>CHIFAA rassemble une équipe de médecins qualifiés pour vous proposer un accompagnement spécialisé et humain dans chaque domaine de la santé.</p>
    <a href="{{ route('rdv') }}" class="btn-primary">
      <i class="fas fa-calendar-check"></i>
      Prendre rendez-vous
    </a>
  </div>

</section>

<!-- ── SPECIALTIES ── -->
<section class="specialties-section">
  <div class="section-header">
    <div class="section-label">Nos Spécialités</div>
    <h2>Des expertises médicales complètes</h2>
    <p>Nous couvrons un large éventail de besoins médicaux pour assurer une prise en charge globale de votre famille.</p>
  </div>
  <div class="spec-grid">

    <div class="spec-card">
      <div class="spec-card-icon"><i class="fa-solid fa-heart-pulse"></i></div>
      <h3>Cardiologie</h3>
      <p>Suivi des maladies cardiovasculaires, tests cardiaques, ECG et conseils préventifs.</p>
      <ul class="spec-checklist">
        <li>Bilan cardiaque complet</li>
        <li>Consultation et suivi personnalisé</li>
      </ul>
    </div>

    <div class="spec-card">
      <div class="spec-card-icon"><i class="fa-solid fa-baby-carriage"></i></div>
      <h3>Pédiatrie</h3>
      <p>Soins adaptés aux enfants, vaccinations et conseils aux parents.</p>
      <ul class="spec-checklist">
        <li>Suivi de croissance et développement</li>
        <li>Consultations familiales sécurisées</li>
      </ul>
    </div>

    <div class="spec-card">
      <div class="spec-card-icon"><i class="fa-solid fa-venus"></i></div>
      <h3>Gynécologie</h3>
      <p>Accompagnement féminin, suivi prénatal, dépistage et conseils de santé reproductive.</p>
      <ul class="spec-checklist">
        <li>Examens gynécologiques complets</li>
        <li>Suivi grossesse et contraception</li>
      </ul>
    </div>

    <div class="spec-card">
      <div class="spec-card-icon"><i class="fa-solid fa-face-smile"></i></div>
      <h3>Dermatologie</h3>
      <p>Diagnostic des affections cutanées et traitements non invasifs pour tous les âges.</p>
      <ul class="spec-checklist">
        <li>Soins des peaux sensibles</li>
        <li>Conseils sur l'hygiène et prévention</li>
      </ul>
    </div>

    <div class="spec-card">
      <div class="spec-card-icon"><i class="fa-solid fa-brain"></i></div>
      <h3>Neurologie</h3>
      <p>Prise en charge des troubles neurologiques et orientation vers des examens spécifiques.</p>
      <ul class="spec-checklist">
        <li>Bilan des troubles neurologiques</li>
        <li>Suivi migraine et neuropathies</li>
      </ul>
    </div>

    <div class="spec-card">
      <div class="spec-card-icon"><i class="fa-solid fa-droplet"></i></div>
      <h3>Endocrinologie</h3>
      <p>Gestion des déséquilibres hormonaux, diabète et troubles thyroïdiens.</p>
      <ul class="spec-checklist">
        <li>Suivi des patients diabétiques</li>
        <li>Conseils nutritionnels personnalisés</li>
      </ul>
    </div>

  </div>
</section>

<!-- ── DOCTORS ── -->
<section class="doctors-section">
  <div class="section-header">
    <div class="section-label">Notre Équipe</div>
    <h2>Des médecins experts à votre service</h2>
    <p>Une équipe pluridisciplinaire coordonnée pour vous offrir les meilleurs soins.</p>
  </div>
  <div class="doctors-grid">

    <div class="doctor-card">
      <img src="{{ asset('image/avatar1.png') }}" alt="Dr Salim Benali" class="doctor-avatar" />
      <h3>Dr Salim Benali</h3>
      <span class="spec-tag">Cardiologue</span>
      <div class="exp-badge"><i class="fas fa-star" style="color:#fbbf24;"></i> 12 ans d'expérience</div>
      <p>Expertise en pathologies cardiaques, évaluation du risque vasculaire et conseils de prévention. Lun, Mer, Ven · 09h–13h</p>
    </div>

    <div class="doctor-card">
      <img src="{{ asset('image/image2.png') }}" alt="Dr Youssef Alaoui" class="doctor-avatar" />
      <h3>Dr Youssef Alaoui</h3>
      <span class="spec-tag">Pédiatre</span>
      <div class="exp-badge"><i class="fas fa-star" style="color:#fbbf24;"></i> 10 ans d'expérience</div>
      <p>Spécialiste en suivi pédiatrique, vaccination et diagnostics infantiles. Mar, Jeu · 14h–18h</p>
    </div>

    <div class="doctor-card">
      <img src="{{ asset('image/avatar3.png') }}" alt="Dr Miriam El Haddad" class="doctor-avatar" />
      <h3>Dr Miriam El Haddad</h3>
      <span class="spec-tag">Gynécologue</span>
      <div class="exp-badge"><i class="fas fa-star" style="color:#fbbf24;"></i> 14 ans d'expérience</div>
      <p>Accompagnement gynécologique complet, suivi prénatal et conseils contraceptifs. Lun, Mer, Ven · 09h–13h</p>
    </div>

    <div class="doctor-card">
      <img src="{{ asset('image/avatar2.png') }}" alt="Dr Amine Rachid" class="doctor-avatar" />
      <h3>Dr Amine Rachid</h3>
      <span class="spec-tag">Dermatologue</span>
      <div class="exp-badge"><i class="fas fa-star" style="color:#fbbf24;"></i> 8 ans d'expérience</div>
      <p>Traitement des affections cutanées et conseils médicaux pour la peau. Mar, Jeu · 09h–13h</p>
    </div>

  </div>
</section>

<!-- ── CTA ── -->
<div class="cta">
  <h2>Prêt à prendre soin de votre santé&nbsp;?</h2>
  <p>Réservez votre créneau en quelques clics et bénéficiez d'une prise en charge rapide et experte.</p>
  <div class="cta-btns">
    <a href="{{ route('rdv') }}" class="btn-cta-primary">
      <i class="fas fa-calendar-check"></i>
      Prendre Rendez-vous en ligne
    </a>
    <a href="{{ route('contact') }}" class="btn-cta-secondary">
      <i class="fas fa-phone"></i>
      Nous Appeler · +212 (0) 555 00 00 00
    </a>
  </div>
</div>

<!-- ── FOOTER ── -->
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
      <a href="{{ route('home') }}">Accueil</a>
      <a href="{{ route('services') }}">Services</a>
      <a href="{{ route('specialites') }}">Spécialités</a>
      <a href="{{ route('contact') }}">Contact</a>
    </div>

    <div class="footer-links">
      <h3>Services</h3>
      <a href="#">Consultation</a>
      <a href="#">Urgences</a>
      <a href="#">Radiologie</a>
      <a href="#">Analyses</a>
    </div>

    <div class="footer-contact"><h3>Contact</h3>
      <div class="footer-contact-item">
        <img src="{{ asset('image/location.png') }}" alt="">
        <span>Taza, Maroc</span>
      </div>
      <div class="footer-contact-item">
        <img src="{{ asset('image/phone.png') }}" alt="">
        <span>+212 6 00 00 00 00</span>
      </div>
      <div class="footer-contact-item">
        <img src="{{ asset('image/mail.png') }}" alt="">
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
