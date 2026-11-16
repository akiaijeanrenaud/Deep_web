@extends('layouts.site')

@section('title', txt('autorisations.meta_titre', 'Autorisations d\'exercer') . ' - METFPA-DEEP')

@section('content')
@include('partials.page-hero', [
    'surtitre'    => txt('autorisations.surtitre', 'Nos activités'),
    'titre'       => txt('autorisations.titre', 'Autorisations d\'exercer'),
    'description' => txt('autorisations.sous_titre', 'Les démarches, communiqués et documents pour obtenir et conserver votre autorisation d\'exercer.'),
    'fil'         => [txt('page.accueil', 'Accueil') => url('/'), txt('autorisations.titre', 'Autorisations d\'exercer') => ''],
])

<section class="block" aria-labelledby="aut-acces">
  <div class="wrap">
    <div class="block-head">
      <span class="eyebrow">{{ txt('autorisations.acces_surtitre', 'Accès rapide') }}</span>
      <h2 class="section-title" id="aut-acces">{{ txt('autorisations.acces_titre', 'Communiqués et documents') }}</h2>
    </div>
    <div class="hub">
      <a class="hub-tile" href="{{ txt_lien('autorisations.lien_communiques', route('autorisations.communique', [], false)) }}">
        <span class="ico"><i class="{{ txt_icone('autorisations.communiques_icone', 'fa-bullhorn') }}" aria-hidden="true"></i></span>
        <div>
          <h3>{{ txt('autorisations.communiques_titre', 'Communiqués') }}</h3>
          <p>{{ txt('autorisations.communiques_texte', 'Les communiqués officiels relatifs aux autorisations d\'exercer.') }}</p>
          <span class="go">{{ txt('autorisations.communiques_bouton', 'Consulter les communiqués') }} <i class="fa fa-arrow-right" aria-hidden="true"></i></span>
        </div>
      </a>
      <a class="hub-tile orange" href="{{ txt_lien('autorisations.lien_documents', route('autorisations.documents', [], false)) }}">
        <span class="ico"><i class="{{ txt_icone('autorisations.documents_icone', 'fa-folder-open') }}" aria-hidden="true"></i></span>
        <div>
          <h3>{{ txt('autorisations.documents_titre', 'Documents annexes') }}</h3>
          <p>{{ txt('autorisations.documents_texte', 'Formulaires, listes de pièces et textes de référence à télécharger.') }}</p>
          <span class="go">{{ txt('autorisations.documents_bouton', 'Voir les documents') }} <i class="fa fa-arrow-right" aria-hidden="true"></i></span>
        </div>
      </a>
    </div>
  </div>
</section>

@endsection
