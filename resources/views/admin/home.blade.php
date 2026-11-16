<link href="https://cdn.jsdelivr.net/npm/fullcalendar@3.2.0/dist/fullcalendar.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">


<!-- Inclure les JS -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/moment@2.29.1/min/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@3.2.0/dist/fullcalendar.min.js"></script>

<!-- SCRIPT POUR LES CAMEMBERTS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.min.js"
    integrity="sha512-L0Shl7nXXzIlBSUUPpxrokqq4ojqgZFQczTYlGjzONGTDAcLremjwaWv5A+EDLnxhQzY5xUZPWLOLqYRkY0Cbw=="
    crossorigin="anonymous" referrerpolicy="no-referrer">
</script>

<style>
.dashboard-section {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    padding: 20px;
    margin-bottom: 20px;
}

.dashboard-section h3 {
    color: #333;
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 2px solid #f0f0f0;
}

.recent-item {
    padding: 10px 0;
    border-bottom: 1px solid #f5f5f5;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.recent-item:last-child {
    border-bottom: none;
}

.recent-item-title {
    font-weight: 500;
    color: #333;
    margin-bottom: 3px;
}

.recent-item-meta {
    font-size: 12px;
    color: #999;
}

.chart-container {
    position: relative;
    height: 300px;
    margin-top: 15px;
}

.stat-badge {
    display: inline-block;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
}

.stat-badge-primary { background: #007bff; color: white; }
.stat-badge-success { background: #28a745; color: white; }
.stat-badge-warning { background: #ffc107; color: #333; }
.stat-badge-danger { background: #dc3545; color: white; }
.stat-badge-info { background: #17a2b8; color: white; }

/* Style pour les boîtes statistiques */
.small-box {
    border-radius: 8px;
    position: relative;
    display: block;
    margin-bottom: 20px;
    box-shadow: 0 1px 1px rgba(0,0,0,0.1);
    color: #fff !important;
}

.small-box > .inner {
    padding: 15px;
}

.small-box > .inner > h3 {
    font-size: 32px;
    font-weight: bold;
    margin: 0 0 10px 0;
    white-space: nowrap;
    padding: 0;
}

.small-box > .inner > p {
    font-size: 15px;
    margin: 0;
    padding: 0;
}

.small-box > .small-box-footer {
    position: relative;
    text-align: center;
    padding: 3px 0;
    color: rgba(255,255,255,0.8);
    display: block;
    z-index: 10;
    background: rgba(0,0,0,0.1);
    text-decoration: none;
}

.small-box > .small-box-footer:hover {
    color: #fff;
    background: rgba(0,0,0,0.15);
}

.small-box > .icon {
    position: absolute;
    top: auto;
    bottom: 15px;
    right: 15px;
    z-index: 0;
    font-size: 60px;
    opacity: 0.3;
}

.bg-blue { background-color: #3c8dbc !important; }
.bg-green { background-color: #00a65a !important; }
.bg-yellow { background-color: #f39c12 !important; }
.bg-red { background-color: #dd4b39 !important; }
.bg-aqua { background-color: #00c0ef !important; }
.bg-purple { background-color: #605ca8 !important; }
.bg-teal { background-color: #20b2aa !important; }
.bg-orange { background-color: #ff851b !important; }
.bg-maroon { background-color: #d81b60 !important; }
.bg-navy { background-color: #001f3f !important; }
</style>

<!-- AFFICHAGE DES BLOCS STATISTIQUES -->
<div class="row">
    <div class="col-lg-3 col-md-6">
        <div class="small-box bg-blue">
            <div class="inner">
                <h3><?= $Etablissements->count() ?></h3>
                <p>Établissements</p>
            </div>
            <div class="icon">
                <i class="fas fa-school"></i>
            </div>
            <a href="/admin/etablissements" class="small-box-footer">
                Plus d'infos <i class="fa fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6">
        <div class="small-box bg-green">
            <div class="inner">
                <h3><?= $EtablissementAnnees->count() ?></h3>
                <p>Établissements Actifs</p>
            </div>
            <div class="icon">
                <i class="fa fa-check-circle"></i>
            </div>
            <a href="/admin/etablissement-annees" class="small-box-footer">
                Plus d'infos <i class="fa fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6">
        <div class="small-box bg-yellow">
            <div class="inner">
                <h3><?= $DirectionsRegionales->count() ?></h3>
                <p>Directions Régionales</p>
            </div>
            <div class="icon">
                <i class="fa fa-map-marker"></i>
            </div>
            <a href="/admin/directions-regionales" class="small-box-footer">
                Plus d'infos <i class="fa fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6">
        <div class="small-box bg-purple">
            <div class="inner">
                <h3> <?= $Filieres->count() ?></h3>
                <p>Filières</p>
            </div>
            <div class="icon">
                <i class="fa fa-book"></i>
            </div>
            <a href="/admin/filieres" class="small-box-footer">
                Plus d'infos <i class="fa fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-3 col-md-6">
        <div class="small-box bg-aqua">
            <div class="inner">
                <h3> <?= $Actualites->count() ?></h3>
                <p>Actualités</p>
            </div>
            <div class="icon">
                <i class="fa fa-newspaper-o"></i>
            </div>
            <a href="/admin/actualites" class="small-box-footer">
                Plus d'infos <i class="fa fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6">
        <div class="small-box bg-red">
            <div class="inner">
                <h3><?= $Communiques->count() ?></h3>
                <p>Communiqués</p>
            </div>
            <div class="icon">
                <i class="fa fa-bullhorn"></i>
            </div>
            <a href="/admin/communiques" class="small-box-footer">
                Plus d'infos <i class="fa fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6">
        <div class="small-box bg-yellow">
            <div class="inner">
                <h3> <?= $Demandes->count() ?></h3>
                <p>Demandes</p>
            </div>
            <div class="icon">
                <i class="fa fa-tasks"></i>
            </div>
            <a href="/admin/demandes" class="small-box-footer">
                Plus d'infos <i class="fa fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6">
        <div class="small-box bg-teal">
            <div class="inner">
                <h3> <?= $RendezVous->count() ?></h3>
                <p>Rendez-vous</p>
            </div>
            <div class="icon">
                <i class="fa fa-calendar"></i>
            </div>
            <a href="/admin/rendez-vous" class="small-box-footer">
                Plus d'infos <i class="fa fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-3 col-md-6">
        <div class="small-box bg-purple">
            <div class="inner">
                <h3> <?= $Mediatheques->count() ?></h3>
                <p>Médiathèque</p>
            </div>
            <div class="icon">
                <i class="fa fa-photo"></i>
            </div>
            <a href="/admin/mediatheques" class="small-box-footer">
                Plus d'infos <i class="fa fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3> <?= $Faqs->count() ?></h3>
                <p>FAQ</p>
            </div>
            <div class="icon">
                <i class="fa fa-question-circle"></i>
            </div>
            <a href="/admin/faqs" class="small-box-footer">
                Plus d'infos <i class="fa fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6">
        <div class="small-box bg-blue">
            <div class="inner">
                <h3> <?= $Partenaires->count() ?></h3>
                <p>Partenaires</p>
            </div>
            <div class="icon">
                <i class="fa fa-handshake-o"></i>
            </div>
            <a href="/admin/partenaires" class="small-box-footer">
                Plus d'infos <i class="fa fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6">
        <div class="small-box bg-green">
            <div class="inner">
                <h3> <?= $Utilisateurs->count() ?></h3>
                <p>Utilisateurs</p>
            </div>
            <div class="icon">
                <i class="fa fa-users"></i>
            </div>
            <a href="/admin/utilisateurs" class="small-box-footer">
                Plus d'infos <i class="fa fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</div>

<!-- Sections additionnelles -->
<div class="row">
    <div class="col-lg-3 col-md-6">
        <div class="small-box bg-orange">
            <div class="inner">
                <h3> <?= $Examens->count() ?></h3>
                <p>Examens</p>
            </div>
            <div class="icon">
                <i class="fa fa-graduation-cap"></i>
            </div>
            <a href="/admin/examens" class="small-box-footer">
                Plus d'infos <i class="fa fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6">
        <div class="small-box bg-maroon">
            <div class="inner">
                <h3> <?= $Concours->count() ?></h3>
                <p>Concours</p>
            </div>
            <div class="icon">
                <i class="fa fa-trophy"></i>
            </div>
            <a href="/admin/concours" class="small-box-footer">
                Plus d'infos <i class="fa fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6">
        <div class="small-box bg-navy">
            <div class="inner">
                <h3> <?= $Diplomes->count() ?></h3>
                <p>Diplômes</p>
            </div>
            <div class="icon">
                <i class="fa fa-certificate"></i>
            </div>
            <a href="/admin/diplomes" class="small-box-footer">
                Plus d'infos <i class="fa fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6">
        <div class="small-box bg-teal">
            <div class="inner">
                <h3> <?= $Newsletters->count() ?></h3>
                <p>Newsletters</p>
            </div>
            <div class="icon">
                <i class="fa fa-envelope"></i>
            </div>
            <a href="/admin/newsletters" class="small-box-footer">
                Plus d'infos <i class="fa fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</div>

<!-- Sections informatives -->
<div class="row">
    <div class="col-md-12">
        <div class="dashboard-section">
            <h3><i class="fa fa-info-circle"></i> Vue d'ensemble de la plateforme DEEP</h3>
            <div class="row">
                <div class="col-md-6">
                    <h4>Contenu du site</h4>
                    <ul class="list-unstyled">
                        <li><i class="fa fa-newspaper-o text-blue"></i> Actualités: <strong>{{ $Actualites->count() }}</strong></li>
                        <li><i class="fa fa-bullhorn text-red"></i> Communiqués: <strong>{{ $Communiques->count() }}</strong></li>
                        <li><i class="fa fa-image text-aqua"></i> Carrousels: <strong>{{ $Caroussels->count() }}</strong></li>
                        <li><i class="fa fa-flag text-yellow"></i> Activités: <strong>{{ $Activites->count() }}</strong></li>
                        <li><i class="fa fa-photo text-purple"></i> Médiathèque: <strong>{{ $Mediatheques->count() }}</strong></li>
                        <li><i class="fa fa-question-circle text-info"></i> FAQ: <strong>{{ $Faqs->count() }}</strong></li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h4>Structure et organisation</h4>
                    <ul class="list-unstyled">
                        <li><i class="fa fa-school text-blue"></i> Établissements: <strong>{{ $Etablissements->count() }}</strong></li>
                        <li><i class="fa fa-map-marker text-yellow"></i> Directions Régionales: <strong>{{ $DirectionsRegionales->count() }}</strong></li>
                        <li><i class="fa fa-book text-purple"></i> Filières: <strong>{{ $Filieres->count() }}</strong></li>
                        <li><i class="fa fa-users text-green"></i> Utilisateurs: <strong>{{ $Utilisateurs->count() }}</strong></li>
                        <li><i class="fa fa-handshake-o text-blue"></i> Partenaires: <strong>{{ $Partenaires->count() }}</strong></li>
                        <li><i class="fa fa-link text-teal"></i> Liens Externes: <strong>{{ $LiensExternes->count() }}</strong></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Graphiques simples avec les données disponibles -->
<div class="row">
    <div class="col-md-6">
        <div class="dashboard-section">
            <h3><i class="fa fa-pie-chart"></i> Répartition du contenu</h3>
            <div class="chart-container">
                <canvas id="contentChart"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="dashboard-section">
            <h3><i class="fa fa-bar-chart"></i> Statistiques des interactions</h3>
            <div class="chart-container">
                <canvas id="interactionChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Scripts pour les graphiques -->
<script>
    // Graphique de répartition du contenu
    const ctxContent = document.getElementById('contentChart').getContext('2d');
    new Chart(ctxContent, {
        type: 'doughnut',
        data: {
            labels: ['Actualités', 'Communiqués', 'Carrousels', 'Activités', 'Médiathèque'],
            datasets: [{
                data: [
                    {{ $Actualites->count() }},
                    {{ $Communiques->count() }},
                    {{ $Caroussels->count() }},
                    {{ $Activites->count() }},
                    {{ $Mediatheques->count() }}
                ],
                backgroundColor: ['#3c8dbc', '#dd4b39', '#f39c12', '#605ca8', '#00c0ef']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                }
            }
        }
    });

    // Graphique des interactions
    const ctxInteraction = document.getElementById('interactionChart').getContext('2d');
    new Chart(ctxInteraction, {
        type: 'bar',
        data: {
            labels: ['Demandes', 'Rendez-vous', 'Newsletters', 'FAQ', 'Partenaires'],
            datasets: [{
                label: 'Nombre total',
                data: [
                    {{ $Etablissements->count() }},
                    {{ $RendezVous->count() }},
                    {{ $Utilisateurs->count() }},
                    {{ $Faqs->count() }},
                    {{ $Partenaires->count() }}
                ],
                backgroundColor: ['#00a65a', '#3c8dbc', '#f39c12', '#605ca8', '#dd4b39']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
</script>