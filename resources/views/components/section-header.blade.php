{{-- Composant réutilisable pour les headers de sections --}}
@props([
    'label' => 'Label de la section',
    'title' => 'Titre de la section',
    'description' => null,
    'center' => false,
    'compact' => false,
    'whiteText' => false
])

<div class="section-header-component">
    <div class="section-title {{ $center ? 'center' : '' }}" style="margin-bottom: {{ $compact ? '25px' : '40px' }};">
        @if($label)
            <span style="color:{{ $whiteText ? 'rgb(255, 255, 255)' : 'var(--orange)' }};font-size:12px;letter-spacing:2px;text-transform:uppercase;font-weight:700;">{{ $label }}</span>
        @endif
        <h2 style="font-size: {{ $compact ? '22px' : '28px' }};font-weight:800;margin:10px 0 0;color: {{ $whiteText ? '#fff' : 'var(--noir-titre)' }};">{{ $title }}</h2>
        <div style="width:80px;height:4px;background:linear-gradient(90deg, var(--orange), var(--vert));margin:15px auto 0;border-radius:2px;"></div>
        @if($description)
            <p style="color:#666;font-size:14px;line-height:1.6;">{{ $description }}</p>
        @endif
    </div>
</div>
