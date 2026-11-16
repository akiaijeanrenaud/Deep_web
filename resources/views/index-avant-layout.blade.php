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

    // Lien modifiable depuis l'administration : n'accepte que #, un chemin interne, http(s), mailto: et tel:
    $lnk = function ($cle, $defaut) {
        $v = trim(txt($cle, $defaut));
        return preg_match('~^(#|/|https?://|mailto:|tel:)~i', $v) ? $v : '#';
    };
    // Icône modifiable (Font Awesome) : « fa-phone », « phone » ou « fa-solid fa-phone »
    $ico = function ($cle, $defaut) {
        $styles = ['fa', 'fas', 'far', 'fab', 'fal', 'fad', 'fa-solid', 'fa-regular', 'fa-brands', 'fa-light', 'fa-duotone'];
        $nettoyer = function ($texte) use ($styles) {
            $out = [];
            foreach (preg_split('/\s+/', trim($texte), -1, PREG_SPLIT_NO_EMPTY) as $t) {
                $t = strtolower($t);
                if (!preg_match('/^[a-z0-9-]+$/', $t)) { continue; }
                if (!in_array($t, $styles, true) && strpos($t, 'fa-') !== 0) { $t = 'fa-' . $t; }
                $out[] = $t;
            }
            return $out;
        };
        $t = $nettoyer(txt($cle, $defaut));
        if (!array_diff($t, $styles)) { $t = $nettoyer($defaut); }
        if (!array_intersect($t, $styles)) { array_unshift($t, 'fa-solid'); }
        return implode(' ', $t);
    };
    // Liste de choix modifiable : une ligne par choix, au format « valeur|libellé »
    $choix = function ($cle, $defaut) {
        $out = [];
        foreach (preg_split('/\R/', txt($cle, $defaut)) as $ligne) {
            $ligne = trim($ligne);
            if ($ligne === '') { continue; }
            [$v, $l] = array_pad(explode('|', $ligne, 2), 2, null);
            $out[trim($v)] = trim($l ?? $v);
        }
        return $out;
    };

    // Domaines de compétences : mêmes champs qu'avant
    $d = $domaines->first();
    $items = $d ? [
        ['icon' => $ico('domaines.icone1', 'fa-file-lines'),      'titre' => $d->titre_demande_agrement ?? "Demande d'agrément",         'sous' => $d->sous_titre_demande_agrement ?? ''],
        ['icon' => $ico('domaines.icone2', 'fa-pen-to-square'),   'titre' => $d->titre_maj_contact_etab ?? 'Mise à jour contacts',       'sous' => $d->sous_titre_maj_contact_etab ?? ''],
        ['icon' => $ico('domaines.icone3', 'fa-id-badge'),        'titre' => $d->titre_autorisation_exercer ?? "Autorisation d'exercer", 'sous' => $d->sous_titre_autorisation_exercer ?? ''],
        ['icon' => $ico('domaines.icone4', 'fa-right-left'),      'titre' => $d->titre_transfert_report ?? 'Transfert / Report',         'sous' => $d->sous_titre_transfert_report ?? ''],
        ['icon' => $ico('domaines.icone5', 'fa-chart-column'),    'titre' => $d->titre_recueil_capacite ?? 'Recueil de capacités',       'sous' => $d->sous_titre_recueil_capacite ?? ''],
        ['icon' => $ico('domaines.icone6', 'fa-stamp'),           'titre' => $d->titre_edition_decision ?? 'Édition de décision',        'sous' => $d->sous_titre_edition_decision ?? ''],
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
    <span class="flash-badge"><i class="{{ $ico("flash.icone", "fa-bolt") }}"></i> {{ txt("flash.badge", "Flash info") }}</span>
    <div class="flash-items">
      @foreach($flashInfos as $flash)
        <div class="flash-item">
          @if($flash->fichier)
            <a href="{{ route('communiques.telecharger', $flash->id) }}" download><i class="fa fa-file-pdf"></i> {{ $flash->titre }}</a>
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
        <li class="active"><a href="{{ $lnk("nav.lien_accueil", "/") }}">{{ txt("nav.accueil", "Accueil") }}</a></li>
        <li>
          <a href="#" data-sub aria-haspopup="true">{{ txt("nav.apropos", "À propos") }} <i class="fa fa-angle-down"></i></a>
          <ul class="sub">
            <li><a href="{{ $lnk("nav.lien_missions", route("missions.index", [], false)) }}"><i class="{{ $ico("nav.missions_icone", "fa-bullseye") }}"></i>{{ txt("nav.missions", "Nos missions") }}</a></li>
            <li><a href="{{ $lnk("nav.lien_organisation", route("organisation.index", [], false)) }}"><i class="{{ $ico("nav.organisation_icone", "fa-sitemap") }}"></i>{{ txt("nav.organisation", "Organisation de la DEEP") }}</a></li>
          </ul>
        </li>
        <li>
          <a href="#" data-sub aria-haspopup="true">{{ txt("nav.activites", "Nos activités") }} <i class="fa fa-angle-down"></i></a>
          <ul class="sub">
            <li><a href="{{ $lnk("nav.lien_cncsep", route("cncsep.index", [], false)) }}"><i class="{{ $ico("nav.cncsep_icone", "fa-gavel") }}"></i>{{ txt("nav.cncsep", "CNCSEP") }}</a></li>
            <li><a href="{{ $lnk("nav.lien_autorisations_exercer", "#") }}"><i class="{{ $ico("nav.autorisations_exercer_icone", "fa-file-signature") }}"></i>{{ txt("nav.autorisations_exercer", "Autorisations d'exercer") }}</a></li>
            <li><a href="{{ $lnk("nav.lien_autorisations_sortie", "#") }}"><i class="{{ $ico("nav.autorisations_sortie_icone", "fa-plane") }}"></i>{{ txt("nav.autorisations_sortie", "Autorisations de sortie") }}</a></li>
          </ul>
        </li>
        <li>
          <a href="#" data-sub aria-haspopup="true">{{ txt("nav.annuaire", "Annuaire") }} <i class="fa fa-angle-down"></i></a>
          <ul class="sub">
            <li><a href="{{ $lnk("nav.lien_etablissements", route("annuaire.etablissements", [], false)) }}"><i class="{{ $ico("nav.etablissements_icone", "fa-school") }}"></i>{{ txt("nav.etablissements", "Nos établissements") }}</a></li>
            <li><a href="{{ $lnk("nav.lien_classement", route("annuaire.classement", [], false)) }}"><i class="{{ $ico("nav.classement_icone", "fa-trophy") }}"></i>{{ txt("nav.classement", "Classement") }}</a></li>
            <li><a href="{{ $lnk("nav.lien_liste_dr", route("annuaire.liste-dr", [], false)) }}"><i class="{{ $ico("nav.liste_dr_icone", "fa-location-dot") }}"></i>{{ txt("nav.liste_dr", "Liste des DR") }}</a></li>
          </ul>
        </li>
        <li><a href="{{ $lnk("nav.lien_parents", "#") }}">{{ txt("nav.parents", "Parents / Élèves") }}</a></li>
        <li><a href="{{ $lnk("nav.lien_promoteurs", "#") }}">{{ txt("nav.promoteurs", "Espace Promoteurs") }}</a></li>
        <li><a href="{{ $lnk("nav.lien_postulant", "#") }}">{{ txt("nav.postulant", "Espace Postulant") }}</a></li>
      </ul>
    </nav>

    <a href="{{ $lnk("nav.lien_connexion", "/admin/auth/login") }}" class="btn btn-g btn-sm header-cta"><i class="{{ $ico("nav.connexion_icone", "fa-user") }}"></i> {{ txt("nav.connexion", "Connexion") }}</a>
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
          <input id="heroSearch" type="text" name="search" placeholder="{{ txt("hero.placeholder", "Rechercher un établissement par son nom") }}" autocomplete="off">
        </label>
        <button type="submit" class="btn btn-o">{{ txt("hero.bouton_recherche", "Rechercher") }}</button>
      </form>

      <div class="quick-links">
        <span>{{ txt("hero.acces_direct", "Accès direct :") }}</span>
        <a href="{{ $lnk("hero.lien_classement", route("annuaire.classement", [], false)) }}">{{ txt("hero.lien_classement_texte", "Classement") }}</a>
        <a href="{{ $lnk("hero.lien_liste_dr", route("annuaire.liste-dr", [], false)) }}">{{ txt("hero.lien_liste_dr_texte", "Liste des DR") }}</a>
        <a href="{{ $lnk("hero.lien_communiques", route("cncsep.communique", [], false)) }}">{{ txt("hero.lien_communiques_texte", "Communiqués CNCSEP") }}</a>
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
      <a class="tile" href="{{ $lnk("services.lien1", "https://enquetes-deep.cpntic.com/admin/auth/login") }}" target="_blank" rel="noopener">
        <span class="ico"><i class="{{ $ico("services.icone1", "fa-clipboard-check") }}"></i></span>
        <h3>{{ txt("services.tuile1", "Suivis & évaluations") }}</h3>
        <span class="go">{{ txt("services.acceder", "Accéder") }} <i class="fa fa-arrow-up-right-from-square"></i></span>
      </a>
      <a class="tile" href="{{ $lnk("services.lien2", "https://enquetes-deep.cpntic.com/admin/auth/login") }}" target="_blank" rel="noopener">
        <span class="ico"><i class="{{ $ico("services.icone2", "fa-book-open") }}"></i></span>
        <h3>{{ txt("services.tuile2", "Rapports d'activités") }}</h3>
        <span class="go">{{ txt("services.acceder", "Accéder") }} <i class="fa fa-arrow-up-right-from-square"></i></span>
      </a>
      <a class="tile" href="{{ $lnk("services.lien3", "https://enquetes-deep.cpntic.com/admin/auth/login") }}" target="_blank" rel="noopener">
        <span class="ico"><i class="{{ $ico("services.icone3", "fa-file-signature") }}"></i></span>
        <h3>{{ txt("services.tuile3", "Demandes d'agréments") }}</h3>
        <span class="go">{{ txt("services.acceder", "Accéder") }} <i class="fa fa-arrow-up-right-from-square"></i></span>
      </a>
      <a class="tile" href="{{ $lnk("services.lien4", "https://enquetes-deep.cpntic.com/admin/auth/login") }}" target="_blank" rel="noopener">
        <span class="ico"><i class="{{ $ico("services.icone4", "fa-briefcase") }}"></i></span>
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
      <a href="{{ $lnk("domaines.lien", route("missions.index", [], false)) }}" class="btn btn-l" style="align-self:flex-start">{{ txt("domaines.bouton", "Toutes nos missions") }}</a>
    </div>
    @if(count($items))
      <div class="domains-list">
        @foreach($items as $item)
          <div class="dom">
            <span class="ico"><i class="{{ $item['icon'] }}"></i></span>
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

{{-- ===== MOT DE LA DIRECTRICE (table « parametres ») ===== --}}
@if($p)
@php
    $dirNom   = txt("directrice.nom", "Mme Huguette KOUAME");
    $dirRole  = txt("directrice.fonction", "Directrice, METFPA-DEEP");
    $dirMot   = trim((string) $p->mot_du_directeur);
    $dirLong  = mb_strlen($dirMot) > 420;
    $dirImg   = $p->image_directeur ? asset('uploads/' . $p->image_directeur) : null;
    $dirInit  = collect(preg_split('/\s+/', preg_replace('/^(Mme|Mr|M\.|Dr|Pr)\.?\s+/iu', '', $dirNom)))->filter()->take(2)->map(fn($m) => mb_strtoupper(mb_substr($m, 0, 1)))->implode('');
    $apropos = array_filter([
        ['k' => 'qui',      'icon' => 'fa-building-columns', 'titre' => txt("directrice.bloc_qui", "Qui sommes-nous ?"),  'texte' => trim((string) $p->qui_somme_nous)],
        ['k' => 'histoire', 'icon' => 'fa-landmark',         'titre' => txt("directrice.bloc_histoire", "Notre histoire"), 'texte' => trim((string) $p->histoires)],
        ['k' => 'apropos',  'icon' => 'fa-bullseye',         'titre' => txt("directrice.bloc_apropos", "Notre mission"),   'texte' => trim((string) $p->a_propos)],
    ], fn($b) => $b['texte'] !== '');
    // Lien saisi dans l'administration (Paramètres généraux > Lien de la vidéo)
    $video = trim((string) $p->lien_video);
    $videoType = 'iframe';
    if (preg_match('~(?:youtu\.be/|youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/))([\w-]{6,})~', $video, $mv)) {
        $video = 'https://www.youtube-nocookie.com/embed/' . $mv[1] . '?rel=0&autoplay=1';
    } elseif (preg_match('~vimeo\.com/(?:video/)?(\d+)~', $video, $mv)) {
        $video = 'https://player.vimeo.com/video/' . $mv[1] . '?autoplay=1';
    } elseif (preg_match('~\.(mp4|webm|ogg)(\?.*)?$~i', $video)) {
        $videoType = 'file';
    }
    $videoOk = $video && preg_match('~^https?://~i', $video);
@endphp
<section class="dir section" aria-labelledby="dir-title">
  <div class="wrap dir-grid">
    <figure class="dir-photo">
      <div class="frame">
        @if($dirImg)
          <img src="{{ $dirImg }}" alt="{{ txt("directrice.alt", "Mme Huguette KOUAME, Directrice de la DEEP") }}" loading="lazy" decoding="async" onerror="this.remove()">
        @endif
        <span class="dir-initials" aria-hidden="true">{{ $dirInit }}</span>
      </div>
      <figcaption class="dir-badge">
        <strong>{{ $dirNom }}</strong>
        <span>{{ $dirRole }}</span>
      </figcaption>
    </figure>

    <div class="dir-body">
      <span class="eyebrow">{{ txt("directrice.surtitre", "Mot de la Directrice") }}</span>
      <h2 class="section-title" id="dir-title">{{ txt("directrice.titre", "Un engagement au service de l'enseignement privé") }}</h2>

      @if($dirMot !== '')
        <blockquote class="dir-quote{{ $dirLong ? ' is-clamped' : '' }}" id="dirQuote">
          <i class="fa fa-quote-left dir-qmark" aria-hidden="true"></i>
          <p>{{ $dirMot }}</p>
        </blockquote>
        @if($dirLong)
          <button type="button" class="link-more" id="dirMore" aria-expanded="false" aria-controls="dirQuote"><span>{{ txt("directrice.lire_suite", "Lire la suite") }}</span> <i class="fa fa-angle-down" aria-hidden="true"></i></button>
        @endif
      @endif

      <div class="sig">
        <strong>{{ $dirNom }}</strong>
        <span>{{ $dirRole }}</span>
      </div>

      @if($videoOk)
        <button type="button" class="btn btn-l dir-video-btn" data-dialog="dirVideo" data-src="{{ $video }}" data-type="{{ $videoType }}"><i class="fa fa-circle-play"></i> {{ txt("directrice.video", "Voir la vidéo de présentation") }}</button>
      @endif
    </div>

    @if(count($apropos))
      <div class="dir-facts">
        @foreach($apropos as $b)
          <article class="fact">
            <span class="ico"><i class="fa {{ $b['icon'] }}" aria-hidden="true"></i></span>
            <h3>{{ $b['titre'] }}</h3>
            <p>{{ \Illuminate\Support\Str::limit($b['texte'], 190) }}</p>
          </article>
        @endforeach
      </div>
    @endif
  </div>
</section>

@if($videoOk)
<dialog class="modal modal-video" id="dirVideo" aria-label="{{ txt("directrice.video", "Voir la vidéo de présentation") }}">
  <button type="button" class="modal-close" data-close aria-label="Fermer"><i class="fa fa-xmark" aria-hidden="true"></i></button>
  <div class="video-frame">
    <iframe title="Vidéo de présentation" allow="accelerometer; autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>
    <video controls playsinline preload="none" hidden></video>
  </div>
</dialog>
@endif
@endif

{{-- ===== ACTUALITÉS (table « actualites ») ===== --}}
@php
    // Image d'une actualité : celle téléversée dans « Galerie » (administration) prime sur « Image url »
    $actuImage = function ($a) {
        $g = $a->galerie;
        if (is_string($g) && $g !== '' && $g[0] === '[') { $g = json_decode($g, true); }
        if (is_array($g)) { $g = collect($g)->filter(fn($x) => is_string($x) && $x !== '')->first(); }
        $f = trim((string) ($g ?: $a->image_url), " \t\n\r\0\x0B\"");
        if ($f === '') { return null; }
        if (preg_match('~^(https?:)?//~i', $f)) { return $f; }
        $f = preg_replace('~^/?(public/)?(uploads/)?~', '', ltrim($f, '/'));
        return url('uploads/' . implode('/', array_map('rawurlencode', explode('/', $f))));
    };
    $actuDate = function ($a) {
        $d = $a->date_publication ?: $a->created_at;
        return $d ? \Carbon\Carbon::parse($d)->locale('fr') : null;
    };
    $actuList = $actualites->values();
    $actuFirst = $actuList->first();
    $actuRest = $actuList->slice(1)->values();
@endphp
<section class="news section" aria-labelledby="news-title">
  <div class="wrap">
    <div class="news-head">
      <div>
        <span class="eyebrow">{{ txt("actualites.surtitre", "Restez informés") }}</span>
        <h2 class="section-title" id="news-title">{{ txt("actualites.titre", "Dernières actualités") }}</h2>
      </div>
      @if($actuRest->count() > 1)
        <div class="news-ctl">
          <button type="button" class="icon-btn" id="newsPrev" aria-label="Actualités précédentes"><i class="fa fa-arrow-left"></i></button>
          <button type="button" class="icon-btn" id="newsNext" aria-label="Actualités suivantes"><i class="fa fa-arrow-right"></i></button>
        </div>
      @endif
    </div>

    @if($actuFirst)
      @php
        $fd = $actuDate($actuFirst);
        $fi = $actuImage($actuFirst);
        $fNew = $fd && $fd->gt(now()->subDays(14));
      @endphp
      <article class="news-feature">
        <a class="nf-img" href="#actu-{{ $actuFirst->id }}" data-dialog="actu-{{ $actuFirst->id }}" aria-hidden="true" tabindex="-1">
          @if($fi)<img src="{{ $fi }}" alt="" loading="lazy" decoding="async" onerror="this.remove()">@endif
        </a>
        <div class="nf-body">
          <div class="nf-meta">
            @if($fNew)<span class="tag-new">{{ txt("actualites.nouveau", "Nouveau") }}</span>@endif
            @if($fd)<time datetime="{{ $fd->toDateString() }}"><i class="fa fa-calendar" aria-hidden="true"></i> {{ $fd->translatedFormat('j F Y') }}</time>@endif
          </div>
          <h3><a href="#actu-{{ $actuFirst->id }}" data-dialog="actu-{{ $actuFirst->id }}">{{ $actuFirst->titre }}</a></h3>
          @if(!empty($actuFirst->description))<p>{{ \Illuminate\Support\Str::limit($actuFirst->description, 220) }}</p>@endif
          <a href="#actu-{{ $actuFirst->id }}" class="btn btn-g" data-dialog="actu-{{ $actuFirst->id }}">{{ txt("actualites.lire_suite", "Lire la suite") }} <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
        </div>
      </article>
    @else
      <p class="empty">{{ txt("actualites.vide", "Aucune actualité disponible pour le moment.") }}</p>
    @endif

    @if($actuRest->isNotEmpty())
      <div class="news-track" id="newsTrack" tabindex="0" aria-label="Autres actualités">
        @foreach($actuRest as $actualite)
          @php $d = $actuDate($actualite); $im = $actuImage($actualite); @endphp
          <article class="card-news">
            <a class="img" href="#actu-{{ $actualite->id }}" data-dialog="actu-{{ $actualite->id }}" aria-hidden="true" tabindex="-1">
              @if($im)<img src="{{ $im }}" alt="" loading="lazy" decoding="async" onerror="this.remove()">@endif
              @if($d)<span class="date"><i class="fa fa-calendar" aria-hidden="true"></i> {{ $d->translatedFormat('j M Y') }}</span>@endif
            </a>
            <div class="body">
              <h3><a href="#actu-{{ $actualite->id }}" data-dialog="actu-{{ $actualite->id }}">{{ $actualite->titre ?? '' }}</a></h3>
              @if(!empty($actualite->description))<p>{{ \Illuminate\Support\Str::limit($actualite->description, 120) }}</p>@endif
              <a href="#actu-{{ $actualite->id }}" class="more" data-dialog="actu-{{ $actualite->id }}">{{ txt("actualites.lire_suite", "Lire la suite") }} <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
            </div>
          </article>
        @endforeach
      </div>
    @endif
  </div>
</section>

@foreach($actuList as $a)
  @php $d = $actuDate($a); $im = $actuImage($a); @endphp
  <dialog class="modal modal-actu" id="actu-{{ $a->id }}" aria-labelledby="actu-t-{{ $a->id }}">
    <button type="button" class="modal-close" data-close aria-label="Fermer"><i class="fa fa-xmark" aria-hidden="true"></i></button>
    @if($im)<div class="ma-img"><img src="{{ $im }}" alt="" loading="lazy" onerror="this.parentNode.remove()"></div>@endif
    <div class="ma-body">
      @if($d)<time class="ma-date" datetime="{{ $d->toDateString() }}"><i class="fa fa-calendar" aria-hidden="true"></i> {{ $d->translatedFormat('j F Y') }}</time>@endif
      <h3 id="actu-t-{{ $a->id }}">{{ $a->titre }}</h3>
      @if(!empty($a->description))<p class="ma-lead">{{ $a->description }}</p>@endif
      @if(!empty($a->contenu))<div class="ma-text">{!! nl2br(e($a->contenu)) !!}</div>@endif
    </div>
  </dialog>
@endforeach

{{-- ===== PARTENAIRES (table « partenaires ») ===== --}}
@php $partList = $partenaires->sortBy('nom')->values(); @endphp
<section class="partners section" aria-labelledby="partners-title">
  <div class="wrap">
    <div class="partners-head">
      <span class="eyebrow">{{ txt("partenaires.surtitre", "Notre réseau") }}</span>
      <h2 class="section-title" id="partners-title">{{ txt("partenaires.titre", "Ils nous font confiance") }}</h2>
      <p class="lead">{{ txt("partenaires.sous_titre", "Les directions et structures avec lesquelles la DEEP travaille au quotidien.") }}</p>
    </div>
    @if($partList->isNotEmpty())
      <ul class="partner-grid">
        @foreach($partList as $part)
          @php
            $nom = trim((string) $part->nom) ?: 'Partenaire';
            $ini = mb_strtoupper(mb_substr($nom, 0, 3));
          @endphp
          <li class="partner">
            <div class="partner-logo">
              @if($part->logo)
                <img src="{{ asset('uploads/' . $part->logo) }}" alt="Logo {{ $nom }}" loading="lazy" decoding="async" onerror="this.remove()">
              @endif
              <span class="partner-ini" aria-hidden="true">{{ $ini }}</span>
            </div>
            <strong>{{ $nom }}</strong>
            @if(!empty($part->titre))<span>{{ $part->titre }}</span>@endif
          </li>
        @endforeach
      </ul>
    @else
      <p class="empty">{{ txt("partenaires.vide", "Aucun partenaire disponible.") }}</p>
    @endif
  </div>
</section>

{{-- ===== PRISE DE RENDEZ-VOUS ===== --}}
<section class="rdv section" id="rendez-vous" aria-labelledby="rdv-title">
  <div class="wrap">
    <aside class="rdv-info">
      <span class="eyebrow">{{ txt("rdv.surtitre", "Rendez-vous") }}</span>
      <h2 class="section-title" id="rdv-title">{{ txt("rdv.titre", "Rencontrez un agent de la DEEP") }}</h2>
      <p class="lead">{{ txt("rdv.sous_titre", "Planifiez une rencontre avec nos équipes pour toute demande d'information ou de suivi de dossier.") }}</p>

      <ol class="rdv-steps" aria-label="Déroulement">
        <li><span class="num">1</span><div><b>{{ txt("rdv.etape1_titre", "Remplissez le formulaire") }}</b>{{ txt("rdv.etape1_texte", "Choisissez la date, le créneau et l'objet de votre visite.") }}</div></li>
        <li><span class="num">2</span><div><b>{{ txt("rdv.etape2_titre", "Recevez la confirmation") }}</b>{{ txt("rdv.note", "Confirmation par e-mail sous 24 h ouvrées.") }}</div></li>
        <li><span class="num">3</span><div><b>{{ txt("rdv.etape3_titre", "Présentez-vous") }}</b>{{ txt("rdv.etape3_texte", "Venez avec les pièces de votre dossier le jour du rendez-vous.") }}</div></li>
      </ol>

      <ul class="rdv-list">
        <li><span class="ico"><i class="{{ $ico("rdv.icone_horaires", "fa-clock") }}"></i></span><div><b>{{ txt("rdv.horaires_libelle", "Horaires") }}</b>{{ txt("rdv.horaires", "Lundi – Vendredi, 8h00 – 17h00") }}</div></li>
        <li><span class="ico"><i class="{{ $ico("rdv.icone_lieu", "fa-location-dot") }}"></i></span><div><b>{{ txt("rdv.lieu_libelle", "Lieu") }}</b>{{ txt("rdv.lieu", "Direction des Établissements d'Enseignement Privés, Abidjan, Côte d'Ivoire") }}</div></li>
        @if($p && $p->telephone)
          <li><span class="ico"><i class="{{ $ico("rdv.icone_telephone", "fa-phone") }}"></i></span><div><b>Téléphone</b><a href="tel:{{ preg_replace('/[^\d+]/', '', $p->telephone) }}">{{ $p->telephone }}</a></div></li>
        @endif
        @if($p && $p->email)
          <li><span class="ico"><i class="{{ $ico("rdv.icone_email", "fa-envelope") }}"></i></span><div><b>E-mail</b><a href="mailto:{{ $p->email }}">{{ $p->email }}</a></div></li>
        @endif
      </ul>
    </aside>

    <div class="form-card" id="rdvCard">
      <h3>{{ txt("rdv.formulaire_titre", "Remplissez le formulaire") }}</h3>
      <p class="hint">{{ txt("rdv.formulaire_aide", "Les champs marqués d'un * sont obligatoires.") }}</p>

      @if(session('success'))
        <div class="alert alert-ok" role="status" data-flash><i class="fa fa-circle-check"></i><div><strong>Demande envoyée</strong>{{ session('success') }}</div></div>
      @endif
      @if(session('error'))
        <div class="alert alert-ko" role="alert" data-flash><i class="fa fa-circle-exclamation"></i><div><strong>Une erreur est survenue</strong>{{ session('error') }}</div></div>
      @endif
      @if($errors->any())
        <div class="alert alert-ko" role="alert" data-flash>
          <i class="fa fa-circle-exclamation"></i>
          <div>
            <strong>Veuillez corriger les erreurs suivantes</strong>
            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
          </div>
        </div>
      @endif

      <form id="rdvForm" action="{{ route('rendez-vous.store') }}" method="POST" novalidate>
        @csrf
        <fieldset class="fs">
          <legend><span class="num">1</span> {{ txt("rdv.legende1", "Vos coordonnées") }}</legend>
          <div class="grid2">
            <label class="fld">{{ txt("rdv.f_nom", "Nom") }} <span class="req">*</span>
              <input type="text" name="nom" required placeholder="Votre nom" value="{{ old('nom') }}" autocomplete="family-name">
            </label>
            <label class="fld">{{ txt("rdv.f_prenom", "Prénom") }} <span class="req">*</span>
              <input type="text" name="prenom" required placeholder="Votre prénom" value="{{ old('prenom') }}" autocomplete="given-name">
            </label>
            <label class="fld">{{ txt("rdv.f_email", "Adresse e-mail") }} <span class="req">*</span>
              <input type="email" name="email" required placeholder="votre@email.com" value="{{ old('email') }}" autocomplete="email" inputmode="email">
            </label>
            <label class="fld">{{ txt("rdv.f_telephone", "Téléphone") }}
              <input type="tel" name="telephone" placeholder="+225 XX XX XX XX" value="{{ old('telephone') }}" autocomplete="tel" inputmode="tel">
            </label>
            <label class="fld full">{{ txt("rdv.f_fonction", "Fonction dans l'établissement") }} <span class="req">*</span>
              <input type="text" name="fontion_etablissement" required placeholder="Ex. : responsable de l'établissement" value="{{ old('fontion_etablissement') }}">
            </label>
          </div>
        </fieldset>

        <fieldset class="fs">
          <legend><span class="num">2</span> {{ txt("rdv.legende2", "Votre rendez-vous") }}</legend>
          <div class="grid2">
            <label class="fld">{{ txt("rdv.f_date", "Date souhaitée") }} <span class="req">*</span>
              <input type="date" name="date_rdv" id="rdvDate" required min="{{ date('Y-m-d') }}" value="{{ old('date_rdv') }}">
              <small class="fld-hint">{{ txt("rdv.aide_date", "Du lundi au vendredi") }}</small>
            </label>
            <label class="fld">{{ txt("rdv.f_creneau", "Créneau") }} <span class="req">*</span>
              <select name="heure_rdv" id="rdvHeure" required>
                <option value="" {{ old('heure_rdv') == '' ? 'selected' : '' }}>{{ txt("rdv.choisir_creneau", "Choisir un créneau") }}</option>
                @foreach($choix('rdv.creneaux', "08:00-09:00|08h00 – 09h00\n09:00-10:00|09h00 – 10h00\n10:00-11:00|10h00 – 11h00\n11:00-12:00|11h00 – 12h00\n14:00-15:00|14h00 – 15h00\n15:00-16:00|15h00 – 16h00\n16:00-17:00|16h00 – 17h00") as $val => $lib)
                  <option value="{{ $val }}" {{ old('heure_rdv') == $val ? 'selected' : '' }}>{{ $lib }}</option>
                @endforeach
              </select>
            </label>
            <label class="fld full">{{ txt("rdv.f_objet", "Objet du rendez-vous") }} <span class="req">*</span>
              <select name="objet" required>
                <option value="">{{ txt("rdv.choisir_objet", "Sélectionner l'objet") }}</option>
                @foreach($choix('rdv.objets', "agrement|Demande d'agrément\nautorisation|Autorisation d'exercer\nsuivi_dossier|Suivi de dossier\ninformation|Demande d'information\ncncsep|CNCSEP\nautre|Autre") as $val => $lib)
                  <option value="{{ $val }}" {{ old('objet') == $val ? 'selected' : '' }}>{{ $lib }}</option>
                @endforeach
              </select>
            </label>
            <label class="fld full">{{ txt("rdv.f_message", "Message complémentaire") }}
              <textarea name="message" id="rdvMsg" rows="3" maxlength="500" placeholder="Précisez votre demande si nécessaire">{{ old('message') }}</textarea>
              <small class="fld-hint right"><span id="rdvCount">0</span> / 500</small>
            </label>
          </div>
        </fieldset>

        <p class="rdv-recap" id="rdvRecap" hidden><i class="fa fa-calendar-check" aria-hidden="true"></i> <span></span></p>

        <div class="form-foot">
          <p><i class="fa fa-lock"></i>{{ txt("rdv.confidentialite", "Vos données sont traitées de manière confidentielle.") }}</p>
          <button type="submit" class="btn btn-o" id="rdvSubmit"><i class="fa fa-calendar-check"></i> <span>{{ txt("rdv.bouton", "Confirmer le rendez-vous") }}</span></button>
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
    <a href="{{ $lnk("bandeau.lien", route("missions.index", [], false)) }}" class="btn btn-w">{{ txt("bandeau.bouton", "Découvrir la DEEP") }} <i class="fa fa-arrow-right"></i></a>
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
          @include('partials.reseaux-sociaux')
        </div>
      </div>
      <div>
        <h3>{{ txt("pied.titre_navigation", "Navigation") }}</h3>
        <ul>
          <li><a href="{{ $lnk("nav.lien_accueil", "/") }}">{{ txt("nav.accueil", "Accueil") }}</a></li>
          <li><a href="{{ $lnk("pied.lien_apropos", route("missions.index", [], false)) }}">{{ txt("nav.apropos", "À propos") }}</a></li>
          <li><a href="{{ $lnk("pied.lien_activites", route("cncsep.index", [], false)) }}">{{ txt("nav.activites", "Nos activités") }}</a></li>
          <li><a href="{{ $lnk("pied.lien_annuaire", route("annuaire.etablissements", [], false)) }}">{{ txt("nav.annuaire", "Annuaire") }}</a></li>
          <li><a href="{{ $lnk("pied.lien_contact", "#rendez-vous") }}">{{ txt("pied.nav_contact", "Contact") }}</a></li>
        </ul>
      </div>
      <div>
        <h3>{{ txt("pied.titre_liens", "Liens utiles") }}</h3>
        <ul>
          <li><a href="{{ $lnk("nav.lien_promoteurs", "#") }}">{{ txt("nav.promoteurs", "Espace Promoteurs") }}</a></li>
          <li><a href="{{ $lnk("nav.lien_postulant", "#") }}">{{ txt("nav.postulant", "Espace Postulant") }}</a></li>
          <li><a href="{{ $lnk("nav.lien_parents", "#") }}">{{ txt("nav.parents", "Parents / Élèves") }}</a></li>
          <li><a href="{{ $lnk("pied.lien_classements", route("annuaire.classement", [], false)) }}">{{ txt("pied.classements", "Classements") }}</a></li>
          <li><a href="{{ $lnk("pied.lien_mediatheque", "#") }}">{{ txt("pied.mediatheque", "Médiathèque") }}</a></li>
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

  /* ----- Fenêtres (actualités, vidéo) ----- */
  var openDialog = function (d) {
    if (!d) return;
    if (typeof d.showModal === 'function') { d.showModal(); } else { d.setAttribute('open', ''); }
    document.documentElement.classList.add('modal-open');
  };
  var closeDialog = function (d) {
    if (!d) return;
    if (typeof d.close === 'function') { d.close(); } else { d.removeAttribute('open'); }
  };
  document.querySelectorAll('[data-dialog]').forEach(function (t) {
    t.addEventListener('click', function (e) {
      e.preventDefault();
      var d = document.getElementById(t.getAttribute('data-dialog'));
      var f = d && d.querySelector('iframe'), v = d && d.querySelector('video'), src = t.getAttribute('data-src');
      if (src && f) {
        var file = t.getAttribute('data-type') === 'file';
        if (v) { v.hidden = !file; if (file) { v.src = src; } else { v.removeAttribute('src'); } }
        f.hidden = file;
        if (file) { f.removeAttribute('src'); } else { f.src = src; }
      }
      openDialog(d);
    });
  });
  document.querySelectorAll('dialog.modal').forEach(function (d) {
    d.addEventListener('click', function (e) { if (e.target === d || e.target.closest('[data-close]')) closeDialog(d); });
    d.addEventListener('close', function () {
      var f = d.querySelector('iframe'), v = d.querySelector('video');   /* coupe la vidéo */
      if (f) f.removeAttribute('src');
      if (v) { v.pause(); v.removeAttribute('src'); v.load(); }
      if (!document.querySelector('dialog.modal[open]')) document.documentElement.classList.remove('modal-open');
    });
  });

  /* ----- Mot de la Directrice : lire la suite ----- */
  var dirMore = document.getElementById('dirMore'), dirQuote = document.getElementById('dirQuote');
  if (dirMore && dirQuote) {
    dirMore.addEventListener('click', function () {
      var open = dirQuote.classList.toggle('is-open');
      dirMore.setAttribute('aria-expanded', open ? 'true' : 'false');
      dirMore.querySelector('span').textContent = open ? 'Réduire' : 'Lire la suite';
      dirMore.querySelector('i').className = open ? 'fa fa-angle-up' : 'fa fa-angle-down';
    });
  }

  /* ----- Formulaire de rendez-vous ----- */
  var rdv = document.getElementById('rdvForm');
  if (rdv) {
    var dEl = document.getElementById('rdvDate'), hEl = document.getElementById('rdvHeure');
    var msg = document.getElementById('rdvMsg'), cnt = document.getElementById('rdvCount');
    var recap = document.getElementById('rdvRecap'), sub = document.getElementById('rdvSubmit');
    var jours = ['dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
    var mois = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];
    var parse = function (v) { var m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(v || ''); return m ? new Date(+m[1], +m[2] - 1, +m[3]) : null; };
    var update = function () {
      var d = parse(dEl.value), label = '';
      dEl.setCustomValidity('');
      if (d) {
        var wd = d.getDay();
        if (wd === 0 || wd === 6) { dEl.setCustomValidity('Choisissez un jour ouvré (du lundi au vendredi).'); }
        else { label = jours[wd] + ' ' + d.getDate() + ' ' + mois[d.getMonth()] + ' ' + d.getFullYear(); }
      }
      var opt = hEl.options[hEl.selectedIndex];
      if (label && hEl.value) label += ' · ' + opt.text;
      recap.hidden = !(label && hEl.value);
      recap.querySelector('span').textContent = 'Votre rendez-vous : ' + label;
    };
    dEl.addEventListener('change', update); hEl.addEventListener('change', update); update();
    if (msg && cnt) { var c = function () { cnt.textContent = msg.value.length; }; msg.addEventListener('input', c); c(); }

    /* Validation visible, champ par champ */
    var err = function (el) {
      var wrap = el.closest('.fld'); if (!wrap) return;
      var box = wrap.querySelector('.fld-err');
      if (el.checkValidity()) { wrap.classList.remove('invalid'); el.removeAttribute('aria-invalid'); if (box) box.remove(); return; }
      wrap.classList.add('invalid'); el.setAttribute('aria-invalid', 'true');
      if (!box) { box = document.createElement('small'); box.className = 'fld-err'; box.setAttribute('role', 'alert'); wrap.appendChild(box); }
      box.textContent = el.validationMessage || 'Champ invalide';
    };
    rdv.querySelectorAll('input, select, textarea').forEach(function (el) {
      el.addEventListener('blur', function () { err(el); });
      el.addEventListener('input', function () { if (el.closest('.fld').classList.contains('invalid')) err(el); });
      el.addEventListener('change', function () { if (el.closest('.fld').classList.contains('invalid')) err(el); });
    });
    rdv.addEventListener('submit', function (e) {
      update();
      var bad = null;
      rdv.querySelectorAll('input, select, textarea').forEach(function (el) { err(el); if (!bad && !el.checkValidity()) bad = el; });
      if (bad) { e.preventDefault(); bad.focus(); return; }
      sub.disabled = true; sub.classList.add('is-loading');
      sub.querySelector('span').textContent = 'Envoi en cours…';
    });

    /* Après envoi : amener le message de confirmation / d'erreur à l'écran */
    var fl = document.querySelector('#rdvCard [data-flash]');
    if (fl) { fl.setAttribute('tabindex', '-1'); setTimeout(function () { fl.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'center' }); fl.focus({ preventScroll: true }); }, 150); }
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
