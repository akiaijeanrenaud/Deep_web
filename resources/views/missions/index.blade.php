@extends('layouts.site')

@section('title', txt('missions.meta_titre', 'Nos missions') . ' - METFPA-DEEP')
@section('description', txt('missions.sous_titre', 'Les missions et services assurés par la DEEP au service de l\'enseignement privé.'))

@section('content')
@php
    $liste = collect($missions ?? []);
    $domaine = collect($domaines ?? [])->first();
    // Si aucune mission n'est saisie, on reprend les domaines de compétences de la page d'accueil
    $repli = $domaine ? array_filter([
        ['titre' => $domaine->titre_demande_agrement ?? null,      'texte' => $domaine->sous_titre_demande_agrement ?? ''],
        ['titre' => $domaine->titre_maj_contact_etab ?? null,      'texte' => $domaine->sous_titre_maj_contact_etab ?? ''],
        ['titre' => $domaine->titre_autorisation_exercer ?? null,  'texte' => $domaine->sous_titre_autorisation_exercer ?? ''],
        ['titre' => $domaine->titre_transfert_report ?? null,      'texte' => $domaine->sous_titre_transfert_report ?? ''],
        ['titre' => $domaine->titre_recueil_capacite ?? null,      'texte' => $domaine->sous_titre_recueil_capacite ?? ''],
        ['titre' => $domaine->titre_edition_decision ?? null,      'texte' => $domaine->sous_titre_edition_decision ?? ''],
    ], fn($d) => !empty($d['titre'])) : [];
    $urlImage = fn($f) => url('uploads/' . implode('/', array_map('rawurlencode', explode('/', ltrim((string) $f, '/')))));
@endphp

@include('partials.page-hero', [
    'surtitre'    => txt('missions.surtitre', 'À propos'),
    'titre'       => txt('missions.titre', 'Nos missions'),
    'description' => txt('missions.sous_titre', 'Les missions et services assurés par la DEEP au service de l\'enseignement privé.'),
    'fil'         => [txt('page.accueil', 'Accueil') => url('/'), txt('missions.titre', 'Nos missions') => ''],
])

<section class="block" aria-labelledby="missions-titre">
  <div class="wrap">
    <div class="block-head">
      <span class="eyebrow">{{ txt('missions.liste_surtitre', 'Ce que nous faisons') }}</span>
      <h2 class="section-title" id="missions-titre">{{ txt('missions.liste_titre', 'Nos différentes missions') }}</h2>
      <p class="lead">{{ txt('missions.liste_texte', 'Découvrez l\'ensemble des services et missions assurés par la DEEP, de l\'ouverture au suivi des établissements.') }}</p>
    </div>

    @if($liste->isNotEmpty())
      <div class="cards">
        @foreach($liste as $mission)
          <article class="card-x">
            <div class="cx-img">
              <span class="cx-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
              @if($mission->image)<img src="{{ $urlImage($mission->image) }}" alt="" loading="lazy" decoding="async" onerror="this.remove()">@endif
            </div>
            <div class="cx-body">
              <h3>{{ $mission->titre }}</h3>
              <p>{{ \Illuminate\Support\Str::limit($mission->description, 130) }}</p>
              <button type="button" class="cx-more" data-dialog="mission-{{ $mission->id }}">{{ txt('missions.en_savoir_plus', 'En savoir plus') }} <i class="fa fa-arrow-right" aria-hidden="true"></i></button>
            </div>
          </article>
        @endforeach
      </div>
    @elseif(count($repli))
      <div class="cards">
        @foreach($repli as $item)
          <article class="card-x">
            <div class="cx-body">
              <span class="cx-num" style="position:static;align-self:flex-start">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
              <h3>{{ $item['titre'] }}</h3>
              @if($item['texte'])<p>{{ $item['texte'] }}</p>@endif
            </div>
          </article>
        @endforeach
      </div>
    @else
      <div class="empty-box"><i class="fa fa-circle-info" aria-hidden="true"></i><h3>{{ txt('missions.vide_titre', 'Aucune mission disponible') }}</h3><p>{{ txt('missions.vide_texte', 'Les missions de la DEEP seront bientôt publiées.') }}</p></div>
    @endif
  </div>
</section>

@foreach($liste as $mission)
  <dialog class="modal modal-actu" id="mission-{{ $mission->id }}" aria-labelledby="mission-t-{{ $mission->id }}">
    <button type="button" class="modal-close" data-close aria-label="Fermer"><i class="fa fa-xmark" aria-hidden="true"></i></button>
    @if($mission->image)<div class="ma-img"><img src="{{ $urlImage($mission->image) }}" alt="" loading="lazy" onerror="this.parentNode.remove()"></div>@endif
    <div class="ma-body">
      <span class="ma-date">{{ txt('missions.mission_n', 'Mission') }} {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
      <h3 id="mission-t-{{ $mission->id }}">{{ $mission->titre }}</h3>
      <div class="ma-text" style="border-top:0;padding-top:0">{!! nl2br(e($mission->description)) !!}</div>
    </div>
  </dialog>
@endforeach
@endsection
