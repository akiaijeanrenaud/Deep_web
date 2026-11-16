@extends('layouts.app')

@section('title', 'Accueil - METFPA-DEEP')

@section('content')
@component('page-header', [
    'title' => 'Direction des Établissements d\'Enseignement Privés',
    'subtitle' => 'Excellence Éducative',
    'description' => 'Garantir la qualité et l\'excellence de l\'enseignement privé en Côte d\'Ivoire à travers une supervision rigoureuse et un accompagnement continu.',
    'backgroundImage' => 'https://picsum.photos/seed/deep-header/1920/800.jpg',
    'buttons' => [
        ['text' => 'Notre Mission', 'icon' => 'fa fa-star', 'gradient' => 'linear-gradient(135deg, var(--orange), #ff8c42)'],
        ['text' => 'Services', 'icon' => 'fa fa-cogs', 'gradient' => 'linear-gradient(135deg, var(--vert), #2ecc71)']
    ]
])
@endcomponent

<!-- ===== STATISTIQUES PRINCIPALES ===== -->
<section class="black-bg page-section-ptb">
  <div class="container">
    @component('section-header', [
        'label' => 'Notre Impact',
        'title' => 'Chiffres Clés',
        'description' => 'Les statistiques qui témoignent de notre engagement pour l\'excellence éducative',
        'center' => true,
        'whiteText' => true
    ])
    @endcomponent
    
    <div class="row">
      <div class="col-lg-3 col-sm-6 sm-mb-40 text-center">
        @component('stat-card', [
            'icon' => 'fa-school',
            'value' => '1,200+',
            'label' => 'Établissements Supervisés',
            'iconBg' => 'var(--orange-light)',
            'iconColor' => 'var(--orange)'
        ])
        @endcomponent
      </div>
      <div class="col-lg-3 col-sm-6 sm-mb-40 text-center">
        @component('stat-card', [
            'icon' => 'fa-users',
            'value' => '500K+',
            'label' => 'Élèves Bénéficiaires',
            'iconBg' => 'var(--vert-light)',
            'iconColor' => 'var(--vert)'
        ])
        @endcomponent
      </div>
      <div class="col-lg-3 col-sm-6 sm-mb-40 text-center">
        @component('stat-card', [
            'icon' => 'fa-certificate',
            'value' => '100%',
            'label' => 'Taux de Conformité',
            'iconBg' => 'var(--bleu-light)',
            'iconColor' => 'var(--bleu)'
        ])
        @endcomponent
      </div>
      <div class="col-lg-3 col-sm-6 sm-mb-40 text-center">
        @component('stat-card', [
            'icon' => 'fa-trophy',
            'value' => '31',
            'label' => 'Directions Régionales',
            'iconBg' => 'var(--violet-light)',
            'iconColor' => 'var(--violet)'
        ])
        @endcomponent
      </div>
    </div>
  </div>
</section>

<!-- ===== SERVICES PRINCIPAUX ===== -->
<section class="page-section-ptb">
  <div class="container">
    @component('section-header', [
        'label' => 'Services',
        'title' => 'Nos Services Essentiels',
        'description' => 'Découvrez les services que nous offrons pour garantir l\'excellence éducative',
        'center' => true
    ])
    @endcomponent
    
    <div class="row">
      <div class="col-lg-4 col-md-6 mb-4">
        @component('quick-card', [
            'title' => 'Agrément et Autorisation',
            'icon' => 'fa fa-certificate',
            'badge' => ['text' => 'Principal', 'icon' => 'fa fa-star', 'color' => 'var(--orange)'],
            'buttonText' => 'En savoir plus',
            'buttonUrl' => route('autorisations.index')
        ])
        @endcomponent
      </div>
      <div class="col-lg-4 col-md-6 mb-4">
        @component('quick-card', [
            'title' => 'Supervision Pédagogique',
            'icon' => 'fa fa-eye',
            'badge' => ['text' => 'Qualité', 'icon' => 'fa fa-check', 'color' => 'var(--vert)'],
            'buttonText' => 'En savoir plus',
            'buttonUrl' => route('cncsep.index')
        ])
        @endcomponent
      </div>
      <div class="col-lg-4 col-md-6 mb-4">
        @component('quick-card', [
            'title' => 'Annuaire des Établissements',
            'icon' => 'fa fa-database',
            'badge' => ['text' => 'Référence', 'icon' => 'fa fa-book', 'color' => 'var(--bleu)'],
            'buttonText' => 'Explorer',
            'buttonUrl' => route('annuaire.etablissements')
        ])
        @endcomponent
      </div>
    </div>
  </div>
</section>

<!-- ===== ACTUALITÉS ===== -->
<section class="page-section-ptb" style="background:var(--gris-clair);">
  <div class="container">
    @component('section-header', [
        'label' => 'Actualités',
        'title' => 'Dernières Nouvelles',
        'description' => 'Restez informé des dernières actualités et décisions de la DEEP',
        'center' => true
    ])
    @endcomponent
    
    <div class="row">
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="news-card">
          <div class="news-date">
            <i class="fa fa-calendar"></i> {{ now()->format('d F Y') }}
          </div>
          <h4>Rentrée Scolaire 2024-2025</h4>
          <p>La DEEP annonce les directives officielles pour la préparation de la rentrée scolaire 2024-2025 dans les établissements privés.</p>
          <a href="#" class="read-more">
            Lire la suite <i class="fa fa-arrow-right"></i>
          </a>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="news-card">
          <div class="news-date">
            <i class="fa fa-calendar"></i> {{ now()->subDays(2)->format('d F Y') }}
          </div>
          <h4>Nouvelles Normes de Qualité</h4>
          <p>Publication des nouvelles normes de qualité pour l'agrément des établissements d'enseignement privé.</p>
          <a href="#" class="read-more">
            Lire la suite <i class="fa fa-arrow-right"></i>
          </a>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="news-card">
          <div class="news-date">
            <i class="fa fa-calendar"></i> {{ now()->subDays(5)->format('d F Y') }}
          </div>
          <h4>Formation des Enseignants</h4>
          <p>Lancement du programme national de formation continue pour les enseignants des établissements privés.</p>
          <a href="#" class="read-more">
            Lire la suite <i class="fa fa-arrow-right"></i>
          </a>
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
        'description' => 'Accédez rapidement à nos principaux services et ressources',
        'center' => true
    ])
    @endcomponent
    
    <div class="row">
      <div class="col-lg-3 col-md-6 mb-4">
        <div class="access-card">
          <div class="access-icon">
            <i class="fa fa-search"></i>
          </div>
          <h5>Annuaire</h5>
          <p>Recherchez un établissement</p>
          <a href="{{ route('annuaire.etablissements') }}" class="access-link">
            <i class="fa fa-arrow-right"></i>
          </a>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 mb-4">
        <div class="access-card">
          <div class="access-icon">
            <i class="fa fa-certificate"></i>
          </div>
          <h5>Autorisations</h5>
          <p>Demandes d'agrément</p>
          <a href="{{ route('autorisations.index') }}" class="access-link">
            <i class="fa fa-arrow-right"></i>
          </a>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 mb-4">
        <div class="access-card">
          <div class="access-icon">
            <i class="fa fa-graduation-cap"></i>
          </div>
          <h5>CNCSEP</h5>
          <p>Suivi pédagogique</p>
          <a href="{{ route('cncsep.index') }}" class="access-link">
            <i class="fa fa-arrow-right"></i>
          </a>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 mb-4">
        <div class="access-card">
          <div class="access-icon">
            <i class="fa fa-trophy"></i>
          </div>
          <h5>Classement</h5>
          <p>Palmarès annuel</p>
          <a href="{{ route('annuaire.classement') }}" class="access-link">
            <i class="fa fa-arrow-right"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== CONTACT ===== -->
<section class="page-section-ptb" style="background:var(--gris-clair);">
  <div class="container">
    @component('section-header', [
        'label' => 'Contact',
        'title' => 'Restez en Contact',
        'description' => 'Contactez-nous pour toute information ou assistance',
        'center' => true
    ])
    @endcomponent
    
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="contact-wrapper">
          <div class="row">
            <div class="col-md-4 mb-4">
              <div class="contact-item">
                <div class="contact-icon">
                  <i class="fa fa-phone"></i>
                </div>
                <h6>Téléphone</h6>
                <p>+225 20 22 33 44</p>
              </div>
            </div>
            <div class="col-md-4 mb-4">
              <div class="contact-item">
                <div class="contact-icon">
                  <i class="fa fa-envelope"></i>
                </div>
                <h6>Email</h6>
                <p>contact@deep.ci</p>
              </div>
            </div>
            <div class="col-md-4 mb-4">
              <div class="contact-item">
                <div class="contact-icon">
                  <i class="fa fa-map-marker"></i>
                </div>
                <h6>Adresse</h6>
                <p>Abidjan, Plateau</p>
              </div>
            </div>
          </div>
          <div class="text-center mt-4">
            <a href="#" class="btn-orange">
              <i class="fa fa-paper-plane"></i> Nous Contacter
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== STYLES SPÉCIFIQUES ===== -->
<style>
.news-card {
    background: #fff;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    height: 100%;
    transition: all 0.3s ease;
}

.news-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.15);
}

.news-date {
    color: var(--orange);
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
}

.news-date i {
    margin-right: 8px;
}

.news-card h4 {
    color: var(--noir-titre);
    font-size: 18px;
    font-weight: 700;
    margin: 0 0 15px 0;
    line-height: 1.3;
}

.news-card p {
    color: #666;
    font-size: 14px;
    line-height: 1.6;
    margin-bottom: 20px;
}

.read-more {
    color: var(--orange);
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
}

.read-more:hover {
    color: var(--orange-dark);
}

.read-more i {
    margin-left: 8px;
    transition: all 0.3s ease;
}

.read-more:hover i {
    transform: translateX(5px);
}

.access-card {
    background: #fff;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    text-align: center;
    position: relative;
    transition: all 0.3s ease;
    height: 100%;
}

.access-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.15);
}

.access-icon {
    width: 70px;
    height: 70px;
    background: var(--orange-light);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    transition: all 0.3s ease;
}

.access-card:hover .access-icon {
    background: var(--orange);
}

.access-icon i {
    color: var(--orange);
    font-size: 28px;
    transition: all 0.3s ease;
}

.access-card:hover .access-icon i {
    color: #fff;
}

.access-card h5 {
    color: var(--noir-titre);
    font-size: 18px;
    font-weight: 700;
    margin: 0 0 10px 0;
}

.access-card p {
    color: #666;
    font-size: 14px;
    margin: 0 0 20px 0;
}

.access-link {
    position: absolute;
    bottom: 30px;
    right: 30px;
    width: 40px;
    height: 40px;
    background: var(--orange);
    color: #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transition: all 0.3s ease;
}

.access-link:hover {
    background: var(--orange-dark);
    transform: scale(1.1);
}

.contact-wrapper {
    background: #fff;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.contact-item {
    text-align: center;
    padding: 30px;
    border-radius: 10px;
    background: var(--gris-clair);
    transition: all 0.3s ease;
    height: 100%;
}

.contact-item:hover {
    background: var(--orange-light);
    transform: translateY(-5px);
}

.contact-icon {
    width: 60px;
    height: 60px;
    background: var(--orange);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
}

.contact-icon i {
    color: #fff;
    font-size: 24px;
}

.contact-item h6 {
    color: var(--noir-titre);
    font-size: 16px;
    font-weight: 700;
    margin: 0 0 10px 0;
}

.contact-item p {
    color: #666;
    font-size: 14px;
    margin: 0;
}

@media (max-width: 768px) {
    .access-card {
        margin-bottom: 30px;
    }
    
    .contact-item {
        margin-bottom: 20px;
    }
}
</style>

@endsection
