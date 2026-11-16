@extends('layouts.app')

@section('title', 'Classement des Établissements - METFPA-DEEP')

@section('content')
@component('page-header', [
    'title' => 'Classement des Établissements',
    'subtitle' => 'Distinction Suprême',
    'description' => 'Classement officiel et transparent des établissements d\'enseignement privés, basé sur des critères rigoureux d\'évaluation pour reconnaître véritablement l\'excellence.',
    'backgroundImage' => 'https://picsum.photos/seed/classement-excellence/1920/800.jpg',
    'buttons' => [
        ['text' => 'Meilleurs Performances', 'icon' => 'fa fa-trophy', 'gradient' => 'linear-gradient(135deg, var(--orange), #ff8c42)']
    ]
])
@endcomponent

<!-- ===== STATISTIQUES CLASSEMENT ===== -->
<section class="black-bg page-section-ptb">
  <div class="container">
    @component('section-header', [
        'label' => 'Nos Résultats',
        'title' => 'Classement Annuel',
        'description' => 'Les établissements les plus performants selon nos critères d\'évaluation rigoureux',
        'center' => true,
        'whiteText' => true
    ])
    @endcomponent
    
    <div class="row">
      <div class="col-lg-3 col-sm-6 sm-mb-40 text-center">
        @component('stat-card', [
            'icon' => 'fa-trophy',
            'value' => '250+',
            'label' => 'Établissements Évalués',
            'iconBg' => 'var(--orange-light)',
            'iconColor' => 'var(--orange)'
        ])
        @endcomponent
      </div>
      <div class="col-lg-3 col-sm-6 sm-mb-40 text-center">
        @component('stat-card', [
            'icon' => 'fa-star',
            'value' => '95%',
            'label' => 'Taux de Réussite',
            'iconBg' => 'var(--vert-light)',
            'iconColor' => 'var(--vert)'
        ])
        @endcomponent
      </div>
      <div class="col-lg-3 col-sm-6 sm-mb-40 text-center">
        @component('stat-card', [
            'icon' => 'fa-award',
            'value' => '50',
            'label' => 'Distinctions Octroyées',
            'iconBg' => 'var(--bleu-light)',
            'iconColor' => 'var(--bleu)'
        ])
        @endcomponent
      </div>
      <div class="col-lg-3 col-sm-6 sm-mb-40 text-center">
        @component('stat-card', [
            'icon' => 'fa-chart-line',
            'value' => 'A+',
            'label' => 'Note Moyenne',
            'iconBg' => 'var(--violet-light)',
            'iconColor' => 'var(--violet)'
        ])
        @endcomponent
      </div>
    </div>
  </div>
</section>

<!-- ===== MÉTHODOLOGIE ===== -->
<section class="page-section-ptb">
  <div class="container">
    @component('section-header', [
        'label' => 'Processus',
        'title' => 'Méthodologie d\'Évaluation',
        'description' => 'Notre approche transparente et rigoureuse pour garantir l\'équité et l\'excellence',
        'center' => true
    ])
    @endcomponent
    
    <div class="row">
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="quick-card-base">
          <div class="icon-wrap">
            <i class="fa fa-search"></i>
          </div>
          <h5>Évaluation Complète</h5>
          <p>Analyse approfondie de tous les aspects pédagogiques, administratifs et infrastructurels des établissements.</p>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="quick-card-base">
          <div class="icon-wrap">
            <i class="fa fa-balance-scale"></i>
          </div>
          <h5>Critères Objectifs</h5>
          <p>Standards clairs et mesurables appliqués uniformément à tous les établissements évalués.</p>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="quick-card-base">
          <div class="icon-wrap">
            <i class="fa fa-users"></i>
          </div>
          <h5>Commission Expert</h5>
          <p>Évaluateurs qualifiés et indépendants garantissant l'objectivité et la rigueur du processus.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== TÉLÉCHARGEMENT ===== -->
<section class="page-section-ptb" style="background:var(--gris-clair);">
  <div class="container">
    @component('section-header', [
        'label' => 'Documents',
        'title' => 'Classements Disponibles',
        'description' => 'Téléchargez les classements détaillés par année et par catégorie',
        'center' => true
    ])
    @endcomponent
    
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="text-center p-4" style="background:#fff;border-radius:15px;box-shadow:0 5px 20px rgba(0,0,0,0.1);">
          <div class="icon-wrap" style="width:80px;height:80px;background:var(--orange-light);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
            <i class="fa fa-download" style="color:var(--orange);font-size:32px;"></i>
          </div>
          <h4 style="color:var(--noir-titre);margin-bottom:15px;">Classement Complet 2024</h4>
          <p style="color:#666;margin-bottom:25px;">Le classement officiel complet avec tous les établissements évalués et leurs performances détaillées.</p>
          <a href="#" class="btn-orange">
            <i class="fa fa-file-pdf-o"></i> Télécharger le PDF
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection
