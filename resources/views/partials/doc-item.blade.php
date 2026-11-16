{{-- Ligne de document à télécharger.
     Paramètres : $titre, $description, $date, $fichier (chemin sous uploads/), $telecharger (URL de téléchargement). --}}
@php
    $fichier = trim((string) ($fichier ?? ''));
    $ext = strtolower(pathinfo($fichier, PATHINFO_EXTENSION));
    $estImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true);
    $chemin = $fichier !== '' ? public_path('uploads/' . ltrim($fichier, '/')) : null;
    $existe = $chemin && is_file($chemin);
    $taille = null;
    if ($existe) {
        $o = filesize($chemin);
        $taille = $o >= 1048576 ? number_format($o / 1048576, 1, ',', ' ') . ' Mo' : max(1, round($o / 1024)) . ' Ko';
    }
    $recent = !empty($date) && \Carbon\Carbon::parse($date)->gt(now()->subDays(7));
@endphp
<article class="doc">
  <div class="doc-ico {{ $estImage ? 'img' : ($ext === 'pdf' ? '' : 'other') }}" aria-hidden="true">
    <i class="fa-solid {{ $estImage ? 'fa-file-image' : ($ext === 'pdf' ? 'fa-file-pdf' : 'fa-file') }}"></i>
    <small>{{ $ext ? strtoupper($ext) : 'DOC' }}</small>
  </div>
  <div class="doc-body">
    <div class="doc-meta">
      @if($recent)<span class="tag-new">{{ txt('page.nouveau', 'Nouveau') }}</span>@endif
      @if(!empty($date))<time datetime="{{ \Carbon\Carbon::parse($date)->toDateString() }}"><i class="fa fa-calendar" aria-hidden="true"></i> {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}</time>@endif
      @if($taille)<span>{{ $taille }}</span>@endif
    </div>
    <h3>{{ $titre }}</h3>
    @if(!empty($description))<p>{{ \Illuminate\Support\Str::limit($description, 180) }}</p>@endif
  </div>
  <div class="doc-actions">
    @if($existe)
      @if($estImage || $ext === 'pdf')
        <a class="btn btn-l btn-sm" href="{{ url('uploads/' . implode('/', array_map('rawurlencode', explode('/', ltrim($fichier, '/'))))) }}" target="_blank" rel="noopener"><i class="fa fa-eye" aria-hidden="true"></i> {{ txt('page.consulter', 'Consulter') }}</a>
      @endif
      <a class="btn btn-o btn-sm" href="{{ $telecharger }}" download><i class="fa fa-download" aria-hidden="true"></i> {{ txt('page.telecharger', 'Télécharger') }}</a>
    @else
      <span class="badge" style="background:#EEF0EC;color:#4D5B53">{{ txt('page.fichier_indisponible', 'Fichier indisponible') }}</span>
    @endif
  </div>
</article>
