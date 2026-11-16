@extends('layouts.app')

@section('title', 'Communiqués CNCSEP - METFPA-DEEP')

@section('content')
<!-- ===== HEADER DE PAGE ===== -->
<section class="page-header" style="background: linear-gradient(135deg, rgba(255,128,0,0.9), rgba(26,107,60,0.9)), url('https://picsum.photos/seed/cncsep-comm/1920/800.jpg'); background-size: cover; background-position: center; background-attachment: fixed;">
  <div class="container">
    <div class="row">
      <div class="col-lg-12 text-center">
        <div class="page-header-content">
          <h1 class="page-title">Communiqués Officiels</h1>
          <div class="page-subtitle">CNCSEP</div>
          <p class="page-description">
            Consultez tous les communiqués officiels du CNCSEP. Documents téléchargeables au format PDF pour rester informé de nos actualités.
          </p>
          <div class="page-buttons">
            <a href="#" class="btn-header">
              <i class="fa fa-file-text"></i>
              Documents Officiels
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== FILTRES ET RECHERCHE ===== -->
<section class="page-section-ptb" style="background:var(--gris-clair);">
  <div class="container">
    <div class="row">
      <div class="col-lg-12 text-center mb-5">
        <div class="section-label">Recherche</div>
        <h2 class="section-title">Filtrer les Communiqués</h2>
        <p class="section-description">Trouvez rapidement le communiqué qui vous intéresse</p>
      </div>
    </div>
    
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="search-wrapper">
          <div class="row">
            <div class="col-md-6 mb-3">
              <div class="form-group">
                <label class="form-label">Rechercher</label>
                <div class="input-group">
                  <span class="input-group-text">
                    <i class="fa fa-search"></i>
                  </span>
                  <input type="text" class="form-control" placeholder="Rechercher un communiqué..." id="searchInput">
                </div>
              </div>
            </div>
            <div class="col-md-6 mb-3">
              <div class="form-group">
                <label class="form-label">Catégorie</label>
                <select class="form-select" id="categoryFilter">
                  <option value="">Toutes les catégories</option>
                  <option value="officiel">Officiel</option>
                  <option value="information">Information</option>
                  <option value="procedure">Procédure</option>
                  <option value="decision">Décision</option>
                </select>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <div class="form-group">
                <label class="form-label">Date</label>
                <select class="form-select" id="dateFilter">
                  <option value="">Toutes les dates</option>
                  <option value="today">Aujourd'hui</option>
                  <option value="week">Cette semaine</option>
                  <option value="month">Ce mois</option>
                  <option value="year">Cette année</option>
                </select>
              </div>
            </div>
            <div class="col-md-6 mb-3">
              <div class="form-group">
                <label class="form-label">&nbsp;</label>
                <button type="button" class="btn-orange w-100" onclick="resetFilters()">
                  <i class="fa fa-refresh"></i> Réinitialiser
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== LISTE DES COMMUNIQUÉS ===== -->
<section class="page-section-ptb">
  <div class="container">
    <div class="row">
      <div class="col-lg-12 text-center mb-5">
        <div class="section-label">Documents</div>
        <h2 class="section-title">Tous les Communiqués</h2>
        <p class="section-description">Consultez et téléchargez tous les communiqués officiels du CNCSEP</p>
      </div>
    </div>
    
    @if(isset($communiques) && $communiques->count() > 0)
      <div class="communiques-list">
        @foreach($communiques as $communique)
          <div class="communique-card" data-category="{{ $communique->categorie ?? 'officiel' }}" data-date="{{ $communique->date_publication }}">
            <!-- Badge NOUVEAU -->
            @if($communique->created_at && $communique->created_at->diffInDays(now()) <= 7)
              <div class="communique-badge">
                <span class="badge-new">NOUVEAU</span>
              </div>
            @endif
            
            <div class="communique-header">
              <div class="communique-icon">
                <i class="fa fa-bullhorn"></i>
              </div>
              <div class="communique-date">
                <span class="date-day">{{ \Carbon\Carbon::parse($communique->date_publication)->format('d') }}</span>
                <span class="date-month">{{ \Carbon\Carbon::parse($communique->date_publication)->format('M') }}</span>
                <span class="date-time">{{ \Carbon\Carbon::parse($communique->date_publication)->format('H:i') }}</span>
              </div>
            </div>
            
            <div class="communique-body">
              <div class="communique-content">
                <h3 class="communique-title">{{ $communique->titre }}</h3>
                
                @if($communique->categorie)
                  <span class="communique-category">
                    <i class="fa fa-tag"></i> {{ ucfirst($communique->categorie) }}
                  </span>
                @endif
                
                @if($communique->description)
                  <p class="communique-description">
                    {{ \Illuminate\Support\Str::limit($communique->description, 200) }}
                  </p>
                @endif
              </div>
              
              <div class="communique-actions">
                @if($communique->fichier)
                  <a href="{{ route('communiques.telecharger', $communique->id) }}" download class="btn-download">
                    <i class="fa fa-download"></i>
                    <span>Télécharger</span>
                    <small>PDF</small>
                  </a>
                  <div class="file-info">
                    <i class="fa fa-file-pdf-o"></i>
                    <span>{{ number_format(($communique->taille ?? 0) / 1024, 1) }} KB</span>
                  </div>
                @else
                  <div class="no-file">
                    <i class="fa fa-clock-o"></i>
                    <span>Document en préparation</span>
                  </div>
                @endif
              </div>
            </div>
          </div>
        @endforeach
      </div>
      
      <!-- Pagination -->
      <div class="pagination-wrapper">
        {{ $communiques->links() }}
      </div>
    @else
      <div class="empty-state">
        <div class="empty-icon">
          <i class="fa fa-file-text"></i>
        </div>
        <h3>Aucun communiqué disponible</h3>
        <p>Les communiqués du CNCSEP seront bientôt disponibles.</p>
        <div class="empty-badge">
          <i class="fa fa-clock-o"></i>
          <span>Prochainement disponible</span>
        </div>
      </div>
    @endif
  </div>
</section>

<!-- ===== STATISTIQUES ===== -->
<section class="page-section-ptb black-bg">
  <div class="container">
    <div class="row">
      <div class="col-lg-12 text-center mb-5">
        <div class="section-label">Statistiques</div>
        <h2 class="section-title">Nos Publications</h2>
        <p class="section-description">Chiffres clés de nos communications officielles</p>
      </div>
    </div>
    
    <div class="row">
      <div class="col-lg-3 col-sm-6 mb-4">
        <div class="stat-item">
          <div class="stat-icon">
            <i class="fa fa-file-text"></i>
          </div>
          <div class="stat-content">
            <h4>{{ $communiques->count() ?? 0 }}</h4>
            <p>Communiqués publiés</p>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-sm-6 mb-4">
        <div class="stat-item">
          <div class="stat-icon">
            <i class="fa fa-download"></i>
          </div>
          <div class="stat-content">
            <h4>2.5K+</h4>
            <p>Téléchargements</p>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-sm-6 mb-4">
        <div class="stat-item">
          <div class="stat-icon">
            <i class="fa fa-eye"></i>
          </div>
          <div class="stat-content">
            <h4>15K+</h4>
            <p>Consultations</p>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-sm-6 mb-4">
        <div class="stat-item">
          <div class="stat-icon">
            <i class="fa fa-clock-o"></i>
          </div>
          <div class="stat-content">
            <h4>24/7</h4>
            <p>Disponibilité</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== RETOUR ===== -->
<section class="page-section-ptb" style="background:var(--gris-clair);">
  <div class="container">
    <div class="row">
      <div class="col-lg-12 text-center">
        <a href="{{ route('cncsep.index') }}" class="btn-orange btn-lg">
          <i class="fa fa-arrow-left"></i> Retour au CNCSEP
        </a>
      </div>
    </div>
  </div>
</section>

<!-- ===== STYLES AMÉLIORÉS ===== -->
<style>
/* ===== VARIABLES CSS ===== */
:root {
    --orange: #ff8000;
    --orange-dark: #cc6600;
    --orange-light: #ffe5cc;
    --vert: #1a6b3c;
    --vert-dark: #13452d;
    --vert-light: #d4f1e0;
    --bleu: #3498db;
    --bleu-dark: #2980b9;
    --bleu-light: #e3f2fd;
    --violet: #9b59b6;
    --violet-dark: #8e44ad;
    --violet-light: #f3e5f5;
    --noir-titre: #2c3e50;
    --gris-clair: #f8f9fa;
    --gris: #6c757d;
    --blanc: #ffffff;
}

/* ===== SECTION STYLES ===== */
.page-section-ptb {
    padding: 80px 0;
}

.page-header {
    padding: 120px 0 80px;
    color: #fff;
    position: relative;
}

.page-header-content {
    max-width: 800px;
    margin: 0 auto;
}

.page-title {
    font-size: 48px;
    font-weight: 800;
    margin-bottom: 15px;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}

.page-subtitle {
    font-size: 24px;
    font-weight: 600;
    color: var(--orange-light);
    margin-bottom: 20px;
    text-transform: uppercase;
    letter-spacing: 2px;
}

.page-description {
    font-size: 18px;
    line-height: 1.6;
    margin-bottom: 30px;
    opacity: 0.9;
}

.page-buttons {
    margin-top: 30px;
}

.btn-header {
    display: inline-block;
    background: linear-gradient(135deg, var(--orange), #ff8c42);
    color: #fff;
    padding: 15px 30px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 5px 15px rgba(255,128,0,0.3);
}

.btn-header:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(255,128,0,0.4);
    color: #fff;
}

.section-label {
    display: inline-block;
    background: var(--orange);
    color: #fff;
    padding: 8px 20px;
    border-radius: 25px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 15px;
}

.section-title {
    font-size: 36px;
    font-weight: 800;
    color: var(--noir-titre);
    margin-bottom: 15px;
}

.section-description {
    font-size: 16px;
    color: #666;
    margin-bottom: 30px;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

.black-bg {
    background: linear-gradient(135deg, #2c3e50, #34495e);
    color: #fff;
}

.black-bg .section-title {
    color: #fff;
}

.black-bg .section-description {
    color: rgba(255,255,255,0.8);
}

/* ===== WRAPPER DE RECHERCHE ===== */
.search-wrapper {
    background: #fff;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.form-label {
    font-weight: 600;
    color: var(--noir-titre);
    margin-bottom: 8px;
    display: block;
}

.input-group-text {
    background: var(--orange-light);
    border: 1px solid var(--orange-light);
    color: var(--orange);
}

.form-control, .form-select {
    border: 2px solid var(--gris-clair);
    border-radius: 8px;
    padding: 12px 15px;
    font-size: 14px;
    transition: all 0.3s ease;
}

.form-control:focus, .form-select:focus {
    border-color: var(--orange);
    box-shadow: 0 0 0 0.2rem rgba(255,128,0,0.25);
}

/* ===== LISTE DES COMMUNIQUÉS ===== */
.communiques-list {
    display: grid;
    gap: 25px;
}

.communique-card {
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    overflow: hidden;
    position: relative;
    border-left: 4px solid var(--orange);
    transition: all 0.4s ease;
}

.communique-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 50px rgba(0,0,0,0.15);
    border-left-color: var(--vert);
}

/* ===== BADGE NOUVEAU ===== */
.communique-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    z-index: 10;
}

.badge-new {
    background: linear-gradient(135deg, #ff4444, #cc0000);
    color: #fff;
    font-size: 10px;
    font-weight: 700;
    padding: 4px 12px;
    border-radius: 20px;
    text-transform: uppercase;
    letter-spacing: 1px;
    animation: pulse-badge 2s infinite;
    display: inline-block;
}

@keyframes pulse-badge {
    0%, 100% { 
        opacity: 1; 
        transform: scale(1);
    }
    50% { 
        opacity: 0.8; 
        transform: scale(1.05);
    }
}

/* ===== HEADER DU COMMUNIQUÉ ===== */
.communique-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 25px 30px 15px;
    border-bottom: 1px solid var(--gris-clair);
}

.communique-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, var(--orange), var(--vert));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 5px 15px rgba(255,128,0,0.3);
}

.communique-icon i {
    color: #fff;
    font-size: 24px;
}

.communique-date {
    text-align: center;
    padding: 10px 20px;
    background: var(--gris-clair);
    border-radius: 10px;
    min-width: 80px;
}

.date-day {
    display: block;
    font-size: 24px;
    font-weight: 700;
    color: var(--noir-titre);
    line-height: 1;
}

.date-month {
    display: block;
    font-size: 12px;
    font-weight: 600;
    color: var(--orange);
    text-transform: uppercase;
    margin: 5px 0;
}

.date-time {
    display: block;
    font-size: 10px;
    color: #666;
}

/* ===== CORPS DU COMMUNIQUÉ ===== */
.communique-body {
    display: flex;
    align-items: center;
    padding: 20px 30px 25px;
    gap: 30px;
}

.communique-content {
    flex: 1;
}

.communique-title {
    color: var(--noir-titre);
    font-size: 20px;
    font-weight: 700;
    margin: 0 0 12px;
    line-height: 1.3;
}

.communique-category {
    display: inline-block;
    background: var(--orange-light);
    color: var(--orange);
    padding: 6px 15px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 15px;
}

.communique-category i {
    margin-right: 5px;
}

.communique-description {
    color: #666;
    font-size: 14px;
    line-height: 1.6;
    margin: 10px 0 0;
}

/* ===== ACTIONS ===== */
.communique-actions {
    width: 200px;
    text-align: center;
    flex-shrink: 0;
}

.btn-download {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, var(--orange), var(--orange-dark));
    color: #fff;
    padding: 15px 20px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 700;
    transition: all 0.3s ease;
    box-shadow: 0 5px 15px rgba(255,128,0,0.3);
    min-height: 80px;
}

.btn-download:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(255,128,0,0.4);
    background: linear-gradient(135deg, var(--vert), var(--vert-dark));
    color: #fff;
}

.btn-download i {
    font-size: 20px;
    margin-bottom: 5px;
}

.btn-download span {
    font-size: 14px;
    font-weight: 700;
}

.btn-download small {
    font-size: 11px;
    opacity: 0.8;
    margin-top: 3px;
}

.file-info {
    margin-top: 10px;
    color: #999;
    font-size: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
}

.no-file {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    color: #999;
    font-size: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

/* ===== ÉTAT VIDE ===== */
.empty-state {
    background: #fff;
    padding: 80px;
    border-radius: 20px;
    text-align: center;
    box-shadow: 0 15px 40px rgba(0,0,0,0.08);
}

.empty-icon {
    width: 100px;
    height: 100px;
    background: var(--gris-clair);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 30px;
}

.empty-icon i {
    color: #ddd;
    font-size: 45px;
}

.empty-state h3 {
    color: #666;
    font-size: 28px;
    font-weight: 800;
    margin: 0 0 15px;
}

.empty-state p {
    color: #999;
    font-size: 16px;
    margin: 0 0 25px;
}

.empty-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--orange-light);
    color: var(--orange);
    padding: 10px 20px;
    border-radius: 25px;
    font-size: 12px;
    font-weight: 600;
}

/* ===== STATISTIQUES ===== */
.stat-item {
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 15px;
    padding: 30px;
    text-align: center;
    transition: all 0.3s ease;
}

.stat-item:hover {
    background: rgba(255,255,255,0.15);
    transform: translateY(-5px);
}

.stat-icon {
    width: 60px;
    height: 60px;
    background: rgba(255,255,255,0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
}

.stat-icon i {
    color: #fff;
    font-size: 24px;
}

.stat-content h4 {
    color: #fff;
    font-size: 32px;
    font-weight: 700;
    margin: 0 0 10px;
}

.stat-content p {
    color: rgba(255,255,255,0.8);
    font-size: 14px;
    margin: 0;
}

/* ===== PAGINATION ===== */
.pagination-wrapper {
    text-align: center;
    margin-top: 40px;
}

.pagination .page-link {
    color: var(--orange);
    border-color: var(--orange-light);
    margin: 0 2px;
    border-radius: 8px;
    padding: 10px 15px;
}

.pagination .page-item.active .page-link {
    background: var(--orange);
    border-color: var(--orange);
}

.pagination .page-link:hover {
    color: var(--vert);
    background: var(--orange-light);
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .page-header {
        padding: 80px 0 60px;
    }
    
    .page-title {
        font-size: 32px;
    }
    
    .page-subtitle {
        font-size: 18px;
    }
    
    .page-description {
        font-size: 16px;
    }
    
    .section-title {
        font-size: 28px;
    }
    
    .communique-body {
        flex-direction: column;
        text-align: center;
        gap: 20px;
    }
    
    .communique-header {
        flex-direction: column;
        gap: 15px;
        text-align: center;
    }
    
    .communique-actions {
        width: 100%;
    }
    
    .btn-download {
        flex-direction: row;
        gap: 10px;
        min-height: auto;
        padding: 12px 20px;
    }
    
    .btn-download i {
        margin-bottom: 0;
    }
    
    .stat-item {
        margin-bottom: 20px;
    }
    
    .empty-state {
        padding: 40px 20px;
    }
}

@media (max-width: 576px) {
    .page-section-ptb {
        padding: 60px 0;
    }
    
    .page-title {
        font-size: 24px;
    }
    
    .search-wrapper {
        padding: 20px;
    }
    
    .communique-card {
        padding: 20px;
    }
    
    .communique-header {
        padding: 15px;
    }
    
    .communique-body {
        padding: 15px;
    }
    
    .communique-title {
        font-size: 18px;
    }
}
</style>

<!-- ===== JAVASCRIPT POUR FILTRES ===== -->
<script>
// Attendre que jQuery soit chargé
document.addEventListener('DOMContentLoaded', function() {
    // Vérifier si jQuery est disponible
    if (typeof jQuery === 'undefined') {
        console.log('jQuery pas encore chargé, attente...');
        setTimeout(initFilters, 100);
        return;
    }
    initFilters();
});

function initFilters() {
    if (typeof jQuery === 'undefined') {
        setTimeout(initFilters, 100);
        return;
    }
    
    var $ = jQuery;
    
    const searchInput = document.getElementById('searchInput');
    const categoryFilter = document.getElementById('categoryFilter');
    const dateFilter = document.getElementById('dateFilter');
    const communiques = document.querySelectorAll('.communique-card');
    
    function filterCommuniques() {
        const searchTerm = searchInput.value.toLowerCase();
        const selectedCategory = categoryFilter.value;
        const selectedDate = dateFilter.value;
        
        communiques.forEach(communique => {
            const title = communique.querySelector('.communique-title').textContent.toLowerCase();
            const description = communique.querySelector('.communique-description')?.textContent.toLowerCase() || '';
            const category = communique.dataset.category;
            const date = new Date(communique.dataset.date);
            
            let matchesSearch = title.includes(searchTerm) || description.includes(searchTerm);
            let matchesCategory = !selectedCategory || category === selectedCategory;
            let matchesDate = true;
            
            if (selectedDate) {
                const now = new Date();
                switch(selectedDate) {
                    case 'today':
                        matchesDate = date.toDateString() === now.toDateString();
                        break;
                    case 'week':
                        const weekAgo = new Date(now.getTime() - 7 * 24 * 60 * 60 * 1000);
                        matchesDate = date >= weekAgo;
                        break;
                    case 'month':
                        matchesDate = date.getMonth() === now.getMonth() && date.getFullYear() === now.getFullYear();
                        break;
                    case 'year':
                        matchesDate = date.getFullYear() === now.getFullYear();
                        break;
                }
            }
            
            if (matchesSearch && matchesCategory && matchesDate) {
                communique.style.display = 'block';
            } else {
                communique.style.display = 'none';
            }
        });
    }
    
    if (searchInput) searchInput.addEventListener('input', filterCommuniques);
    if (categoryFilter) categoryFilter.addEventListener('change', filterCommuniques);
    if (dateFilter) dateFilter.addEventListener('change', filterCommuniques);
}

function resetFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('categoryFilter').value = '';
    document.getElementById('dateFilter').value = '';
    
    const event = new Event('input');
    document.getElementById('searchInput').dispatchEvent(event);
}
</script>

@endsection
