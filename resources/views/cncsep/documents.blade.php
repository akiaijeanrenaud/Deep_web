@extends('layouts.site')

@section('title', txt('cncsep.documents_meta', 'Documents annexes CNCSEP') . ' - METFPA-DEEP')

@section('content')
@include('partials.page-hero', [
    'surtitre'    => txt('cncsep.surtitre', 'Nos activités'),
    'titre'       => txt('cncsep.documents_page_titre', 'Documents et formulaires'),
    'description' => txt('cncsep.documents_page_texte', 'Tous les documents nécessaires à vos démarches administratives.'),
    'fil'         => [txt('page.accueil', 'Accueil') => url('/'), txt('cncsep.titre', 'Services CNCSEP') => route('cncsep.index'), txt('cncsep.documents_titre', 'Ressources') => ''],
])

<section class="block">
  <div class="wrap">
    @if($doc_annexe_cncseps->count() > 0)
      <div class="result-info"><span><strong>{{ $doc_annexe_cncseps->total() }}</strong> {{ txt('page.documents', 'document(s)') }}</span></div>
      <div class="docs">
        @foreach($doc_annexe_cncseps as $doc)
          @include('partials.doc-item', ['titre' => $doc->titre, 'description' => $doc->description, 'date' => $doc->created_at, 'fichier' => $doc->libelle, 'telecharger' => route('annexe.download', $doc->id)])
        @endforeach
      </div>
      <div class="pager">{{ $doc_annexe_cncseps->links() }}</div>
    @else
      <div class="empty-box"><i class="fa fa-folder-open" aria-hidden="true"></i><h3>{{ txt('cncsep.documents_vide_titre', 'Aucun document disponible') }}</h3><p>{{ txt('cncsep.documents_vide_texte', 'Les documents seront bientôt disponibles.') }}</p></div>
    @endif
    <div style="margin-top:32px"><a class="btn btn-l" href="{{ route('cncsep.index') }}"><i class="fa fa-arrow-left" aria-hidden="true"></i> {{ txt('page.retour_cncsep', 'Retour aux services CNCSEP') }}</a></div>
  </div>
</section>
@endsection
