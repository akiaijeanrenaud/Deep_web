<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
  <meta name="description" content="METFPA-DEEP - Direction des Établissements d'Enseignement Privés" />
  <title>Accueil - METFPA-DEEP</title>

  <link rel="shortcut icon" href="{{ asset('FRONTEND/images/images.png') }}" />
  {{-- Google Fonts --}}
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800;900&family=Poppins:wght@200;300;400;500;600;700;800&family=Dosis:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  {{-- Bootstrap 5 CSS --}}
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

  {{-- Font Awesome --}}
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  {{-- Plugin CSS --}}
  <link rel="stylesheet" type="text/css" href="{{ asset('FRONTEND/css/plugins-css.css') }}" />
  <link rel="stylesheet" type="text/css" href="{{ asset('FRONTEND/css/typography.css') }}" />
  <link rel="stylesheet" type="text/css" href="{{ asset('FRONTEND/css/shortcodes/shortcodes.css') }}" />
  <link rel="stylesheet" type="text/css" href="{{ asset('FRONTEND/css/style.css') }}" />

  <style>
    /* ==========================================
       VARIABLES & BASE
    ========================================== */
    :root {
      --orange:        #ff8000;
      --orange-dark:   #e65c00;
      --orange-light:  #fff4e8;
      --vert:          #1a6b3c;
      --vert-dark:     #145230;
      --vert-light:    #e8f5ee;
      --blanc:         #ffffff;
      --gris-clair:    #f4f6f9;
      --gris-texte:    #555555;
      --noir-titre:    #1a1a2e;
      --shadow-sm:     0 2px 12px rgba(0,0,0,0.06);
      --shadow-md:     0 8px 30px rgba(0,0,0,0.10);
      --shadow-lg:     0 20px 60px rgba(0,0,0,0.14);
      --radius:        12px;
      --radius-lg:     20px;
      --transition:    all 0.35s cubic-bezier(0.4,0,0.2,1);
    }

    *, *::before, *::after { box-sizing: border-box; }

    html { scroll-behavior: smooth; }

    body {
      font-family: 'Poppins', sans-serif;
      color: var(--gris-texte);
      background: var(--blanc);
      overflow-x: hidden;
    }

    h1, h2, h3, h4, h5, h6 {
      font-family: 'Montserrat', sans-serif;
      color: var(--noir-titre);
      font-weight: 700;
    }

    a { text-decoration: none; transition: var(--transition); }
    img { max-width: 100%; height: auto; }

    /* ==========================================
       HEADER / NAV
    ========================================== */
    #main-header {
      position: sticky;
      top: 0;
      z-index: 9000;
      background: #fff;
      border-bottom: 3px solid var(--orange);
      box-shadow: 0 2px 20px rgba(0,0,0,0.08);
      transition: var(--transition);
    }

    .nav-wrapper {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 30px;
      height: 72px;
    }

    .nav-logo img { height: 52px; width: auto; }

    .nav-menu {
      display: flex;
      align-items: center;
      list-style: none;
      margin: 0; padding: 0;
      gap: 4px;
    }

    .nav-menu > li { position: relative; }

    .nav-menu > li > a {
      display: flex;
      align-items: center;
      gap: 5px;
      padding: 10px 14px;
      color: var(--noir-titre);
      font-size: 12.5px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      border-radius: 6px;
      white-space: nowrap;
    }

    .nav-menu > li > a:hover,
    .nav-menu > li:hover > a {
      color: var(--orange);
      background: var(--orange-light);
    }

    .nav-menu > li > a i { font-size: 10px; transition: transform 0.3s; }
    .nav-menu > li:hover > a i { transform: rotate(180deg); }

    /* Dropdown */
    .dropdown-menu-custom {
      display: none;
      position: absolute;
      top: calc(100% + 8px);
      left: 0;
      min-width: 220px;
      background: var(--vert);
      border-radius: var(--radius);
      padding: 8px 0;
      box-shadow: var(--shadow-lg);
      border-top: 3px solid var(--orange);
      animation: drop-in 0.2s ease;
      z-index: 1000;
    }

    @keyframes drop-in {
      from { opacity: 0; transform: translateY(-8px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    .nav-menu > li:hover .dropdown-menu-custom { display: block; }

    .dropdown-menu-custom a {
      display: block;
      padding: 10px 20px;
      color: rgba(255,255,255,0.85) !important;
      font-size: 13px;
      font-weight: 500;
      transition: var(--transition);
    }

    .dropdown-menu-custom a:hover {
      background: var(--orange);
      color: #fff !important;
      padding-left: 26px;
    }

    .nav-right { display: flex; align-items: center; gap: 10px; }

    .btn-nav-login {
      display: inline-flex; align-items: center; gap: 6px;
      background: var(--vert); color: #fff !important;
      padding: 8px 18px; border-radius: 6px;
      font-size: 12px; font-weight: 700;
      text-transform: uppercase; letter-spacing: 0.5px;
      transition: var(--transition);
      white-space: nowrap;
    }

    .btn-nav-login:hover { background: var(--vert-dark); transform: translateY(-1px); }

    /* Mobile toggle */
    .nav-toggle {
      display: none;
      flex-direction: column;
      gap: 5px;
      cursor: pointer;
      background: none; border: none; padding: 5px;
    }

    .nav-toggle span {
      display: block; width: 24px; height: 2px;
      background: var(--noir-titre); border-radius: 2px;
      transition: var(--transition);
    }

    /* ==========================================
       SECTION BASE
    ========================================== */
    .section-ptb { padding: 80px 0; }
    .section-pt  { padding-top: 80px; }
    .section-pb  { padding-bottom: 80px; }
    .section-bg  { background: var(--gris-clair); }

    .section-head { text-align: center; margin-bottom: 55px; }

    .section-head .s-tag {
      display: inline-block;
      color: var(--orange);
      font-size: 10px;
      font-weight: 800;
      letter-spacing: 4px;
      text-transform: uppercase;
      margin-bottom: 12px;
      position: relative;
    }

    .section-head .s-tag::before,
    .section-head .s-tag::after {
      content: '';
      display: inline-block;
      width: 25px; height: 1px;
      background: var(--orange);
      vertical-align: middle;
      margin: 0 10px;
      opacity: 0.6;
    }

    .section-head h2 {
      font-size: clamp(22px, 3vw, 32px);
      font-weight: 900;
      margin: 0 0 16px;
      color: var(--noir-titre);
    }

    .section-head .s-bar {
      width: 55px; height: 4px;
      background: linear-gradient(90deg, var(--orange), var(--vert));
      border-radius: 2px;
      margin: 0 auto 18px;
    }

    .section-head p {
      color: #888;
      font-size: 14px;
      max-width: 500px;
      margin: 0 auto;
      line-height: 1.8;
    }

    /* ==========================================
       RESPONSIVE
    ========================================== */
    @media (max-width: 991px) {
      .nav-menu { display: none; }
      .nav-toggle { display: flex; }

      .nav-menu.mobile-open {
        display: flex;
        flex-direction: column;
        position: fixed;
        top: 72px; left: 0; right: 0;
        background: #fff;
        padding: 20px;
        box-shadow: var(--shadow-lg);
        z-index: 8999;
        max-height: calc(100vh - 72px);
        overflow-y: auto;
        gap: 0;
      }

      .nav-menu.mobile-open > li > a {
        padding: 12px 16px;
        border-radius: 6px;
        border-bottom: 1px solid #f0f0f0;
      }

      .dropdown-menu-custom {
        position: static;
        box-shadow: none;
        border-radius: 0;
        margin-left: 20px;
        border-top: none;
        border-left: 2px solid var(--orange);
        background: var(--vert-light) !important;
        padding: 6px 0;
      }

      .dropdown-menu-custom a {
        color: var(--vert) !important;
        font-size: 12px;
        padding: 8px 16px;
      }

      .dropdown-menu-custom a:hover {
        background: var(--orange);
        color: #fff !important;
      }
    }

    @media (max-width: 575px) {
      .nav-wrapper { padding: 0 16px; }
      .section-ptb { padding: 55px 0; }
    }

    /* ==========================================
       PRELOADER
    ========================================== */
    #preloader {
      position: fixed; inset: 0; z-index: 99999;
      background: #fff;
      display: flex; align-items: center; justify-content: center;
      transition: opacity 0.4s ease, visibility 0.4s ease;
    }

    #preloader.hidden { opacity: 0; visibility: hidden; }

    .preloader-inner {
      text-align: center;
    }

    .preloader-spinner {
      width: 48px; height: 48px;
      border: 4px solid var(--orange-light);
      border-top-color: var(--orange);
      border-radius: 50%;
      animation: spin 0.8s linear infinite;
      margin: 0 auto 16px;
    }

    @keyframes spin { to { transform: rotate(360deg); } }

    .preloader-logo { height: 48px; }

    /* ==========================================
       HERO SECTION
    ========================================== */
    .hero-section {
      background: linear-gradient(135deg, var(--vert) 0%, var(--vert-dark) 100%);
      color: white;
      padding: 120px 0 80px;
      position: relative;
      overflow: hidden;
    }

    .hero-section::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: url('{{ asset('FRONTEND/images/pattern.png') }}') repeat;
      opacity: 0.1;
    }

    .hero-content {
      position: relative;
      z-index: 2;
    }

    .hero-title {
      font-size: clamp(32px, 5vw, 48px);
      font-weight: 900;
      margin-bottom: 20px;
      text-shadow: 0 2px 10px rgba(0,0,0,0.3);
    }

    .hero-subtitle {
      font-size: 18px;
      margin-bottom: 30px;
      opacity: 0.9;
      max-width: 600px;
    }

    .btn-hero {
      display: inline-flex; align-items: center; gap: 8px;
      background: var(--orange); color: #fff !important;
      border: 2px solid var(--orange);
      padding: 15px 35px; border-radius: 8px;
      font-weight: 700; font-size: 14px;
      text-transform: uppercase; letter-spacing: 1px;
      transition: var(--transition);
    }

    .btn-hero:hover {
      background: var(--orange-dark);
      border-color: var(--orange-dark);
      transform: translateY(-3px);
      box-shadow: 0 10px 30px rgba(255,128,0,0.35);
    }

    /* ==========================================
       FEATURES
    ========================================== */
    .feature-card {
      background: #fff;
      border-radius: var(--radius-lg);
      padding: 40px 30px;
      text-align: center;
      box-shadow: var(--shadow-md);
      transition: var(--transition);
      height: 100%;
    }

    .feature-card:hover {
      transform: translateY(-10px);
      box-shadow: var(--shadow-lg);
    }

    .feature-icon {
      width: 80px; height: 80px;
      background: var(--orange-light);
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      margin: 0 auto 25px;
      font-size: 32px;
      color: var(--orange);
      transition: var(--transition);
    }

    .feature-card:hover .feature-icon {
      background: var(--orange);
      color: #fff;
    }

    .feature-title {
      font-size: 18px;
      font-weight: 800;
      margin-bottom: 15px;
      color: var(--noir-titre);
    }

    .feature-text {
      color: #888;
      line-height: 1.6;
    }

    /* ==========================================
       FOOTER
    ========================================== */
    .site-footer {
      background: var(--noir-titre);
      color: #fff;
      padding: 60px 0 20px;
      border-top: 4px solid var(--orange);
    }

    .footer-logo {
      margin-bottom: 20px;
    }

    .footer-desc {
      color: rgba(255,255,255,0.8);
      line-height: 1.6;
      margin-bottom: 25px;
    }

    .footer-social {
      display: flex; gap: 12px;
    }

    .social-btn {
      width: 36px; height: 36px;
      background: rgba(255,255,255,0.1);
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      color: #fff;
      transition: var(--transition);
    }

    .social-btn:hover {
      background: var(--orange);
      transform: translateY(-2px);
    }

    .footer-heading {
      font-size: 16px;
      font-weight: 700;
      margin-bottom: 20px;
      color: #fff;
    }

    .footer-links {
      list-style: none; padding: 0; margin: 0;
    }

    .footer-links li {
      margin-bottom: 10px;
    }

    .footer-links a {
      color: rgba(255,255,255,0.8);
      transition: var(--transition);
    }

    .footer-links a:hover {
      color: var(--orange);
    }

    .footer-contact-item {
      display: flex; align-items: center; gap: 12px;
      margin-bottom: 15px;
    }

    .footer-contact-item .icon {
      width: 40px; height: 40px;
      background: var(--orange);
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      flex-shrink: 0;
    }

    .footer-contact-item .info {
      color: rgba(255,255,255,0.8);
    }

    .footer-contact-item a {
      color: rgba(255,255,255,0.8);
    }

    .footer-contact-item a:hover {
      color: var(--orange);
    }

    .footer-bottom {
      border-top: 1px solid rgba(255,255,255,0.1);
      margin-top: 40px;
      padding-top: 20px;
      text-align: center;
      color: rgba(255,255,255,0.6);
      font-size: 14px;
    }

    .footer-bottom a {
      color: var(--orange);
    }

    /* ===== THEME ===== */
    .theme-color { color: var(--orange) !important; }
    .timer.theme-color {color: #ffffff !important;}
    .action-box.theme-bg { background: linear-gradient(135deg, var(--vert) 0%, var(--vert-dark) 100%) !important; border-top: 4px solid var(--orange); }
    footer.footer.black-bg { background: var(--noir-titre) !important; border-top: 4px solid var(--orange); }
    footer .footer-useful-link ul li a:hover { color: var(--orange) !important; }
    #back-to-top a { background: var(--orange) !important; color: var(--blanc) !important; }
    #back-to-top a:hover { background: var(--vert) !important; }

    /* ===== CLASSES DU THÈME MANQUANTES ===== */
    .page-section-pt { padding: 80px 0; }
    .page-section-ptb { padding: 80px 0; }
    .sm-mb-30 { margin-bottom: 30px; }
    .xs-mb-30 { margin-bottom: 30px; }
    .footer-hedding { margin-bottom: 30px; }
    .addresss-info { list-style: none; padding: 0; margin: 0; }
    .addresss-info li { display: flex; align-items: flex-start; margin-bottom: 15px; }
    .addresss-info li i { margin-right: 12px; margin-top: 2px; }
    .addresss-info li p { margin: 0; }
    .addresss-info li a { color: rgba(255,255,255,0.6); text-decoration: none; transition: color 0.3s ease; }
    .addresss-info li a:hover { color: var(--orange); }
    .social-icons { list-style: none; padding: 0; margin: 0; }
    .social-icons ul { list-style: none; padding: 0; margin: 0; display: flex; gap: 10px; }
    .social-icons li { display: inline-block; }
    .social-icons a { display: flex; align-items: center; justify-content: center; width: 36px; height: 36px; background: rgba(255,255,255,0.1); border-radius: 50%; color: #fff; transition: all 0.3s ease; }
    .social-icons a:hover { background: var(--orange); transform: translateY(-2px); }
    .color-hover a:hover { color: #fff !important; }
    .footer-useful-link { margin-bottom: 30px; }
    .footer-useful-link ul { list-style: none; padding: 0; margin: 0; }
    .footer-useful-link li { margin-bottom: 10px; }
    .footer-useful-link a { color: rgba(255,255,255,0.8); text-decoration: none; transition: color 0.3s ease; font-size: 13px; }
    .footer-useful-link a:hover { color: var(--orange); }
    .footer-widget { margin-top: 20px; }
    .mt-20 { margin-top: 20px; }
    .mb-20 { margin-bottom: 20px; }
    .mb-30 { margin-bottom: 30px; }
    .mt-10 { margin-top: 10px; }
    .pb-10 { padding-bottom: 10px; }
    .text-white { color: #fff !important; }
    .text-center { text-align: center; }
    .position-relative { position: relative; }
  </style>
</head>
<body>

{{-- ===== PRELOADER ===== --}}
<div id="preloader">
  <div class="preloader-inner">
    <div class="preloader-spinner"></div>
    <img src="{{ asset('FRONTEND/images/LOGODEEP.png') }}" alt="DEEP" class="preloader-logo">
  </div>
</div>

{{-- ===== HEADER ===== --}}
<header id="main-header">
  <div class="nav-wrapper">
    <div class="nav-logo">
      <a href="/">
        <img src="{{ asset('FRONTEND/images/LOGODEEP.png') }}" alt="DEEP" height="52">
      </a>
    </div>

    <ul class="nav-menu" id="navMenu">
      <li><a href="/">Accueil</a></li>
      <li><a href="javascript:void(0)">À propos <i class="fa fa-chevron-down"></i></a>
        <div class="dropdown-menu-custom">
          <a href="{{ route('missions.index') }}">Missions</a>
          <a href="{{ route('organisation.index') }}">Organisation</a>
          <a href="{{ route('cncsep.index') }}">CNCSEP</a>
        </div>
      </li>
      <li><a href="javascript:void(0)">Services <i class="fa fa-chevron-down"></i></a>
        <div class="dropdown-menu-custom">
          <a href="{{ route('annuaire.etablissements') }}"><i class="fa fa-school me-2"></i>Nos établissements</a>
          <a href="{{ route('annuaire.classement') }}"><i class="fa fa-trophy me-2"></i>Classement</a>
          <a href="{{ route('annuaire.liste-dr') }}"><i class="fa fa-map-marker-alt me-2"></i>Liste des DR</a>
        </div>
      </li>
      <li><a href="javascript:void(0)">Parents / Élèves</a></li>
      <li><a href="javascript:void(0)">Espace Promoteurs</a></li>
      <li><a href="javascript:void(0)">Espace Postulant</a></li>
    </ul>

    {{-- Right buttons + mobile toggle --}}
    <div class="nav-right">
      <a href="#" class="btn-nav-login d-none d-lg-inline-flex">
        <i class="fa fa-user"></i> Connexion
      </a>
      <button class="nav-toggle" id="navToggle" aria-label="Menu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</header>

{{-- ===== HERO SECTION ===== --}}
<section class="hero-section">
  <div class="container">
    <div class="hero-content text-center">
      <h1 class="hero-title">Bienvenue sur METFPA-DEEP</h1>
      <p class="hero-subtitle">
        La plateforme officielle de gestion des établissements d'enseignement privés du Mali<br>
        Suivis, évaluations, agréments et annuaire des établissements
      </p>
      <a href="{{ route('missions.index') }}" class="btn-hero">
        <i class="fa fa-arrow-right"></i> Découvrir nos services
      </a>
    </div>
  </div>
</section>

{{-- ===== FEATURES ===== --}}
<section class="section-ptb section-bg">
  <div class="container">
    <div class="section-head">
      <span class="s-tag">Services</span>
      <h2>Nos Services Principaux</h2>
      <div class="s-bar"></div>
      <p>Découvrez l'ensemble des services offerts par la Direction des Établissements d'Enseignement Privés</p>
    </div>

    <div class="row g-4">
      <div class="col-lg-4 col-md-6">
        <div class="feature-card">
          <div class="feature-icon">
            <i class="fa fa-school"></i>
          </div>
          <h3 class="feature-title">Gestion des Établissements</h3>
          <p class="feature-text">
            Suivi et évaluation complète de tous les établissements d'enseignement privés sur le territoire national.
          </p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6">
        <div class="feature-card">
          <div class="feature-icon">
            <i class="fa fa-certificate"></i>
          </div>
          <h3 class="feature-title">Agréments et Autorisations</h3>
          <p class="feature-text">
            Processus simplifié pour l'obtention des agréments et autorisations d'exercer.
          </p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6">
        <div class="feature-card">
          <div class="feature-icon">
            <i class="fa fa-list-alt"></i>
          </div>
          <h3 class="feature-title">Annuaire National</h3>
          <p class="feature-text">
            Accès à l'annuaire complet des établissements privés avec leurs informations détaillées.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ===== FOOTER ===== --}}
<footer id="footer-fixed" class="footer black-bg">
  <div class="page-section-pt">
    <div class="container">
      <div class="row">
        <div class="col-lg-4 col-md-6 col-sm-6 sm-mb-30">
          <div class="footer-logo">
            <img id="logo-footer" class="mb-20" src="frontend/images/LOGODEEP.png" alt="DEEP" height="60">
            <p class="pb-10" style="color:rgba(255,255,255,0.6);font-size:13px;line-height:1.8;">
              La Direction des Établissements d'Enseignement Privés assure le suivi, le contrôle et l'évaluation des établissements privés sur l'ensemble du territoire national.
            </p>
          </div>
          <div class="social-icons color-hover">
            <ul>
              <li class="social-facebook"><a href="#"><i class="fas fa-facebook"></i></a></li>
              <li class="social-twitter"><a href="#"><i class="fas fa-twitter"></i></a></li>
              <li class="social-linkedin"><a href="#"><i class="fas fa-linkedin"></i></a></li>
              <li class="social-youtube"><a href="#"><i class="fas fa-youtube"></i></a></li>
            </ul>
          </div>
        </div>
        <div class="col-lg-2 col-md-6 col-sm-6 sm-mb-30">
          <div class="footer-useful-link footer-hedding">
            <h6 class="text-white mb-30 mt-10 text-uppercase" style="font-size:13px;letter-spacing:2px;">Navigation</h6>
            <ul>
              <li><a href="/">Accueil</a></li>
              <li><a href="{{ route('missions.index') }}">À propos</a></li>
              <li><a href="{{ route('cncsep.index') }}">Nos activités</a></li>
              <li><a href="{{ route('annuaire.etablissements') }}">Annuaire</a></li>
              <li><a href="#">Contact</a></li>
            </ul>
          </div>
        </div>
        <div class="col-lg-2 col-md-6 col-sm-6 xs-mb-30">
          <div class="footer-useful-link footer-hedding">
            <h6 class="text-white mb-30 mt-10 text-uppercase" style="font-size:13px;letter-spacing:2px;">Liens utiles</h6>
            <ul>
              <li><a href="#">Espace Promoteurs</a></li>
              <li><a href="#">Espace Postulant</a></li>
              <li><a href="#">Parents / Élèves</a></li>
              <li><a href="#">Classements</a></li>
              <li><a href="#">Médiathèque</a></li>
            </ul>
          </div>
        </div>
        <div class="col-lg-4 col-md-6 col-sm-6">
          <h6 class="text-white mb-30 mt-10 text-uppercase" style="font-size:13px;letter-spacing:2px;">Nous contacter</h6>
          <ul class="addresss-info">
            <li><i class="fas fa-map-marker" style="color:var(--orange);"></i>
              <p style="color:rgba(255,255,255,0.6);font-size:13px;">Bamako, Mali</p></li>
            <li><i class="fas fa-phone" style="color:var(--orange);"></i>
              <a href="tel:+22300000000" style="color:rgba(255,255,255,0.6);font-size:13px;">+223 00 00 00 00</a></li>
            <li><i class="fas fa-envelope" style="color:var(--orange);"></i>
              <a href="mailto:contact@deep.gov.ml" style="color:rgba(255,255,255,0.6);font-size:13px;">contact@deep.gov.ml</a></li>
          </ul>
        </div>
      </div>
      <div class="footer-widget mt-20" style="border-top:1px solid rgba(255,255,255,0.08);padding-top:20px;">
        <div class="row">
          <div class="col-md-12 text-center">
            <p style="color:rgba(255,255,255,0.4);font-size:12px;margin:0;">
              &copy; <span id="copyright"></span>
              <script>document.getElementById('copyright').appendChild(document.createTextNode(new Date().getFullYear()))</script>
              <a href="/" style="color:var(--orange);"> METFPA-DEEP </a> — Tous droits réservés
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</footer>

<div id="back-to-top"><a class="top arrow" href="#top"><i class="fa fa-angle-up"></i> <span>TOP</span></a></div>

{{-- ==========================================
     SCRIPTS
========================================== */}}

{{-- jQuery (doit être chargé avant les plugins) --}}
<script src="{{ asset('frontend/js/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('frontend/js/plugins-jquery.js') }}"></script>

<script>
var plugin_path = "{{ asset('frontend/js/') }}/";
</script>

<script src="{{ asset('frontend/js/custom.js') }}"></script>

</body>
</html>
