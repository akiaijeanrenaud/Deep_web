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

    // Toutes les missions sont présentées de la même façon (comme les actualités) : celles qui ont un article d'abord,
    // les plus récentes en tête. Sans article, c'est la description de la mission qui sert de texte.
    $texteMission = fn($m) => trim(strip_tags((string) ($m->article ?: $m->description)));
    $dateMission = fn($m) => ($x = $m->updated_at ?: $m->created_at) ? \Carbon\Carbon::parse($x)->locale('fr') : null;
    $ordonnees = $liste->sortByDesc(fn($m) => (trim(strip_tags((string) $m->article)) !== '' ? '1' : '0') . '|' . ($m->updated_at ?: $m->created_at))->values();
    $vedette = $ordonnees->first();
    $autresMissions = $ordonnees->slice(1)->values();
@endphp

@include('partials.page-hero', [
    'surtitre'    => txt('missions.surtitre', 'À propos'),
    'titre'       => txt('missions.titre', 'Nos missions'),
    'description' => txt('missions.sous_titre', 'Les missions et services assurés par la DEEP au service de l\'enseignement privé.'),
    'fil'         => [txt('page.accueil', 'Accueil') => url('/'), txt('missions.titre', 'Nos missions') => ''],
])

<section class="block" id="missions" aria-labelledby="missions-titre">
  <div class="wrap">
    <div class="block-head" style="margin-bottom:22px">
      <span class="eyebrow">{{ txt('missions.liste_surtitre', 'Ce que nous faisons') }}</span>
      <h2 class="section-title" id="missions-titre">{{ txt('missions.liste_titre', 'Nos différentes missions') }}</h2>
      <p class="lead">{{ txt('missions.liste_texte', 'Découvrez l\'ensemble des services et missions assurés par la DEEP, de l\'ouverture au suivi des établissements.') }}</p>
    </div>

    @if($vedette)
      @php $vd = $dateMission($vedette); @endphp
      <article class="news-feature">
        <a class="nf-img" href="{{ route('missions.article', $vedette->id) }}" aria-hidden="true" tabindex="-1">
          @if($vedette->image)<img src="{{ $urlImage($vedette->image) }}" alt="" loading="lazy" decoding="async" onerror="this.remove()">@endif
        </a>
        <div class="nf-body">
          <div class="nf-meta">
            @if($vd && $vd->gt(now()->subDays(14)))<span class="tag-new">{{ txt('missions.nouveau', 'Nouveau') }}</span>@endif
            @if($vd)<time datetime="{{ $vd->toDateString() }}"><i class="fa fa-calendar" aria-hidden="true"></i> {{ $vd->translatedFormat('j F Y') }}</time>@endif
          </div>
          <h3><a href="{{ route('missions.article', $vedette->id) }}">{{ $vedette->titre }}</a></h3>
          <p>{{ \Illuminate\Support\Str::limit($texteMission($vedette), 260) }}</p>
          <a href="{{ route('missions.article', $vedette->id) }}" class="btn btn-g">{{ txt('missions.lire_article', "Lire l'article") }} <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
        </div>
      </article>

      @if($autresMissions->isNotEmpty())
        <div class="block-head" style="margin:40px 0 20px">
          <h2 class="section-title" style="font-size:clamp(24px,3vw,32px)">{{ txt('missions.toutes_missions', 'Toutes nos missions') }}</h2>
        </div>
        <div class="cards">
          @foreach($autresMissions as $m)
            @php $d = $dateMission($m); @endphp
            <article class="card-x">
              <div class="cx-img">@if($m->image)<img src="{{ $urlImage($m->image) }}" alt="" loading="lazy" decoding="async" onerror="this.remove()">@endif</div>
              <div class="cx-body">
                @if($d)<time class="doc-meta" datetime="{{ $d->toDateString() }}"><i class="fa fa-calendar" aria-hidden="true"></i>&nbsp;{{ $d->translatedFormat('j F Y') }}</time>@endif
                <h3>{{ $m->titre }}</h3>
                <p>{{ \Illuminate\Support\Str::limit($texteMission($m), 130) }}</p>
                <a class="cx-more" href="{{ route('missions.article', $m->id) }}">{{ txt('missions.lire_article', "Lire l'article") }} <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
              </div>
            </article>
          @endforeach
        </div>
      @endif
    @elseif(count($repli))
      <div class="cards">
        @foreach($repli as $item)
          <article class="card-x">
            <div class="cx-body">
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
@endsection
