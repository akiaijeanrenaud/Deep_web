@extends('layouts.app')

@section('title', 'Autorisations d\'Exercer - METFPA-DEEP')

@section('content')
@component('page-header', [
    'title' => 'Autorisations d\'Exercer',
    'subtitle' => 'Services Essentiels',
    'description' => 'Procédures officielles et transparentes pour l\'autorisation d\'exercer des établissements d\'enseignement privés, garantissant qualité et conformité réglementaire.',
    'backgroundImage' => 'https://picsum.photos/seed/autorisations-procedures/1920/800.jpg',
    'buttons' => [
        ['text' => 'Procédures Officielles', 'icon' => 'fa fa-certificate', 'gradient' => 'linear-gradient(135deg, var(--orange), #ff8c42)']
    ]
])
@endcomponent

<!-- ===== TYPES D'AUTORISATIONS ===== -->
<section class="page-section-ptb">
  <div class="container">
    @component('section-header', [
        'label' => 'Services',
        'title' => 'Nos Types d\'Autorisations',
        'description' => 'Les différentes autorisations que nous délivrons pour garantir la qualité éducative',
        'center' => true
    ])
    @endcomponent
    
    <div class="row">
      <div class="col-lg-4 col-md-6 mb-4">
        @component('quick-card', [
            'title' => 'Autorisation d\'Ouverture',
            'icon' => 'fa fa-unlock',
            'badge' => ['text' => 'Essentiel', 'icon' => 'fa fa-star', 'color' => 'var(--orange)'],
            'buttonText' => 'En savoir plus',
            'buttonUrl' => '#'
        ])
        @endcomponent
      </div>
      <div class="col-lg-4 col-md-6 mb-4">
        @component('quick-card', [
            'title' => 'Agrément Pédagogique',
            'icon' => 'fa fa-graduation-cap',
            'badge' => ['text' => 'Qualité', 'icon' => 'fa fa-check', 'color' => 'var(--vert)'],
            'buttonText' => 'En savoir plus',
            'buttonUrl' => '#'
        ])
        @endcomponent
      </div>
      <div class="col-lg-4 col-md-6 mb-4">
        @component('quick-card', [
            'title' => 'Autorisation d\'Extension',
            'icon' => 'fa fa-expand',
            'badge' => ['text' => 'Croissance', 'icon' => 'fa fa-arrow-up', 'color' => 'var(--bleu)'],
            'buttonText' => 'En savoir plus',
            'buttonUrl' => '#'
        ])
        @endcomponent
      </div>
    </div>
  </div>
</section>

<!-- ===== STATISTIQUES AUTORISATIONS ===== -->
<section class="black-bg page-section-ptb">
  <div class="container">
    @component('section-header', [
        'label' => 'Impact',
        'title' => 'Nos Réalisations',
        'description' => 'Chiffres clés de nos activités d\'autorisation',
        'center' => true,
        'whiteText' => true
    ])
    @endcomponent
    
    <div class="row">
      <div class="col-lg-3 col-sm-6 sm-mb-40 text-center">
        @component('stat-card', [
            'icon' => 'fa-certificate',
            'value' => '320+',
            'label' => 'Autorisations Délivrées',
            'iconBg' => 'var(--orange-light)',
            'iconColor' => 'var(--orange)'
        ])
        @endcomponent
      </div>
      <div class="col-lg-3 col-sm-6 sm-mb-40 text-center">
        @component('stat-card', [
            'icon' => 'fa-check-circle',
            'value' => '99%',
            'label' => 'Taux de Conformité',
            'iconBg' => 'var(--vert-light)',
            'iconColor' => 'var(--vert)'
        ])
        @endcomponent
      </div>
      <div class="col-lg-3 col-sm-6 sm-mb-40 text-center">
        @component('stat-card', [
            'icon' => 'fa-clock-o',
            'value' => '15j',
            'label' => 'Délai Moyen',
            'iconBg' => 'var(--bleu-light)',
            'iconColor' => 'var(--bleu)'
        ])
        @endcomponent
      </div>
      <div class="col-lg-3 col-sm-6 sm-mb-40 text-center">
        @component('stat-card', [
            'icon' => 'fa-smile-o',
            'value' => '98%',
            'label' => 'Satisfaction',
            'iconBg' => 'var(--violet-light)',
            'iconColor' => 'var(--violet)'
        ])
        @endcomponent
      </div>
    </div>
  </div>
</section>

<!-- ===== PROCESSUS ===== -->
<section class="page-section-ptb" style="background:var(--gris-clair);">
  <div class="container">
    @component('section-header', [
        'label' => 'Processus',
        'title' => 'Notre Démarche',
        'description' => 'Une procédure simplifiée et transparente pour toutes les demandes d\'autorisation',
        'center' => true
    ])
    @endcomponent
    
    <div class="row">
      <div class="col-lg-3 col-md-6 mb-4">
        <div class="quick-card-base">
          <div class="icon-wrap">
            <i class="fa fa-file-text"></i>
          </div>
          <h5>Dépôt de Dossier</h5>
          <p>Soumission en ligne des demandes complètes avec tous les documents requis.</p>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 mb-4">
        <div class="quick-card-base">
          <div class="icon-wrap">
            <i class="fa fa-search"></i>
          </div>
          <h5>Analyse Technique</h5>
          <p>Évaluation approfondie du dossier par nos experts techniques et pédagogiques.</p>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 mb-4">
        <div class="quick-card-base">
          <div class="icon-wrap">
            <i class="fa fa-balance-scale"></i>
          </div>
          <h5>Décision Motivée</h5>
          <p>Notification détaillée avec motifs clairs et recommandations si nécessaire.</p>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 mb-4">
        <div class="quick-card-base">
          <div class="icon-wrap">
            <i class="fa fa-check-square-o"></i>
          </div>
          <h5>Suivi Post-Autorisation</h5>
          <p>Accompagnement et contrôle régulier pour garantir la conformité continue.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== ACCÈS RAPIDES ===== -->
<section class="page-section-ptb">
  <div class="container">
    @component('section-header', [
        'label' => 'Accès',
        'title' => 'Services en Ligne',
        'description' => 'Accédez rapidement à nos services d\'autorisation en ligne',
        'center' => true
    ])
    @endcomponent
    
    <div class="row">
      <div class="col-lg-6 mb-4">
        <div class="text-center p-4" style="background:#fff;border-radius:15px;box-shadow:0 5px 20px rgba(0,0,0,0.1);">
          <div class="icon-wrap" style="width:70px;height:70px;background:var(--orange-light);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
            <i class="fa fa-laptop" style="color:var(--orange);font-size:28px;"></i>
          </div>
          <h5 style="color:var(--noir-titre);margin-bottom:15px;">Portail de Dépôt</h5>
          <p style="color:#666;margin-bottom:25px;">Déposez vos demandes d\'autorisation en ligne et suivez leur traitement.</p>
          <a href="#" class="btn-orange">
            <i class="fa fa-external-link"></i> Accéder au Portail
          </a>
        </div>
      </div>
      <div class="col-lg-6 mb-4">
        <div class="text-center p-4" style="background:#fff;border-radius:15px;box-shadow:0 5px 20px rgba(0,0,0,0.1);">
          <div class="icon-wrap" style="width:70px;height:70px;background:var(--vert-light);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
            <i class="fa fa-file-pdf-o" style="color:var(--vert);font-size:28px;"></i>
          </div>
          <h5 style="color:var(--noir-titre);margin-bottom:15px;">Centre de Documentation</h5>
          <p style="color:#666;margin-bottom:25px;">Consultez tous les documents, formulaires et guides nécessaires.</p>
          <a href="{{ route('autorisations.documents') }}" class="btn-orange">
            <i class="fa fa-book"></i> Consulter les Docs
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection
