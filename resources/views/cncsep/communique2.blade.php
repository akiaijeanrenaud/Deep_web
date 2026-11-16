<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
  <meta name="description" content="METFPA-DEEP - Direction des Établissements d'Enseignement Privés" />
  <title>Bienvenue - METFPA-DEEP</title>

  <link rel="shortcut icon" href="{{ asset('FRONTEND/images/images.png') }}" />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600,700,800,900">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:200,300,400,500,600,700,800,900">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Dosis:300,400,500,600,700,800">
  <link rel="stylesheet" type="text/css" href="{{ asset('FRONTEND/css/plugins-css.css') }}" />
  <link rel="stylesheet" type="text/css" href="{{ asset('FRONTEND/revolution/css/settings.css') }}" media="screen" />
  <link rel="stylesheet" type="text/css" href="{{ asset('FRONTEND/css/typography.css') }}" />
  <link rel="stylesheet" type="text/css" href="{{ asset('FRONTEND/css/shortcodes/shortcodes.css') }}" />
  <link rel="stylesheet" type="text/css" href="{{ asset('FRONTEND/css/style.css') }}" />
  <link rel="stylesheet" type="text/css" href="{{ asset('FRONTEND/css/responsive.css') }}" />

  <style>
    :root {
      --orange:       #ff8000;
      --orange-dark:  #e65c00;
      --orange-light: #fff4e8;
      --vert:         #1a6b3c;
      --vert-dark:    #145230;
      --vert-light:   #e8f5ee;
      --blanc:        #ffffff;
      --gris-clair:   #f4f6f9;
      --gris-texte:   #555555;
      --noir-titre:   #1a1a2e;
    }

    body { font-family: 'Poppins', sans-serif; color: var(--gris-texte); background: var(--blanc); }
    h1, h2, h3, h4, h5, h6 { font-family: 'Montserrat', sans-serif; color: var(--noir-titre); font-weight: 700; }

    /* ===== FLASH INFO CLIGNOTANT ===== */
    .flash-info-container {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 10000;
      background: linear-gradient(135deg, var(--orange-dark) 0%, var(--orange) 50%, var(--vert) 100%);
      box-shadow: 0 6px 30px rgba(0,0,0,0.4);
      border-bottom: 3px solid rgba(255,255,255,0.2);
    }

    .flash-info-content {
      padding: 16px 25px;
      text-align: center;
      color: white;
      font-weight: 500;
      font-size: 15px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 20px;
      flex-wrap: wrap;
      position: relative;
      line-height: 1.5;
    }

    .flash-info-label {
      background: rgba(255,255,255,0.25);
      padding: 6px 16px;
      border-radius: 25px;
      font-size: 13px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 2px;
      animation: pulse 2s infinite;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
      backdrop-filter: blur(10px);
    }

    .flash-info-title {
      color: #fff;
      text-decoration: none;
      transition: all 0.3s ease;
      font-weight: 600;
      text-shadow: 0 2px 4px rgba(0,0,0,0.3);
      position: relative;
    }

    .flash-info-title:hover {
      color: var(--blanc);
      text-shadow: 0 0 20px rgba(255,255,255,0.9);
      transform: translateY(-2px);
    }

    .flash-info-close {
      position: absolute;
      right: 25px;
      top: 50%;
      transform: translateY(-50%);
      background: rgba(255,255,255,0.25);
      border: 2px solid rgba(255,255,255,0.3);
      color: white;
      width: 30px;
      height: 30px;
      border-radius: 50%;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s ease;
      font-size: 14px;
      backdrop-filter: blur(10px);
    }

    .flash-info-close:hover {
      background: rgba(255,255,255,0.4);
      transform: translateY(-50%) scale(1.15) rotate(90deg);
      box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    }

    @keyframes pulse {
      0%, 100% { 
        opacity: 1; 
        transform: scale(1);
      }
      50% { 
        opacity: 0.8; 
        transform: scale(1.05);
      }
    }

    @keyframes blink {
      0%, 50%, 100% { 
        opacity: 1; 
        transform: translateY(0);
      }
      25%, 75% { 
        opacity: 0.4; 
        transform: translateY(-2px);
      }
    }

    .flash-info-container {
      animation: blink 4s infinite;
    }

    /* Séparateur entre les flash infos */
    .flash-separator {
      display: inline-block;
      width: 8px;
      height: 8px;
      background: rgba(255,255,255,0.6);
      border-radius: 50%;
      margin: 0 8px;
      animation: pulse 2s infinite;
    }

    /* Ajustement du body quand le flash info est présent */
    body.has-flash-info {
      padding-top: 0;
    }

    /* Quand le flash info est présent, pousser le header vers le bas */
    body.has-flash-info #main-header {
      margin-top: 100px;
    }



    /* ===== TITRES DE SECTION ===== */
    .section-header { text-align: center; margin-bottom: 50px; }
    .section-header .s-label {
      display: block;
      color: var(--orange);
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 4px;
      text-transform: uppercase;
      margin-bottom: 12px;
      text-align: center;
    }
    .section-header h2 {
      color: var(--noir-titre);
      font-size: 28px;
      font-weight: 800;
      margin: 0 0 16px;
      text-align: center;
    }
    .section-header .s-divider {
      width: 60px;
      height: 3px;
      background: linear-gradient(90deg, var(--orange), var(--vert));
      margin: 0 auto 16px;
      border-radius: 2px;
    }
    .section-header p {
      color: #888;
      font-size: 14px;
      max-width: 520px;
      margin: 0 auto;
      line-height: 1.8;
      text-align: center;
    }

    


    

    /* ===== NAVBAR ===== */
    /* .header.default {
      background: var(--blanc) !important;
      border-bottom: 3px solid var(--orange);
      box-shadow: 0 2px 15px rgba(0,0,0,0.08);
    }
    .menu-links > li > a { color: var(--noir-titre) !important; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; transition: color 0.3s ease; }
    .menu-links > li > a:hover { color: var(--orange) !important; }
    .drop-down-multilevel { background: var(--vert) !important; border-top: 3px solid var(--orange) !important; }
    .drop-down-multilevel li a { color: var(--blanc) !important; font-size: 13px; }
    .drop-down-multilevel li a:hover { background: var(--orange) !important; } */

    /* ===== BOUTONS ===== */
    .btn-orange {
      background: var(--orange); color: var(--blanc) !important; border: 2px solid var(--orange);
      border-radius: 4px; padding: 11px 30px; font-weight: 700; font-size: 13px;
      text-transform: uppercase; letter-spacing: 1px; text-decoration: none;
      display: inline-flex; align-items: center; gap: 8px; transition: all 0.3s ease;
    }
    .btn-orange:hover { background: var(--orange-dark); border-color: var(--orange-dark); transform: translateY(-2px); box-shadow: 0 6px 20px rgba(255,128,0,0.35); color: var(--blanc) !important; text-decoration: none; }

    .btn-outline-white {
      background: transparent; color: var(--blanc) !important; border: 2px solid rgba(255,255,255,0.5);
      border-radius: 4px; padding: 11px 30px; font-weight: 700; font-size: 13px;
      text-transform: uppercase; letter-spacing: 1px; text-decoration: none;
      display: inline-flex; align-items: center; gap: 8px; transition: all 0.3s ease; backdrop-filter: blur(4px);
    }
    .btn-outline-white:hover { background: var(--orange); border-color: var(--orange); color: var(--blanc) !important; text-decoration: none; }

    /* ===== THEME ===== */
    .theme-color { color: var(--orange) !important; }
   /*  .black-bg { background: linear-gradient(135deg, var(--vert-dark) 0%, var(--vert) 100%) !important; } */
   /* .black-bg {background: linear-gradient(135deg, #cc6600 0%, #ff8000 100%) !important;} */
   /* .black-bg {Orange vers rouge-orangébackground: linear-gradient(135deg, #ff8000 0%, #e64400 100%) !important;} */
   .black-bg {/* Orange uniforme sans dégradé */background: #ff8000 !important;}
    /* .timer.theme-color { color: var(--orange) !important; } */
    .timer.theme-color {color: #ffffff !important;}
    .action-box.theme-bg { background: linear-gradient(135deg, var(--vert) 0%, var(--vert-dark) 100%) !important; border-top: 4px solid var(--orange); }
    footer.footer.black-bg { background: var(--noir-titre) !important; border-top: 4px solid var(--orange); }
    footer .footer-useful-link ul li a:hover { color: var(--orange) !important; }
    #back-to-top a { background: var(--orange) !important; color: var(--blanc) !important; }
    #back-to-top a:hover { background: var(--vert) !important; }

    /* ===== BANDEAU DÉFILANT ===== */
    .ticker-wrap { background: var(--vert); padding: 10px 0; overflow: hidden; white-space: nowrap; border-bottom: 2px solid var(--orange); }
    .ticker-label { display: inline-block; background: var(--orange); color: #fff; font-size: 11px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; padding: 2px 16px; margin-right: 20px; }
    .ticker-content { display: inline-block; animation: ticker 30s linear infinite; color: #fff; font-size: 13px; font-weight: 500; }
    @keyframes ticker { 0% { transform: translateX(100vw); } 100% { transform: translateX(-100%); } }

    /* ===== QUICK CARDS ===== */
    .quick-card { background: #fff; border-radius: 10px; padding: 24px 20px; text-align: center; border: 2px solid transparent; box-shadow: 0 4px 20px rgba(0,0,0,0.06); transition: all 0.3s ease; height: 100%; }
    .quick-card:hover { border-color: var(--orange); transform: translateY(-5px); box-shadow: 0 12px 30px rgba(255,128,0,0.15); }
    .quick-card .icon-wrap { width: 60px; height: 60px; border-radius: 12px; background: var(--vert-light); display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; transition: all 0.3s ease; }
    .quick-card:hover .icon-wrap { background: var(--orange); }
    .quick-card .icon-wrap span { font-size: 24px; color: var(--vert); transition: color 0.3s ease; }
    .quick-card:hover .icon-wrap span { color: #fff; }
    .quick-card h5 { font-size: 13px; font-weight: 700; color: var(--noir-titre); margin: 0 0 8px; line-height: 1.4; }
    .quick-card a { font-size: 12px; color: var(--orange); font-weight: 600; text-decoration: none; }

    /* ===== DIRECTRICE ===== */
    .directrice-card {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 15px 50px rgba(0,0,0,0.10);
      overflow: hidden;
    }

    .directrice-photo-col {
      position: relative;
      min-height: 500px;
      padding: 0;
    }

    .directrice-photo-col img {
      width: 100%;
      height: 100%;
      min-height: 500px;
      object-fit: cover;
      object-position: top center;
      display: block;
    }

    /* Dégradé sur la photo */
    .directrice-photo-col::after {
      content: '';
      position: absolute;
      bottom: 0; left: 0; right: 0;
      height: 200px;
      background: linear-gradient(to top, rgba(0,0,0,0.80) 0%, transparent 100%);
      pointer-events: none;
    }

    .directrice-photo-col .badge-role {
      position: absolute;
      top: 20px;
      left: 20px;
      z-index: 10;
      background: var(--orange);
      color: #fff;
      font-size: 10px;
      font-weight: 700;
      padding: 6px 16px;
      border-radius: 30px;
      letter-spacing: 1.5px;
      text-transform: uppercase;
    }

    .directrice-photo-col .photo-identity {
      position: absolute;
      bottom: 0; left: 0; right: 0;
      z-index: 10;
      padding: 24px 28px;
      text-align: left;
    }

    .directrice-photo-col .photo-identity h5 {
      color: #fff;
      font-size: 17px;
      font-weight: 800;
      margin: 0 0 4px;
      letter-spacing: 0.3px;
    }

    .directrice-photo-col .photo-identity span {
      color: var(--orange);
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 3px;
      text-transform: uppercase;
    }

    .directrice-texte-col {
      padding: 50px 50px 45px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      border-left: 1px solid #f0f0f0;
    }

    .directrice-texte-col .s-tag {
      color: var(--orange);
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 4px;
      text-transform: uppercase;
      display: block;
      margin-bottom: 10px;
    }

    .directrice-texte-col .s-titre {
      color: var(--noir-titre);
      font-size: 21px;
      font-weight: 800;
      margin: 0 0 8px;
      line-height: 1.4;
    }

    .directrice-texte-col .s-barre {
      width: 50px;
      height: 3px;
      background: linear-gradient(90deg, var(--orange), var(--vert));
      border-radius: 2px;
      margin-bottom: 28px;
    }

    .directrice-texte-col .guillemet-deco {
      font-size: 90px;
      color: var(--orange);
      opacity: 0.09;
      line-height: 0.7;
      font-family: Georgia, serif;
      margin-bottom: 20px;
      display: block;
      user-select: none;
    }

    .directrice-texte-col .discours {
      color: #444;
      font-size: 14px;
      line-height: 1.9;
      text-align: justify;
      font-style: italic;
      margin: 0 0 32px;
    }

    .directrice-texte-col .signature {
      display: flex;
      align-items: center;
      gap: 16px;
      padding-top: 22px;
      border-top: 1px solid #efefef;
    }

    .directrice-texte-col .sig-line {
      width: 45px;
      height: 3px;
      background: linear-gradient(90deg, var(--orange), var(--vert));
      border-radius: 2px;
      flex-shrink: 0;
    }

    .directrice-texte-col .sig-nom {
      font-weight: 800;
      color: var(--noir-titre);
      font-size: 14px;
      font-style: normal;
      margin: 0 0 3px;
    }

    .directrice-texte-col .sig-poste {
      color: var(--vert);
      font-size: 11px;
      font-weight: 600;
      letter-spacing: 1.5px;
      text-transform: uppercase;
    }

  </style>
</head>

<body>
{{-- ===== FLASH INFO (commun à toutes les pages) ===== --}}
@include('partials.flash-info')

<div class="wrapper">

{{-- PRELOADER --}}
<div id="pre-loader">
  <img src="{{ asset('FRONTEND/images/pre-loader/loader-01.svg') }}" alt="">
</div>

{{-- ===== HEADER ===== --}}
<header id="main-header" class="header default">
  <div class="menu">
    <nav id="menu" class="mega-menu">
      <section class="menu-list-items">
        <div class="container">
          <div class="row">
            <div class="col-lg-12 col-md-12 position-relative">
              <ul class="menu-logo">
                <li><a href="/"><img id="logo_img" src="{{ asset('FRONTEND/images/LOGODEEP.png') }}" alt="DEEP" height="70" width="70"></a></li>
              </ul>
              <div class="menu-bar">
                <ul class="menu-links">
                  <li><a href="/">Accueil <i class="fa fa-angle-down fa-indicator"></i></a></li>
                  <li>
                    <a href="javascript:void(0)">À propos <i class="ti-plus fa-indicator"></i></a>
                    <ul class="drop-down-multilevel">
                      <li><a href="{{ route('missions.index') }}">Nos missions</a></li>
                      <li><a href="{{ route('organisation.index') }}">Organisation de la DEEP</a></li>
                    </ul>
                  </li>
                  <li>
                    <a href="javascript:void(0)">Nos activités <i class="fa fa-angle-down fa-indicator"></i></a>
                    <ul class="drop-down-multilevel">
                      <li>
                        <a href="{{ route('cncsep.index') }}">CNCSEP <i class="ti-plus fa-indicator"></i></a>
                        <ul class="drop-down-multilevel">
                          <li><a href="{{ route('cncsep.communique') }}">Communiqué</a></li>
                          <li><a href="{{ route('cncsep.documents') }}">Documents annexes</a></li>
                        </ul>
                      </li>
                      <li>
                        <a href="{{ route('autorisations.index') }}">Autorisations d'exercer <i class="ti-plus fa-indicator"></i></a>
                        <ul class="drop-down-multilevel">
                          <li><a href="{{ route('autorisations.communique') }}">Communiqué</a></li>
                          <li><a href="{{ route('autorisations.documents') }}">Documents annexes</a></li>
                        </ul>
                      </li>
                      <li><a href="#">Autorisations de sortie du territoire</a></li>
                      <li><a href="#">Authentification des bulletins</a></li>
                    </ul>
                  </li>
                  <li>
                    <a href="javascript:void(0)">Annuaire <i class="fa fa-angle-down fa-indicator"></i></a>
                    <ul class="drop-down-multilevel left-side">
                      <li><a href="{{ route('annuaire.etablissements') }}">Nos établissements</a></li>
                      <li><a href="{{ route('annuaire.classement') }}">Classement</a></li>
                      <li><a href="{{ route('annuaire.liste-dr') }}">Liste des DR</a></li>
                    </ul>
                  </li>
                  <li><a href="javascript:void(0)">Parents / Élèves</a></li>
                  <li><a href="javascript:void(0)">Espace Promoteurs</a></li>
                  <li><a href="javascript:void(0)">Espace Postulant</a></li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </section>
    </nav>
  </div>
</header>

<!-- {{-- ===== BANDEAU DÉFILANT ===== --}}
<div class="ticker-wrap">
  <span class="ticker-label"><i class="fa fa-bullhorn"></i> &nbsp;Infos</span>
  <span class="ticker-content">
    @foreach($messages_deroulant as $msg)
      &nbsp;&nbsp;&nbsp;✦&nbsp;&nbsp;&nbsp; {{ $msg->message ?? '' }}
    @endforeach
    &nbsp;&nbsp;&nbsp;✦&nbsp;&nbsp;&nbsp; Bienvenue sur la plateforme officielle de la DEEP — METFPA &nbsp;&nbsp;&nbsp;
  </span>
</div> -->

{{-- ===== CAROUSEL HERO ===== --}}
<section style="position:relative; overflow:hidden;">
  <div id="carouselExampleInterval" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
      @foreach($carrousels as $carrousel)
        <div class="carousel-item {{ $loop->first ? 'active' : '' }}" data-bs-interval="5000">
          <div class="slider-parallax typer-banner business bg-overlay-black-50 jarallax"
               data-speed="0.6"
               data-img-src="{{ asset('uploads/' . $carrousel->image_url) }}"
               style="min-height:600px;">
            <div class="slider-content-middle">
              <div class="container">
                <div class="row">
                  <div class="col-lg-12 col-md-12">
                    <div class="slider-content text-center">
                      <h1 class="text-white" style="font-size:38px; font-weight:800; line-height:1.3;">
                        {{ $carrousel->titre ?? '' }}
                      </h1>
                      <p class="text-white" style="font-size:16px; opacity:0.9; max-width:600px; margin:20px auto 0;">
                        {{ $carrousel->description ?? '' }}
                      </p>
                      <div style="display:flex; gap:15px; justify-content:center; flex-wrap:wrap; margin-top:35px;">
                        <a class="btn-orange" href="#">Découvrir <i class="fa fa-arrow-right"></i></a>
                        <a class="btn-outline-white" href="#">En savoir plus</a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      @endforeach
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span><span class="visually-hidden">Précédent</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span><span class="visually-hidden">Suivant</span>
    </button>
    <div class="carousel-indicators">
      @foreach($carrousels as $carrousel)
        <button type="button" data-bs-target="#carouselExampleInterval"
                data-bs-slide-to="{{ $loop->index }}"
                class="{{ $loop->first ? 'active' : '' }}"></button>
      @endforeach
    </div>
  </div>
</section>







<!-- ===== PAGE HEADER ===== -->
<!-- <section class="page-section-ptb bg-overlay-black-70" data-img-src="https://picsum.photos/seed/cncsep-comm/1920/800.jpg">
  <div class="container">
    <div class="row">
      <div class="col-lg-12 text-center mt-80 mb-80 position-relative">
        <small style="color:var(--orange);letter-spacing:4px;text-transform:uppercase;font-size:11px;font-weight:700;">CNCSEP</small>
        <h1 class="text-white fw-6" style="font-size:42px;margin:15px 0 12px;">Communiqués Officiels</h1>
        <p class="text-white" style="opacity:0.85;max-width:600px;margin:0 auto;">
          Consultez tous les communiqués officiels du CNCSEP. Documents téléchargeables au format PDF.
        </p>
      </div>
    </div>
  </div>
</section> -->

<!-- ===== LISTE DES COMMUNIQUÉS ===== -->
<section class="page-section-ptb">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="section-header">
          <span class="s-label">Documents Officiels</span>
          <h2>Tous les Communiqués</h2>
          <div class="s-divider"></div>
          <p>Consultez et téléchargez tous les communiqués officiels du CNCSEP</p>
        </div>
      </div>
    </div>
    
    @if($communiques->count() > 0)
      <div class="row">
        <div class="col-lg-12">
          @foreach($communiques as $communique)
            <div class="communique-item" style="background:#fff;margin-bottom:25px;border-radius:12px;
                        box-shadow:0 8px 25px rgba(0,0,0,0.08);overflow:hidden;
                        transition:all 0.4s ease;position:relative;border-left:4px solid var(--orange);">
              
              <!-- Badge NOUVEAU pour les communiqués récents -->
              @if($communique->created_at && $communique->created_at->diffInDays(now()) <= 7)
                <div style="position:absolute;top:15px;right:15px;z-index:10;">
                  <span style="background:linear-gradient(135deg, #ff4444, #cc0000);color:#fff;
                               font-size:10px;font-weight:700;padding:4px 12px;border-radius:20px;
                               text-transform:uppercase;letter-spacing:1px;animation:pulse-badge 2s infinite;">
                    NOUVEAU
                  </span>
                </div>
              @endif
              
              <div style="display:flex;align-items:center;padding:30px;">
                <!-- Icône et date -->
                <div style="width:120px;text-align:center;padding-right:30px;border-right:2px solid #f5f5f5;">
                  <div style="width:70px;height:70px;background:linear-gradient(135deg, var(--orange), var(--vert));
                              border-radius:50%;display:flex;align-items:center;justify-content:center;
                              margin:0 auto 15px;box-shadow:0 5px 15px rgba(255,128,0,0.3);">
                    <i class="fa fa-bullhorn" style="color:#fff;font-size:28px;"></i>
                  </div>
                  <p style="color:#666;font-size:12px;margin:0;font-weight:600;">
                    {{ \Carbon\Carbon::parse($communique->date_publication)->format('d/m/Y') }}
                  </p>
                  <p style="color:#999;font-size:10px;margin:5px 0 0;">
                    {{ \Carbon\Carbon::parse($communique->date_publication)->format('H:i') }}
                  </p>
                </div>
                
                <!-- Contenu -->
                <div style="flex:1;padding:0 30px;">
                  <h3 style="color:var(--noir-titre);font-size:22px;font-weight:800;margin:0 0 12px;">
                    {{ $communique->titre }}
                  </h3>
                  
                  @if($communique->categorie)
                    <span style="display:inline-block;background:var(--orange-light);color:var(--orange);
                                 padding:6px 15px;border-radius:20px;font-size:12px;font-weight:600;
                                 margin-bottom:15px;">
                      <i class="fa fa-tag"></i> {{ ucfirst($communique->categorie) }}
                    </span>
                  @endif
                  
                  @if($communique->description)
                    <p style="color:#666;font-size:14px;line-height:1.6;margin:10px 0 0;">
                      {{ Str::limit($communique->description, 150) }}
                    </p>
                  @endif
                </div>
                
                <!-- Actions -->
                <div style="width:220px;text-align:right;">
                  @if($communique->fichier)
                    <a href="{{ route('communiques.telecharger', $communique->id) }}" download
                       class="blink-download-btn" style="display:inline-block;background:linear-gradient(135deg, var(--orange), var(--orange-dark));
                              color:#fff;padding:15px 25px;border-radius:8px;text-decoration:none;
                              font-weight:700;transition:all 0.3s ease;box-shadow:0 5px 15px rgba(255,128,0,0.3);
                              animation:blink-download 3s infinite;">
                      <i class="fa fa-download"></i> Télécharger PDF
                    </a>
                    <div style="margin-top:10px;">
                      <span style="color:#999;font-size:11px;">
                        <i class="fa fa-file-pdf-o"></i> {{ strtoupper(pathinfo($communique->fichier, PATHINFO_EXTENSION)) }} 
                        ({{ number_format($communique->taille ?? 0 / 1024, 1) }} KB)
                      </span>
                    </div>
                  @else
                    <div style="background:#f8f9fa;padding:15px;border-radius:8px;">
                      <span style="color:#999;font-size:14px;">
                        <i class="fa fa-info-circle"></i> Document en préparation
                      </span>
                    </div>
                  @endif
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
      
      <!-- Pagination -->
      <div class="row">
        <div class="col-lg-12">
          <div style="text-align:center;">
            {{ $communiques->links() }}
          </div>
        </div>
      </div>
    @else
      <div class="row">
        <div class="col-lg-12">
          <div style="background:#fff;padding:80px;border-radius:20px;text-align:center;
                      box-shadow:0 15px 40px rgba(0,0,0,0.08);">
            <div style="width:100px;height:100px;background:#f8f9fa;border-radius:50%;
                        display:flex;align-items:center;justify-content:center;margin:0 auto 30px;">
              <i class="fa fa-file-text" style="color:#ddd;font-size:45px;"></i>
            </div>
            <h3 style="color:#666;font-size:28px;font-weight:800;margin:0 0 15px;">
              Aucun communiqué disponible
            </h3>
            <p style="color:#999;font-size:16px;margin:0 0 25px;">
              Les communiqués du CNCSEP seront bientôt disponibles.
            </p>
            <div style="display:inline-block;background:var(--orange-light);color:var(--orange);
                        padding:10px 20px;border-radius:25px;font-size:12px;font-weight:600;">
              <i class="fa fa-clock-o"></i> Prochainement disponible
            </div>
          </div>
        </div>
      </div>
    @endif
  </div>
</section>

<!-- ===== RETOUR ===== -->
<section class="page-section-ptb bg-light">
  <div class="container">
    <div class="row">
      <div class="col-lg-12 text-center">
        <a href="{{ route('cncsep.index') }}" 
           style="display:inline-block;background:var(--vert);color:#fff;padding:15px 35px;
                  border-radius:8px;text-decoration:none;font-weight:700;transition:all 0.3s ease;
                  box-shadow:0 5px 15px rgba(26,107,60,0.3);">
          <i class="fa fa-arrow-left"></i> Retour au CNCSEP
        </a>
      </div>
    </div>
  </div>
</section>


















{{-- ===== ACTION BOX ===== --}}
<section class="action-box theme-bg full-width">
  <div class="container">
    <div class="row">
      <div class="col-lg-12 col-md-12 position-relative">
        <h3 style="color:#fff;"><strong>METFPA-DEEP :</strong> La plateforme officielle de gestion des établissements privés</h3>
        <p style="color:rgba(255,255,255,0.85);">Suivis, évaluations, agréments et annuaire des établissements d'enseignement privés.</p>
        <a class="btn-outline-white" href="#"><span>Découvrir</span> <i class="fa fa-arrow-right"></i></a>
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
              @include('partials.reseaux-sociaux', ['mode' => 'li'])
            </ul>
          </div>
        </div>
        <div class="col-lg-2 col-md-6 col-sm-6 sm-mb-30">
          <div class="footer-useful-link footer-hedding">
            <h6 class="text-white mb-30 mt-10 text-uppercase" style="font-size:13px;letter-spacing:2px;">Navigation</h6>
            <ul>
              <li><a href="#">Accueil</a></li>
              <li><a href="#">À propos</a></li>
              <li><a href="#">Nos activités</a></li>
              <li><a href="#">Annuaire</a></li>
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
            @foreach($parametres as $parametre)
              @if($parametre->localisation)
                <li><i class="fas fa-map-marker" style="color:var(--orange);"></i>
                  <p style="color:rgba(255,255,255,0.6);font-size:13px;">{{ $parametre->localisation }}</p></li>
              @endif
              @if($parametre->telephone)
                <li><i class="fas fa-phone" style="color:var(--orange);"></i>
                  <a href="tel:{{ $parametre->telephone }}" style="color:rgba(255,255,255,0.6);font-size:13px;">{{ $parametre->telephone }}</a></li>
              @endif
              @if($parametre->email)
                <li><i class="fas fa-envelope" style="color:var(--orange);"></i>
                  <a href="mailto:{{ $parametre->email }}" style="color:rgba(255,255,255,0.6);font-size:13px;">{{ $parametre->email }}</a></li>
              @endif
            @endforeach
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

</div>

<div id="back-to-top"><a class="top arrow" href="#top"><i class="fa fa-angle-up"></i> <span>TOP</span></a></div>

<script src="{{ asset('FRONTEND/js/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('FRONTEND/js/plugins-jquery.js') }}"></script>
<script>var plugin_path = 'FRONTEND/js/';</script>
<script src="{{ asset('FRONTEND/revolution/js/jquery.themepunch.tools.min.js') }}"></script>
<script src="{{ asset('FRONTEND/revolution/js/jquery.themepunch.revolution.min.js') }}"></script>
<script src="{{ asset('FRONTEND/revolution/js/extensions/revolution.extension.actions.min.js') }}"></script>
<script src="{{ asset('FRONTEND/revolution/js/extensions/revolution.extension.carousel.min.js') }}"></script>
<script src="{{ asset('FRONTEND/revolution/js/extensions/revolution.extension.kenburn.min.js') }}"></script>
<script src="{{ asset('FRONTEND/revolution/js/extensions/revolution.extension.layeranimation.min.js') }}"></script>
<script src="{{ asset('FRONTEND/revolution/js/extensions/revolution.extension.migration.min.js') }}"></script>
<script src="{{ asset('FRONTEND/revolution/js/extensions/revolution.extension.navigation.min.js') }}"></script>
<script src="{{ asset('FRONTEND/revolution/js/extensions/revolution.extension.parallax.min.js') }}"></script>
<script src="{{ asset('FRONTEND/revolution/js/extensions/revolution.extension.slideanims.min.js') }}"></script>
<script src="{{ asset('FRONTEND/revolution/js/extensions/revolution.extension.video.min.js') }}"></script>
<script src="{{ asset('FRONTEND/revolution/js/revolution-custom.js') }}"></script>
<script src="{{ asset('FRONTEND/js/custom.js') }}"></script>

{{-- SCRIPT FLASH INFO --}}
<script>
function closeFlashInfo() {
  const flashInfo = document.getElementById('flashInfo');
  const header = document.getElementById('main-header');
  const body = document.body;
  
  if (flashInfo) {
    flashInfo.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
    flashInfo.style.opacity = '0';
    flashInfo.style.transform = 'translateY(-100%)';
    
    setTimeout(() => {
      flashInfo.remove();
      // Retirer la classe has-flash-info du body
      body.classList.remove('has-flash-info');
      // Remettre le margin-top du header à 0
      if (header) {
        header.style.transition = 'margin-top 0.3s ease';
        header.style.marginTop = '0';
      }
    }, 300);
  }
}

// Auto-dismiss après 10 secondes (optionnel)
setTimeout(() => {
  const flashInfo = document.getElementById('flashInfo');
  if (flashInfo) {
    closeFlashInfo();
  }
}, 10000);
</script>

</body>
</html>
