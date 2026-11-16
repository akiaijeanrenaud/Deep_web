@extends('layouts.app')

@section('title', 'Liste des Directions Régionales - METFPA-DEEP')

@section('content')

{{-- HERO --}}
<section class="page-section-ptb" style="background: linear-gradient(135deg, var(--vert) 0%, var(--vert-dark) 100%); position: relative; overflow: hidden;">
  <div class="container">
    <div class="col-lg-12 text-center">
      <span class="s-label"><i class="fa fa-map-marker-alt me-2"></i> Annuaire</span>
      <h1 style="color:#fff; font-size:clamp(28px,4vw,42px); font-weight:900; margin:20px 0 30px;">
        Liste des Directions Régionales
      </h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb justify-content-center" style="background:rgba(255,255,255,0.1); border-radius:30px; padding:12px 25px;">
          <li class="breadcrumb-item"><a href="/" style="color:rgba(255,255,255,0.8);"><i class="fa fa-home me-1"></i> Accueil</a></li>
          <li class="breadcrumb-item" style="color:rgba(255,255,255,0.8);">Annuaire</li>
          <li class="breadcrumb-item active"><a href="{{ route('annuaire.liste-dr') }}" style="color:#fff;">Liste des Directions Régionales</a></li>
        </ol>
      </nav>
    </div>
  </div>
</section>

{{-- CONTENU --}}
<section class="section-ptb section-bg">
  <div class="container">

    {{-- FORMULAIRE DE FILTRE --}}
    <form method="GET" action="{{ route('annuaire.liste-dr') }}" id="filterForm">
      <div style="background:#fff; border-radius:var(--radius-lg); padding:25px 30px; box-shadow:var(--shadow-md); margin-bottom:30px;">
        <div class="row align-items-end g-3">

          {{-- Recherche par nom --}}
          <div class="col-md-5">
            <label class="form-label" style="font-weight:600; color:var(--noir-titre);">
              <i class="fa fa-search me-2" style="color:var(--orange);"></i> Nom de la direction
            </label>
            <input type="text"
              name="search"
              class="form-control"
              placeholder="Rechercher par nom ou libellé..."
              value="{{ request('search') }}"
              style="border:2px solid #e9ecef; border-radius:8px; padding:6px 16px; font-size:14px; height:46px;">
          </div>

          {{-- Filtre par région --}}
          <div class="col-md-4">
            <label class="form-label" style="font-weight:600; color:var(--noir-titre);">
              <i class="fa fa-map-marker-alt me-2" style="color:var(--orange);"></i> Chef-lieu
            </label>
            <select name="chef_lieu" class="form-select" style="border:2px solid #e9ecef; border-radius:8px; padding:6px 12px; font-size:14px; height:46px;">
              <option value="">Tous les chef-lieux</option>
              
              @foreach($chefsLieux as $cl)
                <option value="{{ $cl }}" {{ request('chef_lieu') == $cl ? 'selected' : '' }}>
                  {{ $cl }}
                </option>
              @endforeach
            </select>
          </div>

          {{-- Boutons --}}
          <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn w-100" style="background:var(--orange); color:#fff; border:none; height:46px; border-radius:8px; font-weight:600;">
              <i class="fa fa-filter me-2"></i> Filtrer
            </button>
            @if(request('search') || request('chef_lieu'))
              <a href="{{ route('annuaire.liste-dr') }}" class="btn" style="background:#f0f0f0; color:#555; border:none; height:46px; width:46px; border-radius:8px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                <i class="fa fa-times"></i>
              </a>
            @endif
          </div>

        </div>
      </div>
    </form>

    {{-- COMPTEUR --}}
    <div style="margin-bottom:20px; color:var(--gris-texte); font-size:14px;">
      <strong style="color:var(--orange);">{{ $directions->total() }}</strong> direction(s) trouvée(s)
      @if(request('search'))
        pour <em>"{{ request('search') }}"</em>
      @endif
      @if(request('chef_lieu'))
        - chef-lieu : <em>{{ request('chef_lieu') }}</em>
      @endif
    </div>

    {{-- TABLEAU --}}
    @if($directions->count() > 0)
      <div style="background:#fff; border-radius:var(--radius-lg); box-shadow:var(--shadow-md); overflow:hidden;">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead style="background:linear-gradient(135deg, var(--vert), var(--vert-dark));">
              <tr>
                <th style="color:#fff; font-size:13px; text-transform:uppercase; letter-spacing:1px; border:none; padding:18px 15px; width:60px;">N°</th>
                <th style="color:#fff; font-size:13px; text-transform:uppercase; letter-spacing:1px; border:none; padding:18px 15px;">
                  <i class="fa fa-user me-1"></i> Nom de la DR
                </th>
                <th style="color:#fff; font-size:13px; text-transform:uppercase; letter-spacing:1px; border:none; padding:18px 15px;">
                  <i class="fa fa-map-marker-alt me-1"></i> Chef-lieu
                </th>
                <th style="color:#fff; font-size:13px; text-transform:uppercase; letter-spacing:1px; border:none; padding:18px 15px;">
                  <i class="fa fa-tag me-1"></i> Libellé
                </th>
                <th style="color:#fff; font-size:13px; text-transform:uppercase; letter-spacing:1px; border:none; padding:18px 15px;">
                  <i class="fa fa-globe me-1"></i> Ressort Territorial
                </th>
                <th style="color:#fff; font-size:13px; text-transform:uppercase; letter-spacing:1px; border:none; padding:18px 15px;">
                  <i class="fa fa-phone me-1"></i> Contact
                </th>
              </tr>
            </thead>
            <tbody>
              @foreach($directions as $i => $dr)
                @php $num = ($directions->currentPage() - 1) * $directions->perPage() + $i + 1; @endphp
                <tr style="border-bottom:1px solid #f0f0f0;">

                  <td style="padding:18px 15px; vertical-align:middle;">
                    <div style="width:36px; height:36px; border-radius:50%; background:var(--orange-light); color:var(--orange); display:flex; align-items:center; justify-content:center; font-weight:700; font-size:13px;">
                      {{ $num }}
                    </div>
                  </td>

                  <td style="padding:18px 15px; vertical-align:middle;">
                    <div style="font-size:15px; font-weight:700; color:var(--noir-titre); margin-bottom:4px;">
                      {{ $dr->nom_et_prenom ?? 'â' }}
                    </div>
                    <span style="background:var(--vert); color:#fff; padding:3px 8px; border-radius:10px; font-size:10px; font-weight:600; text-transform:uppercase;">
                      DR
                    </span>
                  </td>

                  <td style="padding:18px 15px; vertical-align:middle;">
                    <i class="fa fa-map-pin" style="color:var(--orange); font-size:12px; margin-right:6px;"></i>
                    <span style="font-size:13px; color:var(--gris-texte); font-weight:500;">
                      {{ $dr->chef_lieu ?? 'â' }}
                    </span>
                  </td>

                  <td style="padding:18px 15px; vertical-align:middle;">
                    <span style="background:var(--vert-light); color:var(--vert); padding:5px 12px; border-radius:15px; font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:0.5px;">
                      {{ $dr->libelle ?? 'â' }}
                    </span>
                  </td>

                  <td style="padding:18px 15px; vertical-align:middle;">
                    <span style="font-size:13px; color:var(--gris-texte); line-height:1.4;">
                      {{ $dr->ressort_territorial ?? 'â' }}
                    </span>
                  </td>

                  <td style="padding:18px 15px; vertical-align:middle;">
                    <div style="display:flex; flex-direction:column; gap:6px;">
                      @if($dr->contact)
                        <a href="tel:{{ $dr->contact }}"
                           style="background:var(--orange-light); color:var(--orange); padding:6px 10px; border-radius:6px; font-size:12px; font-weight:600; text-decoration:none; display:inline-flex; align-items:center; gap:5px; width:fit-content;">
                          <i class="fa fa-phone"></i> {{ $dr->contact }}
                        </a>
                      @endif
                      @if($dr->email)
                        <a href="mailto:{{ $dr->email }}"
                           style="background:var(--vert-light); color:var(--vert); padding:6px 10px; border-radius:6px; font-size:12px; font-weight:600; text-decoration:none; display:inline-flex; align-items:center; gap:5px; width:fit-content;">
                          <i class="fa fa-envelope"></i> {{ $dr->email }}
                        </a>
                      @endif
                      @if(!$dr->contact && !$dr->email)
                        <span style="color:#aaa; font-size:13px;">Non renseigné</span>
                      @endif
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>

      {{-- PAGINATION --}}
      <div class="d-flex justify-content-center mt-4">
        {{ $directions->appends(request()->query())->links() }} 
      </div>

    @else
      {{-- AUCUN RÉSULTAT --}}
      <div style="text-align:center; padding:60px 20px; background:#fff; border-radius:var(--radius-lg); box-shadow:var(--shadow-md);">
        <i class="fa fa-search" style="font-size:40px; color:#ddd; display:block; margin-bottom:16px;"></i>
        <h4 style="color:#888; font-weight:700; margin-bottom:8px;">Aucun résultat</h4>
        <p style="color:#aaa; font-size:14px; margin-bottom:20px;">
          Aucune direction régionale ne correspond à votre recherche.
        </p>
        <a href="{{ route('annuaire.liste-dr') }}" class="btn" style="background:var(--orange); color:#fff; border:none; padding:10px 24px; border-radius:8px;">
          <i class="fa fa-refresh me-2"></i> Réinitialiser
        </a>
      </div>
    @endif

  </div>
</section>

@endsection