<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Services | CHIFAA Cabinet Médical</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    :root{--navy:#1a2e4a;--blue:#2563eb;--blue-light:#bfdbfe;--sky:#e0f2fe;--accent:#0ea5e9;--white:#ffffff;--gray-50:#f8fafc;--gray-100:#f1f5f9;--gray-300:#cbd5e1;--gray-500:#64748b;--gray-700:#334155;--text:#0f172a;--radius:14px;}
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
    body{font-family:'DM Sans',sans-serif;color:var(--text);background:var(--gray-50);overflow-x:hidden;}
    nav{position:sticky;top:0;z-index:100;background:var(--white);border-bottom:1px solid var(--gray-100);display:flex;align-items:center;justify-content:space-between;padding:0 5%;height:64px;box-shadow:0 1px 12px rgba(0,0,0,.06);}
    .nav-logo{font-family:'Playfair Display',serif;font-size:1.2rem;font-weight:700;color:var(--navy);}
    .nav-links{display:flex;gap:32px;list-style:none;justify-content:center;align-items:center;flex:1;}
    .nav-links a{text-decoration:none;font-size:.9rem;font-weight:500;color:var(--gray-700);transition:color .2s;}
    .nav-links a:hover,.nav-links a.active{color:var(--navy);}
    .nav-links a.active{border-bottom:2px solid var(--blue);padding-bottom:2px;}
    .nav-actions{display:flex;align-items:center;gap:14px;}
    .btn-login{display:flex;align-items:center;gap:8px;padding:10px 16px;color:var(--navy);border-radius:8px;text-decoration:none;font-weight:600;font-size:.88rem;transition:all .2s;}
    .btn-login:hover{background:var(--gray-50);}
    .btn-rdv{background:var(--navy);color:var(--white);border:none;border-radius:8px;padding:10px 20px;font-family:'DM Sans',sans-serif;font-size:.88rem;font-weight:600;cursor:pointer;}
    .btn-rdv a{text-decoration:none;color:var(--white);}
    .hero-services{padding:72px 5% 56px;display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:center;background:var(--white);}
    .hero-badge{display:inline-flex;align-items:center;gap:6px;background:#ecfdf5;border:1px solid #6ee7b7;color:#059669;font-size:.78rem;font-weight:600;padding:5px 12px;border-radius:20px;margin-bottom:24px;letter-spacing:.03em;text-transform:uppercase;}
    .hero-services h1{font-family:'Playfair Display',serif;font-size:clamp(2rem,3vw,2.8rem);font-weight:700;line-height:1.2;color:var(--navy);margin-bottom:18px;}
    .hero-services h1 em{font-style:normal;color:var(--accent);}
    .hero-services p{font-size:.97rem;color:var(--gray-500);line-height:1.7;max-width:440px;margin-bottom:32px;}
    .hero-btns{display:flex;gap:14px;flex-wrap:wrap;}
    .btn-primary{background:var(--navy);color:var(--white);border:none;border-radius:10px;padding:14px 24px;font-family:'DM Sans',sans-serif;font-size:.92rem;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:8px;text-decoration:none;transition:background .2s,transform .15s;}
    .btn-primary:hover{background:#0f1d30;transform:translateY(-2px);}
    .btn-secondary{background:transparent;color:var(--navy);border:2px solid var(--navy);border-radius:10px;padding:13px 24px;font-family:'DM Sans',sans-serif;font-size:.92rem;font-weight:600;cursor:pointer;text-decoration:none;display:flex;align-items:center;gap:8px;}
    .services-section{padding:72px 5%;}
    .section-label{font-size:.75rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--accent);margin-bottom:10px;text-align:center;}
    .section-title{font-family:'Playfair Display',serif;font-size:clamp(1.6rem,2.5vw,2.2rem);color:var(--navy);text-align:center;margin-bottom:12px;}
    .section-sub{font-size:.95rem;color:var(--gray-500);text-align:center;max-width:520px;margin:0 auto 52px;line-height:1.7;}
    .services-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:22px;}
    .service-card{background:var(--white);border:1px solid var(--gray-100);border-radius:var(--radius);padding:28px 22px;transition:transform .25s,box-shadow .25s;}
    .service-card:hover{transform:translateY(-6px);box-shadow:0 16px 40px rgba(26,46,74,.1);}
    .service-icon{width:52px;height:52px;border-radius:16px;background:var(--sky);color:var(--accent);display:flex;align-items:center;justify-content:center;font-size:1.25rem;margin-bottom:16px;}
    .service-card h3{font-family:'Playfair Display',serif;font-size:1rem;font-weight:700;color:var(--navy);margin-bottom:10px;}
    .service-card p{font-size:.85rem;color:var(--gray-500);line-height:1.65;}
    .about-strip{margin:0 5% 80px;background:var(--white);border:1px solid var(--gray-100);border-radius:20px;padding:56px 48px;display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:center;}
    .hero-img-wrap {
      width: 100%;
      border-radius: 20px;
      overflow: hidden;
      aspect-ratio: 4/3;
      box-shadow: 0 20px 60px rgba(26,46,74,.12);
    }
    .hero-img-wrap img {
      width: 100%; height: 100%;
      object-fit: cover; display: block;
    }
    .about-strip h2{font-family:'Playfair Display',serif;font-size:clamp(1.5rem,2vw,2rem);color:var(--navy);margin-bottom:16px;}
    .about-strip p{font-size:.95rem;color:var(--gray-500);line-height:1.8;margin-bottom:24px;}
    .checklist{list-style:none;display:flex;flex-direction:column;gap:12px;}
    .checklist li{display:flex;align-items:flex-start;gap:10px;font-size:.92rem;color:var(--gray-700);}
    .checklist li i{color:var(--accent);margin-top:2px;}
    .modern-footer{background:#0f172a;color:white;padding-top:70px;}
    .footer-container{width:90%;margin:auto;display:grid;grid-template-columns:2fr 1fr 1fr 1.3fr;gap:50px;padding-bottom:50px;}
    .footer-brand h2{font-family:'Playfair Display',serif;font-size:32px;margin-bottom:18px;font-weight:700;color:white;}
    .footer-brand p{color:#cbd5e1;line-height:1.8;font-size:15px;margin-bottom:25px;max-width:350px;}
    .footer-socials{display:flex;gap:12px;}
    .footer-socials a{width:45px;height:45px;display:flex;align-items:center;justify-content:center;border-radius:50%;transition:.3s;}
    .footer-links h3,.footer-contact h3{font-size:18px;margin-bottom:22px;color:white;}
    .footer-links{display:flex;flex-direction:column;}
    .footer-links a{color:#cbd5e1;text-decoration:none;margin-bottom:14px;transition:.3s;font-size:15px;}
    .footer-links a:hover{color:#38bdf8;}
    .contact-item{display:flex;align-items:center;gap:12px;margin-bottom:18px;color:#cbd5e1;font-size:15px;}
    .footer-contact-item{display:flex;align-items:center;gap:12px;margin-bottom:18px;color:#cbd5e1;font-size:15px;}
    .footer-contact-item img{width:18px;height:18px;object-fit:contain;}
    .footer-bottom{border-top:1px solid rgba(255,255,255,.08);padding:22px 0;text-align:center;}
    .footer-bottom p{color:#94a3b8;font-size:14px;}
    @media(max-width:900px){.hero-services{grid-template-columns:1fr;padding:50px 5%;text-align:center;}.services-grid{grid-template-columns:repeat(2,1fr);}.about-strip{grid-template-columns:1fr;padding:40px 28px;}.footer-container{grid-template-columns:1fr 1fr;}.nav-links{display:none;}}
    @media(max-width:600px){.services-grid{grid-template-columns:1fr;}.footer-container{grid-template-columns:1fr;gap:40px;}}
  </style>
</head>
<body>
<nav>
  <div class="nav-logo">CHIFAA</div>
  <ul class="nav-links">
    <li><a href="{{ route('home') }}">Accueil</a></li>
    <li><a href="{{ route('services') }}" class="active">Services</a></li>
    <li><a href="{{ route('specialites') }}">Spécialités</a></li>
    <li><a href="{{ route('tarifs') }}">Tarifs</a></li>
    <li><a href="{{ route('contact') }}">Contact</a></li>
  </ul>
  <div class="nav-actions">
    <a href="{{ route('login') }}" class="btn-login"><i class="fas fa-sign-in-alt"></i> Se connecter</a>
    <button class="btn-rdv"><a href="{{ route('rdv') }}">Prendre Rendez-vous</a></button>
  </div>
</nav>

<section class="hero-services">
  <div>
    <div class="hero-badge">✔ Services Médicaux</div>
    <h1>Soins complets pour<br>chaque <em>situation</em></h1>
    <p>Au cabinet CHIFAA, nous proposons un ensemble de services de santé élaborés pour garantir un parcours patient fluide, rassurant et efficace.</p>
    <div class="hero-btns">
      <a href="{{ route('rdv') }}" class="btn-primary"><i class="fas fa-calendar-check"></i> Prendre Rendez-vous</a>
      <a href="{{ route('contact') }}" class="btn-secondary"><i class="fas fa-phone"></i> Nous contacter</a>
    </div>
  </div>
</section>

<section class="services-section">
  <div class="section-label">Nos Services</div>
  <h2 class="section-title">Prise en charge globale</h2>
  <p class="section-sub">Un éventail complet de spécialités médicales réunies sous un même toit pour votre confort et votre sécurité.</p>
  <div class="services-grid">
    <div class="service-card"><div class="service-icon"><i class="fa-solid fa-user-doctor"></i></div><h3>Consultation Générale</h3><p>Examen complet, diagnostic initial et orientation vers le spécialiste adapté.</p></div>
    <div class="service-card"><div class="service-icon"><i class="fa-solid fa-heart-pulse"></i></div><h3>Cardiologie</h3><p>Bilan cardiaque, électrocardiogramme et suivi des pathologies cardiovasculaires.</p></div>
    <div class="service-card"><div class="service-icon"><i class="fa-solid fa-baby-carriage"></i></div><h3>Pédiatrie</h3><p>Suivi des enfants, vaccinations, bilans de croissance et prise en charge pédiatrique.</p></div>
    <div class="service-card"><div class="service-icon"><i class="fa-solid fa-venus"></i></div><h3>Gynécologie</h3><p>Suivi prénatal, examens de dépistage et accompagnement féminin.</p></div>
    <div class="service-card"><div class="service-icon"><i class="fa-solid fa-face-smile"></i></div><h3>Dermatologie</h3><p>Diagnostic et traitement des affections cutanées pour tous les âges.</p></div>
    <div class="service-card"><div class="service-icon"><i class="fa-solid fa-x-ray"></i></div><h3>Radiologie</h3><p>Imagerie médicale de qualité : échographie, radiographie et examens structurés.</p></div>
    <div class="service-card"><div class="service-icon"><i class="fa-solid fa-vials"></i></div><h3>Analyses Médicales</h3><p>Analyses de laboratoire précises pour un diagnostic fiable.</p></div>
    <div class="service-card"><div class="service-icon"><i class="fa-solid fa-truck-medical"></i></div><h3>Urgences</h3><p>Accueil prioritaire et gestion rapide des situations non vitales.</p></div>
  </div>
</section>

<div class="about-strip">
  <div>
    <div class="section-label" style="text-align:left">Notre approche</div>
    <h2>Un parcours de soins fiable et bien coordonné</h2>
    <p>Nos équipes médicales travaillent en étroite collaboration pour proposer une prise en charge complète et personnalisée.</p>
    <ul class="checklist">
      <li><i class="fas fa-check"></i> Consultations de premier recours et suivi spécialisé.</li>
      <li><i class="fas fa-check"></i> Examens sur place et résultats fiables sous 24h.</li>
      <li><i class="fas fa-check"></i> Accompagnement administratif pour la prise en charge assurance.</li>
    </ul>
  </div>
  <div class="hero-img-wrap">
    <img src="{{ asset('image/imagemedcin.png') }}" alt="Notre équipe médicale">
  </div>
</div>

<footer class="modern-footer">
  <div class="footer-container">
    <div class="footer-brand"><h2>CHIFAA</h2><p>Votre plateforme médicale moderne dédiée à la prise de rendez-vous, aux consultations en ligne et au suivi des patients.</p></div>
    <div class="footer-links"><h3>Navigation</h3><a href="{{ route('home') }}">Accueil</a><a href="{{ route('services') }}">Services</a><a href="{{ route('specialites') }}">Spécialités</a><a href="{{ route('contact') }}">Contact</a></div>
    <div class="footer-links"><h3>Services</h3><a href="#">Consultation</a><a href="#">Urgences</a><a href="#">Radiologie</a><a href="#">Analyses</a></div>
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
  <div class="footer-bottom"><p>© 2026 CHIFAA Medical — Tous droits réservés.</p></div>
</footer>
</body>
</html>