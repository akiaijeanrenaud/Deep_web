{{-- Composant réutilisable pour les quick cards --}}
@props([
    'title' => 'Titre de la carte',
    'icon' => 'fa-star',
    'code' => null,
    'location' => null,
    'contact' => null,
    'badge' => null,
    'buttonText' => 'Détails',
    'buttonUrl' => '#',
    'animate' => true
])

<div class="quick-card-component {{ $animate ? 'animate-slide-up' : '' }}">
    <div class="quick-card-base">
        <div class="icon-wrap">
            <i class="{{ $icon }}"></i>
        </div>
        <h5 class="quick-card-title">{{ $title }}</h5>
        
        @if($code)
            <p class="quick-card-code">
                <i class="fa fa-hashtag"></i> {{ $code }}
            </p>
        @endif
        
        @if($location)
            <p class="quick-card-meta">
                <i class="fa fa-map-marker-alt" style="color:var(--orange);margin-right:5px;"></i>
                {{ $location }}
            </p>
        @endif
        
        @if($contact)
            <p class="quick-card-meta">
                <i class="fa fa-phone" style="color:var(--vert);margin-right:5px;"></i>
                {{ $contact }}
            </p>
        @endif
        
        @if($badge)
            <div class="quick-card-badge-wrap">
                <span class="badge quick-card-badge" style="background:{{ $badge['color'] ?? 'var(--vert)' }};color:#fff;padding:4px 8px;font-size:10px;font-weight:600;">
                    <i class="{{ $badge['icon'] }}"></i> {{ $badge['text'] }}
                </span>
            </div>
        @endif
        
        <div class="quick-card-actions">
            <a href="{{ $buttonUrl }}" class="btn-orange quick-card-btn">
                <i class="fa fa-eye"></i> {{ $buttonText }}
            </a>
        </div>
    </div>
</div>
