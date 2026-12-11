{{-- En-tête commun du site : barre institutionnelle, flash info, menu (textes, icônes et liens modifiables dans l'administration). --}}
@php
    $p = collect($parametres ?? [])->first();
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
    <span class="flash-badge"><i class="{{ txt_icone("flash.icone", "fa-bolt") }}"></i> {{ txt("flash.badge", "Flash info") }}</span>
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
        <li class="{{ request()->is('/') ? 'active' : '' }}"><a href="{{ txt_lien("nav.lien_accueil", "/") }}">{{ txt("nav.accueil", "Accueil") }}</a></li>
        <li class="{{ request()->routeIs('missions.*','organisation.*') ? 'active' : '' }}">
          <a href="#" data-sub aria-haspopup="true">{{ txt("nav.apropos", "À propos") }} <i class="fa fa-angle-down"></i></a>
          <ul class="sub">
            <li><a href="{{ txt_lien("nav.lien_missions", route("missions.index", [], false)) }}"><i class="{{ txt_icone("nav.missions_icone", "fa-bullseye") }}"></i>{{ txt("nav.missions", "Nos missions") }}</a></li>
            <li><a href="{{ txt_lien("nav.lien_organisation", route("organisation.index", [], false)) }}"><i class="{{ txt_icone("nav.organisation_icone", "fa-sitemap") }}"></i>{{ txt("nav.organisation", "Organisation de la DEEP") }}</a></li>
          </ul>
        </li>
        <li class="{{ request()->routeIs('cncsep.*','autorisations.*') ? 'active' : '' }}">
          <a href="#" data-sub aria-haspopup="true">{{ txt("nav.activites", "Nos activités") }} <i class="fa fa-angle-down"></i></a>
          <ul class="sub">
            <li><a href="{{ txt_lien("nav.lien_cncsep", "https://accreditations.metfpa-deep.ci/auth/signin") }}"><i class="{{ txt_icone("nav.cncsep_icone", "fa-gavel") }}"></i>{{ txt("nav.cncsep", "CNCSEP") }}</a></li>
            <li><a href="{{ txt_lien("nav.lien_autorisations_exercer", "#") }}"><i class="{{ txt_icone("nav.autorisations_exercer_icone", "fa-file-signature") }}"></i>{{ txt("nav.autorisations_exercer", "Autorisations d'exercer") }}</a></li>
            <li><a href="{{ txt_lien("nav.lien_autorisations_sortie", "https://rapports.metfpa-deep.ci/") }}"><i class="{{ txt_icone("nav.autorisations_sortie_icone", "fa-plane") }}"></i>{{ txt("nav.autorisations_sortie", "Autorisations de sortie") }}</a></li>
            <li><a href="{{ txt_lien("nav.lien_bulletins", "#") }}"><i class="{{ txt_icone("nav.bulletins_icone", "fa-file-circle-check") }}"></i>{{ txt("nav.bulletins", "Authentification des bulletins") }}</a></li>
          </ul>
        </li>
        <li class="{{ request()->routeIs('actualites.*') ? 'active' : '' }}"><a href="{{ txt_lien("nav.lien_actualites", route("actualites.index", [], false)) }}">{{ txt("nav.actualites", "Actualités") }}</a></li>
        <li class="{{ request()->routeIs('annuaire.*') ? 'active' : '' }}">
          <a href="#" data-sub aria-haspopup="true">{{ txt("nav.annuaire", "Annuaire") }} <i class="fa fa-angle-down"></i></a>
          <ul class="sub">
            <li><a href="{{ txt_lien("nav.lien_etablissements", route("annuaire.etablissements", [], false)) }}"><i class="{{ txt_icone("nav.etablissements_icone", "fa-school") }}"></i>{{ txt("nav.etablissements", "Nos établissements") }}</a></li>
            <li><a href="{{ txt_lien("nav.lien_classement", route("annuaire.classement", [], false)) }}"><i class="{{ txt_icone("nav.classement_icone", "fa-trophy") }}"></i>{{ txt("nav.classement", "Classement") }}</a></li>
            <li><a href="{{ txt_lien("nav.lien_liste_dr", route("annuaire.liste-dr", [], false)) }}"><i class="{{ txt_icone("nav.liste_dr_icone", "fa-location-dot") }}"></i>{{ txt("nav.liste_dr", "Liste des DR") }}</a></li>
          </ul>
        </li>
        <li><a href="{{ txt_lien("nav.lien_parents", "#") }}">{{ txt("nav.parents", "Parents / Élèves") }}</a></li>
        <li><a href="{{ txt_lien("nav.lien_promoteurs", "#") }}">{{ txt("nav.promoteurs", "Espace Promoteurs") }}</a></li>
        <li><a href="{{ txt_lien("nav.lien_postulant", "#") }}">{{ txt("nav.postulant", "Espace Postulant") }}</a></li>
        <li class="nav-connexion"><a href="{{ txt_lien("nav.lien_connexion", "/admin/auth/login") }}" class="btn btn-g"><i class="{{ txt_icone("nav.connexion_icone", "fa-user") }}"></i> {{ txt("nav.connexion", "Connexion") }}</a></li>
      </ul>
    </nav>

    <a href="{{ txt_lien("nav.lien_connexion", "/admin/auth/login") }}" class="btn btn-g btn-sm header-cta"><i class="{{ txt_icone("nav.connexion_icone", "fa-user") }}"></i> {{ txt("nav.connexion", "Connexion") }}</a>
    <button type="button" class="burger" id="burger" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="nav"><i class="fa fa-bars"></i></button>
  </div>
</header>

