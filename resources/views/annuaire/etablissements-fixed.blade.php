@extends('layouts.app')

@section('title', 'Annuaire des Établissements - METFPA-DEEP')

@section('content')
@component('page-header', [
    'title' => 'Annuaire des Établissements',
    'subtitle' => 'Réseau Éducatif National',
    'description' => 'Plateforme complète de référence pour l\'enseignement privé en Côte d\'Ivoire, avec plus de 1,200 établissements répertoriés et certifiés par la DEEP.',
    'backgroundImage' => 'https://picsum.photos/seed/etablissements-presentation/1920/800.jpg',
    'buttons' => [
        ['text' => 'Base de Données Officielle', 'icon' => 'fa fa-database', 'gradient' => 'linear-gradient(135deg, var(--orange), #ff8c42)']
    ]
])
@endcomponent

<!-- ===== STATISTIQUES ÉTABLISSEMENTS ===== -->
<section class="black-bg page-section-ptb">
  <div class="container">
    @component('section-header', [
        'label' => 'Notre Réseau',
        'title' => 'Chiffres Clés',
        'description' => 'Les statistiques qui témoignent de l\'ampleur de notre réseau éducatif',
        'center' => true,
        'whiteText' => true
    ])
    @endcomponent
    
    <div class="row">
      <div class="col-lg-3 col-sm-6 sm-mb-40 text-center">
        @component('stat-card', [
            'icon' => 'fa-school',
            'value' => '1,200+',
            'label' => 'Établissements',
            'iconBg' => 'var(--orange-light)',
            'iconColor' => 'var(--orange)'
        ])
        @endcomponent
      </div>
      <div class="col-lg-3 col-sm-6 sm-mb-40 text-center">
        @component('stat-card', [
            'icon' => 'fa-map-marker',
            'value' => '31',
            'label' => 'Régions',
            'iconBg' => 'var(--vert-light)',
            'iconColor' => 'var(--vert)'
        ])
        @endcomponent
      </div>
      <div class="col-lg-3 col-sm-6 sm-mb-40 text-center">
        @component('stat-card', [
            'icon' => 'fa-users',
            'value' => '500K+',
            'label' => 'Élèves',
            'iconBg' => 'var(--bleu-light)',
            'iconColor' => 'var(--bleu)'
        ])
        @endcomponent
      </div>
      <div class="col-lg-3 col-sm-6 sm-mb-40 text-center">
        @component('stat-card', [
            'icon' => 'fa-certificate',
            'value' => '100%',
            'label' => 'Certifiés DEEP',
            'iconBg' => 'var(--violet-light)',
            'iconColor' => 'var(--violet)'
        ])
        @endcomponent
      </div>
    </div>
  </div>
</section>

<!-- ===== RECHERCHE AVANCÉE ===== -->
<section class="page-section-ptb">
  <div class="container">
    @component('section-header', [
        'label' => 'Recherche',
        'title' => 'Trouver un Établissement',
        'description' => 'Utilisez nos filtres avancés pour trouver l\'établissement parfait',
        'center' => true
    ])
    @endcomponent
    
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="search-form-wrapper">
          <form action="{{ route('annuaire.etablissements') }}" method="GET" class="search-form">
            <div class="row">
              <div class="col-lg-4 col-md-6 mb-3">
                <div class="form-group">
                  <label for="nom" class="form-label">Nom de l'établissement</label>
                  <input type="text" name="nom" id="nom" class="form-control" placeholder="Rechercher par nom..." value="{{ request('nom') }}">
                </div>
              </div>
              <div class="col-lg-4 col-md-6 mb-3">
                <div class="form-group">
                  <label for="code" class="form-label">Code établissement</label>
                  <input type="text" name="code" id="code" class="form-control" placeholder="Code..." value="{{ request('code') }}">
                </div>
              </div>
              <div class="col-lg-4 col-md-6 mb-3">
                <div class="form-group">
                  <label for="contact" class="form-label">Contact</label>
                  <input type="text" name="contact" id="contact" class="form-control" placeholder="Contact..." value="{{ request('contact') }}">
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-12 text-center">
                <button type="submit" class="btn-orange">
                  <i class="fa fa-search"></i> Rechercher
                </button>
                <a href="{{ route('annuaire.etablissements') }}" class="btn btn-secondary">
                  <i class="fa fa-refresh"></i> Réinitialiser
                </a>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== RÉSULTATS ===== -->
<section class="page-section-ptb" style="background:var(--gris-clair);">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <div class="results-header">
          <h3 class="results-title">Résultats de recherche</h3>
          <p class="results-count">{{ $etablissements->total() }} établissement(s) trouvé(s)</p>
        </div>
        
        @if($etablissements->count() > 0)
          <div class="etablissements-grid">
            @foreach($etablissements as $etablissement)
              <div class="etablissement-card">
                <div class="card-body">
                  <div class="card-header-info">
                    <h4 class="etablissement-name">{{ $etablissement->nom }}</h4>
                    <span class="etablissement-code">Code: {{ $etablissement->code }}</span>
                  </div>
                  <div class="etablissement-details">
                    <p class="etablissement-contact">
                      <i class="fa fa-phone"></i> {{ $etablissement->contact }}
                    </p>
                    @if($etablissement->directions_regionale)
                      <p class="etablissement-dr">
                        <i class="fa fa-map-marker"></i> {{ $etablissement->directions_regionale->nom }}
                      </p>
                    @endif
                  </div>
                  <div class="etablissement-actions">
                    <span class="badge bg-success">Certifié DEEP</span>
                    <a href="#" class="btn btn-sm btn-outline-primary">
                      <i class="fa fa-eye"></i> Détails
                    </a>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
          
          <!-- Pagination -->
          <div class="pagination-wrapper">
            {{ $etablissements->links() }}
          </div>
        @else
          <div class="no-results">
            <div class="icon-wrap">
              <i class="fa fa-search"></i>
            </div>
            <h4>Aucun établissement trouvé</h4>
            <p>Veuillez modifier vos critères de recherche.</p>
            <a href="{{ route('annuaire.etablissements') }}" class="btn-orange">
              <i class="fa fa-refresh"></i> Réinitialiser la recherche
            </a>
          </div>
        @endif
      </div>
    </div>
  </div>
</section>

<!-- ===== SERVICES COMPLÉMENTAIRES ===== -->
<section class="page-section-ptb">
  <div class="container">
    @component('section-header', [
        'label' => 'Services',
        'title' => 'Services Disponibles',
        'description' => 'Découvrez tous les services liés à l\'annuaire des établissements',
        'center' => true
    ])
    @endcomponent
    
    <div class="row">
      <div class="col-lg-4 col-md-6 mb-4">
        @component('quick-card', [
            'title' => 'Recherche Intelligente',
            'icon' => 'fa fa-search-plus',
            'badge' => ['text' => 'Avancé', 'icon' => 'fa fa-star', 'color' => 'var(--orange)'],
            'buttonText' => 'Explorer',
            'buttonUrl' => '#'
        ])
        @endcomponent
      </div>
      <div class="col-lg-4 col-md-6 mb-4">
        @component('quick-card', [
            'title' => 'Géolocalisation',
            'icon' => 'fa fa-map',
            'badge' => ['text' => 'Local', 'icon' => 'fa fa-map-marker', 'color' => 'var(--vert)'],
            'buttonText' => 'Localiser',
            'buttonUrl' => '#'
        ])
        @endcomponent
      </div>
      <div class="col-lg-4 col-md-6 mb-4">
        @component('quick-card', [
            'title' => 'Qualité Certifiée',
            'icon' => 'fa fa-certificate',
            'badge' => ['text' => 'DEEP', 'icon' => 'fa fa-check', 'color' => 'var(--bleu)'],
            'buttonText' => 'Vérifier',
            'buttonUrl' => '#'
        ])
        @endcomponent
      </div>
    </div>
  </div>
</section>

<!-- ===== STYLES SPÉCIFIQUES ===== -->
<style>
#etablissements-page .search-form-wrapper {
    background: #fff;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    margin-bottom: 40px;
}

#etablissements-page .form-group {
    margin-bottom: 20px;
}

#etablissements-page .form-label {
    font-weight: 600;
    color: var(--noir-titre);
    margin-bottom: 8px;
    display: block;
}

#etablissements-page .form-control {
    border: 2px solid var(--gris-clair);
    border-radius: 8px;
    padding: 12px 15px;
    font-size: 14px;
    transition: all 0.3s ease;
}

#etablissements-page .form-control:focus {
    border-color: var(--orange);
    box-shadow: 0 0 0 0.2rem rgba(255,128,0,0.25);
}

#etablissements-page .results-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding-bottom: 15px;
    border-bottom: 2px solid var(--gris-clair);
}

#etablissements-page .results-title {
    color: var(--noir-titre);
    font-size: 24px;
    font-weight: 700;
    margin: 0;
}

#etablissements-page .results-count {
    color: #666;
    margin: 0;
    font-size: 14px;
}

#etablissements-page .etablissements-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 25px;
    margin-bottom: 40px;
}

#etablissements-page .etablissement-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    overflow: hidden;
}

#etablissements-page .etablissement-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.15);
}

#etablissements-page .card-body {
    padding: 25px;
}

#etablissements-page .card-header-info {
    margin-bottom: 20px;
}

#etablissements-page .etablissement-name {
    color: var(--noir-titre);
    font-size: 18px;
    font-weight: 700;
    margin: 0 0 8px 0;
    line-height: 1.3;
}

#etablissements-page .etablissement-code {
    background: var(--gris-clair);
    color: #666;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

#etablissements-page .etablissement-details {
    margin-bottom: 20px;
}

#etablissements-page .etablissement-details p {
    margin: 8px 0;
    color: #666;
    font-size: 14px;
    display: flex;
    align-items: center;
}

#etablissements-page .etablissement-details i {
    width: 20px;
    margin-right: 8px;
    color: var(--orange);
}

#etablissements-page .etablissement-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

#etablissements-page .no-results {
    text-align: center;
    padding: 60px 20px;
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
}

#etablissements-page .no-results .icon-wrap {
    width: 80px;
    height: 80px;
    background: var(--orange-light);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 25px;
}

#etablissements-page .no-results .icon-wrap i {
    color: var(--orange);
    font-size: 32px;
}

#etablissements-page .no-results h4 {
    color: var(--noir-titre);
    margin-bottom: 15px;
}

#etablissements-page .no-results p {
    color: #666;
    margin-bottom: 25px;
}

#etablissements-page .pagination-wrapper {
    text-align: center;
    margin-top: 40px;
}

#etablissements-page .pagination .page-link {
    color: var(--orange);
    border-color: var(--gris-clair);
    margin: 0 2px;
    border-radius: 8px;
}

#etablissements-page .pagination .page-item.active .page-link {
    background: var(--orange);
    border-color: var(--orange);
}

@media (max-width: 768px) {
    #etablissements-page .results-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
    
    #etablissements-page .etablissements-grid {
        grid-template-columns: 1fr;
    }
    
    #etablissements-page .etablissement-actions {
        flex-direction: column;
        gap: 15px;
        align-items: stretch;
    }
}
</style>

@endsection
