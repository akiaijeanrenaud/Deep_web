@extends('layouts.site')

@section('title', txt('cncsep.communiques_meta', 'Communiqués CNCSEP') . ' - METFPA-DEEP')

@section('content')
@include('partials.page-hero', [
    'surtitre'    => txt('cncsep.surtitre', 'Nos activités'),
    'titre'       => txt('cncsep.communiques_page_titre', 'Communiqués officiels'),
    'description' => txt('cncsep.communiques_page_texte', 'Retrouvez et téléchargez les communiqués officiels du CNCSEP.'),
    'fil'         => [txt('page.accueil', 'Accueil') => url('/'), txt('cncsep.titre', 'Services CNCSEP') => route('cncsep.index'), txt('cncsep.communiques_titre', 'Communications') => ''],
])

<section class="block">
  <div class="wrap">
    @if($doc_communique_cncseps->count() > 0)
      <div class="result-info"><span><strong>{{ $doc_communique_cncseps->total() }}</strong> {{ txt('page.documents', 'document(s)') }}</span></div>
      <div class="docs">
        @foreach($doc_communique_cncseps as $doc)
          @include('partials.doc-item', ['titre' => $doc->titre, 'description' => $doc->description, 'date' => $doc->created_at, 'fichier' => $doc->libelle, 'telecharger' => route('cncsep.communique.download', $doc->id)])
        @endforeach
      </div>
      <div class="pager">{{ $doc_communique_cncseps->links() }}</div>
    @else
      <div class="empty-box"><i class="fa fa-file-circle-xmark" aria-hidden="true"></i><h3>{{ txt('cncsep.communiques_vide_titre', 'Aucun communiqué disponible') }}</h3><p>{{ txt('cncsep.communiques_vide_texte', 'Les communiqués du CNCSEP seront bientôt disponibles.') }}</p></div>
    @endif
    <div style="margin-top:32px"><a class="btn btn-l" href="{{ route('cncsep.index') }}"><i class="fa fa-arrow-left" aria-hidden="true"></i> {{ txt('page.retour_cncsep', 'Retour aux services CNCSEP') }}</a></div>
  </div>
</section>
@endsection
