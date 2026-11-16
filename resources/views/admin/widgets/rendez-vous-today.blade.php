@if($count > 0)
    <div class="alert alert-info" style="margin-bottom: 0;">
        <h4 style="margin: 0 0 10px;">
            <i class="fa fa-calendar-check-o"></i> 
            {{ $count }} rendez-vous aujourd'hui
        </h4>
        <div class="progress" style="height: 8px; margin-bottom: 10px;">
            <div class="progress-bar progress-bar-info" style="width: {{ min(($count / max($total, 1)) * 100, 100) }}%"></div>
        </div>
        <small class="text-muted">
            {{ $total }} rendez-vous au total
        </small>
        <div style="margin-top: 10px;">
            <a href="/admin/rendez-vous?date={{ today()->format('Y-m-d') }}" class="btn btn-sm btn-info">
                <i class="fa fa-calendar"></i> Voir les rendez-vous du jour
            </a>
        </div>
    </div>
@else
    <div class="alert alert-secondary" style="margin-bottom: 0;">
        <h4 style="margin: 0;">
            <i class="fa fa-calendar-times-o"></i> 
            Aucun rendez-vous aujourd'hui
        </h4>
        <small class="text-muted">
            Pas de rendez-vous prévu pour aujourd'hui
        </small>
    </div>
@endif
