{{-- Composant réutilisable pour les headers de pages --}}
@props([
    'title' => 'Titre de la page',
    'subtitle' => 'Sous-titre',
    'description' => 'Description de la page',
    'backgroundImage' => null,
    'overlayOpacity' => '70',
    'showButtons' => true,
    'buttons' => []
])

<div class="page-header-component">
    <section style="position:relative; overflow:hidden;">
        @if($backgroundImage)
            <div class="slider-parallax typer-banner business bg-overlay-black-{{ $overlayOpacity }} jarallax"
                 data-speed="0.6"
                 data-img-src="{{ $backgroundImage }}"
                 style="min-height:600px;">
        @else
            <div class="page-section-ptb bg-overlay-black-{{ $overlayOpacity }}" style="min-height:400px;">
        @endif
                
                <div class="container">
                    <div class="row justify-content-center align-items-center" style="min-height:600px;">
                        <div class="col-lg-12 text-center position-relative" style="z-index:10;">
                            <div class="carousel-content-wrapper" style="display:inline-block;max-width:900px;">
                                @if($subtitle)
                                    <small style="color:var(--orange);letter-spacing:4px;text-transform:uppercase;font-size:12px;font-weight:700;display:block;margin-bottom:15px;">{{ $subtitle }}</small>
                                @endif
                                
                                <h1 class="text-white fw-6" style="font-size:38px;margin:0 0 20px;text-shadow:3px 3px 6px rgba(0,0,0,0.4);line-height:1.3;">{{ $title }}</h1>
                                
                                @if($description)
                                    <p class="text-white" style="opacity:0.9;max-width:600px;margin:20px auto 0;font-size:16px;line-height:1.7;font-weight:300;">
                                        {{ $description }}
                                    </p>
                                @endif
                                
                                @if($showButtons && count($buttons) > 0)
                                    <div style="margin-top:35px;">
                                        @foreach($buttons as $button)
                                            <span style="background:{{ $button['gradient'] ?? 'linear-gradient(135deg, var(--orange), #ff8c42)' }};color:#fff;padding:15px 35px;border-radius:35px;font-weight:600;font-size:15px;box-shadow:0 10px 30px rgba(255,128,0,0.4);display:inline-block;transition:all 0.3s ease;margin:0 10px;">
                                                <i class="{{ $button['icon'] }}"></i> {{ $button['text'] }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </section>
</div>

<style>
.page-header-component .carousel-content-wrapper {
    animation: slideInFromBottom 0.8s ease-out;
}

.page-header-component span:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 35px rgba(255,128,0,0.5);
}
</style>
