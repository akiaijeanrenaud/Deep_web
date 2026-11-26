@extends('layouts.site')

@section('title', txt('annuaire.classement_meta', 'Classement des établissements') . ' - METFPA-DEEP')

@section('content')
@php
    $recherche = request('search');
    $region = request('region');
    $tri = request('sort', 'nom');
    $filtre = filled($recherche) || filled($region) || ($tri !== 'nom' && $tri !== '');
    $debut = ($etablissements->currentPage() - 1) * $etablissements->perPage();
@endphp

@include('partials.page-hero', [
    'surtitre'    => txt('annuaire.surtitre', 'Annuaire'),
    'titre'       => txt('annuaire.classement_titre', 'Classement des établissements'),
    'description' => txt('annuaire.classement_texte', 'Consultez les établissements classés par nom ou par direction régionale.'),
    'fil'         => [txt('page.accueil', 'Accueil') => url('/'), txt('annuaire.surtitre', 'Annuaire') => '', txt('annuaire.classement_titre', 'Classement des établissements') => ''],
])

<section class="block">
  <div class="wrap">
    @if(!empty($stats))
      <div class="cards two" style="margin-bottom:28px">
        <article class="card-x" style="cursor:default"><div class="cx-body" style="flex-direction:row;align-items:center;gap:18px"><span class="ico"><i class="fa fa-school" aria-hidden="true"></i></span><div><h3 style="font-size:30px">{{ number_format($stats['total'] ?? 0, 0, ',', ' ') }}</h3><p>{{ txt('annuaire.stat_etablissements', 'établissements référencés') }}</p></div></div></article>
        <article class="card-x" style="cursor:default"><div class="cx-body" style="flex-direction:row;align-items:center;gap:18px"><span class="ico"><i class="fa fa-location-dot" aria-hidden="true"></i></span><div><h3 style="font-size:30px">{{ number_format($stats['regions'] ?? 0, 0, ',', ' ') }}</h3><p>{{ txt('annuaire.stat_regions', 'directions régionales') }}</p></div></div></article>
      </div>
    @endif

    <form class="toolbar" method="GET" action="{{ route('annuaire.classement') }}" role="search">
      <label class="fld grow">{{ txt('annuaire.classement_recherche', 'Nom de l\'établissement') }}
        <input type="search" name="search" value="{{ $recherche }}" placeholder="{{ txt('annuaire.etab_recherche_placeholder', 'Ex. : nom de l\'établissement') }}" autocomplete="off">
      </label>
      <label class="fld">{{ txt('annuaire.etab_region', 'Direction régionale') }}
        <select name="region" data-autosubmit>
          <option value="">{{ txt('annuaire.toutes_regions', 'Toutes les régions') }}</option>
          @foreach(($regions ?? collect()) as $chef => $libelle)
            <option value="{{ $chef }}" @selected($region === (string) $chef)>{{ $libelle ?: $chef }}</option>
          @endforeach
        </select>
      </label>
      <label class="fld">{{ txt('annuaire.classer_par', 'Classer par') }}
        <select name="sort" data-autosubmit>
          <option value="nom" @selected($tri === 'nom' || $tri === 'name' || $tri === 'rank')>{{ txt('annuaire.tri_nom', 'Nom (A → Z)') }}</option>
          <option value="region" @selected($tri === 'region')>{{ txt('annuaire.tri_region', 'Direction régionale') }}</option>
        </select>
      </label>
      <button type="submit" class="btn btn-o"><i class="fa fa-magnifying-glass" aria-hidden="true"></i> {{ txt('annuaire.rechercher', 'Rechercher') }}</button>
    </form>

    <div class="result-info">
      <span><strong>{{ $etablissements->total() }}</strong> {{ txt('annuaire.etab_resultats', 'établissement(s)') }}@if($filtre) · <a class="chip-reset" href="{{ route('annuaire.classement') }}">{{ txt('annuaire.reinitialiser', 'Réinitialiser') }}</a>@endif</span>
    </div>

    @if($etablissements->count() > 0)
      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th class="col-n">{{ txt('annuaire.col_rang', 'Rang') }}</th>
              <th>{{ txt('annuaire.col_etablissement', 'Établissement') }}</th>
              <th>{{ txt('annuaire.col_code', 'Code') }}</th>
              <th>{{ txt('annuaire.col_dr', 'Direction régionale') }}</th>
              <th>{{ txt('annuaire.col_contact', 'Contact') }}</th>
            </tr>
          </thead>
          <tbody>
            @foreach($etablissements as $e)
              @php $dr = $e->directions_regionale; $rang = $debut + $loop->iteration; @endphp
              <tr>
                <td class="col-n"><span class="rank {{ $rang <= 3 ? 'top' : '' }}">{{ $rang }}</span></td>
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
