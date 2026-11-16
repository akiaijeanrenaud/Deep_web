@if($count > 0)
    <div class="alert alert-warning" style="margin-bottom: 0;">
        <h4 style="margin: 0 0 10px;">
            <i class="fa fa-exclamation-triangle"></i> 
            {{ $count }} demande{{ $count > 1 ? 's' : '' }} en attente de traitement
        </h4>
        <div class="progress" style="height: 8px; margin-bottom: 10px;">
            <div class="progress-bar progress-bar-warning" style="width: {{ ($count / max($total, 1)) * 100 }}%"></div>
        </div>
        <small class="text-muted">
            {{ $total }} demande{{ $total > 1 ? 's' : '' }} au total
            @if($total > 0)
                ({{ round(($count / $total) * 100, 1) }}% en attente)
            @endif
        </small>
        <div style="margin-top: 10px;">
            <a href="/admin/demandes?statut=en_attente" class="btn btn-sm btn-warning">
                <i class="fa fa-list"></i> Voir les demandes en attente
            </a>
        </div>
    </div>
@else
    <div class="alert alert-success" style="margin-bottom: 0;">
        <h4 style="margin: 0;">
            <i class="fa fa-check-circle"></i> 
            Aucune demande en attente
        </h4>
        <small class="text-muted">
            Toutes les demandes ont été traitées
        </small>
    </div>
@endif
