<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
  <meta name="description" content="METFPA-DEEP - Direction des Établissements d'Enseignement Privés" />
  <title>Bienvenue - METFPA-DEEP</title>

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
        FLASH INFO BANNER
      ========================================== */
      /* ===== FLASH INFO MODERNE ===== */
      .flash-info-container {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 10000;
        background: linear-gradient(135deg, var(--orange-dark) 0%, var(--orange) 100%);
        box-shadow: 0 8px 40px rgba(255,128,0,0.4);
      }

      .flash-info-inner::-webkit-scrollbar {
        display: none;
      }

      .flash-badge {
        display: flex;
        align-items: center;
        gap: 10px;
        background: rgba(255,255,255,0.2);
        color: #fff;
        font-size: 11px;
        font-weight: 900;
        letter-spacing: 2px;
        text-transform: uppercase;
        padding: 8px 20px;
        border-radius: 30px;
        white-space: nowrap;
        flex-shrink: 0;
        backdrop-filter: blur(8px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        border: 1px solid rgba(255,255,255,0.3);
        animation: flashPulse 2s ease-in-out infinite;
      }

      .flash-badge i {
        font-size: 12px;
        color: #fff;
      }

      .flash-items {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 15px;
        flex-wrap: wrap;
        overflow-x: visible;
        max-width: none;
        margin: 0;
        flex: 1;
      }

      .flash-info-inner {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        padding: 16px 40px;
        gap: 20px;
        flex-wrap: wrap;
        overflow-x: visible;
        min-height: auto;
        max-height: none;
        line-height: 1.4;
      }


      .flash-item {
        display: inline-block;
        align-items: center;
        white-space: normal;
        flex-shrink: 1;
        max-width: none;
        vertical-align: middle;
        flex: 1;
      }

      .flash-dot {
        display: inline-block;
        width: 6px;
        height: 6px;
        background: #fff;
        border-radius: 50%;
        opacity: 0.6;
        flex-shrink: 0;
      }

      .flash-item a,
      .flash-item span {
        color: #fff;
        font-size: 12px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-block;
        align-items: center;
        gap: 6px;
        padding: 3px 8px;
        line-height: 1.3;
        white-space: normal;
        max-width: none;
        text-align: center;
        vertical-align: middle;
        width: 100%;
      }

      .flash-item a:hover {
        color: rgba(255,255,255,0.8);
        transform: translateY(-1px);
      }

      .flash-item a i,
      .flash-item span i {
        font-size: 12px;
        color: rgba(255,255,255,0.9);
      }

      .flash-close {
        background: rgba(255,255,255,0.25);
        border: none;
        color: #fff;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        flex-shrink: 0;
        font-size: 14px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
      }

      .flash-close:hover {
        background: rgba(255,255,255,0.35);
        transform: scale(1.1) rotate(90deg);
      }

      /* Animation de pulsation pour le badge */
      @keyframes flashPulse {
        0%, 100% { 
          transform: scale(1);
          box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        50% { 
          transform: scale(1.05);
          box-shadow: 0 6px 20px rgba(0,0,0,0.2);
        }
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
        margin-top: 70px;
      }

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
        transition: opacity 0.3s ease, visibility 0.3s ease;
      }

      @keyframes drop-in {
        from { opacity: 0; transform: translateY(-8px); }
        to   { opacity: 1; transform: translateY(0); }
      }

      .nav-menu > li:hover .dropdown-menu-custom { 
        display: block; 
        opacity: 1;
        visibility: visible;
      }
      
      /* Maintien du sous-menu visible plus longtemps */
      .nav-menu > li {
        position: relative;
      }
      
      .nav-menu > li .dropdown-menu-custom {
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.2s ease, visibility 0.2s ease;
        transform: translateY(-10px);
      }
      
      .nav-menu > li:hover .dropdown-menu-custom {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
        transition: opacity 0.3s ease, visibility 0.3s ease;
      }
      
      .dropdown-menu-custom:hover {
        opacity: 1 !important;
        visibility: visible !important;
        transform: translateY(0) !important;
      }
      
      /* Zone de survol étendue pour maintenir le sous-menu */
      .nav-menu > li::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: -30px;
        background: transparent;
        z-index: 999;
      }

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




    /* ==========================================
          ACTION BAND
        ========================================== */
        .action-band {
          background: linear-gradient(135deg, var(--vert) 0%, var(--vert-dark) 100%);
          padding: 60px 0;
          border-top: 4px solid var(--orange);
          position: relative;
          overflow: hidden;
        }

        .action-band::before {
          content: '';
          position: absolute; right: -80px; top: -80px;
          width: 300px; height: 300px;
          border-radius: 50%;
          background: rgba(255,128,0,0.08);
        }

        .action-band::after {
          content: '';
          position: absolute; left: -60px; bottom: -60px;
          width: 200px; height: 200px;
          border-radius: 50%;
          background: rgba(255,255,255,0.04);
        }

        .action-band-content { position: relative; z-index: 1; }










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

    /* Back to top */
    #back-top {
      position: fixed;
      bottom: 30px; right: 30px;
      z-index: 999;
      opacity: 0; visibility: hidden;
      transition: var(--transition);
    }

    #back-top.visible {
      opacity: 1; visibility: visible;
    }

    #back-top a {
      width: 45px; height: 45px;
      background: var(--orange);
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      color: #fff;
      font-size: 18px;
      transition: var(--transition);
    }

    #back-top a:hover {
      background: var(--vert);
      transform: translateY(-3px);
    }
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
       RESPONSIVE
    ========================================== */

    /* ----- Tablettes (<= 991px) ----- */
    @media (max-width: 991.98px) {
      .nav-wrapper { padding: 0 16px; height: 64px; }
      .nav-logo img { height: 42px; }

      /* Bouton hamburger visible */
      .nav-toggle { display: flex; }

      /* Menu mobile en panneau déroulant */
      .nav-menu {
        display: none;
        position: absolute;
        top: 64px;
        left: 0;
        right: 0;
        flex-direction: column;
        align-items: stretch;
        gap: 0;
        background: #fff;
        max-height: calc(100vh - 64px);
        overflow-y: auto;
        box-shadow: 0 12px 30px rgba(0,0,0,0.12);
        border-top: 1px solid #f0f0f0;
        padding: 8px 0;
        z-index: 8000;
      }

      .nav-menu.mobile-open { display: flex; }

      .nav-menu > li { width: 100%; }
      .nav-menu > li::before { display: none; }

      .nav-menu > li > a {
        width: 100%;
        padding: 14px 20px;
        border-radius: 0;
        justify-content: space-between;
      }

      /* Sous-menus en accordéon (gérés en JS via display:block) */
      .dropdown-menu-custom {
        position: static;
        display: none;
        min-width: 100%;
        width: 100%;
        box-shadow: none;
        border-radius: 0;
        border-top: none;
        background: var(--vert-dark);
        opacity: 1;
        visibility: visible;
        transform: none;
        animation: none;
        padding: 0;
      }

      .nav-menu > li:hover .dropdown-menu-custom,
      .nav-menu > li .dropdown-menu-custom {
        opacity: 1;
        visibility: visible;
        transform: none;
        transition: none;
      }

      .nav-menu > li:hover .dropdown-menu-custom { display: none; }

      .dropdown-menu-custom a { padding: 12px 36px; font-size: 12.5px; }

      .nav-right { gap: 6px; }
      .btn-nav-login { padding: 7px 14px; font-size: 11px; }

      /* Bandeau flash info : pousser un peu moins le header */
      body.has-flash-info #main-header { margin-top: 60px; }

      /* Carrousel hero */
      .slider-parallax.typer-banner { min-height: 460px !important; }
      .slider-content h1 { font-size: 30px !important; }
      .slider-content { padding: 0 20px; }
      .carousel-control-prev, .carousel-control-next { width: 8%; }

      /* Mot de la directrice */
      .directrice-photo-col,
      .directrice-photo-col img { min-height: 300px !important; }
      .directrice-texte-col {
        padding: 35px 30px !important;
        border-left: none;
        border-top: 1px solid #f0f0f0;
      }
    }

    /* ----- Mobiles (<= 767px) ----- */
    @media (max-width: 767.98px) {
      /* Bandeau flash info */
      .flash-info-inner { padding: 12px 16px; gap: 10px; }
      .flash-badge { font-size: 10px; padding: 6px 14px; }
      .flash-item a, .flash-item span { font-size: 11px; }
      body.has-flash-info #main-header { margin-top: 84px; }

      /* Titres de section */
      .section-header { margin-bottom: 35px; }
      .section-header h2 { font-size: 22px; }
      .section-header p { font-size: 13px; padding: 0 10px; }

      /* Carrousel hero */
      .slider-parallax.typer-banner { min-height: 380px !important; }
      .slider-content h1 { font-size: 24px !important; }
      .slider-content p { font-size: 14px !important; margin-top: 12px !important; }
      .slider-content > div { margin-top: 22px !important; }
      .slider-content .btn-orange,
      .slider-content .btn-outline-white { padding: 9px 20px; font-size: 12px; }
      .carousel-indicators { margin-bottom: 8px; }
      .carousel-indicators [data-bs-target] { width: 8px; height: 8px; border-radius: 50%; }

      /* Mot de la directrice */
      .directrice-photo-col,
      .directrice-photo-col img { min-height: 220px !important; }
      .directrice-texte-col { padding: 28px 22px !important; }
      .directrice-texte-col .s-titre { font-size: 18px; }
      .directrice-texte-col .guillemet-deco { font-size: 50px; }

      /* Prise de rendez-vous : empilement des colonnes */
      .rdv-info-col { border-radius: 16px 16px 0 0 !important; }
      .rdv-form-col { border-radius: 0 0 16px 16px !important; padding: 25px 20px !important; }

      /* Action band */
      .action-band { padding: 40px 0; }
      .action-band-content .text-lg-end { text-align: center !important; margin-top: 16px; }
    }

    /* ----- Petits mobiles (<= 575px) ----- */
    @media (max-width: 575.98px) {
      .nav-logo img { height: 36px; }

      .flash-items { gap: 8px; }
      .flash-item a, .flash-item span { font-size: 10px; padding: 2px 4px; }

      .slider-parallax.typer-banner { min-height: 320px !important; }
      .slider-content h1 { font-size: 20px !important; }
      .slider-content p { font-size: 12.5px !important; }
      .slider-content > div { gap: 10px !important; flex-direction: column; align-items: center; }
      .slider-content .btn-orange,
      .slider-content .btn-outline-white { width: 100%; max-width: 240px; justify-content: center; }
      .carousel-control-prev, .carousel-control-next { width: 6%; }

      .quick-card { padding: 18px 12px; }
      .quick-card h5 { font-size: 12px; }

      .directrice-texte-col .discours { font-size: 12.5px; }
    }

  </style>
</head>

<body @if($flashInfos && $flashInfos->count() > 0) class="has-flash-info" @endif>

{{-- ===== PRELOADER ===== --}}
<div id="preloader">
  <div class="preloader-inner">
    <div class="preloader-spinner"></div>
    <img src="{{ asset('FRONTEND/images/LOGODEEP.png') }}" alt="DEEP" class="preloader-logo">
  </div>
</div>

{{-- ===== FLASH INFO ===== --}}
@if($flashInfos && $flashInfos->count() > 0)
<div class="flash-info-container" id="flashInfo">
  <div class="flash-info-inner">
    <span class="flash-badge">
      <i class="fa fa-bolt me-1"></i> Flash Info
    </span>
    <div class="flash-items">
      @foreach($flashInfos as $index => $flash)
        @if($index > 0)<span class="flash-dot"></span>@endif
        <div class="flash-item">
          @if($flash->fichier)
            <a href="{{ asset('uploads/' . $flash->fichier) }}" target="_blank">
              <i class="fa fa-file-pdf me-1"></i>{{ $flash->titre }}
            </a>
          @else
            <span><i class="fa fa-circle-info me-1"></i>{{ $flash->titre }}</span>
          @endif
        </div>
      @endforeach
    </div>
    <button class="flash-close" onclick="closeFlash()" title="Fermer">
      <i class="fa fa-times"></i>
    </button>
  </div>
</div>
@endif

{{-- ===== HEADER ===== --}}
<header id="main-header">
  <div class="nav-wrapper">
    
    <a href="{{ url('/') }}" class="nav-logo">
      <img src="{{ asset('frontend/images/LOGODEEP.png') }}" alt="METFPA-DEEP">
    </a>

    {{-- Nav desktop --}}
    <ul class="nav-menu" id="navMenu">
      <li>
        <a href="{{ url('/') }}" style="font-weight: bold;">Accueil</a>
      </li>
      <li>
        <a href="javascript:void(0)">À propos <i class="fa fa-angle-down"></i></a>
        <ul class="dropdown-menu-custom">
          <li><a href="{{ route('missions.index') }}"><i class="fa fa-bullseye me-2"></i>Nos missions</a></li>
          <li><a href="{{ route('organisation.index') }}"><i class="fa fa-sitemap me-2"></i>Organisation de la DEEP</a></li>
        </ul>
      </li>
      <li>
        <a href="javascript:void(0)">Nos activités <i class="fa fa-angle-down"></i></a>
        <ul class="dropdown-menu-custom">
          <li><a href="{{ route('cncsep.index') }}"><i class="fa fa-gavel me-2"></i>CNCSEP</a></li>
          <li><a href="#"><i class="fa fa-file-signature me-2"></i>Autorisations d'exercer</a></li>
          <!-- <li><a href="{{ route('autorisations.index') }}"><i class="fa fa-file-signature me-2"></i>Autorisations d'exercer</a></li> -->
          <li><a href="#"><i class="fa fa-plane me-2"></i>Autorisations de sortie</a></li>
          <!-- <li><a href="#"><i class="fa fa-check-circle me-2"></i>Authentification bulletins</a></li> -->
        </ul>
      </li>
      <li>
        <a href="javascript:void(0)">Annuaire <i class="fa fa-angle-down"></i></a>
        <ul class="dropdown-menu-custom">
          <li><a href="{{ route('annuaire.etablissements') }}"><i class="fa fa-school me-2"></i>Nos établissements</a></li>
          <li><a href="{{ route('annuaire.classement') }}"><i class="fa fa-trophy me-2"></i>Classement</a></li>
          <li><a href="{{ route('annuaire.liste-dr') }}"><i class="fa fa-map-marker-alt me-2"></i>Liste des DR</a></li>
        </ul>
      </li>
      <li><a href="javascript:void(0)">Parents / Élèves</a></li>
      <li><a href="javascript:void(0)">Espace Promoteurs</a></li>
      <li><a href="javascript:void(0)">Espace Postulant</a></li>
    </ul>

    {{-- Right buttons + mobile toggle --}}
    <div class="nav-right">
      <a href="/admin/auth/login" class="btn-nav-login d-none d-lg-inline-flex">
        <i class="fa fa-user"></i> Connexion
      </a>
      <button class="nav-toggle" id="navToggle" aria-label="Menu">
        <span></span><span></span><span></span>
      </button>
    </div>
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

{{-- ===== ACCÈS RAPIDE ===== --}}
<section style="background:var(--gris-clair); padding:40px 0; border-bottom:3px solid var(--orange);">
  <div class="container">
    <div class="row g-3">
      <div class="col-lg-3 col-md-6 col-sm-6">
        <div class="quick-card">
          <div class="icon-wrap"><span class="ti-receipt"></span></div>
          <h5>Suivis & Évaluations</h5>
          <a href="https://enquetes-deep.cpntic.com/admin/auth/login" target="_blank">Accéder <i class="fa fa-external-link" style="font-size:10px;"></i></a>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6">
        <div class="quick-card">
          <div class="icon-wrap"><span class="ti-book"></span></div>
          <h5>Rapports d'activités</h5>
          <a href="https://enquetes-deep.cpntic.com/admin/auth/login" target="_blank">Accéder <i class="fa fa-external-link" style="font-size:10px;"></i></a>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6">
        <div class="quick-card">
          <div class="icon-wrap"><span class="ti-panel"></span></div>
          <h5>Demandes d'agréments</h5>
          <a href="https://enquetes-deep.cpntic.com/admin/auth/login" target="_blank">Accéder <i class="fa fa-external-link" style="font-size:10px;"></i></a>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6">
        <div class="quick-card">
          <div class="icon-wrap"><span class="ti-briefcase"></span></div>
          <h5>Coffre à outils du Manager</h5>
          <a href="https://enquetes-deep.cpntic.com/admin/auth/login" target="_blank">Accéder <i class="fa fa-external-link" style="font-size:10px;"></i></a>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ===== MOT DE LA DIRECTRICE ===== --}}
<section style="background:var(--gris-clair); padding: 40px 0;">
  @foreach($parametres as $parametre)
  <div class="container">

    {{-- Titre plus compact --}}
    <div class="section-header" style="margin-bottom: 25px;">
      <span class="s-label">À propos</span>
      <h2 style="font-size: 22px;">Mot de la Directrice</h2>
      <div class="s-divider"></div>
      <p style="font-size: 13px;">Un message de bienvenue de la direction générale de la DEEP</p>
    </div>

    <div class="directrice-card">
      <div class="row g-0">

        {{-- Photo --}}
        <div class="col-lg-3 col-md-4 directrice-photo-col" style="min-height: 320px;">
          <div class="badge-role"><i class="fa fa-star"></i> &nbsp;Direction</div>
          @if($parametre->image_directeur)
            <img src="{{ asset('uploads/' . $parametre->image_directeur) }}"
                 alt="Directrice DEEP"
                 style="min-height: 320px;">
          @endif
          <div class="photo-identity">
            <h5 style="font-size: 14px;">Mme Huguette KOUAME</h5>
            <span>Directrice DEEP</span>
          </div>
        </div>

        {{-- Texte --}}
        <div class="col-lg-9 col-md-8 directrice-texte-col" style="padding: 30px 40px;">
          <span class="guillemet-deco" style="font-size: 60px; margin-bottom: 10px;">"</span>
          <span class="s-tag">Message de la Directrice</span>
          <h4 class="s-titre" style="font-size: 17px; margin-bottom: 6px;">
            Bienvenue sur la plateforme officielle de la DEEP
          </h4>
          <div class="s-barre" style="margin-bottom: 16px;"></div>
          <p class="discours" style="font-size: 13px; line-height: 1.75; margin-bottom: 20px;
                                     display: -webkit-box; -webkit-line-clamp: 6;
                                     -webkit-box-orient: vertical; overflow: hidden;">
            {{ $parametre->mot_du_directeur ?? '' }}
          </p>
          <div class="signature" style="padding-top: 14px;">
            <div class="sig-line"></div>
            <div>
              <p class="sig-nom" style="font-size: 13px;">Mme Huguette KOUAME</p>
              <span class="sig-poste">Directrice — METFPA-DEEP</span>
            </div>
          </div>
        </div>

      </div>
    </div>

  </div>
  @endforeach
</section>

{{-- ===== COMPTEURS ===== --}}
<section class="black-bg page-section-ptb">
  <div class="container">
    <div class="section-header" style="margin-bottom:40px;">
      <span class="s-label" style="color:rgb(255, 255, 255);">Nos chiffres clés</span>
      <h2 style="color:#fff;">La DEEP en quelques chiffres</h2>
      <div class="s-divider"></div>
    </div>
    <div class="row">
      <div class="col-lg-3 col-sm-6 sm-mb-40 text-center">
        <div class="counter big-counter">
          <span class="timer theme-color" data-to="1250" data-speed="10000">1250</span>
          <label class="text-white" style="letter-spacing:2px;font-size:11px;text-transform:uppercase;">Établissements</label>
        </div>
      </div>
      <div class="col-lg-3 col-sm-6 sm-mb-40 text-center">
        <div class="counter big-counter">
          <span class="timer theme-color" data-to="320" data-speed="10000">320</span>
          <label class="text-white" style="letter-spacing:2px;font-size:11px;text-transform:uppercase;">Agréments délivrés</label>
        </div>
      </div>
      <div class="col-lg-3 col-sm-6 xs-mb-40 text-center">
        <div class="counter big-counter">
          <span class="timer theme-color" data-to="45" data-speed="10000">45</span>
          <label class="text-white" style="letter-spacing:2px;font-size:11px;text-transform:uppercase;">Directions régionales</label>
        </div>
      </div>
      <div class="col-lg-3 col-sm-6 text-center">
        <div class="counter big-counter">
          <span class="timer theme-color" data-to="12500" data-speed="10000">12500</span>
          <label class="text-white" style="letter-spacing:2px;font-size:11px;text-transform:uppercase;">Élèves suivis</label>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ===== DOMAINES DE COMPÉTENCES ===== --}}
<section class="page-section-ptb" style="background:var(--blanc);">
  <div class="container">
    <div class="section-header">
      <span class="s-label">Ce que nous faisons</span>
      <h2>Nos Domaines de Compétences</h2>
      <div class="s-divider"></div>
      <p>Découvrez l'ensemble des services et missions assurés par la DEEP</p>
    </div>

    @if($domaines->isNotEmpty())
      @php
        $d = $domaines->first();
        $items = [
          ['icon'=>'ti-file',              'num'=>'01', 'titre'=>$d->titre_demande_agrement ?? "Demande d'agrément",        'sous'=>$d->sous_titre_demande_agrement ?? ''],
          ['icon'=>'ti-pencil-alt',        'num'=>'02', 'titre'=>$d->titre_maj_contact_etab ?? 'Mise à jour contacts',      'sous'=>$d->sous_titre_maj_contact_etab ?? ''],
          ['icon'=>'ti-id-badge',          'num'=>'03', 'titre'=>$d->titre_autorisation_exercer ?? "Autorisation d'exercer", 'sous'=>$d->sous_titre_autorisation_exercer ?? ''],
          ['icon'=>'ti-exchange-vertical', 'num'=>'04', 'titre'=>$d->titre_transfert_report ?? 'Transfert / Report',        'sous'=>$d->sous_titre_transfert_report ?? ''],
          ['icon'=>'ti-bar-chart',         'num'=>'05', 'titre'=>$d->titre_recueil_capacite ?? 'Recueil de capacités',      'sous'=>$d->sous_titre_recueil_capacite ?? ''],
          ['icon'=>'ti-stamp',             'num'=>'06', 'titre'=>$d->titre_edition_decision ?? 'Édition de décision',       'sous'=>$d->sous_titre_edition_decision ?? ''],
        ];
      @endphp
      <div class="row">
        @foreach($items as $item)
        <div class="col-lg-4 col-md-6 col-sm-12 mb-30">
          <div style="background:#fff;border-radius:12px;padding:32px 26px 24px;border:1px solid #eef0f4;
                      box-shadow:0 4px 20px rgba(0,0,0,0.05);position:relative;overflow:hidden;height:100%;
                      display:flex;flex-direction:column;gap:14px;transition:all 0.3s ease;"
               onmouseover="this.style.transform='translateY(-6px)';this.style.boxShadow='0 16px 40px rgba(255,128,0,0.15)';this.style.borderColor='#ff8000';this.querySelector('.d-icon-box').style.background='#ff8000';this.querySelector('.d-icon-box span').style.color='#fff';"
               onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 20px rgba(0,0,0,0.05)';this.style.borderColor='#eef0f4';this.querySelector('.d-icon-box').style.background='#e8f5ee';this.querySelector('.d-icon-box span').style.color='#1a6b3c';">
            <div style="position:absolute;top:-8px;right:14px;font-size:70px;font-weight:900;color:rgba(26,107,60,0.05);line-height:1;pointer-events:none;">{{ $item['num'] }}</div>
            <div class="d-icon-box" style="width:54px;height:54px;border-radius:12px;background:#e8f5ee;display:flex;align-items:center;justify-content:center;transition:background 0.3s ease;">
              <span class="{{ $item['icon'] }}" style="font-size:22px;color:#1a6b3c;transition:color 0.3s ease;"></span>
            </div>
            <div style="flex:1;">
              <h5 style="font-size:14px;font-weight:700;color:var(--noir-titre);margin-bottom:8px;line-height:1.4;text-align:left;">{{ $item['titre'] }}</h5>
              <p style="font-size:13px;color:#6b7280;line-height:1.7;margin:0;text-align:left;">{{ $item['sous'] }}</p>
            </div>
            <div style="border-top:1px solid #f1f3f5;padding-top:12px;">
              <span style="font-size:12px;font-weight:700;color:var(--orange);display:flex;align-items:center;gap:5px;cursor:pointer;">
                En savoir plus <span class="ti-arrow-right" style="font-size:10px;"></span>
              </span>
            </div>
          </div>
        </div>
        @endforeach
      </div>
    @else
      <div class="text-center" style="padding:60px 0;color:#aaa;">
        <span class="ti-info-alt" style="font-size:40px;display:block;margin-bottom:16px;"></span>
        <p>Aucune donnée disponible pour le moment.</p>
      </div>
    @endif
  </div>
</section>

{{-- ===== ACTUALITÉS ===== --}}
<section class="page-section-ptb o-hidden popup-gallery"
         style="background: #ff8000 !important;) !important;position:relative;overflow:hidden;">
  <div style="position:absolute;top:-80px;left:-80px;width:300px;height:300px;border-radius:50%;background:rgba(255,128,0,0.06);pointer-events:none;"></div>
  <div style="position:absolute;bottom:-100px;right:-60px;width:400px;height:400px;border-radius:50%;background:rgba(26,107,60,0.08);pointer-events:none;"></div>

  <div class="container" style="position:relative;z-index:2;">
    <div class="section-header">
      <span class="s-label" style="color:rgb(255, 255, 255);">Restez informés</span>
      <!-- <span class="s-label" style="color:rgba(255,128,0,0.9);">Restez informés</span> -->
      <h2 style="color:#fff;">Récentes <span >Actualités</span></h2>
      <!-- <h2 style="color:#fff;">Récentes <span style="color:var(--orange);">Actualités</span></h2> -->
      <div class="s-divider"></div>
      <span class="s-label" style="color:rgb(255, 255, 255);">Découvrez les dernières nouvelles et événements de la DEEP</span>
      <!-- <p style="color:rgba(255,255,255,0.55);">Découvrez les dernières nouvelles et événements de la DEEP</p> -->
    </div>
  </div>

  <div class="container-fluid" style="padding:0 30px;position:relative;z-index:2;">
    <div class="row">
      <div class="col-sm-12">
        <div class="owl-carousel" data-items="4" data-md-items="3" data-sm-items="2" data-xs-items="1" data-xx-items="1"
             data-space="24" data-loop="true" data-autoplay="true" data-autoplaytimeout="3500" data-nav="true">
          @forelse($actualites as $actualite)
          <div class="item" style="padding:10px 4px 20px;">
            <div style="border-radius:14px;overflow:hidden;background:#fff;box-shadow:0 8px 30px rgba(0,0,0,0.3);transition:all 0.4s ease;cursor:pointer;"
                 onmouseover="this.style.transform='translateY(-8px)';this.style.boxShadow='0 24px 50px rgba(255,128,0,0.25)';"
                 onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 8px 30px rgba(0,0,0,0.3)';">
              <div style="position:relative;overflow:hidden;height:210px;">
                <img src="{{ asset('uploads/' . $actualite->galerie) }}" alt="{{ $actualite->titre }}"
                     style="width:100%;height:100%;object-fit:cover;transition:transform 0.6s ease;"
                     onmouseover="this.style.transform='scale(1.08)'" onmouseout="this.style.transform='scale(1)'">
                <div style="position:absolute;bottom:0;left:0;right:0;height:70px;background:linear-gradient(to top,rgba(0,0,0,0.45),transparent);pointer-events:none;"></div>
                <div style="position:absolute;top:12px;left:12px;background:var(--orange);color:#fff;font-size:10px;font-weight:700;padding:4px 12px;border-radius:30px;display:flex;align-items:center;gap:4px;">
                  <i class="fa fa-calendar"></i> {{ \Carbon\Carbon::parse($actualite->created_at)->format('d M Y') }}
                </div>
                <a class="popup portfolio-img" href="{{ asset('uploads/' . $actualite->galerie) }}"
                   style="position:absolute;top:12px;right:12px;width:30px;height:30px;background:rgba(255,255,255,0.9);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--orange);font-size:11px;text-decoration:none;z-index:5;transition:all 0.25s ease;"
                   onmouseover="this.style.background='#ff8000';this.style.color='#fff';"
                   onmouseout="this.style.background='rgba(255,255,255,0.9)';this.style.color='#ff8000';">
                  <i class="fa fa-arrows-alt"></i>
                </a>
              </div>
              <div style="padding:18px 18px 14px;">
                <h5 style="font-size:13px;font-weight:700;color:var(--noir-titre);line-height:1.5;margin:0 0 10px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;text-align:left;">
                  <a href="#" style="color:var(--noir-titre);text-decoration:none;">{{ $actualite->titre ?? '' }}</a>
                </h5>
                @if(!empty($actualite->description))
                  <p style="font-size:12px;color:#9ca3af;line-height:1.7;margin:0 0 12px;text-align:left;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                    {{ \Illuminate\Support\Str::limit($actualite->description, 80) }}
                  </p>
                @endif
                <div style="display:flex;align-items:center;justify-content:space-between;border-top:1px solid #f3f4f6;padding-top:10px;">
                  <a href="#" style="font-size:12px;font-weight:700;color:var(--orange);text-decoration:none;display:flex;align-items:center;gap:4px;"
                     onmouseover="this.style.gap='10px'" onmouseout="this.style.gap='4px'">
                    Lire la suite <span class="ti-arrow-right" style="font-size:10px;"></span>
                  </a>
                  <span style="width:26px;height:26px;background:var(--vert-light);border-radius:50%;display:flex;align-items:center;justify-content:center;">
                    <i class="fa fa-bookmark" style="font-size:10px;color:var(--vert);"></i>
                  </span>
                </div>
              </div>
            </div>
          </div>
          @empty
            <div style="text-align:center;padding:60px 0;color:rgba(255,255,255,0.4);width:100%;">
              <span class="ti-info-alt" style="font-size:40px;display:block;margin-bottom:16px;"></span>
              <p>Aucune actualité disponible pour le moment.</p>
            </div>
          @endforelse
        </div>
      </div>
    </div>
  </div>

  @if($actualites->isNotEmpty())
  <div class="container" style="position:relative;z-index:2;margin-top:40px;">
    <div class="text-center">
      <a class="btn-orange" href="#">Toutes les actualités <i class="fa fa-arrow-right"></i></a>
      <!-- <a class="btn-outline-white" href="#">Toutes les actualités</a> -->
      <!-- <a href="#" class="btn-outline-white"><i class="fa fa-newspaper-o"></i> Toutes les actualités <span class="ti-arrow-right" style="font-size:11px;"></span></a> -->
    </div>
  </div>
  @endif
</section>

{{-- ===== PARTENAIRES ===== --}}
<section class="page-section-ptb" style="background:var(--blanc);">
  <div class="container">
    <div class="section-header">
      <span class="s-label">Ils nous font confiance</span>
      <h2>Nos Partenaires</h2>
      <div class="s-divider"></div>
    </div>
    <div class="owl-carousel" data-items="5" data-md-items="4" data-sm-items="3" data-xs-items="2" data-xx-items="1"
         data-space="30" data-autoplay="true" data-loop="true" data-autoplaytimeout="2500">
      @forelse($partenaires as $partenaire)
        <div class="item">
          <div style="background:#fff;border-radius:10px;padding:20px;box-shadow:0 3px 15px rgba(0,0,0,0.06);display:flex;align-items:center;justify-content:center;height:110px;transition:all 0.3s ease;"
               onmouseover="this.style.boxShadow='0 8px 25px rgba(255,128,0,0.15)';this.style.transform='translateY(-3px)';"
               onmouseout="this.style.boxShadow='0 3px 15px rgba(0,0,0,0.06)';this.style.transform='translateY(0)';">
            @if($partenaire->logo)
              <img src="{{ asset('uploads/' . $partenaire->logo) }}" alt="Partenaire"
                   style="max-width:100%;max-height:70px;object-fit:contain;transition:all 0.3s ease;"
                   onmouseover="this.style.filter='sepia(100%) saturate(500%) hue-rotate(5deg) brightness(0.9)';this.style.transform='scale(1.05)';"
                   onmouseout="this.style.filter='none';this.style.transform='scale(1)';">
            @endif
          </div>
        </div>
      @empty
        <p class="text-center" style="color:#999;">Aucun partenaire disponible.</p>
      @endforelse
    </div>
  </div>
</section>




<!-- ------------ CONTACT ----------- -->

{{-- ===== PRISE DE RENDEZ-VOUS ===== --}}
<section style="background: var(--gris-clair); padding: 50px 0; position: relative; overflow: hidden">

  <!-- Décoration de fond -->
  <div style="position:absolute;top:-40px;right:-40px;width:200px;height:200px;border-radius:50%;
              background:rgba(255,128,0,0.06);pointer-events:none;"></div>
  <div style="position:absolute;bottom:-60px;left:-30px;width:250px;height:250px;border-radius:50%;
              background:rgba(26,107,60,0.05);pointer-events:none;"></div>

  <div class="container" style="position:relative;z-index:2;">

    <!-- En-tête de section -->
    <div class="section-header" style="margin-bottom:35px;">
      <span class="s-label">Prendre contact</span>
      <h2>Prendre un Rendez-vous</h2>
      <div class="s-divider"></div>
      <p>Planifiez une rencontre avec nos équipes pour toute demande d'information ou de suivi de dossier.</p>
    </div>

    <div class="row align-items-stretch g-0">

      <!-- ===== Colonne gauche : infos pratiques ===== -->
      <div class="col-lg-4 col-md-5">
        <div class="rdv-info-col" style="background: linear-gradient(145deg, var(--vert-dark), var(--vert));
                    border-radius: 16px 0 0 16px; padding: 30px 25px; height: 100%;
                    display: flex; flex-direction: column; gap: 20px;">

          <div>
            <h4 style="color:#fff; font-size:18px; font-weight:800; margin:0 0 10px;">Informations pratiques</h4>
            <div style="width:40px;height:3px;background:var(--orange);border-radius:2px;"></div>
          </div>

          <!-- Horaires -->
          <div style="display:flex;gap:16px;align-items:flex-start;">
            <div style="width:44px;height:44px;background:rgba(255,255,255,0.12);border-radius:10px;
                        display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <i class="fa fa-clock-o" style="color:var(--orange);font-size:18px;"></i>
            </div>
            <div>
              <h6 style="color:#fff;font-size:13px;font-weight:700;margin:0 0 5px;">Horaires d'ouverture</h6>
              <p style="color:rgba(255,255,255,0.65);font-size:12px;line-height:1.7;margin:0;">
                Lundi – Vendredi<br>8h00 – 17h00<br>
                <span style="color:var(--orange);font-weight:600;">Fermé les jours fériés</span>
              </p>
            </div>
          </div>

          <!-- Lieu -->
          <div style="display:flex;gap:16px;align-items:flex-start;">
            <div style="width:44px;height:44px;background:rgba(255,255,255,0.12);border-radius:10px;
                        display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <i class="fa fa-map-marker" style="color:var(--orange);font-size:18px;"></i>
            </div>
            <div>
              <h6 style="color:#fff;font-size:13px;font-weight:700;margin:0 0 5px;">Lieu</h6>
              <p style="color:rgba(255,255,255,0.65);font-size:12px;line-height:1.7;margin:0;">
                Direction des Établissements d'Enseignement Privés<br>Abidjan, Côte d'Ivoire
              </p>
            </div>
          </div>

          <!-- Téléphone -->
          <div style="display:flex;gap:16px;align-items:flex-start;">
            <div style="width:44px;height:44px;background:rgba(255,255,255,0.12);border-radius:10px;
                        display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <i class="fa fa-phone" style="color:var(--orange);font-size:18px;"></i>
            </div>
            <div>
              <h6 style="color:#fff;font-size:13px;font-weight:700;margin:0 0 5px;">Téléphone</h6>
              <p style="color:rgba(255,255,255,0.65);font-size:12px;line-height:1.7;margin:0;">
                @foreach($parametres as $parametre)
                  @if($parametre->telephone)
                    <a href="tel:{{ $parametre->telephone }}"
                       style="color:rgba(255,255,255,0.65);text-decoration:none;">
                      {{ $parametre->telephone }}
                    </a>
                  @endif
                @endforeach
              </p>
            </div>
          </div>

          <!-- Email -->
          <div style="display:flex;gap:16px;align-items:flex-start;">
            <div style="width:44px;height:44px;background:rgba(255,255,255,0.12);border-radius:10px;
                        display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <i class="fa fa-envelope-o" style="color:var(--orange);font-size:18px;"></i>
            </div>
            <div>
              <h6 style="color:#fff;font-size:13px;font-weight:700;margin:0 0 5px;">Email</h6>
              <p style="color:rgba(255,255,255,0.65);font-size:12px;line-height:1.7;margin:0;">
                @foreach($parametres as $parametre)
                  @if($parametre->email)
                    <a href="mailto:{{ $parametre->email }}"
                       style="color:rgba(255,255,255,0.65);text-decoration:none;">
                      {{ $parametre->email }}
                    </a>
                  @endif
                @endforeach
              </p>
            </div>
          </div>

          <!-- Badge de confirmation -->
          <div style="margin-top:auto;background:rgba(255,128,0,0.15);border:1px solid rgba(255,128,0,0.3);
                      border-radius:10px;padding:14px 16px;display:flex;align-items:center;gap:10px;">
            <i class="fa fa-check-circle" style="color:var(--orange);font-size:18px;flex-shrink:0;"></i>
            <p style="color:rgba(255,255,255,0.85);font-size:12px;line-height:1.5;margin:0;">
              Confirmation par e-mail sous <strong style="color:#fff;">24h</strong> ouvrées.
            </p>
          </div>

        </div>
      </div>

      <!-- ===== Colonne droite : formulaire ===== -->
      <div class="col-lg-8 col-md-7">
        <div class="rdv-form-col" style="background:#fff;border-radius:0 16px 16px 0;padding:30px 30px;height:100%;
                    box-shadow:0 15px 50px rgba(255, 255, 255, 0.08);">

          <h4 style="font-size:17px;font-weight:800;color:var(--noir-titre);margin:0 0 6px;">
            Remplissez le formulaire
          </h4>
          <p style="font-size:13px;color:#9ca3af;margin:0 0 30px;">
            Tous les champs marqués d'un <span style="color:var(--orange);">*</span> sont obligatoires.
          </p>

          <!-- Messages de succès et d'erreur -->
          @if(session('success'))
            <div style="background: linear-gradient(135deg, #10b981, #059669);color:#fff;padding:20px 25px;border-radius:12px;margin-bottom:25px;border-left:5px solid #047857;display:flex;align-items:center;gap:15px;box-shadow:0 8px 25px rgba(16,185,129,0.15);position:relative;overflow:hidden;">
              <div style="position:absolute;top:0;right:0;width:4px;height:100%;background:rgba(255,255,255,0.1);"></div>
              <div style="width:50px;height:50px;background:rgba(255,255,255,0.2);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="fa fa-check-circle" style="font-size:24px;"></i>
              </div>
              <div>
                <strong style="font-weight:700;font-size:16px;display:block;margin-bottom:5px;">Succès !</strong>
                <p style="margin:0;font-size:15px;opacity:0.95;line-height:1.4;color:#fff;">{{ session('success') }}</p>
              </div>
            </div>
          @endif

          @if(session('error'))
            <div style="background: linear-gradient(135deg, #ef4444, #dc2626);color:#fff;padding:20px 25px;border-radius:12px;margin-bottom:25px;border-left:5px solid #b91c1c;display:flex;align-items:center;gap:15px;box-shadow:0 8px 25px rgba(239,68,68,0.15);position:relative;overflow:hidden;">
              <div style="position:absolute;top:0;right:0;width:4px;height:100%;background:rgba(255,255,255,0.1);"></div>
              <div style="width:50px;height:50px;background:rgba(255,255,255,0.2);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="fa fa-exclamation-triangle" style="font-size:24px;"></i>
              </div>
              <div>
                <strong style="font-weight:700;font-size:16px;display:block;margin-bottom:5px;color:#fff;">Erreur !</strong>
                <p style="margin:0;font-size:15px;opacity:0.95;line-height:1.4;color:#fff;">{{ session('error') }}</p>
              </div>
            </div>
          @endif

          @if($errors->any())
            <div style="background: linear-gradient(135deg, #f59e0b, #d97706);color:#fff;padding:20px 25px;border-radius:12px;margin-bottom:25px;border-left:5px solid #b45309;display:block;box-shadow:0 8px 25px rgba(245,158,11,0.15);position:relative;overflow:hidden;">
              <div style="position:absolute;top:0;right:0;width:4px;height:100%;background:rgba(255,255,255,0.1);"></div>
              <div style="display:flex;align-items:center;gap:15px;margin-bottom:15px;">
                <div style="width:50px;height:50px;background:rgba(255,255,255,0.2);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                  <i class="fa fa-exclamation-circle" style="font-size:24px;color:#fff;"></i>
                </div>
                <div>
                  <strong style="font-weight:700;font-size:16px;display:block;color:#fff;">Veuillez corriger les erreurs suivantes :</strong>
                  <p style="margin:5px 0 0;font-size:14px;opacity:0.9;color:#fff;">Certains champs obligatoires n'ont pas été remplis correctement.</p>
                </div>
              </div>
              <ul style="margin:0;padding-left:25px;list-style:none;">
                @foreach($errors->all() as $error)
                  <li style="margin-bottom:12px;font-size:14px;line-height:1.5;position:relative;padding-left:35px;color:#fff;">
                    <span style="position:absolute;left:0;top:0;width:25px;height:25px;background:rgba(255,255,255,0.15);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;">✗</span>
                    {{ $error }}
                  </li>
                @endforeach
              </ul>
              <div style="margin-top:20px;padding-top:15px;border-top:1px solid rgba(255,255,255,0.2);">
                <p style="margin:0;font-size:13px;opacity:0.8;">
                  <i class="fa fa-info-circle" style="margin-right:8px;"></i>
                  Les champs marqués d'un <span style="color:var(--orange);font-weight:600;">*</span> sont obligatoires.
                </p>
              </div>
            </div>
          @endif

          <form id="rdvForm" action="{{ route('rendez-vous.store') }}" method="POST">
            @csrf

            <!-- Ligne 1 : Nom + Prénom -->
            <div class="row" style="margin-bottom:18px;">
              <div class="col-md-6" style="margin-bottom:18px;">
                <label style="font-size:12px;font-weight:700;color:var(--noir-titre);display:block;margin-bottom:6px;">
                  Nom <span style="color:var(--orange);">*</span>
                </label>
                <div style="position:relative;">
                  <i class="fa fa-user"
                     style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#bbb;font-size:13px;"></i>
                  <input type="text" name="nom" required placeholder="Votre nom" value="{{ old('nom') }}"
                         style="width:100%;padding:11px 14px 11px 38px;border:2px solid #eef0f4;border-radius:8px;
                                font-size:13px;color:var(--noir-titre);outline:none;transition:border 0.3s ease;font-family:'Poppins',sans-serif;"
                         onfocus="this.style.borderColor='var(--orange)'"
                         onblur="this.style.borderColor='#eef0f4'">
                </div>
              </div>
              <div class="col-md-6">
                <label style="font-size:12px;font-weight:700;color:var(--noir-titre);display:block;margin-bottom:6px;">
                  Prénom <span style="color:var(--orange);">*</span>
                </label>
                <div style="position:relative;">
                  <i class="fa fa-user"
                     style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#bbb;font-size:13px;"></i>
                  <input type="text" name="prenom" required placeholder="Votre prénom" value="{{ old('prenom') }}"
                         style="width:100%;padding:11px 14px 11px 38px;border:2px solid #eef0f4;border-radius:8px;
                                font-size:13px;color:var(--noir-titre);outline:none;transition:border 0.3s ease;font-family:'Poppins',sans-serif;"
                         onfocus="this.style.borderColor='var(--orange)'"
                         onblur="this.style.borderColor='#eef0f4'">
                </div>
              </div>
            </div>

            <!-- Ligne 2 : Email + Téléphone -->
            <div class="row" style="margin-bottom:18px;">
              <div class="col-md-6" style="margin-bottom:18px;">
                <label style="font-size:12px;font-weight:700;color:var(--noir-titre);display:block;margin-bottom:6px;">
                  Email <span style="color:var(--orange);">*</span>
                </label>
                <div style="position:relative;">
                  <i class="fa fa-envelope-o"
                     style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#bbb;font-size:13px;"></i>
                  <input type="email" name="email" required placeholder="votre@email.com" value="{{ old('email') }}"
                         style="width:100%;padding:11px 14px 11px 38px;border:2px solid #eef0f4;border-radius:8px;
                                font-size:13px;color:var(--noir-titre);outline:none;transition:border 0.3s ease;font-family:'Poppins',sans-serif;"
                         onfocus="this.style.borderColor='var(--orange)'"
                         onblur="this.style.borderColor='#eef0f4'">
                </div>
              </div>
              <div class="col-md-6">
                <label style="font-size:12px;font-weight:700;color:var(--noir-titre);display:block;margin-bottom:6px;">
                  Téléphone
                </label>
                <div style="position:relative;">
                  <i class="fa fa-phone"
                     style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#bbb;font-size:13px;"></i>
                  <input type="tel" name="telephone" placeholder="+225 XX XX XX XX" value="{{ old('telephone') }}"
                         style="width:100%;padding:11px 14px 11px 38px;border:2px solid #eef0f4;border-radius:8px;
                                font-size:13px;color:var(--noir-titre);outline:none;transition:border 0.3s ease;font-family:'Poppins',sans-serif;"
                         onfocus="this.style.borderColor='var(--orange)'"
                         onblur="this.style.borderColor='#eef0f4'">
                </div>
              </div>
            </div>

            <!-- Ligne 3 : Date + Heure -->
            <div class="row" style="margin-bottom:18px;">
              <div class="col-md-6" style="margin-bottom:18px;">
                <label style="font-size:12px;font-weight:700;color:var(--noir-titre);display:block;margin-bottom:6px;">
                  Date souhaitée <span style="color:var(--orange);">*</span>
                </label>
                <div style="position:relative;">
                  <i class="fa fa-calendar"
                     style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#bbb;font-size:13px;z-index:1;"></i>
                  <input type="date" name="date_rdv" required value="{{ old('date_rdv') }}"
                         style="width:100%;padding:11px 14px 11px 38px;border:2px solid #eef0f4;border-radius:8px;
                                font-size:13px;color:var(--noir-titre);outline:none;transition:border 0.3s ease;font-family:'Poppins',sans-serif;"
                         onfocus="this.style.borderColor='var(--orange)'"
                         onblur="this.style.borderColor='#eef0f4'">
                </div>
              </div>
              <div class="col-md-6">
                <label style="font-size:12px;font-weight:700;color:var(--noir-titre);display:block;margin-bottom:6px;">
                  Créneau horaire <span style="color:var(--orange);">*</span>
                </label>
                <div style="position:relative;">
                  <i class="fa fa-clock-o"
                     style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#bbb;font-size:13px;z-index:1;pointer-events:none;"></i>
                  <select name="heure_rdv" required
                          style="width:100%;padding:11px 14px 11px 38px;border:2px solid #eef0f4;border-radius:8px;
                                 font-size:13px;color:var(--noir-titre);outline:none;transition:border 0.3s ease;
                                 font-family:'Poppins',sans-serif;appearance:none;background:#fff;cursor:pointer;"
                          onfocus="this.style.borderColor='var(--orange)'"
                          onblur="this.style.borderColor='#eef0f4'">
                    <option value="" {{ old('heure_rdv') == '' ? 'selected' : '' }}>-- Choisir un créneau --</option>
                    <option value="08:00-09:00" {{ old('heure_rdv') == '08:00-09:00' ? 'selected' : '' }}>08h00 – 09h00</option>
                    <option value="09:00-10:00" {{ old('heure_rdv') == '09:00-10:00' ? 'selected' : '' }}>09h00 – 10h00</option>
                    <option value="10:00-11:00" {{ old('heure_rdv') == '10:00-11:00' ? 'selected' : '' }}>10h00 – 11h00</option>
                    <option value="11:00-12:00" {{ old('heure_rdv') == '11:00-12:00' ? 'selected' : '' }}>11h00 – 12h00</option>
                    <option value="14:00-15:00" {{ old('heure_rdv') == '14:00-15:00' ? 'selected' : '' }}>14h00 – 15h00</option>
                    <option value="15:00-16:00" {{ old('heure_rdv') == '15:00-16:00' ? 'selected' : '' }}>15h00 – 16h00</option>
                    <option value="16:00-17:00" {{ old('heure_rdv') == '16:00-17:00' ? 'selected' : '' }}>16h00 – 17h00</option>
                  </select>
                </div>
              </div>
            </div>

            <!-- Objet du rendez-vous -->
            <div style="margin-bottom:18px;">
              <label style="font-size:12px;font-weight:700;color:var(--noir-titre);display:block;margin-bottom:6px;">
                Objet du rendez-vous <span style="color:var(--orange);">*</span>
              </label>
              <div style="position:relative;">
                <i class="fa fa-tag"
                   style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#bbb;font-size:13px;z-index:1;pointer-events:none;"></i>
                <select name="objet" required
                        style="width:100%;padding:11px 14px 11px 38px;border:2px solid #eef0f4;border-radius:8px;
                               font-size:13px;color:var(--noir-titre);outline:none;transition:border 0.3s ease;
                               font-family:'Poppins',sans-serif;appearance:none;background:#fff;cursor:pointer;"
                        onfocus="this.style.borderColor='var(--orange)'"
                        onblur="this.style.borderColor='#eef0f4'">
                  <option value="">-- Sélectionner l'objet --</option>
                  <option value="agrement">Demande d'agrément</option>
                  <option value="autorisation">Autorisation d'exercer</option>
                  <option value="suivi_dossier">Suivi de dossier</option>
                  <option value="information">Demande d'information</option>
                  <option value="cncsep">CNCSEP</option>
                  <option value="autre">Autre</option>
                </select>
              </div>
            </div>
            <!-- 	Fontion etablissement -->
            <div style="margin-bottom:18px;">
              <label style="font-size:12px;font-weight:700;color:var(--noir-titre);display:block;margin-bottom:6px;">
                	Fontion de du demandeur <span style="color:var(--orange);">*</span>
              </label>
              <div style="position:relative;">
                <i class="fa fa-tag"
                   style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#bbb;font-size:13px;z-index:1;pointer-events:none;"></i>
                <div style="position:relative;">
                  <i class="fa fa-phone"
                     style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#bbb;font-size:13px;"></i>
                  <input type="tel" name="fontion_etablissement" placeholder="Responsable de l'établissement xxx...." value="{{ old('fontion_etablissement') }}"
                         style="width:100%;padding:11px 14px 11px 38px;border:2px solid #eef0f4;border-radius:8px;
                               font-size:13px;color:var(--noir-titre);outline:none;transition:border 0.3s ease;
                               font-family:'Poppins',sans-serif;appearance:none;background:#fff;cursor:pointer;"
                        onfocus="this.style.borderColor='var(--orange)'"
                        onblur="this.style.borderColor='#eef0f4'"
                         onblur="this.style.borderColor='#eef0f4'">
                </div>
                <!-- <select name="objet" required
                        style="width:100%;padding:11px 14px 11px 38px;border:2px solid #eef0f4;border-radius:8px;
                               font-size:13px;color:var(--noir-titre);outline:none;transition:border 0.3s ease;
                               font-family:'Poppins',sans-serif;appearance:none;background:#fff;cursor:pointer;"
                        onfocus="this.style.borderColor='var(--orange)'"
                        onblur="this.style.borderColor='#eef0f4'">
                  <option value="">-- Sélectionner l'objet --</option>
                  <option value="agrement">Demande d'agrément</option>
                  <option value="autorisation">Autorisation d'exercer</option>
                  <option value="suivi_dossier">Suivi de dossier</option>
                  <option value="information">Demande d'information</option>
                  <option value="cncsep">CNCSEP</option>
                  <option value="autre">Autre</option>
                </select> -->
              </div>
            </div>

            <!-- Message -->
            <div style="margin-bottom:24px;">
              <label style="font-size:12px;font-weight:700;color:var(--noir-titre);display:block;margin-bottom:6px;">
                Message complémentaire
              </label>
              <textarea name="message" rows="3" placeholder="Précisez votre demande si nécessaire..." 
                        style="width:100%;padding:12px 16px;border:2px solid #eef0f4;border-radius:8px;
                               font-size:13px;color:var(--noir-titre);outline:none;transition:border 0.3s ease;
                               resize:vertical;font-family:'Poppins',sans-serif;line-height:1.6;"
                        onfocus="this.style.borderColor='var(--orange)'"
                        onblur="this.style.borderColor='#eef0f4'">{{ old('message') }}</textarea>
            </div>

            <!-- Bouton envoi -->
            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;">
              <p style="font-size:12px;color:#9ca3af;margin:0;">
                <i class="fa fa-lock" style="color:var(--vert);margin-right:5px;"></i>
                Vos données sont traitées de manière confidentielle.
              </p>
              <button type="submit"
                      style="background:var(--orange);color:#fff;border:2px solid var(--orange);
                             border-radius:6px;padding:12px 30px;font-weight:700;font-size:13px;
                             text-transform:uppercase;letter-spacing:1px;cursor:pointer;
                             display:inline-flex;align-items:center;gap:8px;transition:all 0.3s ease;"
                      onmouseover="this.style.background='var(--orange-dark)';this.style.borderColor='var(--orange-dark)';this.style.transform='translateY(-2px)';this.style.boxShadow='0 6px 20px rgba(255,128,0,0.35)';"
                      onmouseout="this.style.background='var(--orange)';this.style.borderColor='var(--orange)';this.style.transform='translateY(0)';this.style.boxShadow='none';">
                <i class="fa fa-calendar-check-o"></i> Confirmer le rendez-vous
              </button>
            </div>

          </form>
        </div>
      </div>

    </div>
  </div>
</section>




{{-- ===== BANNIÈRE PARALLAX ===== --}}
<!-- <section class="page-section-ptb bg-overlay-black-70 jarallax" data-speed="0.6" data-img-src="frontend/images/bg/02.jpg">
  <div class="container">
    <div class="row">
      <div class="col-lg-12 text-center mt-80 mb-80 position-relative">
        <small style="color:var(--orange);letter-spacing:4px;text-transform:uppercase;font-size:11px;font-weight:700;">Plateforme officielle</small>
        <h2 class="text-white fw-6" style="font-size:32px;margin:15px 0 12px;">METFPA-DEEP — Au service de l'enseignement privé</h2>
        <p class="text-white" style="opacity:0.85;max-width:550px;margin:0 auto 30px;">
          Gestion, suivi et évaluation des établissements d'enseignement privés de Côte d'Ivoire
        </p>
        <div style="display:flex;gap:15px;justify-content:center;flex-wrap:wrap;">
          <a class="btn-orange" href="#">Nos établissements <i class="fa fa-arrow-right"></i></a>
          <a class="btn-outline-white" href="#">En savoir plus</a>
        </div>
      </div>
    </div>
  </div>
</section> -->






{{-- ===== ACTION BAND ===== --}}
<section class="action-band">
  <div class="container">
    <div class="row align-items-center action-band-content">
      <div class="col-lg-8 mb-3 mb-lg-0">
        <h3 style="color:#fff;font-size:22px;font-weight:800;margin:0 0 8px;">
          <strong style="color:var(--orange);">METFPA-DEEP :</strong> La plateforme officielle de gestion des établissements privés
        </h3>
        <p style="color:rgba(255,255,255,0.75);font-size:14px;margin:0;line-height:1.7;">
          Suivis, évaluations, agréments et annuaire des établissements d'enseignement privés sur l'ensemble du territoire national.
        </p>
      </div>
      <div class="col-lg-4 text-lg-end">
        <a href="#" class="btn-ghost-white">
          <i class="fa fa-arrow-right"></i> Découvrir la DEEP
        </a>
      </div>
    </div>
  </div>
</section>

{{-- ===== FOOTER ===== --}}

{{-- ===== FOOTER ===== --}}
<footer class="site-footer">
  <div class="container">
    <div class="row g-5">

      {{-- Col 1 : Logo + desc + social --}}
      <div class="col-lg-4 col-md-6">
        <div class="footer-logo">
          <img src="{{ asset('FRONTEND/images/LOGODEEP.png') }}" alt="DEEP" style="height: 50px; width: auto;">
        </div>
        <p class="footer-desc">
          La Direction des Établissements d'Enseignement Privés assure le suivi, le contrôle et l'évaluation des établissements privés sur l'ensemble du territoire national.
        </p>
        <div class="footer-social">
          <a href="#" class="social-btn" title="Facebook"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="social-btn" title="Twitter"><i class="fab fa-twitter"></i></a>
          <a href="#" class="social-btn" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
          <a href="#" class="social-btn" title="YouTube"><i class="fab fa-youtube"></i></a>
        </div>
      </div>

      {{-- Col 2 : Navigation --}}
      <div class="col-lg-2 col-md-6 col-sm-6">
        <h6 class="footer-heading">Navigation</h6>
        <ul class="footer-links">
          <li><a href="/">Accueil</a></li>
          <li><a href="{{ route('missions.index') }}">À propos</a></li>
          <li><a href="{{ route('cncsep.index') }}">Nos activités</a></li>
          <li><a href="{{ route('annuaire.etablissements') }}">Annuaire</a></li>
          <li><a href="#">Contact</a></li>
        </ul>
      </div>

      {{-- Col 3 : Liens utiles --}}
      <div class="col-lg-2 col-md-6 col-sm-6">
        <h6 class="footer-heading">Liens utiles</h6>
        <ul class="footer-links">
          <li><a href="#">Espace Promoteurs</a></li>
          <li><a href="#">Espace Postulant</a></li>
          <li><a href="#">Parents / Élèves</a></li>
          <li><a href="#">Classements</a></li>
          <li><a href="#">Médiathèque</a></li>
        </ul>
      </div>

      {{-- Col 4 : Contact --}}
      <div class="col-lg-4 col-md-6">
        <h6 class="footer-heading">Nous contacter</h6>
        @foreach($parametres as $parametre)
          @if($parametre->localisation)
            <div class="footer-contact-item">
              <div class="icon"><i class="fa fa-map-marker-alt"></i></div>
              <div class="info"><span>{{ $parametre->localisation }}</span></div>
            </div>
          @endif
          @if($parametre->telephone)
            <div class="footer-contact-item">
              <div class="icon"><i class="fa fa-phone"></i></div>
              <div class="info"><a href="tel:{{ $parametre->telephone }}">{{ $parametre->telephone }}</a></div>
            </div>
          @endif
          @if($parametre->email)
            <div class="footer-contact-item">
              <div class="icon"><i class="fa fa-envelope"></i></div>
              <div class="info"><a href="mailto:{{ $parametre->email }}">{{ $parametre->email }}</a></div>
            </div>
          @endif
        @endforeach
      </div>

    </div>

    {{-- Footer bottom --}}
    <div class="footer-bottom">
      <p>
        &copy; <span id="year"></span>
        <a href="/">METFPA-DEEP</a> — Tous droits réservés.
        Direction des Établissements d'Enseignement Privés.
      </p>
    </div>
  </div>
</footer>

{{-- Back to top --}}
<div id="back-top">
  <a href="#" title="Retour en haut"><i class="fa fa-angle-up"></i></a>
</div>

{{-- ==========================================
     SCRIPTS
========================================== --}}

{{-- jQuery (doit être chargé avant les plugins) --}}
<script src="{{ asset('frontend/js/jquery-3.6.0.min.js') }}"></script>

{{-- Bootstrap 5 JS (après jQuery) --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

{{-- Plugins spécifiques au thème --}}
<script src="{{ asset('frontend/js/plugins-jquery.js') }}"></script>
<script>
  var plugin_path = "{{ asset('frontend/js/') }}/";
</script>
<script src="{{ asset('frontend/js/custom.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

  /* ===== PRELOADER ===== */
  const preloader = document.getElementById('preloader');
  window.addEventListener('load', function () {
    setTimeout(() => { preloader && preloader.classList.add('hidden'); }, 300);
  });
  // Fallback : masquer le preloader après 3s maximum
  setTimeout(() => { preloader && preloader.classList.add('hidden'); }, 3000);

  /* ===== ANNEE FOOTER ===== */
  const yearEl = document.getElementById('year');
  if (yearEl) yearEl.textContent = new Date().getFullYear();

  /* ===== HERO CAROUSEL Bootstrap 5 ===== */
  const carouselEl = document.getElementById('heroCarousel');
  if (carouselEl) {
    // Détruire instance existante si plugins-jquery.js en a créé une
    const existing = bootstrap.Carousel.getInstance(carouselEl);
    if (existing) existing.dispose();

    const carousel = new bootstrap.Carousel(carouselEl, {
      interval: 5500,
      ride: 'carousel',
      wrap: true,
      touch: true
    });

    /*
     * Préchargement des images de fond.
     * On lit le background-image de chaque .hero-bg et on crée un
     * objet Image() pour forcer le téléchargement avant affichage.
     */
    carouselEl.querySelectorAll('.hero-bg').forEach(function (bg) {
      const style = bg.style.backgroundImage;
      if (!style || style === 'none') {
        bg.classList.add('loaded');
        return;
      }
      // Extraire l'URL entre url('...')
      const match = style.match(/url\(['"]?(.+?)['"]?\)/);
      if (!match) { bg.classList.add('loaded'); return; }

      const url = match[1];
      const img = new Image();
      img.onload  = () => bg.classList.add('loaded');
      img.onerror = () => bg.classList.add('loaded'); // afficher quand même
      img.src = url;
    });

    /* ── Barre de progression : réinitialiser à chaque changement ── */
    const resetProgress = function () {
      carouselEl.querySelectorAll('.hero-progress-bar').forEach(function (bar) {
        bar.classList.remove('running');
        // Forcer le reflow pour redémarrer l'animation CSS
        void bar.offsetWidth;
      });
    };

    const startProgress = function (slideEl) {
      const bar = slideEl.querySelector('.hero-progress-bar');
      if (bar) {
        bar.classList.add('running');
      }
    };

    // Au slide suivant
    carouselEl.addEventListener('slide.bs.carousel', function () {
      resetProgress();
    });

    carouselEl.addEventListener('slid.bs.carousel', function (e) {
      startProgress(e.relatedTarget);
    });

    // Démarrer sur le premier slide
    const firstSlide = carouselEl.querySelector('.carousel-item.active');
    if (firstSlide) startProgress(firstSlide);

    console.log('[DEEP] Carousel initialisé avec', carouselEl.querySelectorAll('.carousel-item').length, 'slides.');
  }

  /* ===== NAVIGATION MOBILE ===== */
  const toggle = document.getElementById('navToggle');
  const menu   = document.getElementById('navMenu');

  if (toggle && menu) {
    toggle.addEventListener('click', function () {
      menu.classList.toggle('mobile-open');
      const spans = toggle.querySelectorAll('span');
      if (menu.classList.contains('mobile-open')) {
        spans[0].style.transform = 'rotate(45deg) translate(5px, 5px)';
        spans[1].style.opacity = '0';
        spans[2].style.transform = 'rotate(-45deg) translate(5px, -5px)';
      } else {
        spans[0].style.transform = '';
        spans[1].style.opacity = '';
        spans[2].style.transform = '';
      }
    });

    // Fermer si clic extérieur
    document.addEventListener('click', function (e) {
      if (!toggle.contains(e.target) && !menu.contains(e.target)) {
        menu.classList.remove('mobile-open');
        toggle.querySelectorAll('span').forEach(s => { s.style.transform = ''; s.style.opacity = ''; });
      }
    });

    // Ouvrir/fermer les sous-menus en mobile
    menu.querySelectorAll('.nav-menu > li > a').forEach(function (link) {
      link.addEventListener('click', function (e) {
        if (window.innerWidth < 992) {
          const dropdown = this.parentElement.querySelector('.dropdown-menu-custom');
          if (dropdown) {
            e.preventDefault();
            const isOpen = dropdown.style.display === 'block';
            // Fermer tous les autres
            menu.querySelectorAll('.dropdown-menu-custom').forEach(d => d.style.display = '');
            dropdown.style.display = isOpen ? '' : 'block';
          }
        }
      });
    });
  }

  /* ===== FLASH INFO ===== */
  window.closeFlash = function () {
    const fl  = document.getElementById('flashInfo');
    const hdr = document.getElementById('main-header');
    if (!fl) return;
    fl.style.transition = 'opacity 0.35s ease, transform 0.35s ease';
    fl.style.opacity = '0';
    fl.style.transform = 'translateY(-100%)';
    setTimeout(function () {
      fl.remove();
      document.body.classList.remove('has-flash');
      if (hdr) { hdr.style.transition = 'margin-top 0.35s ease'; hdr.style.marginTop = '0'; }
    }, 350);
  };

  // Auto-dismiss flash après 12s
  setTimeout(function () {
    if (document.getElementById('flashInfo')) closeFlash();
  }, 12000);

  /* ===== BACK TO TOP ===== */
  const backTop = document.getElementById('back-top');
  window.addEventListener('scroll', function () {
    backTop && backTop.classList.toggle('visible', window.scrollY > 400);
  });

  if (backTop) {
    backTop.querySelector('a').addEventListener('click', function (e) {
      e.preventDefault();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  /* ===== COMPTEURS ANIMÉS (stats) ===== */
  const counters = document.querySelectorAll('[data-count]');
  if (counters.length) {
    const formatNum = n => n >= 1000 ? (n / 1000).toFixed(0) + 'K+' : n + '+';

    const animateCounter = el => {
      const target   = parseInt(el.getAttribute('data-count'), 10);
      const duration = 1800;
      const step     = target / (duration / 16);
      let current    = 0;
      const timer = setInterval(() => {
        current += step;
        if (current >= target) { current = target; clearInterval(timer); }
        el.textContent = formatNum(Math.floor(current));
      }, 16);
    };

    const observer = new IntersectionObserver(entries => {
      entries.forEach(e => {
        if (e.isIntersecting) {
          animateCounter(e.target);
          observer.unobserve(e.target);
        }
      });
    }, { threshold: 0.4 });

    counters.forEach(c => observer.observe(c));
  }

  /* ===== HEADER SCROLL ===== */
  const header = document.getElementById('main-header');
  window.addEventListener('scroll', function () {
    if (header) {
      header.style.boxShadow = window.scrollY > 50
        ? '0 4px 25px rgba(0,0,0,0.14)'
        : '0 2px 20px rgba(0,0,0,0.08)';
    }
  });

});
</script>

</body>
</html>
 