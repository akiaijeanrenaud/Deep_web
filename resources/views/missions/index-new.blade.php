@extends('layouts.app')

@section('title', 'Nos Missions - METFPA-DEEP')

@section('content')
@component('page-header', [
    'title' => 'Nos Missions',
    'subtitle' => 'Excellence Éducative',
    'description' => 'Découvrez nos missions prioritaires pour garantir l\'excellence et la qualité du système éducatif ivoirien.',
    'backgroundImage' => 'https://picsum.photos/seed/missions-header/1920/800.jpg',
    'buttons' => [
        ['text' => 'Mission Prioritaire 1', 'icon' => 'fa fa-star', 'gradient' => 'linear-gradient(135deg, var(--orange), #ff8c42)']
    ]
])
@endcomponent

<!-- ===== MISSIONS PRINCIPALES ===== -->
<section class="page-section-ptb">
  <div class="container">
    @component('section-header', [
        'label' => 'Missions',
        'title' => 'Nos Axes Stratégiques',
        'description' => 'Les missions fondamentales qui guident notre action quotidienne',
        'center' => true
    ])
    @endcomponent
    
    <div class="row">
      <div class="col-lg-4 col-md-6 mb-4">
        @component('quick-card', [
            'title' => 'Supervision & Contrôle',
            'icon' => 'fa fa-eye',
            'badge' => ['text' => 'Prioritaire', 'icon' => 'fa fa-star', 'color' => 'var(--orange)'],
            'buttonText' => 'En savoir plus',
            'buttonUrl' => '#'
        ])
        @endcomponent
      </div>
      <div class="col-lg-4 col-md-6 mb-4">
        @component('quick-card', [
            'title' => 'Agrément & Autorisation',
            'icon' => 'fa fa-certificate',
            'badge' => ['text' => 'Essentiel', 'icon' => 'fa fa-check', 'color' => 'var(--vert)'],
            'buttonText' => 'En savoir plus',
            'buttonUrl' => '#'
        ])
        @endcomponent
      </div>
      <div class="col-lg-4 col-md-6 mb-4">
        @component('quick-card', [
            'title' => 'Évaluation & Excellence',
            'icon' => 'fa fa-award',
            'badge' => ['text' => 'Qualité', 'icon' => 'fa fa-trophy', 'color' => 'var(--bleu)'],
            'buttonText' => 'En savoir plus',
            'buttonUrl' => '#'
        ])
        @endcomponent
      </div>
    </div>
  </div>
</section>

<!-- ===== STATISTIQUES MISSIONS ===== -->
<section class="black-bg page-section-ptb">
  <div class="container">
    @component('section-header', [
        'label' => 'Impact',
        'title' => 'Nos Réalisations',
        'description' => 'Chiffres clés de nos missions accomplies',
        'center' => true,
        'whiteText' => true
    ])
    @endcomponent
    
    <div class="row">
      <div class="col-lg-3 col-sm-6 sm-mb-40 text-center">
        @component('stat-card', [
            'icon' => 'fa-school',
            'value' => '250+',
            'label' => 'Établissements Suivis',
            'iconBg' => 'var(--orange-light)',
            'iconColor' => 'var(--orange)'
        ])
        @endcomponent
      </div>
      <div class="col-lg-3 col-sm-6 sm-mb-40 text-center">
        @component('stat-card', [
            'icon' => 'fa-check-circle',
            'value' => '180',
            'label' => 'Agréments Délivrés',
            'iconBg' => 'var(--vert-light)',
            'iconColor' => 'var(--vert)'
        ])
        @endcomponent
      </div>
      <div class="col-lg-3 col-sm-6 sm-mb-40 text-center">
        @component('stat-card', [
            'icon' => 'fa-clipboard-check',
            'value' => '95%',
            'label' => 'Taux de Conformité',
            'iconBg' => 'var(--bleu-light)',
            'iconColor' => 'var(--bleu)'
        ])
        @endcomponent
      </div>
      <div class="col-lg-3 col-sm-6 sm-mb-40 text-center">
        @component('stat-card', [
            'icon' => 'fa-users',
            'value' => '50K+',
            'label' => 'Élèves Bénéficiaires',
            'iconBg' => 'var(--violet-light)',
            'iconColor' => 'var(--violet)'
        ])
        @endcomponent
      </div>
    </div>
  </div>
</section>

<!-- ===== APPROCHE MÉTHODOLOGIQUE ===== -->
<section class="page-section-ptb" style="background:var(--gris-clair);">
  <div class="container">
    @component('section-header', [
        'label' => 'Méthode',
        'title' => 'Notre Approche',
        'description' => 'Une méthodologie rigoureuse pour garantir l\'excellence éducative',
        'center' => true
    ])
    @endcomponent
    
    <div class="row">
      <div class="col-lg-6 mb-4">
        <div class="quick-card-base">
          <div class="icon-wrap">
            <i class="fa fa-cogs"></i>
          </div>
          <h5>Processus Structuré</h5>
          <p>Des procédures claires et standardisées pour toutes les interventions, garantissant équité et transparence.</p>
        </div>
      </div>
      <div class="col-lg-6 mb-4">
        <div class="quick-card-base">
          <div class="icon-wrap">
            <i class="fa fa-chart-line"></i>
          </div>
          <h5>Suivi Continuel</h5>
          <p>Évaluation régulière et monitoring constant pour assurer la qualité et l'amélioration continue.</p>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection
