@extends('layouts.site')

@section('title', txt('organisation.meta_titre', 'Organisation de la DEEP') . ' - METFPA-DEEP')

@section('content')
@php
    // Présentation saisie dans l'administration (Page d'accueil > Organisation)
    $org = $organisationDB ?? null;
    $urlImage = fn($f) => url('uploads/' . implode('/', array_map('rawurlencode', explode('/', ltrim((string) $f, '/')))));

    $drs = collect($directions_regionales ?? []);
@endphp

@include('partials.page-hero', [
    'surtitre'    => txt('organisation.surtitre', 'À propos'),
    'titre'       => $org->titre ?? txt('organisation.titre', 'Organisation de la DEEP'),
    'description' => $org->sous_titre ?? txt('organisation.sous_titre', 'Une structure au service de l\'enseignement privé'),
    'fil'         => [txt('page.accueil', 'Accueil') => url('/'), txt('organisation.titre', 'Organisation de la DEEP') => ''],
])

{{-- Présentation --}}
<section class="block" aria-labelledby="org-vision">
  <div class="wrap org-intro">
    <div>
      <span class="eyebrow">{{ txt('organisation.vision_surtitre', 'Notre vision') }}</span>
      <h2 class="section-title" id="org-vision" style="margin:10px 0 18px">{{ txt('organisation.vision_titre', 'Piloter l\'excellence de l\'enseignement technique privé') }}</h2>
      <div class="prose">
        @if($org && $org->text_instit)
          <p>{!! nl2br(e($org->text_instit)) !!}</p>
        @else
          <p>{{ txt('organisation.vision_texte1', 'La Direction des Établissements d\'Enseignement Privés (DEEP), sous la tutelle du METFPA, assure la régulation et la promotion de la formation professionnelle privée en Côte d\'Ivoire.') }}</p>
        @endif
        <p>{{ txt('organisation.vision_texte2', 'À travers la digitalisation de nos services et un accompagnement constant des promoteurs, nous œuvrons pour que chaque établissement privé devienne un véritable pôle de compétences au service de l\'emploi.') }}</p>
      </div>
    </div>
    <div class="org-photo">
      @if($org && $org->image)<img src="{{ $urlImage($org->image) }}" alt="{{ $org->titre ?? '' }}" loading="lazy" decoding="async" onerror="this.remove()">@endif
    </div>
  </div>
</section>

{{-- Directions régionales --}}
@if($drs->isNotEmpty())
<section class="block alt" aria-labelledby="org-dr">
  <div class="wrap">
    <div class="block-head">
      <span class="eyebrow">{{ txt('organisation.dr_surtitre', 'Sur tout le territoire') }}</span>
      <h2 class="section-title" id="org-dr">{{ txt('organisation.dr_titre', 'Les directions régionales') }}</h2>
      <p class="lead">{{ txt('organisation.dr_texte', 'Des relais régionaux pour accompagner les établissements privés au quotidien.') }}</p>
    </div>
    <div class="cards">
      @foreach($drs->take(9) as $dr)
        <article class="card-x" style="cursor:default">
          <div class="cx-body">
            <span class="badge" style="align-self:flex-start">{{ $dr->chef_lieu ?: '—' }}</span>
            <h3>{{ $dr->libelle ?: $dr->nom_et_prenom }}</h3>
            @if($dr->libelle && $dr->nom_et_prenom)<p>{{ $dr->nom_et_prenom }}</p>@endif
            <div class="meta">
              @if($dr->contact)<span><i class="fa fa-phone" aria-hidden="true"></i><a href="tel:{{ preg_replace('/[^\d+]/', '', $dr->contact) }}">{{ $dr->contact }}</a></span>@endif
              @if($dr->email)<span><i class="fa fa-envelope" aria-hidden="true"></i><a href="mailto:{{ $dr->email }}">{{ $dr->email }}</a></span>@endif
            </div>
          </div>
        </article>
      @endforeach
    </div>
    <div style="margin-top:28px"><a class="btn btn-o" href="{{ route('annuaire.liste-dr') }}">{{ txt('organisation.dr_bouton', 'Voir toutes les directions régionales') }} <i class="fa fa-arrow-right" aria-hidden="true"></i></a></div>
  </div>
</section>
@endif
@endsection
