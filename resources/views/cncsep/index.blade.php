@extends('layouts.site')

@section('title', txt('cncsep.meta_titre', 'CNCSEP') . ' - METFPA-DEEP')

@section('content')
@include('partials.page-hero', [
    'surtitre'    => txt('cncsep.surtitre', 'Nos activités'),
    'titre'       => txt('cncsep.titre', 'Services CNCSEP'),
    'description' => txt('cncsep.sous_titre', 'Centre National de Certification et de Suivi des Établissements Privés'),
    'fil'         => [txt('page.accueil', 'Accueil') => url('/'), txt('cncsep.titre', 'Services CNCSEP') => ''],
])

<section class="block" aria-labelledby="cncsep-acces">
  <div class="wrap">
    <div class="block-head">
      <span class="eyebrow">{{ txt('cncsep.acces_surtitre', 'Accès rapide') }}</span>
      <h2 class="section-title" id="cncsep-acces">{{ txt('cncsep.acces_titre', 'Communications et ressources') }}</h2>
      <p class="lead">{{ txt('cncsep.acces_texte', 'Votre plateforme officielle pour accéder aux communications, certifications et ressources administratives.') }}</p>
    </div>
    <div class="hub">
      <a class="hub-tile" href="{{ txt_lien('cncsep.lien_communiques', route('cncsep.communique', [], false)) }}">
        <span class="ico"><i class="{{ txt_icone('cncsep.communiques_icone', 'fa-bullhorn') }}" aria-hidden="true"></i></span>
        <div>
          <h3>{{ txt('cncsep.communiques_titre', 'Communications') }}</h3>
          <p>{{ txt('cncsep.communiques_texte', 'Communiqués officiels et annonces de la CNCSEP.') }}</p>
          <span class="go">{{ txt('cncsep.communiques_bouton', 'Consulter les communiqués') }} <i class="fa fa-arrow-right" aria-hidden="true"></i></span>
        </div>
      </a>
      <a class="hub-tile orange" href="{{ txt_lien('cncsep.lien_documents', route('cncsep.documents', [], false)) }}">
        <span class="ico"><i class="{{ txt_icone('cncsep.documents_icone', 'fa-folder-open') }}" aria-hidden="true"></i></span>
        <div>
          <h3>{{ txt('cncsep.documents_titre', 'Ressources') }}</h3>
          <p>{{ txt('cncsep.documents_texte', 'Formulaires et documents administratifs à télécharger.') }}</p>
          <span class="go">{{ txt('cncsep.documents_bouton', 'Voir les documents') }} <i class="fa fa-arrow-right" aria-hidden="true"></i></span>
        </div>
      </a>
    </div>
  </div>
</section>

@if(isset($communiques) && $communiques->isNotEmpty())
<section class="block alt" aria-labelledby="cncsep-derniers">
  <div class="wrap">
    <div class="block-head">
      <span class="eyebrow">{{ txt('cncsep.derniers_surtitre', 'À la une') }}</span>
      <h2 class="section-title" id="cncsep-derniers">{{ txt('cncsep.derniers_titre', 'Derniers communiqués') }}</h2>
    </div>
    <div class="docs">
      @foreach($communiques as $c)
        @include('partials.doc-item', ['titre' => $c->titre, 'description' => null, 'date' => $c->date_publication, 'fichier' => $c->fichier, 'telecharger' => route('communiques.telecharger', $c->id)])
      @endforeach
    </div>
  </div>
</section>
@endif

<section class="block">
  <div class="wrap">
    <div class="callout">
      <i class="{{ txt_icone('cncsep.module_icone', 'fa-circle-info') }}" aria-hidden="true"></i>
      <div>
        <strong>{{ txt('cncsep.module_titre', 'Un module stratégique') }}</strong>
        {{ txt('cncsep.module_texte', 'Le CNCSEP centralise les documents et communications officiels pour un accès rapide et fiable.') }}
      </div>
    </div>
  </div>
</section>
@endsection
