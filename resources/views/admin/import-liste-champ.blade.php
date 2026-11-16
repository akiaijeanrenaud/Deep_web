{{-- Champ « Importer une liste » affiché au-dessus du tableau (Établissements, Directions régionales). --}}
<form class="import-champ" action="{{ admin_url('import-liste/' . $type) }}" method="POST" enctype="multipart/form-data">
  @csrf
  <label for="import-fichier-{{ $type }}"><i class="fa fa-upload"></i> {{ $libelle }}</label>
  <input type="file" id="import-fichier-{{ $type }}" name="fichier" accept=".pdf,.docx" required>
  <button type="submit" class="btn btn-sm btn-primary"><i class="fa fa-search"></i> Analyser le fichier</button>
  <span class="text-muted">PDF ou Word (.docx) — vous vérifiez les lignes avant l'enregistrement.</span>
</form>
