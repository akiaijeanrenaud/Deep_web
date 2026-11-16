{{-- Bandeau de page commun.
     Paramètres : $surtitre, $titre, $description (textes), $fil (tableau libellé => lien, le dernier est la page courante),
     $image (URL facultative), $actions (HTML facultatif). Les textes sont fournis par les pages via txt() : modifiables dans l'administration. --}}
<section class="page-hero{{ !empty($image) ? ' has-img' : '' }}" @if(!empty($image)) style="background-image:url('{{ $image }}')" @endif>
  <div class="wrap">
    @if(!empty($fil))
      <nav aria-label="Fil d'Ariane">
        <ol class="crumbs">
          @foreach($fil as $libelle => $lien)
            @if($loop->last)
              <li aria-current="page">{{ $libelle }}</li>
            @else
              <li><a href="{{ $lien }}">{{ $libelle }}</a></li>
            @endif
          @endforeach
        </ol>
      </nav>
    @endif
    @if(!empty($surtitre))<span class="eyebrow">{{ $surtitre }}</span>@endif
    <h1>{{ $titre }}</h1>
    @if(!empty($description))<p class="lead">{{ $description }}</p>@endif
    @if(!empty($actions))<div class="hero-actions">{!! $actions !!}</div>@endif
  </div>
</section>
