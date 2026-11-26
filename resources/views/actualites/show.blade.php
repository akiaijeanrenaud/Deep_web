@extends('layouts.site')

@section('title', $actualite->titre . ' - ' . txt('actualites.page_titre', 'Actualités') . ' - METFPA-DEEP')
@section('description', \Illuminate\Support\Str::limit(strip_tags((string) $actualite->description), 160))

@section('content')
@php
    $d = ($x = $actualite->date_publication ?: $actualite->created_at) ? \Carbon\Carbon::parse($x)->locale('fr') : null;
    $image = actualite_image($actualite);
@endphp

@include('partials.page-hero', [
    'surtitre'    => txt('actualites.page_titre', 'Actualités'),
    'titre'       => $actualite->titre,
    'description' => null,
    'image'       => null,
    'fil'         => [txt('page.accueil', 'Accueil') => url('/'), txt('actualites.page_titre', 'Actualités') => route('actualites.index'), \Illuminate\Support\Str::limit($actualite->titre, 50) => ''],
])

<section class="block">
  <div class="wrap article-layout">
    <article class="article">
      @if($image)
        <figure class="article-img"><img src="{{ $image }}" alt="{{ $actualite->titre }}" decoding="async" onerror="this.parentNode.remove()"></figure>
      @endif
      <div class="doc-meta" style="margin:18px 0 10px">
        @if($d)<time datetime="{{ $d->toDateString() }}"><i class="fa fa-calendar" aria-hidden="true"></i> {{ $d->translatedFormat('j F Y') }}</time>@endif
        <span><i class="fa fa-newspaper" aria-hidden="true"></i> {{ txt('actualites.categorie', 'Actualités') }}</span>
      </div>
      @if(!empty($actualite->description))<p class="article-lead">{{ $actualite->description }}</p>@endif
      @if(!empty($actualite->contenu))
        <div class="prose" style="max-width:none">{!! nl2br(e($actualite->contenu)) !!}</div>
      @endif
      <div style="margin-top:30px"><a class="btn btn-l" href="{{ route('actualites.index') }}"><i class="fa fa-arrow-left" aria-hidden="true"></i> {{ txt('actualites.retour', 'Retour aux actualités') }}</a></div>
    </article>

    @if($autres->isNotEmpty())
      <aside class="article-side" aria-label="{{ txt('actualites.autres', 'Autres actualités') }}">
        <h2>{{ txt('actualites.autres', 'Autres actualités') }}</h2>
        <ul class="side-list">
          @foreach($autres as $a)
            @php $im = actualite_image($a); $da = ($y = $a->date_publication ?: $a->created_at) ? \Carbon\Carbon::parse($y)->locale('fr') : null; @endphp
            <li>
              <a href="{{ route('actualites.show', $a->id) }}">
                <span class="side-thumb">@if($im)<img src="{{ $im }}" alt="" loading="lazy" onerror="this.remove()">@endif</span>
                <span class="side-txt"><strong>{{ \Illuminate\Support\Str::limit($a->titre, 80) }}</strong>@if($da)<small>{{ $da->translatedFormat('j M Y') }}</small>@endif</span>
              </a>
            </li>
          @endforeach
        </ul>
        <a class="btn btn-o btn-sm" href="{{ route('actualites.index') }}">{{ txt('actualites.voir_toutes', 'Voir toutes les actualités') }}</a>
      </aside>
    @endif
  </div>
</section>
@endsection
