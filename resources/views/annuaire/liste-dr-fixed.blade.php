@extends('layouts.app')

@section('title', 'Directions Régionales - METFPA-DEEP')

@section('content')
@component('page-header', [
    'title' => 'Directions Régionales',
    'subtitle' => 'Réseau Territorial',
    'description' => 'Découvrez notre réseau de directions régionales couvrant tout le territoire ivoirien pour un service de proximité.',
    'backgroundImage' => 'https://picsum.photos/seed/directions-regionales/1920/800.jpg',
    'buttons' => [
        ['text' => 'Réseau National', 'icon' => 'fa fa-map', 'gradient' => 'linear-gradient(135deg, var(--orange), #ff8c42)']
    ]
])
@endcomponent

<!-- ===== STATISTIQUES RÉGIONALES ===== -->
<section class="black-bg page-section-ptb">
  <div class="container">
    @component('section-header', [
        'label' => 'Couverture',
        'title' => 'Notre Présence',
        'description' => 'Les chiffres de notre implantation territoriale',
        'center' => true,
        'whiteText' => true
    ])
    @endcomponent
    
    <div class="row">
      <div class="col-lg-3 col-sm-6 sm-mb-40 text-center">
        @component('stat-card', [
            'icon' => 'fa-map-marker',
            'value' => '31',
            'label' => 'Directions Régionales',
            'iconBg' => 'var(--orange-light)',
            'iconColor' => 'var(--orange)'
        ])
        @endcomponent
      </div>
      <div class="col-lg-3 col-sm-6 sm-mb-40 text-center">
        @component('stat-card', [
            'icon' => 'fa-building',
            'value' => '250+',
            'label' => 'Bureaux Locaux',
            'iconBg' => 'var(--vert-light)',
            'iconColor' => 'var(--vert)'
        ])
        @endcomponent
      </div>
      <div class="col-lg-3 col-sm-6 sm-mb-40 text-center">
        @component('stat-card', [
            'icon' => 'fa-users',
            'value' => '800+',
            'label' => 'Agents Territoriaux',
            'iconBg' => 'var(--bleu-light)',
            'iconColor' => 'var(--bleu)'
        ])
        @endcomponent
      </div>
      <div class="col-lg-3 col-sm-6 sm-mb-40 text-center">
        @component('stat-card', [
            'icon' => 'fa-phone',
            'value' => '24/7',
            'label' => 'Support Disponible',
            'iconBg' => 'var(--violet-light)',
            'iconColor' => 'var(--violet)'
        ])
        @endcomponent
      </div>
    </div>
  </div>
</section>

<!-- ===== LISTE DES DIRECTIONS ===== -->
<section class="page-section-ptb">
  <div class="container">
    @component('section-header', [
        'label' => 'Directions',
        'title' => 'Nos Directions Régionales',
        'description' => 'Retrouvez la direction régionale la plus proche de vous',
        'center' => true
    ])
    @endcomponent
    
    <div class="row">
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="dr-card">
          <div class="dr-header">
            <div class="dr-icon">
              <i class="fa fa-map-marker"></i>
            </div>
            <div class="dr-info">
              <h4>Direction Abidjan</h4>
              <span class="dr-region">Région d'Abidjan</span>
            </div>
          </div>
          <div class="dr-details">
            <p><i class="fa fa-phone"></i> +225 20 22 33 44</p>
            <p><i class="fa fa-envelope"></i> abidjan@deep.ci</p>
            <p><i class="fa fa-map"></i> Plateau, Abidjan</p>
          </div>
          <div class="dr-actions">
            <a href="#" class="btn-orange btn-sm">
              <i class="fa fa-phone"></i> Contacter
            </a>
          </div>
        </div>
      </div>
      
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="dr-card">
          <div class="dr-header">
            <div class="dr-icon">
              <i class="fa fa-map-marker"></i>
            </div>
            <div class="dr-info">
              <h4>Direction Bouaké</h4>
              <span class="dr-region">Région du Bélier</span>
            </div>
          </div>
          <div class="dr-details">
            <p><i class="fa fa-phone"></i> +225 31 44 55 66</p>
            <p><i class="fa fa-envelope"></i> bouake@deep.ci</p>
            <p><i class="fa fa-map"></i> Centre-ville, Bouaké</p>
          </div>
          <div class="dr-actions">
            <a href="#" class="btn-orange btn-sm">
              <i class="fa fa-phone"></i> Contacter
            </a>
          </div>
        </div>
      </div>
      
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="dr-card">
          <div class="dr-header">
            <div class="dr-icon">
              <i class="fa fa-map-marker"></i>
            </div>
            <div class="dr-info">
              <h4>Direction Yamoussoukro</h4>
              <span class="dr-region">Région des Lacs</span>
            </div>
          </div>
          <div class="dr-details">
            <p><i class="fa fa-phone"></i> +225 35 66 77 88</p>
            <p><i class="fa fa-envelope"></i> yamoussoukro@deep.ci</p>
            <p><i class="fa fa-map"></i> Quartier Administratif, Yamoussoukro</p>
          </div>
          <div class="dr-actions">
            <a href="#" class="btn-orange btn-sm">
              <i class="fa fa-phone"></i> Contacter
            </a>
          </div>
        </div>
      </div>
      
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="dr-card">
          <div class="dr-header">
            <div class="dr-icon">
              <i class="fa fa-map-marker"></i>
            </div>
            <div class="dr-info">
              <h4>Direction San Pedro</h4>
              <span class="dr-region">Région du Bas-Sassandra</span>
            </div>
          </div>
          <div class="dr-details">
            <p><i class="fa fa-phone"></i> +225 34 88 99 00</p>
            <p><i class="fa fa-envelope"></i> sanpedro@deep.ci</p>
            <p><i class="fa fa-map"></i> Zone Portuaire, San Pedro</p>
          </div>
          <div class="dr-actions">
            <a href="#" class="btn-orange btn-sm">
              <i class="fa fa-phone"></i> Contacter
            </a>
          </div>
        </div>
      </div>
      
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="dr-card">
          <div class="dr-header">
            <div class="dr-icon">
              <i class="fa fa-map-marker"></i>
            </div>
            <div class="dr-info">
              <h4>Direction Korhogo</h4>
              <span class="dr-region">Région des Savanes</span>
            </div>
          </div>
          <div class="dr-details">
            <p><i class="fa fa-phone"></i> +225 32 55 66 77</p>
            <p><i class="fa fa-envelope"></i> korhogo@deep.ci</p>
            <p><i class="fa fa-map"></i> Centre-ville, Korhogo</p>
          </div>
          <div class="dr-actions">
            <a href="#" class="btn-orange btn-sm">
              <i class="fa fa-phone"></i> Contacter
            </a>
          </div>
        </div>
      </div>
      
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="dr-card">
          <div class="dr-header">
            <div class="dr-icon">
              <i class="fa fa-map-marker"></i>
            </div>
            <div class="dr-info">
              <h4>Direction Daloa</h4>
              <span class="dr-region">Région du Haut-Sassandra</span>
            </div>
          </div>
          <div class="dr-details">
            <p><i class="fa fa-phone"></i> +225 33 77 88 99</p>
            <p><i class="fa fa-envelope"></i> daloa@deep.ci</p>
            <p><i class="fa fa-map"></i> Quartier Commercial, Daloa</p>
          </div>
          <div class="dr-actions">
            <a href="#" class="btn-orange btn-sm">
              <i class="fa fa-phone"></i> Contacter
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== CARTE INTERACTIVE ===== -->
<section class="page-section-ptb" style="background:var(--gris-clair);">
  <div class="container">
    @component('section-header', [
        'label' => 'Localisation',
        'title' => 'Trouvez Votre Direction',
        'description' => 'Utilisez notre carte interactive pour localiser la direction régionale la plus proche',
        'center' => true
    ])
    @endcomponent
    
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="map-container">
          <div class="map-placeholder">
            <div class="map-icon">
              <i class="fa fa-map"></i>
            </div>
            <h4>Carte Interactive des Directions</h4>
            <p>Cliquez sur votre région pour trouver la direction la plus proche</p>
            <a href="#" class="btn-orange">
              <i class="fa fa-search"></i> Explorer la Carte
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== SERVICES ===== -->
<section class="page-section-ptb">
  <div class="container">
    @component('section-header', [
        'label' => 'Services',
        'title' => 'Nos Services Territoriaux',
        'description' => 'Les services disponibles dans toutes nos directions régionales',
        'center' => true
    ])
    @endcomponent
    
    <div class="row">
      <div class="col-lg-3 col-md-6 mb-4">
        @component('quick-card', [
            'title' => 'Agrément Établissements',
            'icon' => 'fa fa-certificate',
            'badge' => ['text' => 'Principal', 'icon' => 'fa fa-star', 'color' => 'var(--orange)'],
            'buttonText' => 'En savoir plus',
            'buttonUrl' => '#'
        ])
        @endcomponent
      </div>
      <div class="col-lg-3 col-md-6 mb-4">
        @component('quick-card', [
            'title' => 'Supervision Pédagogique',
            'icon' => 'fa fa-graduation-cap',
            'badge' => ['text' => 'Éducatif', 'icon' => 'fa fa-book', 'color' => 'var(--vert)'],
            'buttonText' => 'En savoir plus',
            'buttonUrl' => '#'
        ])
        @endcomponent
      </div>
      <div class="col-lg-3 col-md-6 mb-4">
        @component('quick-card', [
            'title' => 'Conseil aux Parents',
            'icon' => 'fa fa-users',
            'badge' => ['text' => 'Support', 'icon' => 'fa fa-comments', 'color' => 'var(--bleu)'],
            'buttonText' => 'En savoir plus',
            'buttonUrl' => '#'
        ])
        @endcomponent
      </div>
      <div class="col-lg-3 col-md-6 mb-4">
        @component('quick-card', [
            'title' => 'Formation Continue',
            'icon' => 'fa fa-lightbulb',
            'badge' => ['text' => 'Développement', 'icon' => 'fa fa-rocket', 'color' => 'var(--violet)'],
            'buttonText' => 'En savoir plus',
            'buttonUrl' => '#'
        ])
        @endcomponent
      </div>
    </div>
  </div>
</section>

<!-- ===== STYLES SPÉCIFIQUES ===== -->
<style>
.dr-card {
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    overflow: hidden;
    transition: all 0.3s ease;
    height: 100%;
}

.dr-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.15);
}

.dr-header {
    display: flex;
    align-items: center;
    padding: 25px;
    background: linear-gradient(135deg, var(--orange-light), #fff);
    border-bottom: 1px solid var(--gris-clair);
}

.dr-icon {
    width: 60px;
    height: 60px;
    background: var(--orange);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 20px;
}

.dr-icon i {
    color: #fff;
    font-size: 24px;
}

.dr-info h4 {
    color: var(--noir-titre);
    font-size: 18px;
    font-weight: 700;
    margin: 0 0 5px 0;
}

.dr-region {
    color: #666;
    font-size: 14px;
    font-weight: 600;
}

.dr-details {
    padding: 20px 25px;
}

.dr-details p {
    margin: 10px 0;
    color: #666;
    font-size: 14px;
    display: flex;
    align-items: center;
}

.dr-details i {
    width: 20px;
    margin-right: 10px;
    color: var(--orange);
}

.dr-actions {
    padding: 20px 25px;
    border-top: 1px solid var(--gris-clair);
    text-align: center;
}

.map-container {
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    overflow: hidden;
    height: 400px;
    position: relative;
}

.map-placeholder {
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, var(--gris-clair), #fff);
}

.map-icon {
    width: 80px;
    height: 80px;
    background: var(--orange-light);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 20px;
}

.map-icon i {
    color: var(--orange);
    font-size: 32px;
}

.map-placeholder h4 {
    color: var(--noir-titre);
    margin-bottom: 15px;
}

.map-placeholder p {
    color: #666;
    margin-bottom: 25px;
    text-align: center;
    max-width: 400px;
}

@media (max-width: 768px) {
    .dr-header {
        flex-direction: column;
        text-align: center;
    }
    
    .dr-icon {
        margin-right: 0;
        margin-bottom: 15px;
    }
    
    .dr-details p {
        justify-content: center;
    }
    
    .map-container {
        height: 300px;
    }
}
</style>

@endsection
