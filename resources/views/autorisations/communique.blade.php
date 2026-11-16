@extends('layouts.site')

@section('title', txt('autorisations.communiques_meta', 'Communiqués - Autorisations d\'exercer') . ' - METFPA-DEEP')

@section('content')
@include('partials.page-hero', [
    'surtitre'    => txt('autorisations.surtitre', 'Nos activités'),
    'titre'       => txt('autorisations.communiques_page_titre', 'Communiqués officiels'),
    'description' => txt('autorisations.communiques_page_texte', 'Retrouvez et téléchargez les communiqués relatifs aux autorisations d\'exercer.'),
    'fil'         => [txt('page.accueil', 'Accueil') => url('/'), txt('autorisations.titre', 'Autorisations d\'exercer') => route('autorisations.index'), txt('autorisations.communiques_titre', 'Communiqués') => ''],
])

<section class="block">
  <div class="wrap">
    @if($doc_communique_autorisations->count() > 0)
      <div class="result-info"><span><strong>{{ $doc_communique_autorisations->total() }}</strong> {{ txt('page.documents', 'document(s)') }}</span></div>
      <div class="docs">
        @foreach($doc_communique_autorisations as $doc)
          @include('partials.doc-item', ['titre' => $doc->titre, 'description' => $doc->description, 'date' => $doc->created_at, 'fichier' => $doc->libelle, 'telecharger' => route('autorisations.communique.download', $doc->id)])
        @endforeach
      </div>
      <div class="pager">{{ $doc_communique_autorisations->links() }}</div>
    @else
      <div class="empty-box"><i class="fa fa-file-circle-xmark" aria-hidden="true"></i><h3>{{ txt('autorisations.communiques_vide_titre', 'Aucun communiqué disponible') }}</h3><p>{{ txt('autorisations.communiques_vide_texte', 'Les communiqués seront bientôt disponibles.') }}</p></div>
    @endif
    <div style="margin-top:32px"><a class="btn btn-l" href="{{ route('autorisations.index') }}"><i class="fa fa-arrow-left" aria-hidden="true"></i> {{ txt('page.retour_autorisations', 'Retour aux autorisations d\'exercer') }}</a></div>
  </div>
</section>
@endsection
