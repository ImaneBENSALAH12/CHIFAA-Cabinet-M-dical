<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contact | CHIFAA Cabinet Médical</title>
  <meta name="description" content="Page de contact du cabinet CHIFAA : adresse complète, téléphone, email, horaires et carte Google Maps intégrée." />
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
    .nav-icon img {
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
    .btn-rdv:hover { background: #0f1d30; transform: translateY(-1px); }

    .hero-contact {
      padding: 72px 5% 56px;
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
    .hero-contact h1 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(2rem, 3vw, 2.8rem);
      font-weight: 700;
      line-height: 1.2;
      color: var(--navy);
      margin-bottom: 18px;
    }
    .hero-contact h1 em {
      font-style: normal;
      color: var(--accent);
    }
    .hero-contact p {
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
      text-decoration: none;
    }
    .btn-primary:hover {
      background: #0f1d30;
      transform: translateY(-2px);
      box-shadow: 0 8px 24px rgba(26,46,74,.2);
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
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .btn-secondary:hover { background: var(--gray-50); }

    .hero-contact-img {
      width: 100%;
      border-radius: 20px;
      overflow: hidden;
      aspect-ratio: 4/3;
      background: linear-gradient(135deg, #bae6fd, #dbeafe, #e0f2fe);
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 20px 60px rgba(26,46,74,.12);
    }
    .hero-contact-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .contact-body {
      padding: 0 5% 80px;
      display: grid;
      grid-template-columns: 1fr 1.5fr;
      gap: 28px;
    }

    .info-card,
    .form-card {
      background: var(--white);
      border: 1px solid var(--gray-100);
      border-radius: var(--radius);
      box-shadow: 0 4px 24px rgba(0,0,0,.05);
    }
    .info-card {
      padding: 32px 28px;
    }
    .form-card {
      padding: 36px 32px;
    }
    .info-card h2,
    .form-card h2 {
      font-family: 'Playfair Display', serif;
      font-size: 1.3rem;
      color: var(--navy);
      margin-bottom: 28px;
    }
    .info-item {
      display: flex;
      align-items: flex-start;
      gap: 14px;
      margin-bottom: 22px;
    }
    .info-icon {
      width: 42px; height: 42px;
      border-radius: 12px;
      background: var(--sky);
      display: flex; align-items: center; justify-content: center;
      flex-shrink: 0;
      color: var(--accent);
      font-size: 1rem;
    }
    .info-label {
      font-size: .85rem;
      font-weight: 600;
      color: var(--navy);
      margin-bottom: 3px;
    }
    .info-val {
      font-size: .88rem;
      color: var(--gray-500);
      line-height: 1.6;
    }

    .hours-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 8px;
      margin-top: 6px;
    }
    .hour-pill {
      background: var(--gray-50);
      border: 1px solid var(--gray-100);
      border-radius: 10px;
      padding: 8px 12px;
    }
    .hour-day {
      font-size: .75rem;
      font-weight: 600;
      color: var(--navy);
      margin-bottom: 2px;
    }
    .hour-time {
      font-size: .78rem;
      color: var(--gray-500);
    }

    .map-wrap {
      margin-top: 24px;
      border-radius: 12px;
      overflow: hidden;
      border: 1px solid var(--gray-100);
    }
    .map-wrap iframe {
      width: 100%;
      height: 210px;
      border: 0;
      display: block;
    }

    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
    }
    .form-group {
      margin-bottom: 18px;
    }
    .form-group label {
      display: block;
      font-size: .83rem;
      font-weight: 600;
      color: var(--navy);
      margin-bottom: 7px;
    }
    .form-group input,
    .form-group select,
    .form-group textarea {
      width: 100%;
      background: var(--gray-50);
      border: 1px solid var(--gray-100);
      border-radius: 10px;
      padding: 11px 14px;
      font-size: .9rem;
      font-family: 'DM Sans', sans-serif;
      color: var(--text);
      outline: none;
      transition: border-color .2s, background .2s;
    }
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
      border-color: var(--accent);
      background: var(--white);
      box-shadow: 0 0 0 3px rgba(14,165,233,.08);
    }
    .form-group select { appearance: none; cursor: pointer; }
    .form-group textarea { resize: vertical; min-height: 120px; }
    .btn-submit {
      width: 100%;
      background: var(--navy);
      color: var(--white);
      border: none;
      border-radius: 10px;
      padding: 14px;
      font-family: 'DM Sans', sans-serif;
      font-size: .95rem;
      font-weight: 600;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      transition: background .2s, transform .15s;
      margin-top: 4px;
    }
    .btn-submit:hover { background: #0f1d30; transform: translateY(-1px); }
    .success-alert {
      display: none;
      align-items: center;
      gap: 10px;
      background: #ecfdf5;
      border: 1px solid #6ee7b7;
      color: #059669;
      border-radius: 10px;
      padding: 14px 18px;
      font-size: .88rem;
      font-weight: 500;
      margin-top: 16px;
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
    .footer-socials {
      display: flex;
      gap: 12px;
    }
    .footer-socials a {
      width: 45px; height: 45px;
      display: flex; align-items: center; justify-content: center;
      border-radius: 50%;
      transition: 0.3s;
    }
    .footer-socials img {
      width: 28px; height: 28px;
      object-fit: contain;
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
    .footer-links a:hover { color: #38bdf8; transform: translateX(5px); }
    .footer-contact-item {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 18px;
      color: #cbd5e1;
      font-size: 15px;
    }
    .footer-contact-item img {
      width: 18px; height: 18px;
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

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(24px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    .hero-contact .hero-left { animation: fadeUp .7s ease both; }
    .hero-contact .hero-right { animation: fadeUp .7s ease .15s both; }
    .contact-body .info-card  { animation: fadeUp .6s ease .1s both; }
    .contact-body .form-card  { animation: fadeUp .6s ease .2s both; }

    @media (max-width: 900px) {
      .hero-contact {
        grid-template-columns: 1fr;
        padding: 50px 5%;
        text-align: center;
      }
      .hero-contact p { margin: 0 auto 28px; }
      .hero-btns { justify-content: center; }
      .contact-body { grid-template-columns: 1fr; }
      .footer-container { grid-template-columns: 1fr 1fr; }
      .nav-links { display: none; }
    }
    @media (max-width: 600px) {
      .hero-contact h1 { font-size: 1.8rem; }
      .form-row { grid-template-columns: 1fr; }
      .footer-container { grid-template-columns: 1fr; gap: 40px; }
      .footer-brand p { max-width: 100%; }
    }
  </style>
</head>
<body>

<nav>
  <div class="nav-logo">CHIFAA</div>
  <ul class="nav-links">
    <li><a href="{{ url('/') }}">Accueil</a></li>
    <li><a href="{{ url('/service') }}">Services</a></li>
    <li><a href="{{ url('/specialites') }}">Spécialités</a></li>
<li><a href="{{ route('tarifs') }}">Tarifs</a></li>
    <li><a class="active" href="{{ url('/contact') }}">Contact</a></li>
  </ul>
  <div class="nav-actions">
    <a href="{{ url('/login') }}" class="btn-login">
      <i class="fas fa-sign-in-alt"></i>
      Se connecter
    </a>
    <a href="{{ route('rdv') }}" class="btn-rdv">Prendre Rendez-vous</a>
  </div>
</nav>

<section class="hero-contact">
  <div class="hero-left">
    <div class="hero-badge">✔ Cabinet Agréé</div>
    <h1>Contactez notre cabinet<br><em>médical</em></h1>
    <p>Notre équipe se tient prête à vous accueillir dans un cadre sûr et professionnel. Retrouvez toutes nos coordonnées et écrivez-nous directement.</p>
    <div class="hero-btns">
      <a href="{{ route('rdv') }}" class="btn-primary"><i class="fas fa-calendar-check"></i> Prendre Rendez-vous</a>
      <a href="#contact-form" class="btn-secondary"><i class="fas fa-paper-plane"></i> Envoyer un message</a>
    </div>
  </div>
</section>

<div class="contact-body">
  <div class="info-card">
    <h2>Informations pratiques</h2>

    <div class="info-item">
      <div class="info-icon"><i class="fas fa-location-dot"></i></div>
      <div>
        <div class="info-label">Adresse complète</div>
        <div class="info-val">Avenue de la Santé 12<br>Taza 35000, Maroc</div>
      </div>
    </div>

    <div class="info-item">
      <div class="info-icon"><i class="fas fa-phone"></i></div>
      <div>
        <div class="info-label">Téléphone</div>
        <div class="info-val">+212 6 55 00 00 00</div>
      </div>
    </div>

    <div class="info-item">
      <div class="info-icon"><i class="fas fa-envelope"></i></div>
      <div>
        <div class="info-label">Email</div>
        <div class="info-val">contact@chifaa.com</div>
      </div>
    </div>

    <div class="info-item" style="margin-bottom:0">
      <div class="info-icon"><i class="fas fa-clock"></i></div>
      <div style="flex:1">
        <div class="info-label" style="margin-bottom:10px">Horaires</div>
        <div class="hours-row">
          <div class="hour-pill">
            <div class="hour-day">Lun – Ven</div>
            <div class="hour-time">08h00 – 19h00</div>
          </div>
          <div class="hour-pill">
            <div class="hour-day">Samedi</div>
            <div class="hour-time">09h00 – 14h00</div>
          </div>
        </div>
      </div>
    </div>

    <div class="map-wrap">
      <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d12772.44448838604!2d-3.973625263925298!3d34.25759724280164!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd781b7c1a6fb61d%3A0x409c4135a64c9e0!2sTaza%2C%20Maroc!5e0!3m2!1sfr!2sma!4v1700000000000!5m2!1sfr!2sma"
        allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>
  </div>

  <div class="form-card" id="contact-form">
    <h2>Formulaire de contact</h2>
    <form id="contactForm" novalidate>
      <div class="form-row">
        <div class="form-group">
          <label for="name">Nom complet</label>
          <input type="text" id="name" name="name" placeholder="Votre nom complet" required />
        </div>
        <div class="form-group">
          <label for="phone">Téléphone</label>
          <input type="tel" id="phone" name="phone" placeholder="+212 6X XX XX XX" required />
        </div>
      </div>
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="votre@email.com" required />
      </div>
      <div class="form-group">
        <label for="subject">Sujet</label>
        <select id="subject" name="subject" required>
          <option value="">Choisissez un sujet</option>
          <option value="rendez-vous">Demande de rendez-vous</option>
          <option value="question">Question médicale</option>
          <option value="tarifs">Informations sur les tarifs</option>
          <option value="autre">Autre</option>
        </select>
      </div>
      <div class="form-group">
        <label for="message">Message</label>
        <textarea id="message" name="message" placeholder="Expliquez votre demande…" required></textarea>
      </div>
      <button type="submit" class="btn-submit">
        <i class="fas fa-paper-plane"></i> Envoyer le message
      </button>
      <div class="success-alert" id="successAlert">
        <i class="fas fa-circle-check" style="font-size:1.1rem"></i>
        Votre message a été envoyé avec succès. Nous vous répondrons sous 24 heures.
      </div>
    </form>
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
      <a href="{{ url('/') }}">Accueil</a>
      <a href="{{ url('/service') }}">Services</a>
      <a href="/Specialites.php">Spécialités</a>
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

<script>
  document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    if (!this.checkValidity()) {
      this.classList.add('was-validated');
      return;
    }
    const alert = document.getElementById('successAlert');
    alert.style.display = 'flex';
    this.reset();
    setTimeout(() => alert.style.display = 'none', 5000);
  });
</script>

</body>
</html>
