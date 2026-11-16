{{-- Icônes Facebook, YouTube et TikTok du pied de page.
     Les liens viennent de l'administration : Page d'accueil > Réseaux sociaux (table « reseaux_sociaux »).
     Une icône n'est affichée que si un lien http(s) a été saisi.
     Paramètres : $classe (classe CSS des liens), $mode ('a' par défaut ou 'li'). --}}
@php
    $classe = $classe ?? '';
    $mode   = $mode ?? 'a';
    $reseaux = collect($reseaux_sociaux ?? [])->filter(function ($r) {
        return preg_match('~^https?://~i', trim((string) $r->lien));
    });
    $definitions = [
        'facebook' => ['Facebook', 'fab fa-facebook-f'],
        'youtube'  => ['YouTube',  'fab fa-youtube'],
        'tiktok'   => ['TikTok',   'fab fa-tiktok'],
    ];
@endphp
@foreach($definitions as $cle => $def)
    @php $r = $reseaux->first(function ($x) use ($cle) { return str_contains(strtolower((string) $x->plateforme), $cle); }); @endphp
    @if($r)
        @if($mode === 'li')
            <li class="social-{{ $cle }}"><a href="{{ trim($r->lien) }}" target="_blank" rel="noopener noreferrer" title="{{ $def[0] }}" aria-label="{{ $def[0] }}"><i class="{{ $def[1] }}" aria-hidden="true"></i></a></li>
        @else
            <a href="{{ trim($r->lien) }}" @if($classe) class="{{ $classe }}" @endif target="_blank" rel="noopener noreferrer" title="{{ $def[0] }}" aria-label="{{ $def[0] }}"><i class="{{ $def[1] }}" aria-hidden="true"></i></a>
        @endif
    @endif
@endforeach
