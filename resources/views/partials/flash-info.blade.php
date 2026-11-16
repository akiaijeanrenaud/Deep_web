{{-- Bandeau « Flash info » commun à toutes les pages (même présentation que la page d'accueil).
     Données : $flashInfos (table « communique », flash_info = 1). Un clic télécharge le fichier joint.
     Autonome : styles et icônes intégrés, sans dépendre d'une bibliothèque d'icônes ni de la feuille de style de la page. --}}
@if(isset($flashInfos) && $flashInfos && $flashInfos->count() > 0)
@once
<style>
  .fi { background: #fff; border-bottom: 1px solid #DDE3DC; font-family: 'Source Sans 3', system-ui, -apple-system, 'Segoe UI', sans-serif; font-size: 14px; line-height: 1.4; color: #14201A; position: relative; z-index: 10; }
  .fi, .fi * { box-sizing: border-box; }
  .fi-in { max-width: 1200px; margin: 0 auto; padding: 0 24px; min-height: 48px; display: flex; align-items: center; gap: 14px; }
  .fi-badge { flex: none; display: inline-flex; align-items: center; gap: 6px; background: #FF8000; color: #1A1208; font-weight: 800; font-size: 12px; letter-spacing: .08em; text-transform: uppercase; padding: 5px 10px; border-radius: 6px; }
  .fi-badge svg { width: 12px; height: 12px; fill: currentColor; }
  .fi-items { flex: 1; min-width: 0; display: flex; align-items: center; gap: 8px 28px; overflow-x: auto; scrollbar-width: none; -webkit-overflow-scrolling: touch; padding: 4px 0; }
  .fi-items::-webkit-scrollbar { display: none; }
  .fi-item { flex: none; white-space: nowrap; display: inline-flex; align-items: center; gap: 8px; font-weight: 600; color: #14201A; text-decoration: none; }
  .fi-item svg { width: 15px; height: 15px; fill: #14663B; flex: none; }
  a.fi-item:hover { color: #14663B; text-decoration: underline; }
  a.fi-item:focus-visible, .fi-close:focus-visible { outline: 3px solid #FF8000; outline-offset: 2px; }
  .fi-close { flex: none; width: 36px; height: 36px; border: 0; border-radius: 9px; background: transparent; color: #4D5B53; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; padding: 0; }
  .fi-close svg { width: 14px; height: 14px; fill: currentColor; }
  .fi-close:hover { background: #E4F1E9; color: #0B3B24; }
  @media (max-width: 640px) { .fi-in { padding: 0 14px; gap: 10px; min-height: 44px; } .fi-badge { padding: 4px 8px; } }
</style>
@endonce
<div class="fi" id="flashInfo" role="region" aria-label="Flash info">
  <div class="fi-in">
    <span class="fi-badge"><svg viewBox="0 0 448 512" aria-hidden="true"><path d="M349.4 44.6c5.9-13.7 1.5-29.7-10.6-38.5s-28.6-8-39.9 1.8l-256 224c-10 8.8-13.6 22.9-8.9 35.3S50.7 288 64 288h111.5L98.6 467.4c-5.9 13.7-1.5 29.7 10.6 38.5s28.6 8 39.9-1.8l256-224c10-8.8 13.6-22.9 8.9-35.3s-16.6-20.7-30-20.7H272.5z"/></svg>{{ function_exists('txt') ? txt('flash.badge', 'Flash info') : 'Flash info' }}</span>
    <div class="fi-items">
      @foreach($flashInfos as $flash)
        @php
          $ext = strtolower(pathinfo((string) $flash->fichier, PATHINFO_EXTENSION));
          $estImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'bmp', 'avif'], true);
        @endphp
        @if($flash->fichier)
          <a class="fi-item" href="{{ route('communiques.telecharger', $flash->id) }}" download title="Télécharger : {{ $flash->titre }}">
            @if($estImage)
              <svg viewBox="0 0 512 512" aria-hidden="true"><path d="M64 32C28.7 32 0 60.7 0 96v320c0 35.3 28.7 64 64 64h384c35.3 0 64-28.7 64-64V96c0-35.3-28.7-64-64-64zm64 112a48 48 0 1 1 0 96 48 48 0 1 1 0-96m-16 288 96-128 56 72 72-104 112 160z"/></svg>
            @else
              <svg viewBox="0 0 384 512" aria-hidden="true"><path d="M64 0C28.7 0 0 28.7 0 64v384c0 35.3 28.7 64 64 64h256c35.3 0 64-28.7 64-64V160H256c-17.7 0-32-14.3-32-32V0zm192 0v128h128z"/></svg>
            @endif
            <span>{{ $flash->titre }}</span>
          </a>
        @else
          <span class="fi-item">
            <svg viewBox="0 0 512 512" aria-hidden="true"><path d="M256 512a256 256 0 1 0 0-512 256 256 0 1 0 0 512m-32-352a32 32 0 1 1 64 0 32 32 0 1 1-64 0m-8 64h48c13.3 0 24 10.7 24 24v88h8c13.3 0 24 10.7 24 24s-10.7 24-24 24h-80c-13.3 0-24-10.7-24-24s10.7-24 24-24h24v-64h-24c-13.3 0-24-10.7-24-24s10.7-24 24-24"/></svg>
            <span>{{ $flash->titre }}</span>
          </span>
        @endif
      @endforeach
    </div>
    <button type="button" class="fi-close" id="flashInfoClose" aria-label="Fermer le flash info"><svg viewBox="0 0 384 512" aria-hidden="true"><path d="M342.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L192 210.7 86.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L146.7 256 41.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192 301.3l105.4 105.3c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L237.3 256z"/></svg></button>
  </div>
</div>
<script>
  (function () {
    var b = document.getElementById('flashInfoClose');
    if (b) b.addEventListener('click', function () { var f = document.getElementById('flashInfo'); if (f) f.remove(); });
  })();
</script>
@endif
