<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tarifs | CHIFAA Cabinet Médical</title>
  <meta name="description" content="Tableau tarifaire du cabinet CHIFAA : consultations, échographie, analyses médicales, paiement carte et assurance." />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet" />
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

    .btn-rdv:hover { background: var(--blue); transform: translateY(-1px); }

    .hero-tarifs {
      padding: 72px 5% 60px;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 60px;
      align-items: center;
      background: var(--white);
    }

    .hero-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: #eff6ff;
      border: 1px solid #bfdbfe;
      color: #1d4ed8;
      font-size: .75rem;
      font-weight: 600;
      padding: 5px 12px;
      border-radius: 20px;
      margin-bottom: 20px;
      letter-spacing: .03em;
      text-transform: uppercase;
    }

    .hero-tarifs h1 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(2rem, 3vw, 2.8rem);
      font-weight: 700;
      color: var(--navy);
      line-height: 1.25;
      margin-bottom: 18px;
    }

    .hero-tarifs h1 em {
      font-style: normal;
      color: var(--accent);
    }

    .hero-tarifs p {
      font-size: .97rem;
      color: var(--gray-500);
      line-height: 1.75;
      max-width: 460px;
    }

    .hero-image-wrap {
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 20px 60px rgba(26,46,74,.14);
      aspect-ratio: 4/3;
      background: linear-gradient(135deg, #bae6fd, #dbeafe);
    }

    .hero-image-wrap img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .pricing-section {
      padding: 20px 5% 80px;
      background: var(--gray-50);
    }

    .section-label {
      font-size: .75rem;
      font-weight: 700;
      letter-spacing: .1em;
      text-transform: uppercase;
      color: var(--accent);
      margin-bottom: 10px;
      display: block;
    }

    .pricing-section h2 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(1.6rem, 2.5vw, 2.2rem);
      color: var(--navy);
      margin-bottom: 40px;
    }

    .pricing-layout {
      display: grid;
      grid-template-columns: 1fr 360px;
      gap: 28px;
      align-items: start;
    }

    .pricing-table-wrap {
      background: var(--white);
      border-radius: var(--radius);
      box-shadow: 0 4px 24px rgba(15,23,42,.07);
      overflow: hidden;
      border: 1px solid var(--gray-100);
    }

    .pricing-table {
      width: 100%;
      border-collapse: collapse;
    }

    .pricing-table thead {
      background: #eff6ff;
    }

    .pricing-table th {
      padding: 1rem 1.4rem;
      font-size: .82rem;
      font-weight: 600;
      color: var(--navy);
      text-align: left;
      letter-spacing: .03em;
      text-transform: uppercase;
    }

    .pricing-table td {
      padding: 1.1rem 1.4rem;
      font-size: .9rem;
      color: var(--gray-700);
      border-top: 1px solid var(--gray-100);
      vertical-align: middle;
    }

    .pricing-table tbody tr { transition: background .15s; }
    .pricing-table tbody tr:hover { background: #f0f7ff; }

    .pricing-table td:first-child {
      font-weight: 600;
      color: var(--navy);
    }

    .price-badge {
      display: inline-block;
      background: #eff6ff;
      color: #1d4ed8;
      font-weight: 700;
      font-size: .88rem;
      padding: 4px 12px;
      border-radius: 20px;
      white-space: nowrap;
    }

    .payment-card {
      background: var(--white);
      border-radius: var(--radius);
      box-shadow: 0 4px 24px rgba(15,23,42,.07);
      border: 1px solid var(--gray-100);
      padding: 2rem;
    }

    .payment-card h3 {
      font-family: 'Playfair Display', serif;
      font-size: 1.2rem;
      color: var(--navy);
      margin-bottom: 10px;
    }

    .payment-card > p {
      font-size: .88rem;
      color: var(--gray-500);
      line-height: 1.6;
      margin-bottom: 22px;
    }

    .payment-icons {
      display: flex;
      gap: 14px;
      margin-bottom: 24px;
    }

    .pay-icon {
      width: 52px;
      height: 52px;
      border-radius: 12px;
      background: #eff6ff;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.4rem;
      color: #1d4ed8;
    }

    .payment-list {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 12px;
      margin-bottom: 22px;
    }

    .payment-list li {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: .9rem;
      color: var(--gray-700);
    }

    .payment-list li::before {
      content: '';
      width: 18px;
      height: 18px;
      border-radius: 50%;
      background: #eff6ff;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' viewBox='0 0 10 10'%3E%3Cpath d='M2 5l2 2 4-4' stroke='%231d4ed8' stroke-width='1.5' fill='none' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: center;
    }

    .payment-card .note {
      font-size: .8rem;
      color: var(--gray-500);
      line-height: 1.6;
      padding-top: 16px;
      border-top: 1px solid var(--gray-100);
    }

    .cta-band {
      margin: 0 5% 80px;
      background: var(--navy);
      border-radius: 24px;
      padding: 56px 48px;
      text-align: center;
      position: relative;
      overflow: hidden;
    }

    .cta-band::before {
      content: '';
      position: absolute;
      inset: 0;
      background: radial-gradient(ellipse at 70% 50%, rgba(14,165,233,.18), transparent 60%);
      pointer-events: none;
    }

    .cta-band h2 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(1.6rem, 2.5vw, 2.2rem);
      color: var(--white);
      margin-bottom: 12px;
      position: relative;
    }

    .cta-band p {
      font-size: .95rem;
      color: rgba(255,255,255,.65);
      max-width: 420px;
      margin: 0 auto 32px;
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
      transition: transform .2s;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .btn-cta-primary:hover { transform: translateY(-2px); }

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

    .modern-footer {
      font-family: 'DM Sans', sans-serif;
      background: #0f172a;
      color: white;
      padding-top: 70px;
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
      transition: 0.3s;
      text-decoration: none;
    }

    .footer-socials img {
      width: 28px;
      height: 28px;
      object-fit: contain;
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
      font-family: 'DM Sans', sans-serif;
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

    .contact-item img {
      width: 18px;
      height: 18px;
      object-fit: contain;
    }

    .footer-bottom {
      border-top: 1px solid rgba(255,255,255,0.08);
      padding: 22px 0;
      text-align: center;
    }

    .footer-bottom p {
      color: #94a3b8;
      font-size: 14px;
    }

    @media (max-width: 900px) {
      .hero-tarifs {
        grid-template-columns: 1fr;
        padding: 48px 5% 40px;
        text-align: center;
      }
      .hero-tarifs p { margin: 0 auto; }
      .hero-image-wrap { max-width: 480px; margin: 0 auto; }
      .pricing-layout { grid-template-columns: 1fr; }
      .footer-container { grid-template-columns: 1fr 1fr; }
      .nav-links { display: none; }
    }

    @media (max-width: 600px) {
      .hero-tarifs h1 { font-size: 1.9rem; }
      .cta-band { padding: 44px 24px; margin: 0 0 60px; border-radius: 0; }
      .cta-btns { flex-direction: column; }
      .btn-cta-primary, .btn-cta-secondary { width: 100%; justify-content: center; }
      .footer-container { grid-template-columns: 1fr; gap: 40px; }
    }
  </style>
</head>
<body>

<nav>
  <div class="nav-logo">CHIFAA</div>
  <ul class="nav-links">
    <li><a href="{{ route('home') }}">Accueil</a></li>
    <li><a href="{{ route('services') }}">Services</a></li>
    <li><a href="{{ route('specialites') }}">Spécialités</a></li>
    <li><a class="active" href="{{ route('tarifs') }}">Tarifs</a></li>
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

<section class="hero-tarifs">
  <div>
    <span class="hero-badge"><i class="fas fa-tag" style="font-size:.7rem"></i> Tarifs</span>
    <h1>Tarifs clairs,<br><em>confiance totale.</em></h1>
    <p>Au cabinet CHIFAA, nous affichons des prix transparents pour toutes les consultations et examens, avec des modes de paiement adaptés à votre situation.</p>
  </div>
</section>

<section class="pricing-section">
  <span class="section-label">Nos Tarifs</span>
  <h2>Prestations et honoraires</h2>
  <div class="pricing-layout">
    <div class="pricing-table-wrap">
      <table class="pricing-table">
        <thead>
          <tr>
            <th>Service</th>
            <th>Description</th>
            <th>Tarif</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Consultation Générale</td>
            <td>Examen médical de premier recours et orientation clinique.</td>
            <td><span class="price-badge">200 DH</span></td>
          </tr>
          <tr>
            <td>Consultation Spécialiste</td>
            <td>Cardiologie, gynécologie, dermatologie et autres spécialités.</td>
            <td><span class="price-badge">300 DH</span></td>
          </tr>
          <tr>
            <td>Échographie</td>
            <td>Imagerie diagnostique non invasive pour les organes internes.</td>
            <td><span class="price-badge">250 DH</span></td>
          </tr>
          <tr>
            <td>Analyse Médicale</td>
            <td>Prélèvement sanguin ou biologique pour un diagnostic précis.</td>
            <td><span class="price-badge">150 DH</span></td>
          </tr>
          <tr>
            <td>Urgence non vitale</td>
            <td>Prise en charge rapide des situations urgentes non vitales.</td>
            <td><span class="price-badge">300 DH</span></td>
          </tr>
        </tbody>
      </table>
    </div>
    <div class="payment-card">
      <h3>Modes de paiement</h3>
      <p>Nous acceptons différents moyens de règlement afin de faciliter votre passage au cabinet.</p>
      <div class="payment-icons">
        <div class="pay-icon"><i class="fa-solid fa-credit-card"></i></div>
        <div class="pay-icon"><i class="fa-solid fa-wallet"></i></div>
        <div class="pay-icon"><i class="fa-solid fa-notes-medical"></i></div>
      </div>
      <ul class="payment-list">
        <li>Paiement par carte bancaire</li>
        <li>Espèces acceptées</li>
        <li>Prise en charge assurance maladie</li>
      </ul>
      <p class="note">Pour toute question sur votre complémentaire ou mutuelle, nos assistantes sont disponibles par téléphone au <strong>+212 6 00 00 00 00</strong>.</p>
    </div>
  </div>
</section>

<div class="cta-band">
  <h2>Prêt à prendre soin de votre santé&nbsp;?</h2>
  <p>Réservez votre créneau en quelques clics et bénéficiez d'une prise en charge rapide et experte.</p>
  <div class="cta-btns">
    <a href="{{ route('rdv') }}" class="btn-cta-primary">
      <i class="fas fa-calendar-check"></i> Prendre Rendez-vous en ligne
    </a>
    <a href="{{ route('contact') }}" class="btn-cta-secondary">
      <i class="fas fa-phone"></i> Nous Appeler · +212 (0) 555 00 00 00
    </a>
  </div>
</div>

<footer class="modern-footer">
  <div class="footer-container">
    <div class="footer-brand">
      <h2>CHIFAA</h2>
      <p>Votre plateforme médicale moderne dédiée à la prise de rendez-vous, aux consultations en ligne et au suivi des patients.</p>
      <div class="footer-socials">
        <a href="#"><img src="{{ asset('image/facebook.png') }}" alt="Facebook"></a>
        <a href="#"><img src="{{ asset('image/instagram.png') }}" alt="Instagram"></a>
        <a href="#"><img src="{{ asset('image/linkedin.png') }}" alt="LinkedIn"></a>
        <a href="#"><img src="{{ asset('image/website.png') }}" alt="Website"></a>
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
    <div class="footer-contact">
      <h3>Contact</h3>
      <div class="contact-item">
        <img src="{{ asset('image/location.png') }}" alt="Location">
        <span>Taza, Maroc</span>
      </div>
      <div class="contact-item">
        <img src="{{ asset('image/phone.png') }}" alt="Phone">
        <span>+212 6 00 00 00 00</span>
      </div>
      <div class="contact-item">
        <img src="{{ asset('image/mail.png') }}" alt="Email">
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
