{{-- Bandeau d'appel + pied de page communs (textes, liens et réseaux sociaux modifiables dans l'administration). --}}
@php
    $p = collect($parametres ?? [])->first();
@endphp
{{-- ===== BANDEAU D'APPEL ===== --}}
<section class="cta">
  <div class="wrap">
    <div>
      <h2>{{ txt("bandeau.titre", "METFPA-DEEP : la plateforme officielle de gestion des établissements privés") }}</h2>
      <p>{{ txt("bandeau.texte", "Suivis, évaluations, agréments et annuaire des établissements d'enseignement privés sur l'ensemble du territoire national.") }}</p>
    </div>
    <a href="{{ txt_lien("bandeau.lien", route("missions.index", [], false)) }}" class="btn btn-w">{{ txt("bandeau.bouton", "Découvrir la DEEP") }} <i class="fa fa-arrow-right"></i></a>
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
          <li><a href="{{ txt_lien("nav.lien_accueil", "/") }}">{{ txt("nav.accueil", "Accueil") }}</a></li>
          <li><a href="{{ txt_lien("pied.lien_apropos", route("missions.index", [], false)) }}">{{ txt("nav.apropos", "À propos") }}</a></li>
          <li><a href="{{ txt_lien("pied.lien_activites", route("cncsep.index", [], false)) }}">{{ txt("nav.activites", "Nos activités") }}</a></li>
          <li><a href="{{ txt_lien("pied.lien_actualites", route("actualites.index", [], false)) }}">{{ txt("nav.actualites", "Actualités") }}</a></li>
          <li><a href="{{ txt_lien("pied.lien_annuaire", route("annuaire.etablissements", [], false)) }}">{{ txt("nav.annuaire", "Annuaire") }}</a></li>
          <li><a href="{{ txt_lien("pied.lien_contact", "#rendez-vous") }}">{{ txt("pied.nav_contact", "Contact") }}</a></li>
        </ul>
      </div>
      <div>
        <h3>{{ txt("pied.titre_liens", "Liens utiles") }}</h3>
        <ul>
          <li><a href="{{ txt_lien("nav.lien_promoteurs", "#") }}">{{ txt("nav.promoteurs", "Espace Promoteurs") }}</a></li>
          <li><a href="{{ txt_lien("nav.lien_postulant", "#") }}">{{ txt("nav.postulant", "Espace Postulant") }}</a></li>
          <li><a href="{{ txt_lien("nav.lien_parents", "#") }}">{{ txt("nav.parents", "Parents / Élèves") }}</a></li>
          <li><a href="{{ txt_lien("pied.lien_classements", route("annuaire.classement", [], false)) }}">{{ txt("pied.classements", "Classements") }}</a></li>
          <li><a href="{{ txt_lien("pied.lien_mediatheque", "#") }}">{{ txt("pied.mediatheque", "Médiathèque") }}</a></li>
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
