<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Connexion | CHIFAA Cabinet Médical</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

  <style>
    :root {
      --navy:    #1a2e4a;
      --blue:    #2563eb;
      --blue-light: #bfdbfe;
      --sky:     #e0f2fe;
      --accent:  #0ea5e9;
      --white:   #ffffff;
      --gray-50: #f8fafc;
      --gray-100:#f1f5f9;
      --gray-300:#cbd5e1;
      --gray-500:#64748b;
      --gray-700:#334155;
      --text:    #0f172a;
      --radius:  14px;
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'DM Sans', sans-serif;
      color: var(--text);
      background: var(--white);
      overflow-x: hidden;
    }

    /* ─── NAVBAR ─── */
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
      text-decoration: none;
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
    .nav-links a:hover          { color: var(--navy); }
    .nav-links a.active         { color: var(--navy); border-bottom: 2px solid var(--blue); padding-bottom: 2px; }
    .nav-actions                { display: flex; align-items: center; gap: 14px; }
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
      transition: background .2s;
      background: transparent;
    }
    .btn-login:hover { background: var(--gray-50); }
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
    .btn-rdv a { text-decoration: none; color: var(--white); }
    .btn-rdv:hover { background: #0f1d30; transform: translateY(-1px); }

    /* ─── PAGE PRINCIPALE ─── */
    .auth-page {
      min-height: calc(100vh - 64px);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 60px 20px;
      background: var(--gray-50);
    }

    /* ─── CARD ─── */
    .auth-card {
      background: var(--white);
      border: 1px solid var(--gray-100);
      border-radius: 18px;
      padding: 2.4rem 2rem 2rem;
      width: 100%;
      max-width: 460px;
      box-shadow: 0 4px 24px rgba(0,0,0,.07);
    }

    .auth-logo {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 1.6rem;
    }
    .auth-logo-icon {
      width: 36px; height: 36px;
      background: var(--navy);
      border-radius: 8px;
      display: flex; align-items: center; justify-content: center;
      color: var(--white);
      font-size: 15px;
    }
    .auth-logo-text {
      font-family: 'Playfair Display', serif;
      font-weight: 700;
      font-size: 1.15rem;
      color: var(--navy);
    }
    .auth-logo-text span { color: var(--accent); }

    /* ─── ÉTAPES ─── */
    .auth-step         { display: none; }
    .auth-step.active  { display: block; }

    .auth-title {
      font-family: 'Playfair Display', serif;
      font-size: 26px;
      font-weight: 700;
      color: var(--navy);
      margin-bottom: 6px;
    }
    .auth-subtitle {
      font-size: 14px;
      color: var(--gray-500);
      margin-bottom: 1.6rem;
      line-height: 1.65;
    }

    /* ─── GRILLE RÔLES ─── */
    .roles-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 12px;
      margin-bottom: 1.6rem;
    }
    .role-card-btn {
      padding: 18px 8px;
      border: 1.5px solid var(--gray-300);
      border-radius: 12px;
      background: var(--gray-50);
      color: var(--gray-500);
      font-family: 'DM Sans', sans-serif;
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 8px;
      transition: border-color .2s, background .2s, color .2s;
      width: 100%;
    }
    .role-card-btn i { font-size: 28px; }
    .role-card-btn:hover,
    .role-card-btn.selected {
      border-color: var(--accent);
      background: #e0f2fe;
      color: #0369a1;
    }

    /* ─── RETOUR + BADGE ─── */
    .back-btn {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: none;
      border: none;
      cursor: pointer;
      font-family: 'DM Sans', sans-serif;
      font-size: 13px;
      color: var(--gray-500);
      margin-bottom: 1rem;
      padding: 0;
    }
    .back-btn:hover { color: var(--navy); }
    .role-badge {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      background: #e0f2fe;
      color: #0369a1;
      border-radius: 50px;
      padding: 5px 16px;
      font-size: 13px;
      font-weight: 600;
      margin-bottom: 1.1rem;
    }

    /* ─── ONGLETS ─── */
    .tab-row {
      display: flex;
      border-radius: 10px;
      overflow: hidden;
      border: 1.5px solid var(--gray-300);
      margin-bottom: 1.4rem;
    }
    .tab-btn {
      flex: 1;
      padding: 10px;
      background: var(--gray-50);
      color: var(--gray-500);
      border: none;
      font-family: 'DM Sans', sans-serif;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      transition: background .2s, color .2s;
    }
    .tab-btn.active { background: var(--navy); color: var(--white); }

    /* ─── ERREURS ─── */
    .auth-errors {
      border-radius: 10px;
      padding: 11px 16px;
      margin-bottom: 16px;
      font-size: 13px;
    }
    .auth-errors.danger {
      background: #fef2f2;
      border: 1.5px solid #fecaca;
      color: #dc2626;
    }
    .auth-errors.success {
      background: #ecfdf5;
      border: 1.5px solid #6ee7b7;
      color: #059669;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .auth-errors ul { padding: 0 0 0 16px; margin: 0; }

    /* ─── FORMULAIRE ─── */
    .form-group        { margin-bottom: 15px; }
    .form-label        { display: block; font-size: 13px; font-weight: 600; color: var(--gray-700); margin-bottom: 6px; }
    .input-wrap        { position: relative; display: flex; align-items: center; }
    .input-wrap .input-icon {
      position: absolute; left: 12px;
      font-size: 15px; color: var(--gray-500);
      pointer-events: none; z-index: 1;
    }
    .input-wrap input,
    .input-wrap select {
      width: 100%;
      padding: 11px 14px 11px 38px;
      border: 1.5px solid var(--gray-300);
      border-radius: 10px;
      font-family: 'DM Sans', sans-serif;
      font-size: 14px;
      color: var(--text);
      background: var(--gray-50);
      outline: none;
      transition: border-color .2s, box-shadow .2s;
    }
    .input-wrap input:focus,
    .input-wrap select:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(14,165,233,.12);
      background: var(--white);
    }
    .eye-toggle {
      position: absolute; right: 11px;
      background: none; border: none;
      cursor: pointer; color: var(--gray-500);
      font-size: 15px; padding: 3px;
    }
    .form-row-split    { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .form-row-sm       { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.3rem; }
    .remember-label    { display: flex; align-items: center; gap: 7px; font-size: 13px; color: var(--gray-700); cursor: pointer; }
    .forgot-link       { font-size: 13px; color: var(--accent); text-decoration: none; font-weight: 500; background: none; border: none; cursor: pointer; font-family: inherit; }
    .forgot-link:hover { text-decoration: underline; }

    /* ─── BOUTON SOUMETTRE ─── */
    .auth-submit {
      width: 100%;
      padding: 13px;
      background: var(--navy);
      color: var(--white);
      border: none;
      border-radius: 10px;
      font-family: 'DM Sans', sans-serif;
      font-size: .9rem;
      font-weight: 600;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      transition: opacity .2s, transform .15s;
    }
    .auth-submit:hover { opacity: .9; transform: translateY(-1px); }

    /* ─── NOTE SSL ─── */
    .ssl-note {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      margin-top: 1.2rem;
      font-size: 12px;
      color: var(--gray-500);
    }

    /* ─── FOOTER ─── */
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
      width: 42px; height: 42px;
      display: flex; align-items: center; justify-content: center;
      border-radius: 50%;
      border: 1px solid rgba(255,255,255,.15);
      color: #cbd5e1;
      text-decoration: none;
      font-size: 15px;
      transition: .3s;
    }
    .footer-socials a:hover { border-color: #38bdf8; color: #38bdf8; }
    .footer-links h3,
    .footer-contact h3 { font-size: 18px; margin-bottom: 22px; color: white; }
    .footer-links      { display: flex; flex-direction: column; }
    .footer-links a {
      color: #cbd5e1;
      text-decoration: none;
      margin-bottom: 14px;
      font-size: 15px;
      transition: .3s;
    }
    .footer-links a:hover { color: #38bdf8; transform: translateX(5px); }
    .contact-item {
      display: flex; align-items: center; gap: 12px;
      margin-bottom: 18px;
      color: #cbd5e1;
      font-size: 15px;
    }
    .contact-item i { color: #38bdf8; width: 18px; }
    .footer-bottom {
      border-top: 1px solid rgba(255,255,255,.08);
      padding: 22px 0;
      text-align: center;
    }
    .footer-bottom p { color: #94a3b8; font-size: 14px; }

    /* ─── RESPONSIVE ─── */
    @media (max-width: 900px) {
      .nav-links        { display: none; }
      .footer-container { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 600px) {
      .roles-grid           { grid-template-columns: 1fr; }
      .form-row-split       { grid-template-columns: 1fr; }
      .footer-container     { grid-template-columns: 1fr; gap: 40px; }
    }
  </style>
</head>
<body>

<!-- ═══════════════════════ NAVBAR ═══════════════════════ -->
<nav>
  <a href="{{ url('/') }}" class="nav-logo">CHIFAA<span>.</span></a>
  <ul class="nav-links">
    <li><a href="{{ url('/') }}">Accueil</a></li>
    <li><a href="{{ route('services') }}">Services</a></li>
    <li><a href="{{ route('specialites') }}">Spécialités</a></li>
    <li><a href="{{ route('tarifs') }}">Tarifs</a></li>
    <li><a href="{{ route('contact') }}">Contact</a></li>
  </ul>
  <div class="nav-actions">
    <a href="{{ route('login') }}" class="btn-login active">
      <i class="fas fa-sign-in-alt"></i> Se connecter
    </a>
    <button class="btn-rdv"><a href="{{ route('rendezvous') }}">Prendre Rendez-vous</a></button>
  </div>
</nav>

<!-- ═══════════════════════ CONTENU ═══════════════════════ -->
<main class="auth-page">
  <div class="auth-card">

    <div class="auth-logo">
      <div class="auth-logo-icon"><i class="fas fa-heartbeat"></i></div>
      <div class="auth-logo-text">CHIFAA<span>.</span></div>
    </div>

    <!-- ─── ÉTAPE 1 : Choix du rôle ─── -->
    <div id="step-role" class="auth-step active">
      <h1 class="auth-title">Bienvenue sur CHIFAA</h1>
      <p class="auth-subtitle">
        Sélectionnez votre espace pour commencer<br>votre session médicale sécurisée.
      </p>

      <div class="roles-grid">
        <button class="role-card-btn" data-role="medecin" data-label="Médecin" data-icon="fa-briefcase-medical" onclick="choisirRole(this)">
          <i class="fas fa-briefcase-medical"></i>Médecin
        </button>
        <button class="role-card-btn" data-role="secretaire" data-label="Secrétaire" data-icon="fa-clipboard-list" onclick="choisirRole(this)">
          <i class="fas fa-clipboard-list"></i>Secrétaire
        </button>
        <button class="role-card-btn" data-role="patient" data-label="Patient" data-icon="fa-user-circle" onclick="choisirRole(this)">
          <i class="fas fa-user-circle"></i>Patient
        </button>
      </div>

      <div class="ssl-note">
        <i class="fas fa-lock" style="font-size:11px"></i>
        Connexion chiffrée SSL 256-bits
      </div>
    </div>

    <!-- ─── ÉTAPE 2 : Formulaires ─── -->
    <div id="step-form" class="auth-step">

      <button class="back-btn" onclick="retour()">
        <i class="fas fa-arrow-left"></i> Changer d'espace
      </button>

      <div id="role-badge" class="role-badge"></div>

      <div class="tab-row">
        <button class="tab-btn active" id="tab-login" onclick="changerOnglet('login')">
          Se connecter
        </button>
        <button class="tab-btn" id="tab-register" onclick="changerOnglet('register')">
          Créer un compte
        </button>
      </div>

      <!-- Erreurs Laravel -->
      @if ($errors->any())
        <div class="auth-errors danger">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <!-- ── Formulaire CONNEXION ── -->
      <div id="pane-login">
        <form method="POST" action="{{ route('login.post') }}">
          @csrf
          <input type="hidden" name="role"    id="hidden-role-login">
          <input type="hidden" name="_onglet" value="login">

          <div class="form-group" id="email-group">
            <label class="form-label" for="email">Email</label>
            <div class="input-wrap">
              <i class="fas fa-envelope input-icon"></i>
              <input id="email" type="email" name="email"
                     value="{{ old('email') }}"
                     placeholder="prenom@exemple.ma"
                     autocomplete="email" required autofocus>
            </div>
          </div>

          <div class="form-group" id="medecin-select-group" style="display:none;">
            <label class="form-label" for="medecin-select">Choisissez votre nom</label>
            <div class="input-wrap">
              <i class="fas fa-user-md input-icon"></i>
              <select id="medecin-select" name="email" disabled>
                <option value="" disabled selected>Choisir le médecin</option>
                @foreach($medecins as $medecin)
                  <option value="{{ $medecin->email }}" {{ old('email') === $medecin->email ? 'selected' : '' }}>
                    Dr. {{ $medecin->nom }} {{ $medecin->prenom }} @if($medecin->specialite) — {{ $medecin->specialite }}@endif
                  </option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label" for="password">Mot de passe</label>
            <div class="input-wrap">
              <i class="fas fa-lock input-icon"></i>
              <input id="password" type="password" name="password"
                     placeholder="••••••••"
                     autocomplete="current-password" required>
              <button type="button" class="eye-toggle" onclick="togglePwd('password',this)" aria-label="Afficher">
                <i class="fas fa-eye"></i>
              </button>
            </div>
          </div>

          <div class="form-row-sm">
            <label class="remember-label">
              <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
              Se souvenir de moi
            </label>
            @if (Route::has('password.request'))
              <a href="{{ route('password.request') }}" class="forgot-link">Mot de passe oublié ?</a>
            @endif
          </div>

          <button type="submit" class="auth-submit">
            <i class="fas fa-sign-in-alt"></i> Se connecter
          </button>
        </form>
      </div>

      <!-- ── Formulaire INSCRIPTION ── -->
      <div id="pane-register" style="display:none">
        <form method="POST" action="{{ route('register.post') }}">
          @csrf
          <input type="hidden" name="role"    id="hidden-role-register">
          <input type="hidden" name="_onglet" value="register">

          <div class="form-row-split">
            <div class="form-group">
              <label class="form-label" for="prenom">Prénom</label>
              <div class="input-wrap">
                <i class="fas fa-user input-icon"></i>
                <input id="prenom" type="text" name="prenom"
                       value="{{ old('prenom') }}"
                       placeholder="Prénom" required>
              </div>
            </div>
            <div class="form-group">
              <label class="form-label" for="nom">Nom</label>
              <div class="input-wrap">
                <i class="fas fa-user input-icon"></i>
                <input id="nom" type="text" name="nom"
                       value="{{ old('nom') }}"
                       placeholder="Nom" required>
              </div>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label" for="reg-email">Email</label>
            <div class="input-wrap">
              <i class="fas fa-envelope input-icon"></i>
              <input id="reg-email" type="email" name="email"
                     value="{{ old('email') }}"
                     placeholder="prenom@exemple.ma"
                     autocomplete="email" required>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label" for="reg-password">Mot de passe</label>
            <div class="input-wrap">
              <i class="fas fa-lock input-icon"></i>
              <input id="reg-password" type="password" name="password"
                     placeholder="Min. 8 caractères" required>
              <button type="button" class="eye-toggle" onclick="togglePwd('reg-password',this)" aria-label="Afficher">
                <i class="fas fa-eye"></i>
              </button>
            </div>
          </div>

          <div class="form-group" style="margin-bottom:1.3rem">
            <label class="form-label" for="password_confirmation">Confirmer le mot de passe</label>
            <div class="input-wrap">
              <i class="fas fa-lock input-icon"></i>
              <input id="password_confirmation" type="password" name="password_confirmation"
                     placeholder="••••••••" required>
            </div>
          </div>

          <button type="submit" class="auth-submit">
            <i class="fas fa-user-plus"></i> Créer mon compte
          </button>
        </form>
      </div>

      <div class="ssl-note">
        <i class="fas fa-lock" style="font-size:11px"></i>
        Connexion chiffrée SSL 256-bits
      </div>

    </div>
  </div>
</main>

<!-- ═══════════════════════ FOOTER ═══════════════════════ -->
<footer class="modern-footer">
  <div class="footer-container">

    <div class="footer-brand">
      <h2>CHIFAA<span>.</span></h2>
      <p>Votre plateforme médicale moderne dédiée à la prise de rendez-vous, aux consultations en ligne et au suivi des patients.</p>
      <div class="footer-socials">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-linkedin-in"></i></a>
        <a href="#"><i class="fas fa-globe"></i></a>
      </div>
    </div>

    <div class="footer-links">
      <h3>Navigation</h3>
      <a href="{{ url('/') }}">Accueil</a>
      <a href="#">Services</a>
      <a href="#">Médecins</a>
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
      <div class="contact-item"><i class="fas fa-location-dot"></i><span>Taza, Maroc</span></div>
      <div class="contact-item"><i class="fas fa-phone"></i><span>+212 6 00 00 00 00</span></div>
      <div class="contact-item"><i class="fas fa-envelope"></i><span>contact@chifaa.ma</span></div>
    </div>

  </div>

  <div class="footer-bottom">
    <p>© 2026 CHIFAA Medical — Tous droits réservés.</p>
  </div>
</footer>

<!-- ═══════════════════════ SCRIPTS ═══════════════════════ -->
<script>
  const ICONS = { medecin:'fa-briefcase-medical', secretaire:'fa-clipboard-list', patient:'fa-user-circle' };

  function choisirRole(btn) {
    const role  = btn.dataset.role;
    const label = btn.dataset.label;
    document.getElementById('hidden-role-login').value    = role;
    document.getElementById('hidden-role-register').value = role;
    document.getElementById('role-badge').innerHTML =
      `<i class="fas ${ICONS[role]}"></i> ${label}`;
    toggleMedecinInput(role);
    document.getElementById('step-role').classList.remove('active');
    document.getElementById('step-form').classList.add('active');
  }

  function toggleMedecinInput(role) {
    const emailGroup      = document.getElementById('email-group');
    const medecinGroup    = document.getElementById('medecin-select-group');
    const emailInput      = document.getElementById('email');
    const medecinSelect   = document.getElementById('medecin-select');

    if (role === 'medecin') {
      emailGroup.style.display = 'none';
      medecinGroup.style.display = 'block';
      emailInput.disabled = true;
      medecinSelect.disabled = false;
      if (!medecinSelect.value) {
        medecinSelect.selectedIndex = 0;
      }
    } else {
      emailGroup.style.display = 'block';
      medecinGroup.style.display = 'none';
      emailInput.disabled = false;
      medecinSelect.disabled = true;
    }
  }

  function retour() {
    document.getElementById('step-form').classList.remove('active');
    document.getElementById('step-role').classList.add('active');
    changerOnglet('login');
  }

  function changerOnglet(onglet) {
    const isLogin = onglet === 'login';
    document.getElementById('pane-login').style.display    = isLogin ? 'block' : 'none';
    document.getElementById('pane-register').style.display = isLogin ? 'none'  : 'block';
    document.getElementById('tab-login').classList.toggle('active',  isLogin);
    document.getElementById('tab-register').classList.toggle('active', !isLogin);
  }

  function togglePwd(id, btn) {
    const inp  = document.getElementById(id);
    const show = inp.type === 'password';
    inp.type = show ? 'text' : 'password';
    btn.querySelector('i').className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
  }

  /* Restaurer l'état après redirection Laravel (erreurs de validation) */
  document.addEventListener('DOMContentLoaded', () => {
    const role   = '{{ old("role",   request("role",   "")) }}';
    const onglet = '{{ old("_onglet",request("_onglet","login")) }}';
    if (role) {
      const btn = document.querySelector(`.role-card-btn[data-role="${role}"]`);
      if (btn) choisirRole(btn);
      changerOnglet(onglet);
    }
  });
</script>

</body>
</html>
