@extends('layouts.site')

@section('title', txt('annuaire.etab_meta', 'Nos établissements') . ' - METFPA-DEEP')

@section('content')
@php
    $recherche = request('search');
    $region = request('region');
    $filtre = filled($recherche) || filled($region);
    $debut = ($etablissements->currentPage() - 1) * $etablissements->perPage();
@endphp

@include('partials.page-hero', [
    'surtitre'    => txt('annuaire.surtitre', 'Annuaire'),
    'titre'       => txt('annuaire.etab_titre', 'Nos établissements'),
    'description' => txt('annuaire.etab_texte', 'Retrouvez les établissements d\'enseignement privés suivis par la DEEP : nom, code, direction régionale et contact.'),
    'fil'         => [txt('page.accueil', 'Accueil') => url('/'), txt('annuaire.surtitre', 'Annuaire') => '', txt('annuaire.etab_titre', 'Nos établissements') => ''],
])

<section class="block">
  <div class="wrap">
    <form class="toolbar" method="GET" action="{{ route('annuaire.etablissements') }}" role="search" aria-label="{{ txt('annuaire.etab_recherche_aria', 'Rechercher un établissement') }}">
      <label class="fld grow">{{ txt('annuaire.etab_recherche', 'Nom, code ou contact') }}
        <input type="search" name="search" value="{{ $recherche }}" placeholder="{{ txt('annuaire.etab_recherche_placeholder', 'Ex. : nom de l\'établissement') }}" autocomplete="off">
      </label>
      <label class="fld">{{ txt('annuaire.etab_region', 'Direction régionale') }}
        <select name="region" data-autosubmit>
          <option value="">{{ txt('annuaire.toutes_regions', 'Toutes les régions') }}</option>
          @foreach(($regions ?? collect()) as $r)
            <option value="{{ $r }}" @selected($region === $r)>{{ $r }}</option>
          @endforeach
        </select>
      </label>
      <button type="submit" class="btn btn-o"><i class="fa fa-magnifying-glass" aria-hidden="true"></i> {{ txt('annuaire.rechercher', 'Rechercher') }}</button>
    </form>

    <div class="result-info">
      <span><strong>{{ $etablissements->total() }}</strong> {{ txt('annuaire.etab_resultats', 'établissement(s)') }}@if($filtre) · <a class="chip-reset" href="{{ route('annuaire.etablissements') }}">{{ txt('annuaire.reinitialiser', 'Réinitialiser') }}</a>@endif</span>
    </div>

    @if($etablissements->count() > 0)
      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th class="col-n">N°</th>
              <th>{{ txt('annuaire.col_etablissement', 'Établissement') }}</th>
              <th>{{ txt('annuaire.col_code', 'Code') }}</th>
              <th>{{ txt('annuaire.col_dr', 'Direction régionale') }}</th>
              <th>{{ txt('annuaire.col_contact', 'Contact') }}</th>
            </tr>
          </thead>
          <tbody>
            @foreach($etablissements as $e)
              @php $dr = $e->directions_regionale; @endphp
              <tr>
                <td class="col-n"><span class="n-badge">{{ $debut + $loop->iteration }}</span></td>
                <td class="nom" data-label="{{ txt('annuaire.col_etablissement', 'Établissement') }}">{{ $e->nom }}</td>
                <td data-label="{{ txt('annuaire.col_code', 'Code') }}">@if($e->code)<span class="badge">{{ $e->code }}</span>@else — @endif</td>
                <td data-label="{{ txt('annuaire.col_dr', 'Direction régionale') }}">{{ $dr->chef_lieu ?? ($dr->libelle ?? '—') }}</td>
                <td data-label="{{ txt('annuaire.col_contact', 'Contact') }}">@if($e->contact)<a href="tel:{{ preg_replace('/[^\d+]/', '', $e->contact) }}">{{ $e->contact }}</a>@else — @endif</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div class="pager">{{ $etablissements->links() }}</div>
    @else
      <div class="empty-box"><i class="fa fa-magnifying-glass" aria-hidden="true"></i><h3>{{ txt('annuaire.etab_vide_titre', 'Aucun établissement trouvé') }}</h3><p>{{ txt('annuaire.etab_vide_texte', 'Modifiez votre recherche ou réinitialisez les filtres.') }}</p></div>
    @endif
  </div>
</section>
@endsection
