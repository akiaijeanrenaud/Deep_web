{{--
    Tableau de bord DEEP.
    Les variables viennent de App\Admin\Controllers\HomeController (inchangé) :
    chacune est une requête DB::table() dont on ne lit que le nombre de lignes.
--}}
@php
    $nb = function ($query) { return $query->count(); };

    $kpis = [
        ['Demandes reçues',      $nb($Demandes),       'demandes',       'Traiter'],
        ['Rendez-vous',          $nb($RendezVous),     'rendez-vous',    "Voir l'agenda"],
        ['Établissements',       $nb($Etablissements), 'etablissements', 'Gérer'],
        ['Communiqués publiés',  $nb($Communiques),    'communiques',    'Gérer'],
    ];

    $shortcuts = [
        ['Nouvelle actualité',  'actualites/create'],
        ['Nouveau communiqué',  'communiques/create'],
        ['Nouveau carrousel',   'caroussels/create'],
        ['Nouvel établissement','etablissements/create'],
    ];

    // [libellé, icône FontAwesome 4, requête, ressource]
    $groups = [
        'Contenu du site' => [
            ['Actualités',    'newspaper-o',     $Actualites,     'actualites'],
            ['Communiqués',   'bullhorn',        $Communiques,    'communiques'],
            ['Carrousels',    'image',           $Caroussels,     'caroussels'],
            ['Activités',     'flag-o',          $Activites,      'activites'],
            ['Médiathèque',   'photo',           $Mediatheques,   'mediatheques'],
            ['FAQ',           'question-circle', $Faqs,           'faqs'],
        ],
        'Établissements' => [
            ['Établissements',        'university',  $Etablissements,       'etablissements'],
            ['Directions régionales', 'map-marker',  $DirectionsRegionales, 'directions-regionales'],
            ['Filières',              'book',        $Filieres,             'filieres'],
            ['Partenaires',           'handshake-o', $Partenaires,          'partenaires'],
            ['Liens externes',        'link',        $LiensExternes,        'liens-externes'],
            ['Utilisateurs',          'users',       $Utilisateurs,         'utilisateurs'],
        ],
        'Démarches' => [
            ['Demandes',      'file-text-o',  $Demandes,      'demandes'],
            ['Transferts',    'exchange',     $Transferts,    'transferts'],
            ['Réaffectations','retweet',      $Reaffectations,'reaffectations'],
            ['Rendez-vous',   'calendar',     $RendezVous,    'rendez-vous'],
            ['Newsletters',   'envelope-o',   $Newsletters,   'newsletters'],
            ['Souscripteurs', 'user-plus',    $Souscripteurs, 'souscripteurs'],
        ],
        'Examens' => [
            ['Examens',   'pencil-square-o', $Examens,   'examens'],
            ['Concours',  'trophy',          $Concours,  'concours'],
            ['Diplômes',  'graduation-cap',  $Diplomes,  'diplomes'],
            ['Résultats', 'check-square-o',  $Resultats, 'resultats'],
        ],
    ];

    $user = \Encore\Admin\Facades\Admin::user();
@endphp

<style>
.deep-dash { font-family: 'Source Sans 3', system-ui, sans-serif; }
.deep-dash .dd-hello { display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; flex-wrap: wrap; margin-bottom: 22px; }
.deep-dash .dd-hello h2 { margin: 0 0 4px; font-size: 24px; font-weight: 800; font-family: 'Source Serif 4', Georgia, serif; }
.deep-dash .dd-hello p { margin: 0; color: #4D5B53; }
.deep-dash .dd-actions { display: flex; gap: 10px; flex-wrap: wrap; }
.deep-dash .dd-kpis { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; margin-bottom: 24px; }
.deep-dash .dd-card { background: #fff; border: 1px solid #DDE3DC; border-radius: 16px; }
.deep-dash .dd-kpi { padding: 20px 22px; display: flex; flex-direction: column; gap: 6px; }
.deep-dash .dd-kpi:first-child { border-top: 4px solid #FF8000; }
.deep-dash .dd-kpi .lbl { font-size: 12px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: #4D5B53; }
.deep-dash .dd-kpi .val { font-family: 'Source Serif 4', Georgia, serif; font-size: 40px; font-weight: 800; line-height: 1; font-variant-numeric: tabular-nums; }
.deep-dash .dd-kpi a { font-weight: 700; color: #14663B; }
.deep-dash .dd-groups { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 24px; margin-bottom: 24px; }
.deep-dash .dd-group h3 { margin: 0; padding: 18px 20px; font-size: 18px; font-weight: 700; font-family: 'Source Serif 4', Georgia, serif; border-bottom: 1px solid #E8ECE6; }
.deep-dash .dd-row { display: flex; align-items: center; gap: 14px; padding: 12px 20px; border-top: 1px solid #E8ECE6; color: #14201A; }
.deep-dash .dd-group h3 + .dd-row { border-top: 0; }
.deep-dash .dd-row:hover { background: #F8FAF7; text-decoration: none; color: #14201A; }
.deep-dash .dd-row .ic { width: 36px; height: 36px; border-radius: 10px; background: #E4F1E9; color: #14663B; display: flex; align-items: center; justify-content: center; flex: none; }
.deep-dash .dd-row .nm { flex: 1; font-weight: 600; }
.deep-dash .dd-row .ct { font-weight: 800; font-variant-numeric: tabular-nums; }
.deep-dash .dd-row .go { color: #9AA89F; }
.deep-dash .dd-charts { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 24px; }
.deep-dash .dd-chart { padding: 20px; }
.deep-dash .dd-chart h3 { margin: 0 0 14px; font-size: 18px; font-weight: 700; font-family: 'Source Serif 4', Georgia, serif; }
.deep-dash .dd-chart .box-c { position: relative; height: 300px; }
@media (max-width: 1100px) { .deep-dash .dd-kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 860px) { .deep-dash .dd-groups, .deep-dash .dd-charts { grid-template-columns: minmax(0, 1fr); } }
@media (max-width: 480px) { .deep-dash .dd-kpis { grid-template-columns: minmax(0, 1fr); } }
</style>

<div class="deep-dash">

    <div class="dd-hello">
        <div>
            <h2>Bonjour{{ $user ? ', '.$user->name : '' }}</h2>
            <p>Voici l'état de la plateforme DEEP.</p>
        </div>
        <div class="dd-actions">
            @foreach($shortcuts as $i => $s)
                <a href="{{ admin_url($s[1]) }}" class="btn {{ $i === 0 ? 'btn-primary' : 'btn-default' }}">+ {{ $s[0] }}</a>
            @endforeach
        </div>
    </div>

    <section class="dd-kpis" aria-label="Indicateurs principaux">
        @foreach($kpis as $k)
            <div class="dd-card dd-kpi">
                <span class="lbl">{{ $k[0] }}</span>
                <span class="val">{{ number_format($k[1], 0, ',', ' ') }}</span>
                <a href="{{ admin_url($k[2]) }}">{{ $k[3] }} →</a>
            </div>
        @endforeach
    </section>

    <section class="dd-groups" aria-label="Vue d'ensemble">
        @foreach($groups as $title => $items)
            <div class="dd-card dd-group">
                <h3>{{ $title }}</h3>
                @foreach($items as $it)
                    <a class="dd-row" href="{{ admin_url($it[3]) }}">
                        <span class="ic"><i class="fa fa-{{ $it[1] }}"></i></span>
                        <span class="nm">{{ $it[0] }}</span>
                        <span class="ct">{{ number_format($nb($it[2]), 0, ',', ' ') }}</span>
                        <span class="go"><i class="fa fa-angle-right"></i></span>
                    </a>
                @endforeach
            </div>
        @endforeach
    </section>

    <section class="dd-charts" aria-label="Graphiques">
        <div class="dd-card dd-chart">
            <h3>Répartition du contenu</h3>
            <div class="box-c"><canvas id="contentChart" role="img" aria-label="Répartition du contenu du site"></canvas></div>
        </div>
        <div class="dd-card dd-chart">
            <h3>Volumes par catégorie</h3>
            <div class="box-c"><canvas id="interactionChart" role="img" aria-label="Volumes par catégorie"></canvas></div>
        </div>
    </section>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.min.js"
    integrity="sha512-L0Shl7nXXzIlBSUUPpxrokqq4ojqgZFQczTYlGjzONGTDAcLremjwaWv5A+EDLnxhQzY5xUZPWLOLqYRkY0Cbw=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script>
(function () {
    var palette = ['#14663B', '#FF8000', '#0B3B24', '#7FA38D', '#FFB366'];
    var font = { family: "'Source Sans 3', system-ui, sans-serif" };

    // Répartition du contenu
    new Chart(document.getElementById('contentChart').getContext('2d'), {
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
                backgroundColor: palette,
                borderColor: '#fff',
                borderWidth: 3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '62%',
            plugins: { legend: { position: 'bottom', labels: { font: font, usePointStyle: true, padding: 16 } } }
        }
    });

    // Volumes par catégorie (mêmes données qu'avant, libellés alignés sur ces données)
    new Chart(document.getElementById('interactionChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: ['Établissements', 'Rendez-vous', 'Utilisateurs', 'FAQ', 'Partenaires'],
            datasets: [{
                label: 'Nombre total',
                data: [
                    {{ $Etablissements->count() }},
                    {{ $RendezVous->count() }},
                    {{ $Utilisateurs->count() }},
                    {{ $Faqs->count() }},
                    {{ $Partenaires->count() }}
                ],
                backgroundColor: '#14663B',
                hoverBackgroundColor: '#FF8000',
                borderRadius: 8,
                maxBarThickness: 48
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: { grid: { display: false }, ticks: { font: font } },
                y: { beginAtZero: true, grid: { color: '#E8ECE6' }, ticks: { font: font, precision: 0 } }
            },
            plugins: { legend: { display: false } }
        }
    });
})();
</script>
