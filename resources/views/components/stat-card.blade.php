{{-- Composant réutilisable pour les cartes statistiques --}}
@props([
    'icon' => 'fa-star',
    'value' => '100',
    'label' => 'Statistique',
    'iconBg' => 'var(--vert-light)',
    'iconColor' => 'var(--vert)',
    'animate' => true
])

<div class="stat-card-component {{ $animate ? 'animate-slide-up' : '' }}">
    <div class="stat-card-base">
        <div class="icon-wrap" style="width:70px;height:70px;background:{{ $iconBg }};border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;transition:all 0.3s ease;">
            <i class="{{ $icon }}" style="color:{{ $iconColor }};font-size:32px;"></i>
        </div>
        <h3 style="color:var(--noir-titre);font-size:36px;font-weight:800;margin:0 0 8px;">{{ $value }}</h3>
        <p style="color:#666;font-size:14px;margin:0;">{{ $label }}</p>
    </div>
</div>

<style>
.stat-card-component .stat-card-base:hover .icon-wrap {
    transform: scale(1.1);
}
</style>
