@extends('layouts.site')

@section('title', txt('annuaire.dr_meta', 'Liste des directions régionales') . ' - METFPA-DEEP')

@section('content')
@php
    $recherche = request('search');
    $chef = request('chef_lieu');
    $filtre = filled($recherche) || filled($chef);
    $debut = ($directions->currentPage() - 1) * $directions->perPage();
@endphp

@include('partials.page-hero', [
    'surtitre'    => txt('annuaire.surtitre', 'Annuaire'),
    'titre'       => txt('annuaire.dr_titre', 'Directions régionales'),
    'description' => txt('annuaire.dr_texte', 'Les directions régionales de l\'enseignement technique et de la formation professionnelle : responsable, ressort territorial et contacts.'),
    'fil'         => [txt('page.accueil', 'Accueil') => url('/'), txt('annuaire.surtitre', 'Annuaire') => '', txt('annuaire.dr_titre', 'Directions régionales') => ''],
])

<section class="block">
  <div class="wrap">
    <form class="toolbar" method="GET" action="{{ route('annuaire.liste-dr') }}" role="search">
      <label class="fld grow">{{ txt('annuaire.dr_recherche', 'Responsable ou direction') }}
        <input type="search" name="search" value="{{ $recherche }}" placeholder="{{ txt('annuaire.dr_recherche_placeholder', 'Ex. : nom du responsable') }}" autocomplete="off">
      </label>
      <label class="fld">{{ txt('annuaire.dr_chef_lieu', 'Chef-lieu') }}
        <select name="chef_lieu" data-autosubmit>
          <option value="">{{ txt('annuaire.tous_chefs_lieux', 'Tous les chefs-lieux') }}</option>
          @foreach(($chefsLieux ?? collect()) as $c)
            <option value="{{ $c }}" @selected($chef === $c)>{{ $c }}</option>
          @endforeach
        </select>
      </label>
      <button type="submit" class="btn btn-o"><i class="fa fa-magnifying-glass" aria-hidden="true"></i> {{ txt('annuaire.rechercher', 'Rechercher') }}</button>
    </form>

    <div class="result-info">
      <span><strong>{{ $directions->total() }}</strong> {{ txt('annuaire.dr_resultats', 'direction(s) régionale(s)') }}@if($filtre) · <a class="chip-reset" href="{{ route('annuaire.liste-dr') }}">{{ txt('annuaire.reinitialiser', 'Réinitialiser') }}</a>@endif</span>
    </div>

    @if($directions->count() > 0)
      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th class="col-n">N°</th>
              <th>{{ txt('annuaire.col_direction', 'Direction régionale') }}</th>
              <th>{{ txt('annuaire.dr_chef_lieu', 'Chef-lieu') }}</th>
              <th>{{ txt('annuaire.col_responsable', 'Responsable') }}</th>
              <th>{{ txt('annuaire.col_ressort', 'Ressort territorial') }}</th>
              <th>{{ txt('annuaire.col_contact', 'Contact') }}</th>
            </tr>
          </thead>
          <tbody>
            @foreach($directions as $d)
              <tr>
                <td class="col-n"><span class="n-badge">{{ $debut + $loop->iteration }}</span></td>
                <td class="nom" data-label="{{ txt('annuaire.col_direction', 'Direction régionale') }}">{{ $d->libelle ?: '—' }}</td>
                <td data-label="{{ txt('annuaire.dr_chef_lieu', 'Chef-lieu') }}">@if($d->chef_lieu)<span class="badge">{{ $d->chef_lieu }}</span>@else — @endif</td>
                <td data-label="{{ txt('annuaire.col_responsable', 'Responsable') }}">{{ $d->nom_et_prenom ?: '—' }}</td>
                <td data-label="{{ txt('annuaire.col_ressort', 'Ressort territorial') }}">{{ $d->ressort_territorial ?: '—' }}</td>
                <td data-label="{{ txt('annuaire.col_contact', 'Contact') }}">
                  @if($d->contact)<a href="tel:{{ preg_replace('/[^\d+]/', '', $d->contact) }}">{{ $d->contact }}</a>@endif
                  @if($d->email)<br><a href="mailto:{{ $d->email }}">{{ $d->email }}</a>@endif
                  @if(!$d->contact && !$d->email) — @endif
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div class="pager">{{ $directions->links() }}</div>
    @else
      <div class="empty-box"><i class="fa fa-map-location-dot" aria-hidden="true"></i><h3>{{ txt('annuaire.dr_vide_titre', 'Aucune direction régionale trouvée') }}</h3><p>{{ txt('annuaire.dr_vide_texte', 'Modifiez votre recherche ou réinitialisez les filtres.') }}</p></div>
    @endif
  </div>
</section>
@endsection
