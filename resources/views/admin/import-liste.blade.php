{{-- Importation d'une liste (PDF ou Word) : choix du fichier puis aperçu. --}}
<div class="box box-success">
  <div class="box-header with-border">
    <h3 class="box-title"><i class="fa fa-upload"></i> Fichier à importer</h3>
    <div class="box-tools"><a href="{{ admin_url($c['retour']) }}" class="btn btn-sm btn-default"><i class="fa fa-list"></i> Retour à la liste</a></div>
  </div>
  <form action="{{ admin_url('import-liste/' . $type) }}" method="POST" enctype="multipart/form-data" class="form-horizontal">
    @csrf
    <div class="box-body">
      <p class="text-muted" style="margin-bottom:14px">{{ $c['aide'] }}</p>
      <div class="form-group {{ $errors->has('fichier') ? 'has-error' : '' }}">
        <label class="col-sm-2 control-label">Fichier PDF ou Word</label>
        <div class="col-sm-8">
          <input type="file" name="fichier" accept=".pdf,.docx" class="form-control" required>
          @foreach($errors->get('fichier') as $m)<span class="help-block"><i class="fa fa-times-circle-o"></i> {{ $m }}</span>@endforeach
          <span class="help-block">Formats : PDF (texte) ou Word <strong>.docx</strong>. 10 Mo maximum. Un fichier Word ancien (.doc) doit d'abord être enregistré en .docx.</span>
        </div>
      </div>
    </div>
    <div class="box-footer">
      <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Analyser le fichier</button>
    </div>
  </form>
</div>

@if(isset($erreur) && $erreur)
  <div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> {{ $erreur }}</div>
@endif

@if(is_array($lignes) && count($lignes))
  @php $nouveaux = collect($lignes)->where('doublon', false)->count(); @endphp
  <form action="{{ admin_url('import-liste/' . $type . '/confirmer') }}" method="POST">
    @csrf
    <div class="box box-primary">
      <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-table"></i> Lignes reconnues dans « {{ $nomFichier ?? 'le fichier' }} »</h3>
        <div class="box-tools"><span class="label label-success">{{ $nouveaux }} nouvelle(s)</span> <span class="label label-default">{{ count($lignes) - $nouveaux }} déjà présente(s)</span></div>
      </div>
      <div class="box-body table-responsive no-padding">
        <table class="table table-hover">
          <thead>
            <tr>
              <th style="width:44px"><input type="checkbox" id="import-tout" checked title="Tout cocher / décocher"></th>
              <th>N°</th>
              @foreach($c['colonnes'] as $libelle)<th>{{ $libelle }}</th>@endforeach
              <th>État</th>
            </tr>
          </thead>
          <tbody>
            @foreach($lignes as $i => $l)
              <tr @if(!empty($l['doublon'])) style="opacity:.6" @endif>
                <td><input type="checkbox" class="import-ligne" name="lignes[]" value="{{ $i }}" @if(empty($l['doublon'])) checked @else disabled @endif></td>
                <td>{{ $i + 1 }}</td>
                @foreach($c['colonnes'] as $champ => $libelle)
                  <td>{{ $l[$champ] ?? '' }}</td>
                @endforeach
                <td>@if(!empty($l['doublon']))<span class="label label-default">Déjà présente</span>@else<span class="label label-success">Nouvelle</span>@endif</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div class="box-footer">
        <button type="submit" class="btn btn-success"><i class="fa fa-check"></i> Importer les lignes cochées</button>
        <a href="{{ admin_url('import-liste/' . $type) }}" class="btn btn-default">Annuler</a>
        <span class="text-muted" style="margin-left:12px">Les lignes « déjà présentes » ne sont pas réimportées.</span>
      </div>
    </div>
  </form>
  <script>
    (function () {
      var t = document.getElementById('import-tout');
      if (t) t.addEventListener('change', function () {
        document.querySelectorAll('.import-ligne:not(:disabled)').forEach(function (c) { c.checked = t.checked; });
      });
    })();
  </script>
@endif
