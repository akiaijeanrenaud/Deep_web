@extends('layouts.site')

@section('title', txt('autorisations.documents_meta', 'Documents annexes - Autorisations d\'exercer') . ' - METFPA-DEEP')

@section('content')
@include('partials.page-hero', [
    'surtitre'    => txt('autorisations.surtitre', 'Nos activités'),
    'titre'       => txt('autorisations.documents_page_titre', 'Documents annexes'),
    'description' => txt('autorisations.documents_page_texte', 'Formulaires, listes de pièces et textes de référence pour vos démarches.'),
    'fil'         => [txt('page.accueil', 'Accueil') => url('/'), txt('autorisations.titre', 'Autorisations d\'exercer') => route('autorisations.index'), txt('autorisations.documents_titre', 'Documents annexes') => ''],
])

<section class="block">
  <div class="wrap">
    @if($doc_annexe_autorisations->count() > 0)
      <div class="result-info"><span><strong>{{ $doc_annexe_autorisations->total() }}</strong> {{ txt('page.documents', 'document(s)') }}</span></div>
      <div class="docs">
        @foreach($doc_annexe_autorisations as $doc)
          @include('partials.doc-item', ['titre' => $doc->titre, 'description' => $doc->description, 'date' => null, 'fichier' => $doc->libelle, 'telecharger' => route('autorisations.annexe.download', $doc->id)])
        @endforeach
      </div>
      <div class="pager">{{ $doc_annexe_autorisations->links() }}</div>
    @else
      <div class="empty-box"><i class="fa fa-folder-open" aria-hidden="true"></i><h3>{{ txt('autorisations.documents_vide_titre', 'Aucun document disponible') }}</h3><p>{{ txt('autorisations.documents_vide_texte', 'Les documents seront bientôt disponibles.') }}</p></div>
    @endif
    <div style="margin-top:32px"><a class="btn btn-l" href="{{ route('autorisations.index') }}"><i class="fa fa-arrow-left" aria-hidden="true"></i> {{ txt('page.retour_autorisations', 'Retour aux autorisations d\'exercer') }}</a></div>
  </div>
</section>
@endsection
