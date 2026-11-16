@extends('layouts.app')

@section('title', 'Organisation de la DEEP - METFPA-DEEP')

@section('content')
@component('page-header', [
    'title' => 'Organisation de la DEEP',
    'subtitle' => 'Structure Organisationnelle',
    'description' => 'Découvrez l\'organisation structurée de la Direction des Établissements d\'Enseignement Privés pour un service optimal.',
    'backgroundImage' => 'https://picsum.photos/seed/organisation-structure/1920/800.jpg',
    'buttons' => [
        ['text' => 'Direction Stratégique', 'icon' => 'fa fa-building', 'gradient' => 'linear-gradient(135deg, var(--orange), #ff8c42)']
    ]
])
@endcomponent

<!-- ===== SERVICES PRINCIPAUX ===== -->
<section class="page-section-ptb">
  <div class="container">
    @component('section-header', [
        'label' => 'Services',
        'title' => 'Nos Pôles d\'Expertise',
        'description' => 'Une organisation structurée autour de pôles spécialisés pour une efficacité optimale',
        'center' => true
    ])
    @endcomponent
    
    <div class="row">
      <div class="col-lg-3 col-md-6 mb-4">
        @component('quick-card', [
            'title' => 'Direction Stratégique',
            'icon' => 'fa fa-sitemap',
            'badge' => ['text' => 'Direction', 'icon' => 'fa fa-star', 'color' => 'var(--orange)'],
            'buttonText' => 'En savoir plus',
            'buttonUrl' => '#'
        ])
        @endcomponent
      </div>
      <div class="col-lg-3 col-md-6 mb-4">
        @component('quick-card', [
            'title' => 'Pilier Administratif',
            'icon' => 'fa fa-cogs',
            'badge' => ['text' => 'Support', 'icon' => 'fa fa-check', 'color' => 'var(--vert)'],
            'buttonText' => 'En savoir plus',
            'buttonUrl' => '#'
        ])
        @endcomponent
      </div>
      <div class="col-lg-3 col-md-6 mb-4">
        @component('quick-card', [
            'title' => 'Cellule d\'Expertise',
            'icon' => 'fa fa-graduation-cap',
            'badge' => ['text' => 'Pédagogie', 'icon' => 'fa fa-book', 'color' => 'var(--bleu)'],
            'buttonText' => 'En savoir plus',
            'buttonUrl' => '#'
        ])
        @endcomponent
      </div>
      <div class="col-lg-3 col-md-6 mb-4">
        @component('quick-card', [
            'title' => 'Garde-fou Juridique',
            'icon' => 'fa fa-gavel',
            'badge' => ['text' => 'Conformité', 'icon' => 'fa fa-shield', 'color' => 'var(--violet)'],
            'buttonText' => 'En savoir plus',
            'buttonUrl' => '#'
        ])
        @endcomponent
      </div>
    </div>
  </div>
</section>

<!-- ===== ORGANIGRAMME ===== -->
<section class="black-bg page-section-ptb">
  <div class="container">
    @component('section-header', [
        'label' => 'Structure',
        'title' => 'Organigramme Fonctionnel',
        'description' => 'Notre organisation hiérarchique pour une coordination efficace',
        'center' => true,
        'whiteText' => true
    ])
    @endcomponent
    
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="text-center p-5" style="background:rgba(255,255,255,0.1);border-radius:15px;border:1px solid rgba(255,255,255,0.2);">
          <div class="icon-wrap" style="width:100px;height:100px;background:var(--orange-light);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 30px;">
            <i class="fa fa-sitemap" style="color:var(--orange);font-size:40px;"></i>
          </div>
          <h4 style="color:#fff;margin-bottom:20px;">Direction Générale</h4>
          <p style="color:rgba(255,255,255,0.8);margin-bottom:30px;">Coordination stratégique supervisant l\'ensemble des pôles opérationnels avec une vision claire et une gouvernance transparente.</p>
          
          <div class="row">
            <div class="col-md-3 mb-3">
              <div style="background:rgba(255,255,255,0.05);padding:15px;border-radius:10px;">
                <i class="fa fa-users" style="color:var(--orange);font-size:24px;margin-bottom:10px;"></i>
                <h6 style="color:#fff;">Pôle Administratif</h6>
              </div>
            </div>
            <div class="col-md-3 mb-3">
              <div style="background:rgba(255,255,255,0.05);padding:15px;border-radius:10px;">
                <i class="fa fa-graduation-cap" style="color:var(--vert);font-size:24px;margin-bottom:10px;"></i>
                <h6 style="color:#fff;">Pôle Pédagogique</h6>
              </div>
            </div>
            <div class="col-md-3 mb-3">
              <div style="background:rgba(255,255,255,0.05);padding:15px;border-radius:10px;">
                <i class="fa fa-gavel" style="color:var(--bleu);font-size:24px;margin-bottom:10px;"></i>
                <h6 style="color:#fff;">Pôle Juridique</h6>
              </div>
            </div>
            <div class="col-md-3 mb-3">
              <div style="background:rgba(255,255,255,0.05);padding:15px;border-radius:10px;">
                <i class="fa fa-comments" style="color:var(--violet);font-size:24px;margin-bottom:10px;"></i>
                <h6 style="color:#fff;">Pôle Communication</h6>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== EFFECTIFS ===== -->
<section class="page-section-ptb" style="background:var(--gris-clair);">
  <div class="container">
    @component('section-header', [
        'label' => 'Résultats',
        'title' => 'Nos Effectifs',
        'description' => 'Les chiffres clés de notre organisation',
        'center' => true
    ])
    @endcomponent
    
    <div class="row">
      <div class="col-lg-3 col-sm-6 mb-4">
        @component('stat-card', [
            'icon' => 'fa-users',
            'value' => '150+',
            'label' => 'Agents Administratifs',
            'iconBg' => 'var(--orange-light)',
            'iconColor' => 'var(--orange)'
        ])
        @endcomponent
      </div>
      <div class="col-lg-3 col-sm-6 mb-4">
        @component('stat-card', [
            'icon' => 'fa-graduation-cap',
            'value' => '45',
            'label' => 'Experts Pédagogiques',
            'iconBg' => 'var(--vert-light)',
            'iconColor' => 'var(--vert)'
        ])
        @endcomponent
      </div>
      <div class="col-lg-3 col-sm-6 mb-4">
        @component('stat-card', [
            'icon' => 'fa-gavel',
            'value' => '12',
            'label' => 'Juristes Conseillers',
            'iconBg' => 'var(--bleu-light)',
            'iconColor' => 'var(--bleu)'
        ])
        @endcomponent
      </div>
      <div class="col-lg-3 col-sm-6 mb-4">
        @component('stat-card', [
            'icon' => 'fa-comments',
            'value' => '8',
            'label' => 'Chargés de Communication',
            'iconBg' => 'var(--violet-light)',
            'iconColor' => 'var(--violet)'
        ])
        @endcomponent
      </div>
    </div>
  </div>
</section>

@endsection
