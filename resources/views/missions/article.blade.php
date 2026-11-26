@extends('layouts.site')

@section('title', $mission->titre . ' - ' . txt('missions.titre', 'Nos missions') . ' - METFPA-DEEP')
@section('description', \Illuminate\Support\Str::limit(trim(strip_tags((string) ($mission->description ?: $mission->article))), 160))

@section('content')
@php
    $urlImage = fn($f) => url('uploads/' . implode('/', array_map('rawurlencode', explode('/', ltrim((string) $f, '/')))));
    $d = ($x = $mission->updated_at ?: $mission->created_at) ? \Carbon\Carbon::parse($x)->locale('fr') : null;
    $aArticle = trim(strip_tags((string) $mission->article)) !== '';
@endphp

@include('partials.page-hero', [
    'surtitre'    => txt('missions.surtitre_page', 'Nos missions'),
    'titre'       => $mission->titre,
    'description' => null,
    'image'       => null,
    'fil'         => [txt('page.accueil', 'Accueil') => url('/'), txt('missions.titre', 'Nos missions') => route('missions.index'), \Illuminate\Support\Str::limit($mission->titre, 50) => ''],
])

<section class="block">
  <div class="wrap article-layout" @if($autres->isEmpty()) style="grid-template-columns: minmax(0, 860px); justify-content: center" @endif>
    <article class="article">
      @if($mission->image)
        <figure class="article-img"><img src="{{ $urlImage($mission->image) }}" alt="{{ $mission->titre }}" decoding="async" onerror="this.parentNode.remove()"></figure>
      @endif
      <div class="doc-meta" style="margin:18px 0 10px">
        @if($d)<time datetime="{{ $d->toDateString() }}"><i class="fa fa-calendar" aria-hidden="true"></i> {{ $d->translatedFormat('j F Y') }}</time>@endif
        <span><i class="fa fa-bullseye" aria-hidden="true"></i> {{ txt('missions.categorie_article', 'Nos missions') }}</span>
      </div>
      @if($aArticle)
        @if(!empty($mission->description))<p class="article-lead">{{ $mission->description }}</p>@endif
        <div class="prose" style="max-width:none">{!! nl2br(e($mission->article)) !!}</div>
      @else
        <div class="prose" style="max-width:none">{!! nl2br(e($mission->description)) !!}</div>
      @endif
      <div style="margin-top:30px"><a class="btn btn-l" href="{{ route('missions.index') }}"><i class="fa fa-arrow-left" aria-hidden="true"></i> {{ txt('missions.retour', 'Retour aux missions') }}</a></div>
    </article>

    @if($autres->isNotEmpty())
      <aside class="article-side" aria-label="{{ txt('missions.autres_missions', 'Autres missions') }}">
        <h2>{{ txt('missions.autres_missions', 'Autres missions') }}</h2>
        <ul class="side-list">
          @foreach($autres as $a)
            @php $da = ($y = $a->updated_at ?: $a->created_at) ? \Carbon\Carbon::parse($y)->locale('fr') : null; @endphp
            <li>
              <a href="{{ route('missions.article', $a->id) }}">
                <span class="side-thumb">@if($a->image)<img src="{{ $urlImage($a->image) }}" alt="" loading="lazy" onerror="this.remove()">@endif</span>
                <span class="side-txt"><strong>{{ \Illuminate\Support\Str::limit($a->titre, 80) }}</strong>@if($da)<small>{{ $da->translatedFormat('j M Y') }}</small>@endif</span>
              </a>
            </li>
          @endforeach
        </ul>
        <a class="btn btn-o btn-sm" href="{{ route('missions.index') }}#missions">{{ txt('missions.voir_missions', 'Voir toutes les missions') }}</a>
      </aside>
    @endif
  </div>
</section>
@endsection
