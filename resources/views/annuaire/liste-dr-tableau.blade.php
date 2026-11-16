<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
  <meta name="description" content="METFPA-DEEP - Direction des Établissements d'Enseignement Privés" />
  <title>Liste des Directions Régionales - METFPA-DEEP</title>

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

    /* ===== PAGE HEADER ===== */
    .page-header {
      background: linear-gradient(135deg, rgba(26,107,60,0.9), rgba(255,128,0,0.9)), url('https://picsum.photos/seed/directions/1920/800.jpg');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      padding: 120px 0 80px;
      color: #fff;
      position: relative;
    }

    .page-header-content {
      max-width: 800px;
      margin: 0 auto;
      text-align: center;
    }

    .page-title {
      font-size: 48px;
      font-weight: 800;
      margin-bottom: 15px;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }

    .page-subtitle {
      font-size: 24px;
      font-weight: 600;
      color: var(--orange-light);
      margin-bottom: 20px;
      text-transform: uppercase;
      letter-spacing: 2px;
    }

    .page-description {
      font-size: 18px;
      line-height: 1.6;
      margin-bottom: 30px;
      opacity: 0.9;
    }

    /* ===== SECTION STYLES ===== */
    .page-section-ptb {
      padding: 80px 0;
    }

    .section-header {
      text-align: center;
      margin-bottom: 50px;
    }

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
      font-size: 36px;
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
      color: #666;
      font-size: 16px;
      max-width: 600px;
      margin: 0 auto;
      line-height: 1.8;
      text-align: center;
    }

    /* ===== TABLEAU PROFESSIONNEL ===== */
    .dr-table-container {
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      overflow: hidden;
      margin-bottom: 40px;
    }

    .dr-table-header {
      background: linear-gradient(135deg, var(--orange), var(--orange-dark));
      color: #fff;
      padding: 20px 25px;
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .dr-table-title {
      font-size: 20px;
      font-weight: 700;
      margin: 0;
    }

    .dr-table-count {
      background: rgba(255,255,255,0.2);
      padding: 8px 16px;
      border-radius: 25px;
      font-size: 14px;
      font-weight: 600;
    }

    .dr-table-wrapper {
      overflow-x: auto;
      border: 1px solid #e9ecef;
    }

    .dr-table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
    }

    .dr-table thead {
      background: var(--gris-clair);
    }

    .dr-table th {
      padding: 15px 12px;
      text-align: left;
      font-weight: 700;
      color: var(--noir-titre);
      font-size: 13px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      border-bottom: 2px solid var(--orange);
      white-space: nowrap;
    }

    .dr-table td {
      padding: 15px 12px;
      border-bottom: 1px solid #e9ecef;
      font-size: 14px;
      vertical-align: middle;
    }

    .dr-table tbody tr {
      transition: all 0.3s ease;
    }

    .dr-table tbody tr:hover {
      background: var(--orange-light);
      transform: scale(1.01);
    }

    .dr-table tbody tr:nth-child(even) {
      background: #f8f9fa;
    }

    .dr-table tbody tr:nth-child(even):hover {
      background: var(--orange-light);
    }

    /* ===== BADGES ===== */
    .badge-id {
      background: var(--vert);
      color: #fff;
      padding: 4px 8px;
      border-radius: 12px;
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
    }

    .badge-chef {
      background: var(--orange);
      color: #fff;
      padding: 4px 8px;
      border-radius: 12px;
      font-size: 11px;
      font-weight: 700;
    }

    .badge-territorial {
      background: var(--vert-dark);
      color: #fff;
      padding: 4px 8px;
      border-radius: 12px;
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
    }

    /* ===== ACTIONS ===== */
    .action-buttons {
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
    }

    .btn-action {
      padding: 6px 12px;
      border-radius: 6px;
      font-size: 12px;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.3s ease;
      border: none;
      cursor: pointer;
    }

    .btn-view {
      background: var(--vert);
      color: #fff;
    }

    .btn-view:hover {
      background: var(--vert-dark);
      transform: translateY(-1px);
    }

    .btn-edit {
      background: var(--orange);
      color: #fff;
    }

    .btn-edit:hover {
      background: var(--orange-dark);
      transform: translateY(-1px);
    }

    /* ===== STATISTIQUES ===== */
    .stats-container {
      background: linear-gradient(135deg, var(--vert-dark), var(--vert));
      padding: 40px;
      border-radius: 15px;
      margin-top: 40px;
      color: #fff;
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 30px;
      text-align: center;
    }

    .stat-item {
      background: rgba(255,255,255,0.1);
      padding: 25px;
      border-radius: 12px;
      border: 1px solid rgba(255,255,255,0.2);
      transition: all 0.3s ease;
    }

    .stat-item:hover {
      background: rgba(255,255,255,0.15);
      transform: translateY(-3px);
    }

    .stat-number {
      font-size: 36px;
      font-weight: 800;
      margin-bottom: 8px;
      color: #fff;
    }

    .stat-label {
      font-size: 14px;
      opacity: 0.9;
      color: rgba(255,255,255,0.8);
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
      .page-header {
        padding: 80px 0 60px;
      }
      
      .page-title {
        font-size: 32px;
      }
      
      .page-subtitle {
        font-size: 18px;
      }
      
      .page-description {
        font-size: 16px;
      }
      
      .dr-table-header {
        flex-direction: column;
        text-align: center;
        gap: 10px;
      }
      
      .dr-table th,
      .dr-table td {
        padding: 10px 8px;
        font-size: 12px;
      }
      
      .action-buttons {
        flex-direction: column;
      }
      
      .stats-grid {
        grid-template-columns: 1fr;
        gap: 20px;
      }
    }

    @media (max-width: 576px) {
      .page-section-ptb {
        padding: 60px 0;
      }
      
      .dr-table-wrapper {
        border-radius: 10px;
      }
      
      .dr-table th,
      .dr-table td {
        padding: 8px 6px;
        font-size: 11px;
      }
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

<!-- ===== PAGE HEADER ===== -->
<section class="page-header">
  <div class="page-header-content">
    <h1 class="page-title">Liste des Directions Régionales</h1>
    <div class="page-subtitle">Annuaire DEEP</div>
    <p class="page-description">
      Découvrez les directions régionales de la DEEP sur tout le territoire national. 
      Consultez les informations détaillées de chaque direction régionale.
    </p>
  </div>
</section>

<!-- ===== TABLEAU DES DIRECTIONS RÉGIONALES ===== -->
<section class="page-section-ptb">
  <div class="container">
    <div class="section-header">
      <span class="s-label">Annuaire</span>
      <h2>Directions Régionales</h2>
      <div class="s-divider"></div>
      <p>Consultez la liste complète des directions régionales avec leurs informations détaillées</p>
    </div>
    
    @if($directionsRegionales && $directionsRegionales->count() > 0)
      <div class="dr-table-container">
        <div class="dr-table-header">
          <h3 class="dr-table-title">Liste des Directions Régionales</h3>
          <div class="dr-table-count">
            {{ $directionsRegionales->count() }} DR
          </div>
        </div>
        
        <div class="dr-table-wrapper">
          <table class="dr-table">
            <thead>
              <tr>
                <th>ID</th>
                <th>Chef de Lieu</th>
                <th>Libellé</th>
                <th>Ressort Territorial</th>
                <th>Nom & Prénom</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach($directionsRegionales as $dr)
                <tr>
                  <td>
                    <span class="badge-id">#{{ $dr->id }}</span>
                  </td>
                  <td>
                    @if($dr->chef_lieu)
                      <span class="badge-chef">{{ $dr->chef_lieu }}</span>
                    @else
                      <span class="badge-chef">Non défini</span>
                    @endif
                  </td>
                  <td>
                    <strong>{{ $dr->libelle }}</strong>
                  </td>
                  <td>
                    <span class="badge-territorial">{{ $dr->ressort_territorial }}</span>
                  </td>
                  <td>
                    {{ $dr->nom_et_prenom }}
                  </td>
                  <td>
                    <div class="action-buttons">
                      <button class="btn-action btn-view" onclick="viewDetails({{ $dr->id }})">
                        <i class="fa fa-eye"></i> Voir
                      </button>
                      <button class="btn-action btn-edit" onclick="editDR({{ $dr->id }})">
                        <i class="fa fa-edit"></i> Modifier
                      </button>
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
      
      <!-- ===== STATISTIQUES ===== -->
      <div class="stats-container">
        <div class="section-header" style="margin-bottom: 30px;">
          <span class="s-label">Statistiques</span>
          <h2 style="color: #fff;">Chiffres Clés</h2>
          <div class="s-divider" style="background: rgba(255,255,255,0.3);"></div>
          <p style="color: rgba(255,255,255,0.9);">Aperçu des directions régionales sur le territoire</p>
        </div>
        
        <div class="stats-grid">
          <div class="stat-item">
            <div class="stat-number">{{ $directionsRegionales->count() }}</div>
            <div class="stat-label">Directions Régionales</div>
          </div>
          <div class="stat-item">
            <div class="stat-number">31</div>
            <div class="stat-label">Régions Couvertes</div>
          </div>
          <div class="stat-item">
            <div class="stat-number">100%</div>
            <div class="stat-label">Taux de Couverture</div>
          </div>
          <div class="stat-item">
            <div class="stat-number">24/7</div>
            <div class="stat-label">Disponibilité</div>
          </div>
        </div>
      </div>
    @else
      <div class="dr-table-container">
        <div class="dr-table-header">
          <h3 class="dr-table-title">Aucune Direction Régionale</h3>
        </div>
        
        <div style="padding: 60px 40px; text-align: center;">
          <div style="width: 100px; height: 100px; background: var(--gris-clair); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 30px;">
            <i class="fa fa-map" style="color: #ccc; font-size: 48px;"></i>
          </div>
          <h3 style="color: #666; font-size: 24px; font-weight: 700; margin: 0 0 15px;">
            Informations en cours de mise à jour
          </h3>
          <p style="color: #999; font-size: 16px; margin: 0;">
            La liste des directions régionales sera bientôt disponible.
          </p>
        </div>
      </div>
    @endif
  </div>
</section>

<!-- ===== FOOTER ===== -->
<footer id="footer-fixed" class="footer black-bg">
  <div class="page-section-pt">
    <div class="container">
      <div class="row">
        <div class="col-lg-4 col-md-6 col-sm-6 sm-mb-30">
          <div class="footer-logo">
            <img id="logo-footer" class="mb-20" src="{{ asset('FRONTEND/images/LOGODEEP.png') }}" alt="DEEP" height="60">
            <p class="pb-10" style="color:rgba(255,255,255,0.6);font-size:13px;line-height:1.8;">
              La Direction des Établissements d'Enseignement Privés assure le suivi, le contrôle et l'évaluation des établissements privés sur l'ensemble du territoire national.
            </p>
          </div>
        </div>
        <div class="col-lg-2 col-md-6 col-sm-6 sm-mb-30">
          <div class="footer-useful-link footer-hedding">
            <h6 class="text-white mb-30 mt-10 text-uppercase" style="font-size:13px;letter-spacing:2px;">Navigation</h6>
            <ul>
              <li><a href="/">Accueil</a></li>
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
            @if(isset($parametres))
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
            @endif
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

<script src="{{ asset('frontend/js/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('frontend/js/plugins-jquery.js') }}"></script>

<script>
var plugin_path = "{{ asset('frontend/js/') }}";
</script>

<script src="{{ asset('frontend/js/custom.js') }}"></script>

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
      body.classList.remove('has-flash-info');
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

// Fonctions pour les actions du tableau
function viewDetails(id) {
  console.log('Voir détails pour la DR ID:', id);
  // Implémenter la logique de vue des détails
  alert('Fonction de vue des détails - DR ID: ' + id);
}

function editDR(id) {
  console.log('Modifier la DR ID:', id);
  // Implémenter la logique de modification
  alert('Fonction de modification - DR ID: ' + id);
}

// Script pour le responsive du tableau
document.addEventListener('DOMContentLoaded', function() {
  const table = document.querySelector('.dr-table');
  if (table) {
    // Ajouter des classes pour le responsive
    const headers = Array.from(table.querySelectorAll('thead th')).map(th => th.textContent.trim());
    
    table.querySelectorAll('tbody tr').forEach(row => {
      const cells = row.querySelectorAll('td');
      headers.forEach((header, index) => {
        if (cells[index]) {
          cells[index].setAttribute('data-label', header);
        }
      });
    });
  }
});
</script>

</body>
</html>
