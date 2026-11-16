<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="description" content="METFPA-DEEP - Direction des Établissements d'Enseignement Privés">
  <title>Bienvenue - METFPA-DEEP</title>

  <link rel="shortcut icon" href="{{ asset('FRONTEND/images/images.png') }}">

  {{-- Polices --}}
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Source+Serif+4:opsz,wght@8..60,500..800&family=Source+Sans+3:wght@400..700&display=swap" rel="stylesheet">

  {{-- Icônes --}}
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  {{-- Styles du site (issus de la maquette) --}}
  <link rel="stylesheet" href="{{ asset('css/deep-site.css') }}">
</head>

<body>
@php
    $p = $parametres->first();

    // Domaines de compétences : mêmes champs qu'avant
    $d = $domaines->first();
    $items = $d ? [
        ['icon' => 'fa-file-lines',      'titre' => $d->titre_demande_agrement ?? "Demande d'agrément",         'sous' => $d->sous_titre_demande_agrement ?? ''],
        ['icon' => 'fa-pen-to-square',   'titre' => $d->titre_maj_contact_etab ?? 'Mise à jour contacts',       'sous' => $d->sous_titre_maj_contact_etab ?? ''],
        ['icon' => 'fa-id-badge',        'titre' => $d->titre_autorisation_exercer ?? "Autorisation d'exercer", 'sous' => $d->sous_titre_autorisation_exercer ?? ''],
        ['icon' => 'fa-right-left',      'titre' => $d->titre_transfert_report ?? 'Transfert / Report',         'sous' => $d->sous_titre_transfert_report ?? ''],
        ['icon' => 'fa-chart-column',    'titre' => $d->titre_recueil_capacite ?? 'Recueil de capacités',       'sous' => $d->sous_titre_recueil_capacite ?? ''],
        ['icon' => 'fa-stamp',           'titre' => $d->titre_edition_decision ?? 'Édition de décision',        'sous' => $d->sous_titre_edition_decision ?? ''],
    ] : [];

    // Chiffres clés modifiables depuis l'administration (nombres entiers)
    $stat = function ($cle, $defaut) {
        $nb = (int) preg_replace('/\D/', '', txt($cle, $defaut));
        return [$nb, number_format($nb, 0, ',', "\u{00A0}")];
    };
    $st1 = $stat('chiffres.n1', '1250');
    $st2 = $stat('chiffres.n2', '320');
    $st3 = $stat('chiffres.n3', '45');
    $st4 = $stat('chiffres.n4', '12500');
    $enquetes = 'https://enquetes-deep.cpntic.com/admin/auth/login';
@endphp

{{-- ===== BARRE INSTITUTIONNELLE ===== --}}
<div class="topbar">
  <div class="wrap">
    <span>{{ txt("topbar.ministere", "Ministère de l'Enseignement Technique, de la Formation Professionnelle et de l'Apprentissage") }}</span>
    <span class="topbar-contact">
      @if($p && $p->telephone)<a href="tel:{{ $p->telephone }}"><i class="fa fa-phone me-1"></i> {{ $p->telephone }}</a>@endif
      @if($p && $p->email)<a href="mailto:{{ $p->email }}"><i class="fa fa-envelope me-1"></i> {{ $p->email }}</a>@endif
    </span>
  </div>
</div>

{{-- ===== FLASH INFO ===== --}}
@if($flashInfos && $flashInfos->count() > 0)
<div class="flash" id="flashInfo" role="region" aria-label="Flash info">
  <div class="wrap">
    <span class="flash-badge"><i class="fa fa-bolt"></i> Flash info</span>
    <div class="flash-items">
      @foreach($flashInfos as $flash)
        <div class="flash-item">
          @if($flash->fichier)
            <a href="{{ asset('uploads/' . $flash->fichier) }}" target="_blank" rel="noopener"><i class="fa fa-file-pdf"></i> {{ $flash->titre }}</a>
          @else
            <span><i class="fa fa-circle-info"></i> {{ $flash->titre }}</span>
          @endif
        </div>
      @endforeach
    </div>
    <button type="button" class="flash-close" id="flashClose" aria-label="Fermer le flash info"><i class="fa fa-xmark"></i></button>
  </div>
</div>
@endif

{{-- ===== EN-TÊTE ===== --}}
<header class="header" id="header">
  <div class="wrap">
    <a href="{{ url('/') }}" class="logo" aria-label="METFPA-DEEP, accueil">
      <img src="{{ asset('FRONTEND/images/LOGODEEP.png') }}" alt="METFPA-DEEP">
    </a>

    <nav class="nav" id="nav" aria-label="Navigation principale">
      <ul>
        <li class="active"><a href="{{ url('/') }}">Accueil</a></li>
        <li>
          <a href="#" data-sub aria-haspopup="true">À propos <i class="fa fa-angle-down"></i></a>
          <ul class="sub">
            <li><a href="{{ route('missions.index') }}"><i class="fa fa-bullseye"></i>Nos missions</a></li>
            <li><a href="{{ route('organisation.index') }}"><i class="fa fa-sitemap"></i>Organisation de la DEEP</a></li>
          </ul>
        </li>
        <li>
          <a href="#" data-sub aria-haspopup="true">Nos activités <i class="fa fa-angle-down"></i></a>
          <ul class="sub">
            <li><a href="{{ route('cncsep.index') }}"><i class="fa fa-gavel"></i>CNCSEP</a></li>
            <li><a href="#"><i class="fa fa-file-signature"></i>Autorisations d'exercer</a></li>
            <li><a href="#"><i class="fa fa-plane"></i>Autorisations de sortie</a></li>
          </ul>
        </li>
        <li>
          <a href="#" data-sub aria-haspopup="true">Annuaire <i class="fa fa-angle-down"></i></a>
          <ul class="sub">
            <li><a href="{{ route('annuaire.etablissements') }}"><i class="fa fa-school"></i>Nos établissements</a></li>
            <li><a href="{{ route('annuaire.classement') }}"><i class="fa fa-trophy"></i>Classement</a></li>
            <li><a href="{{ route('annuaire.liste-dr') }}"><i class="fa fa-location-dot"></i>Liste des DR</a></li>
          </ul>
        </li>
        <li><a href="#">Parents / Élèves</a></li>
        <li><a href="#">Espace Promoteurs</a></li>
        <li><a href="#">Espace Postulant</a></li>
      </ul>
    </nav>

    <a href="/admin/auth/login" class="btn btn-g btn-sm header-cta"><i class="fa fa-user"></i> Connexion</a>
    <button type="button" class="burger" id="burger" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="nav"><i class="fa fa-bars"></i></button>
  </div>
</header>

<main>
{{-- ===== HERO ===== --}}
<section class="hero" aria-roledescription="carrousel" aria-label="À la une" id="hero">
  <div class="hero-slides" id="slider">
    @forelse($carrousels as $carrousel)
      <div class="slide {{ $loop->first ? 'on' : '' }}" role="group" aria-roledescription="diapositive" aria-label="{{ $loop->iteration }} sur {{ $loop->count }}" data-title="{{ $carrousel->titre ?? '' }}" data-desc="{{ $carrousel->description ?? '' }}">
        @if($carrousel->image_url)
          <img src="{{ asset('uploads/' . $carrousel->image_url) }}" alt="" decoding="async" @if($loop->first) fetchpriority="high" @else loading="lazy" @endif>
        @endif
      </div>
    @empty
      <div class="slide on" data-title="METFPA-DEEP" data-desc="Au service de l'enseignement privé"></div>
    @endforelse
  </div>
  <div class="hero-shade" aria-hidden="true"></div>

  <div class="wrap hero-inner">
    <div class="hero-text">
      <span class="pill">{{ txt("hero.badge", "République de Côte d'Ivoire · METFPA") }}</span>
      <p class="hero-org">{{ txt("hero.organisme", "Direction des Établissements d'Enseignement Privés") }}</p>
      <h1>{{ txt("hero.titre", "Toutes vos démarches avec l'enseignement privé, au même endroit.") }}</h1>
      <p class="lead">{{ txt("hero.sous_titre", "Agréments, autorisations, classement et annuaire des établissements : trouvez l'information officielle et suivez vos dossiers en ligne.") }}</p>

      <form class="hero-search" method="GET" action="{{ route('annuaire.etablissements') }}" role="search" aria-label="Rechercher un établissement">
        <label class="f" for="heroSearch">
          <i class="fa fa-magnifying-glass" aria-hidden="true"></i>
          <input id="heroSearch" type="text" name="search" placeholder="Rechercher un établissement par son nom" autocomplete="off">
        </label>
        <button type="submit" class="btn btn-o">{{ txt("hero.bouton_recherche", "Rechercher") }}</button>
      </form>

      <div class="quick-links">
        <span>{{ txt("hero.acces_direct", "Accès direct :") }}</span>
        <a href="{{ route('annuaire.classement') }}">Classement</a>
        <a href="{{ route('annuaire.liste-dr') }}">Liste des DR</a>
        <a href="{{ route('cncsep.communique') }}">Communiqués CNCSEP</a>
      </div>
    </div>
  </div>

  <div class="hero-bar">
    <div class="wrap hero-bar-in">
      <div class="hero-cap" aria-live="off">
        <span class="hero-cap-k">{{ txt("hero.a_la_une", "À la une") }}</span>
        <strong id="capTitle"></strong>
        <span id="capDesc"></span>
      </div>
      @if($carrousels->count() > 1)
        <div class="hero-ctl">
          <span class="hero-count" id="heroCount" aria-hidden="true">01 / {{ str_pad($carrousels->count(), 2, '0', STR_PAD_LEFT) }}</span>
          <div class="dots" aria-label="Choisir une diapositive">
            @foreach($carrousels as $carrousel)
              <button type="button" class="{{ $loop->first ? 'on' : '' }}" aria-label="Diapositive {{ $loop->iteration }}"></button>
            @endforeach
          </div>
          <button type="button" class="hc-btn" id="heroPrev" aria-label="Diapositive précédente"><i class="fa fa-chevron-left" aria-hidden="true"></i></button>
          <button type="button" class="hc-btn" id="heroPause" aria-label="Mettre en pause le défilement"><i class="fa fa-pause" aria-hidden="true"></i></button>
          <button type="button" class="hc-btn" id="heroNext" aria-label="Diapositive suivante"><i class="fa fa-chevron-right" aria-hidden="true"></i></button>
        </div>
      @endif
    </div>
  </div>
</section>

{{-- ===== ACCÈS RAPIDE ===== --}}
<section class="quick" aria-labelledby="quick-title">
  <div class="wrap">
    <div class="quick-head">
      <h2 class="section-title" id="quick-title">{{ txt("services.titre", "Services en ligne") }}</h2>
      <p class="lead">{{ txt("services.sous_titre", "Connectez-vous à la plateforme de suivi des établissements.") }}</p>
    </div>
    <div class="quick-grid">
      <a class="tile" href="{{ $enquetes }}" target="_blank" rel="noopener">
        <span class="ico"><i class="fa fa-clipboard-check"></i></span>
        <h3>{{ txt("services.tuile1", "Suivis & évaluations") }}</h3>
        <span class="go">{{ txt("services.acceder", "Accéder") }} <i class="fa fa-arrow-up-right-from-square"></i></span>
      </a>
      <a class="tile" href="{{ $enquetes }}" target="_blank" rel="noopener">
        <span class="ico"><i class="fa fa-book-open"></i></span>
        <h3>{{ txt("services.tuile2", "Rapports d'activités") }}</h3>
        <span class="go">{{ txt("services.acceder", "Accéder") }} <i class="fa fa-arrow-up-right-from-square"></i></span>
      </a>
      <a class="tile" href="{{ $enquetes }}" target="_blank" rel="noopener">
        <span class="ico"><i class="fa fa-file-signature"></i></span>
        <h3>{{ txt("services.tuile3", "Demandes d'agréments") }}</h3>
        <span class="go">{{ txt("services.acceder", "Accéder") }} <i class="fa fa-arrow-up-right-from-square"></i></span>
      </a>
      <a class="tile" href="{{ $enquetes }}" target="_blank" rel="noopener">
        <span class="ico"><i class="fa fa-briefcase"></i></span>
        <h3>{{ txt("services.tuile4", "Coffre à outils du Manager") }}</h3>
        <span class="go">{{ txt("services.acceder", "Accéder") }} <i class="fa fa-arrow-up-right-from-square"></i></span>
      </a>
    </div>
  </div>
</section>

{{-- ===== DOMAINES DE COMPÉTENCES ===== --}}
<section class="domains section" aria-labelledby="dom-title">
  <div class="wrap">
    <div class="domains-intro">
      <span class="eyebrow">{{ txt("domaines.surtitre", "Ce que nous faisons") }}</span>
      <h2 class="section-title" id="dom-title">{{ txt("domaines.titre", "Nos domaines de compétences") }}</h2>
      <p class="lead">{{ txt("domaines.sous_titre", "Les services et missions assurés par la DEEP, de l'ouverture au suivi des établissements.") }}</p>
      <a href="{{ route('missions.index') }}" class="btn btn-l" style="align-self:flex-start">{{ txt("domaines.bouton", "Toutes nos missions") }}</a>
    </div>
    @if(count($items))
      <div class="domains-list">
        @foreach($items as $item)
          <div class="dom">
            <span class="ico"><i class="fa {{ $item['icon'] }}"></i></span>
            <div>
              <h3>{{ $item['titre'] }}</h3>
              @if($item['sous'])<p>{{ $item['sous'] }}</p>@endif
            </div>
          </div>
        @endforeach
      </div>
    @else
      <p class="empty" style="flex:2 1 600px">{{ txt("domaines.vide", "Aucune donnée disponible pour le moment.") }}</p>
    @endif
  </div>
</section>

{{-- ===== CHIFFRES ===== --}}
<section class="stats" aria-labelledby="stats-title">
  <div class="wrap">
    <h2 id="stats-title">{{ txt("chiffres.titre", "La DEEP en quelques chiffres") }}</h2>
    <div class="stats-grid">
      <div class="stat"><div class="n" data-count="{{ $st1[0] }}">{{ $st1[1] }}</div><div class="l">{{ txt("chiffres.l1", "Établissements") }}</div></div>
      <div class="stat"><div class="n" data-count="{{ $st2[0] }}">{{ $st2[1] }}</div><div class="l">{{ txt("chiffres.l2", "Agréments délivrés") }}</div></div>
      <div class="stat"><div class="n" data-count="{{ $st3[0] }}">{{ $st3[1] }}</div><div class="l">{{ txt("chiffres.l3", "Directions régionales") }}</div></div>
      <div class="stat"><div class="n" data-count="{{ $st4[0] }}">{{ $st4[1] }}</div><div class="l">{{ txt("chiffres.l4", "Élèves suivis") }}</div></div>
    </div>
  </div>
</section>

{{-- ===== MOT DE LA DIRECTRICE ===== --}}
@foreach($parametres as $parametre)
<section class="dir section" aria-labelledby="dir-title">
  <div class="wrap">
    <div class="dir-photo">
      <div class="frame">
        @if($parametre->image_directeur)
          <img src="{{ asset('uploads/' . $parametre->image_directeur) }}" alt="{{ txt("directrice.alt", "Mme Huguette KOUAME, Directrice de la DEEP") }}" loading="lazy">
        @endif
      </div>
    </div>
    <div class="dir-body">
      <span class="eyebrow" id="dir-title">{{ txt("directrice.surtitre", "Mot de la Directrice") }}</span>
      <blockquote class="dir-quote" style="margin:0">{{ $parametre->mot_du_directeur ?? '' }}</blockquote>
      <div class="sig">
        <strong>{{ txt("directrice.nom", "Mme Huguette KOUAME") }}</strong>
        <span>{{ txt("directrice.fonction", "Directrice, METFPA-DEEP") }}</span>
      </div>
    </div>
  </div>
</section>
@endforeach

{{-- ===== ACTUALITÉS ===== --}}
<section class="news section" aria-labelledby="news-title">
  <div class="wrap">
    <div class="news-head">
      <div>
        <span class="eyebrow">{{ txt("actualites.surtitre", "Restez informés") }}</span>
        <h2 class="section-title" id="news-title">{{ txt("actualites.titre", "Dernières actualités") }}</h2>
      </div>
      @if($actualites->isNotEmpty())
        <div class="news-ctl">
          <button type="button" class="icon-btn" id="newsPrev" aria-label="Actualités précédentes"><i class="fa fa-arrow-left"></i></button>
          <button type="button" class="icon-btn" id="newsNext" aria-label="Actualités suivantes"><i class="fa fa-arrow-right"></i></button>
        </div>
      @endif
    </div>

    @forelse($actualites as $actualite)
      @if($loop->first)<div class="news-track" id="newsTrack" tabindex="0" aria-label="Liste des actualités">@endif
        <article class="card-news">
          <div class="img">
            @if($actualite->galerie)
              <img src="{{ asset('uploads/' . $actualite->galerie) }}" alt="{{ $actualite->titre }}" loading="lazy">
            @endif
            <span class="date"><i class="fa fa-calendar"></i> {{ \Carbon\Carbon::parse($actualite->created_at)->format('d M Y') }}</span>
          </div>
          <div class="body">
            <h3><a href="#">{{ $actualite->titre ?? '' }}</a></h3>
            @if(!empty($actualite->description))
              <p>{{ \Illuminate\Support\Str::limit($actualite->description, 120) }}</p>
            @endif
            <a href="#" class="more">{{ txt("actualites.lire_suite", "Lire la suite") }} <i class="fa fa-arrow-right"></i></a>
          </div>
        </article>
      @if($loop->last)</div>@endif
    @empty
      <p class="empty">{{ txt("actualites.vide", "Aucune actualité disponible pour le moment.") }}</p>
    @endforelse

    @if($actualites->isNotEmpty())
      <div style="margin-top:28px"><a class="btn btn-o" href="#">{{ txt("actualites.toutes", "Toutes les actualités") }} <i class="fa fa-arrow-right"></i></a></div>
    @endif
  </div>
</section>

{{-- ===== PARTENAIRES ===== --}}
<section class="partners" aria-labelledby="partners-title">
  <div class="wrap">
    <h2 id="partners-title">{{ txt("partenaires.titre", "Ils nous font confiance") }}</h2>
    <div class="logos">
      @forelse($partenaires as $partenaire)
        @if($partenaire->logo)
          <div class="logo-cell"><img src="{{ asset('uploads/' . $partenaire->logo) }}" alt="Partenaire" loading="lazy"></div>
        @endif
      @empty
        <p class="empty" style="grid-column:1/-1">{{ txt("partenaires.vide", "Aucun partenaire disponible.") }}</p>
      @endforelse
    </div>
  </div>
</section>

{{-- ===== PRISE DE RENDEZ-VOUS ===== --}}
<section class="rdv section" id="rendez-vous" aria-labelledby="rdv-title">
  <div class="wrap">
    <div class="rdv-info">
      <span class="eyebrow">{{ txt("rdv.surtitre", "Rendez-vous") }}</span>
      <h2 class="section-title" id="rdv-title">{{ txt("rdv.titre", "Rencontrez un agent de la DEEP") }}</h2>
      <p class="lead">{{ txt("rdv.sous_titre", "Planifiez une rencontre avec nos équipes pour toute demande d'information ou de suivi de dossier.") }}</p>
      <ul class="rdv-list">
        <li><span class="ico"><i class="fa fa-clock"></i></span><div><b>{{ txt("rdv.horaires_libelle", "Horaires") }}</b>{{ txt("rdv.horaires", "Lundi – Vendredi, 8h00 – 17h00") }}</div></li>
        <li><span class="ico"><i class="fa fa-location-dot"></i></span><div><b>{{ txt("rdv.lieu_libelle", "Lieu") }}</b>{{ txt("rdv.lieu", "Direction des Établissements d'Enseignement Privés, Abidjan, Côte d'Ivoire") }}</div></li>
        @if($p && $p->telephone)
          <li><span class="ico"><i class="fa fa-phone"></i></span><div><b>Téléphone</b><a href="tel:{{ $p->telephone }}">{{ $p->telephone }}</a></div></li>
        @endif
        @if($p && $p->email)
          <li><span class="ico"><i class="fa fa-envelope"></i></span><div><b>E-mail</b><a href="mailto:{{ $p->email }}">{{ $p->email }}</a></div></li>
        @endif
      </ul>
      <div class="rdv-note"><i class="fa fa-circle-check"></i><span>{{ txt("rdv.note", "Confirmation par e-mail sous 24 h ouvrées.") }}</span></div>
    </div>

    <div class="form-card">
      <h3>{{ txt("rdv.formulaire_titre", "Remplissez le formulaire") }}</h3>
      <p class="hint">{{ txt("rdv.formulaire_aide", "Les champs marqués d'un * sont obligatoires.") }}</p>

      @if(session('success'))
        <div class="alert alert-ok" role="status"><i class="fa fa-circle-check"></i><div><strong>Demande envoyée</strong>{{ session('success') }}</div></div>
      @endif
      @if(session('error'))
        <div class="alert alert-ko" role="alert"><i class="fa fa-circle-exclamation"></i><div><strong>Une erreur est survenue</strong>{{ session('error') }}</div></div>
      @endif
      @if($errors->any())
        <div class="alert alert-ko" role="alert">
          <i class="fa fa-circle-exclamation"></i>
          <div>
            <strong>Veuillez corriger les erreurs suivantes</strong>
            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
          </div>
        </div>
      @endif

      <form id="rdvForm" action="{{ route('rendez-vous.store') }}" method="POST">
        @csrf
        <div class="grid2">
          <label class="fld">Nom <span class="req">*</span>
            <input type="text" name="nom" required placeholder="Votre nom" value="{{ old('nom') }}" autocomplete="family-name">
          </label>
          <label class="fld">Prénom <span class="req">*</span>
            <input type="text" name="prenom" required placeholder="Votre prénom" value="{{ old('prenom') }}" autocomplete="given-name">
          </label>
          <label class="fld">Adresse e-mail <span class="req">*</span>
            <input type="email" name="email" required placeholder="votre@email.com" value="{{ old('email') }}" autocomplete="email">
          </label>
          <label class="fld">Téléphone
            <input type="tel" name="telephone" placeholder="+225 XX XX XX XX" value="{{ old('telephone') }}" autocomplete="tel">
          </label>
          <label class="fld">Date souhaitée <span class="req">*</span>
            <input type="date" name="date_rdv" required min="{{ date('Y-m-d') }}" value="{{ old('date_rdv') }}">
          </label>
          <label class="fld">Créneau <span class="req">*</span>
            <select name="heure_rdv" required>
              <option value="" {{ old('heure_rdv') == '' ? 'selected' : '' }}>Choisir un créneau</option>
              @foreach(['08:00-09:00' => '08h00 – 09h00', '09:00-10:00' => '09h00 – 10h00', '10:00-11:00' => '10h00 – 11h00', '11:00-12:00' => '11h00 – 12h00', '14:00-15:00' => '14h00 – 15h00', '15:00-16:00' => '15h00 – 16h00', '16:00-17:00' => '16h00 – 17h00'] as $val => $lib)
                <option value="{{ $val }}" {{ old('heure_rdv') == $val ? 'selected' : '' }}>{{ $lib }}</option>
              @endforeach
            </select>
          </label>
          <label class="fld">Objet du rendez-vous <span class="req">*</span>
            <select name="objet" required>
              <option value="">Sélectionner l'objet</option>
              @foreach(['agrement' => "Demande d'agrément", 'autorisation' => "Autorisation d'exercer", 'suivi_dossier' => 'Suivi de dossier', 'information' => "Demande d'information", 'cncsep' => 'CNCSEP', 'autre' => 'Autre'] as $val => $lib)
                <option value="{{ $val }}" {{ old('objet') == $val ? 'selected' : '' }}>{{ $lib }}</option>
              @endforeach
            </select>
          </label>
          <label class="fld">Fonction dans l'établissement
            <input type="text" name="fontion_etablissement" placeholder="Ex. : responsable de l'établissement" value="{{ old('fontion_etablissement') }}">
          </label>
          <label class="fld full">Message complémentaire
            <textarea name="message" rows="3" placeholder="Précisez votre demande si nécessaire">{{ old('message') }}</textarea>
          </label>
        </div>
        <div class="form-foot">
          <p><i class="fa fa-lock"></i>{{ txt("rdv.confidentialite", "Vos données sont traitées de manière confidentielle.") }}</p>
          <button type="submit" class="btn btn-o"><i class="fa fa-calendar-check"></i> {{ txt("rdv.bouton", "Confirmer le rendez-vous") }}</button>
        </div>
      </form>
    </div>
  </div>
</section>
</main>

{{-- ===== BANDEAU D'APPEL ===== --}}
<section class="cta">
  <div class="wrap">
    <div>
      <h2>{{ txt("bandeau.titre", "METFPA-DEEP : la plateforme officielle de gestion des établissements privés") }}</h2>
      <p>{{ txt("bandeau.texte", "Suivis, évaluations, agréments et annuaire des établissements d'enseignement privés sur l'ensemble du territoire national.") }}</p>
    </div>
    <a href="{{ route('missions.index') }}" class="btn btn-w">{{ txt("bandeau.bouton", "Découvrir la DEEP") }} <i class="fa fa-arrow-right"></i></a>
  </div>
</section>

{{-- ===== PIED DE PAGE ===== --}}
<footer class="footer">
  <div class="wrap">
    <div class="footer-grid">
      <div>
        <div class="footer-logo"><img src="{{ asset('FRONTEND/images/LOGODEEP.png') }}" alt="METFPA-DEEP"></div>
        <p>{{ txt("pied.description", "La Direction des Établissements d'Enseignement Privés assure le suivi, le contrôle et l'évaluation des établissements privés sur l'ensemble du territoire national.") }}</p>
        <div class="social">
          <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
          <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
          <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
          <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
        </div>
      </div>
      <div>
        <h3>{{ txt("pied.titre_navigation", "Navigation") }}</h3>
        <ul>
          <li><a href="/">Accueil</a></li>
          <li><a href="{{ route('missions.index') }}">À propos</a></li>
          <li><a href="{{ route('cncsep.index') }}">Nos activités</a></li>
          <li><a href="{{ route('annuaire.etablissements') }}">Annuaire</a></li>
          <li><a href="#rendez-vous">Contact</a></li>
        </ul>
      </div>
      <div>
        <h3>{{ txt("pied.titre_liens", "Liens utiles") }}</h3>
        <ul>
          <li><a href="#">Espace Promoteurs</a></li>
          <li><a href="#">Espace Postulant</a></li>
          <li><a href="#">Parents / Élèves</a></li>
          <li><a href="{{ route('annuaire.classement') }}">Classements</a></li>
          <li><a href="#">Médiathèque</a></li>
        </ul>
      </div>
      <div>
        <h3>{{ txt("pied.titre_contact", "Nous contacter") }}</h3>
        @foreach($parametres as $parametre)
          @if($parametre->localisation)<div class="contact-i"><i class="fa fa-location-dot"></i><span>{{ $parametre->localisation }}</span></div>@endif
          @if($parametre->telephone)<div class="contact-i"><i class="fa fa-phone"></i><a href="tel:{{ $parametre->telephone }}">{{ $parametre->telephone }}</a></div>@endif
          @if($parametre->email)<div class="contact-i"><i class="fa fa-envelope"></i><a href="mailto:{{ $parametre->email }}">{{ $parametre->email }}</a></div>@endif
        @endforeach
      </div>
    </div>
    <div class="footer-bottom">
      <span>&copy; {{ date('Y') }} <a href="/">METFPA-DEEP</a>. {{ txt("pied.droits", "Tous droits réservés.") }}</span>
      <span>{{ txt("pied.mention", "Direction des Établissements d'Enseignement Privés") }}</span>
    </div>
  </div>
</footer>

<button type="button" class="to-top" id="toTop" aria-label="Retour en haut"><i class="fa fa-angle-up"></i></button>

<script>
(function () {
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ----- Menu mobile et sous-menus ----- */
  var burger = document.getElementById('burger');
  var nav = document.getElementById('nav');
  if (burger && nav) {
    burger.addEventListener('click', function () {
      var open = nav.classList.toggle('open');
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
      burger.querySelector('i').className = open ? 'fa fa-xmark' : 'fa fa-bars';
    });
    nav.querySelectorAll('a[data-sub]').forEach(function (a) {
      a.addEventListener('click', function (e) {
        e.preventDefault();
        if (window.innerWidth < 992) a.parentElement.classList.toggle('open');
      });
    });
    document.addEventListener('click', function (e) {
      if (!nav.contains(e.target) && !burger.contains(e.target)) {
        nav.classList.remove('open');
        burger.setAttribute('aria-expanded', 'false');
        burger.querySelector('i').className = 'fa fa-bars';
      }
    });
  }

  /* ----- Flash info ----- */
  var flash = document.getElementById('flashInfo');
  var closeFlash = function () { if (flash) { flash.remove(); flash = null; } };
  var fc = document.getElementById('flashClose');
  if (fc) fc.addEventListener('click', closeFlash);
  if (flash) setTimeout(closeFlash, 15000);

  /* ----- Carrousel d'accueil ----- */
  var slider = document.getElementById('slider');
  if (slider) {
    var slides = slider.querySelectorAll('.slide');
    var dots = document.querySelectorAll('#hero .dots button');
    var capT = document.getElementById('capTitle'), capD = document.getElementById('capDesc'), cnt = document.getElementById('heroCount');
    var pauseBtn = document.getElementById('heroPause');
    var idx = 0, timer = null, paused = false;
    var pad = function (n) { return (n < 10 ? '0' : '') + n; };
    var show = function (i) {
      idx = (i + slides.length) % slides.length;
      slides.forEach(function (s, k) { s.classList.toggle('on', k === idx); });
      dots.forEach(function (d, k) { d.classList.toggle('on', k === idx); });
      var cur = slides[idx];
      if (capT) capT.textContent = cur.getAttribute('data-title') || '';
      if (capD) capD.textContent = cur.getAttribute('data-desc') || '';
      if (cnt) cnt.textContent = pad(idx + 1) + ' / ' + pad(slides.length);
    };
    var stop = function () { if (timer) { clearInterval(timer); timer = null; } };
    var start = function () { stop(); if (!reduce && !paused && slides.length > 1) timer = setInterval(function () { show(idx + 1); }, 6000); };
    dots.forEach(function (d, k) { d.addEventListener('click', function () { show(k); start(); }); });
    var pv = document.getElementById('heroPrev'), nx = document.getElementById('heroNext');
    if (pv) pv.addEventListener('click', function () { show(idx - 1); start(); });
    if (nx) nx.addEventListener('click', function () { show(idx + 1); start(); });
    if (pauseBtn) pauseBtn.addEventListener('click', function () {
      paused = !paused;
      pauseBtn.innerHTML = '<i class="fa fa-' + (paused ? 'play' : 'pause') + '" aria-hidden="true"></i>';
      pauseBtn.setAttribute('aria-label', paused ? 'Reprendre le défilement' : 'Mettre en pause le défilement');
      paused ? stop() : start();
    });
    show(0);
    start();
  }

  /* ----- Actualités : défilement ----- */
  var track = document.getElementById('newsTrack');
  if (track) {
    var step = function () { var c = track.querySelector('.card-news'); return c ? c.getBoundingClientRect().width + 24 : 340; };
    var go = function (dir) { track.scrollBy({ left: dir * step(), behavior: reduce ? 'auto' : 'smooth' }); };
    var prev = document.getElementById('newsPrev'), next = document.getElementById('newsNext');
    if (prev) prev.addEventListener('click', function () { go(-1); });
    if (next) next.addEventListener('click', function () { go(1); });
  }

  /* ----- Compteurs animés (la valeur finale est déjà dans le HTML) ----- */
  var counters = document.querySelectorAll('[data-count]');
  if (counters.length && 'IntersectionObserver' in window && !reduce) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        var el = en.target, target = parseInt(el.getAttribute('data-count'), 10), t0 = null, dur = 1400;
        var tick = function (t) {
          if (t0 === null) t0 = t;
          var k = Math.min((t - t0) / dur, 1), v = Math.round(target * (1 - Math.pow(1 - k, 3)));
          el.textContent = v.toLocaleString('fr-FR');
          if (k < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
        io.unobserve(el);
      });
    }, { threshold: 0.4 });
    counters.forEach(function (c) { io.observe(c); });
  }

  /* ----- En-tête et retour en haut ----- */
  var header = document.getElementById('header');
  var toTop = document.getElementById('toTop');
  var onScroll = function () {
    if (header) header.classList.toggle('scrolled', window.scrollY > 20);
    if (toTop) toTop.classList.toggle('visible', window.scrollY > 500);
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
  if (toTop) toTop.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' }); });
})();
</script>
</body>
</html>
