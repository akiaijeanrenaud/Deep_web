@extends('layouts.site')

@section('title', txt('actualites.page_meta', 'Actualités') . ' - METFPA-DEEP')

@section('content')
@php
    $date = fn($a) => ($d = $a->date_publication ?: $a->created_at) ? \Carbon\Carbon::parse($d)->locale('fr') : null;
@endphp

@include('partials.page-hero', [
    'surtitre'    => txt('actualites.surtitre', 'Restez informés'),
    'titre'       => txt('actualites.page_titre', 'Actualités'),
    'description' => txt('actualites.page_texte', 'Toute l\'actualité de la Direction des Établissements d\'Enseignement Privés : rencontres, ateliers, décisions et événements.'),
    'fil'         => [txt('page.accueil', 'Accueil') => url('/'), txt('actualites.page_titre', 'Actualités') => ''],
])

{{-- Actualité mise en avant (première page uniquement) --}}
@if($vedette && $actualites->currentPage() === 1)
@php $vd = $date($vedette); $vi = actualite_image($vedette); @endphp
<section class="block" aria-labelledby="une-titre">
  <div class="wrap">
    <div class="block-head" style="margin-bottom:22px">
      <span class="eyebrow">{{ txt('actualites.a_la_une', 'À la une') }}</span>
      <h2 class="section-title" id="une-titre" style="font-size:clamp(24px,3vw,32px)">{{ txt('actualites.derniere', 'Dernière actualité') }}</h2>
    </div>
    <article class="news-feature">
      <a class="nf-img" href="{{ route('actualites.show', $vedette->id) }}" aria-hidden="true" tabindex="-1">
        @if($vi)<img src="{{ $vi }}" alt="" decoding="async" onerror="this.remove()">@endif
      </a>
      <div class="nf-body">
        <div class="nf-meta">
          @if($vd && $vd->gt(now()->subDays(14)))<span class="tag-new">{{ txt('actualites.nouveau', 'Nouveau') }}</span>@endif
          @if($vd)<time datetime="{{ $vd->toDateString() }}"><i class="fa fa-calendar" aria-hidden="true"></i> {{ $vd->translatedFormat('j F Y') }}</time>@endif
        </div>
        <h3><a href="{{ route('actualites.show', $vedette->id) }}">{{ $vedette->titre }}</a></h3>
        @if(!empty($vedette->description))<p>{{ \Illuminate\Support\Str::limit($vedette->description, 260) }}</p>@endif
        <a href="{{ route('actualites.show', $vedette->id) }}" class="btn btn-g">{{ txt('actualites.lire_suite', 'Lire la suite') }} <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
      </div>
    </article>
  </div>
</section>
@endif

{{-- Toutes les actualités --}}
<section class="block {{ $vedette && $actualites->currentPage() === 1 ? 'alt' : '' }}" aria-labelledby="toutes-titre">
  <div class="wrap">
    <div class="block-head">
      <h2 class="section-title" id="toutes-titre">{{ txt('actualites.toutes', 'Toutes nos actualités') }}</h2>
    </div>

    @if($actualites->count() > 0)
      <div class="cards">
        @foreach($actualites as $a)
          @php $d = $date($a); $im = actualite_image($a); @endphp
          <article class="card-x">
            <div class="cx-img">
              @if($im)<img src="{{ $im }}" alt="" loading="lazy" decoding="async" onerror="this.remove()">@endif
            </div>
            <div class="cx-body">
              @if($d)<time class="doc-meta" datetime="{{ $d->toDateString() }}"><i class="fa fa-calendar" aria-hidden="true"></i>&nbsp;{{ $d->translatedFormat('j F Y') }}</time>@endif
              <h3>{{ $a->titre }}</h3>
              @if(!empty($a->description))<p>{{ \Illuminate\Support\Str::limit($a->description, 130) }}</p>@endif
              <a class="cx-more" href="{{ route('actualites.show', $a->id) }}">{{ txt('actualites.lire_suite', 'Lire la suite') }} <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
            </div>
          </article>
        @endforeach
      </div>
      <div class="pager">{{ $actualites->links() }}</div>
    @elseif(!$vedette)
      <div class="empty-box"><i class="fa fa-newspaper" aria-hidden="true"></i><h3>{{ txt('actualites.vide', 'Aucune actualité disponible pour le moment.') }}</h3></div>
    @else
      <p class="empty">{{ txt('actualites.aucune_autre', 'Aucune autre actualité pour le moment.') }}</p>
    @endif
  </div>
</section>
@endsection
