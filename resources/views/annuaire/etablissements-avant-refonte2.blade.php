@extends('layouts.app')

@section('title', 'Nos Établissements - METFPA-DEEP')

@section('content')
{{-- ===== HERO SECTION ===== --}}
<section class="page-section-ptb" style="background: linear-gradient(135deg, var(--vert) 0%, var(--vert-dark) 100%); position: relative; overflow: hidden;">
  <div class="container">
    <div class="row">
      <div class="col-lg-12 text-center">
        <div class="page-header-content">
          <span class="s-label">
            <i class="fa fa-school me-2"></i> Annuaire
          </span>
          <h1 style="color: #fff; font-size: clamp(28px, 4vw, 42px); font-weight: 900; margin: 20px 0 30px;">
            Nos Établissements
          </h1>
          <p style="color: rgba(255,255,255,0.85); font-size: 16px; max-width: 600px; margin: 0 auto 40px; line-height: 1.8;">
            Découvrez l'ensemble des établissements d'enseignement privés agréés par la DEEP sur tout le territoire national.
          </p>
          <div class="breadcrumb-wrapper">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb justify-content-center" style="background: rgba(255,255,255,0.1); border-radius: 30px; padding: 12px 25px;">
                <li class="breadcrumb-item"><a href="/" style="color: rgba(255,255,255,0.8);"><i class="fa fa-home me-1"></i> Accueil</a></li>
                <li class="breadcrumb-item active" style="color: #fff;">Nos Établissements</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="hero-deco" aria-hidden="true" style="position: absolute; inset: 0; pointer-events: none; overflow: hidden;">
    <span class="deco-circle" style="position: absolute; border-radius: 50%; border: 1px solid rgba(255,255,255,0.06); width: 400px; height: 400px; top: -100px; right: -100px;"></span>
    <span class="deco-circle" style="position: absolute; border-radius: 50%; border-color: rgba(255,128,0,0.10); background: rgba(255,128,0,0.04); width: 250px; height: 250px; bottom: -60px; left: -60px;"></span>
  </div>
</section>

{{-- CONTENU --}}
<section class="section-ptb section-bg">
  <div class="container">

    {{-- FORMULAIRE DE FILTRE --}}
    <form method="GET" action="{{ route('annuaire.etablissements') }}" id="filterForm">
      <div style="background:#fff; border-radius:var(--radius-lg); padding:25px 30px; box-shadow:var(--shadow-md); margin-bottom:30px;">
        <div class="row align-items-end g-3">

          {{-- Recherche par nom --}}
          <div class="col-md-5">
            <label class="form-label" style="font-weight:600; color:var(--noir-titre);">
              <i class="fa fa-search me-2" style="color:var(--orange);"></i> Nom de l'établissement
            </label>
            <input type="text"
              name="search"
              class="form-control"
              placeholder="Rechercher..."
              value="{{ request('search') }}"
              style="border:2px solid #e9ecef; border-radius:8px; padding:6px 16px; font-size:14px; height:46px;">
          </div>

          {{-- Filtre par région --}}
          <div class="col-md-4">
            <label class="form-label" style="font-weight:600; color:var(--noir-titre);">
              <i class="fa fa-map-marker-alt me-2" style="color:var(--orange);"></i> Région
            </label>
            <select name="region" class="form-select" style="border:2px solid #e9ecef; border-radius:8px; padding:6px 12px; font-size:14px; height:46px;">
              <option value="">Toutes les régions</option>
              @foreach($etablissements as $i => $etablissement)
                <option value="{{ $etablissement->directions_regionale->chef_lieu ?? '—' }}" {{ $etablissement->directions_regionale->chef_lieu ?? '—' }}>
                  {{ $etablissement->directions_regionale->chef_lieu ?? '—' }}
                </option>
              @endforeach
            </select>
          </div>

          {{-- Boutons --}}
          <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn w-100" style="background:var(--orange); color:#fff; border:none; height:46px; border-radius:8px; font-weight:600;">
              <i class="fa fa-filter me-2"></i> Filtrer
            </button>
            @if(request('search') || request('region'))
              {{-- bouton reset --}}
              <a href="{{ route('annuaire.etablissements') }}" class="btn" style="background:#f0f0f0; color:#555; border:none; 
              height:46px; width:46px; border-radius:8px; display:flex; align-items:center; 
              justify-content:center; flex-shrink:0;">
                <i class="fa fa-times"></i>
              </a>
            @endif
          </div>

        </div>
      </div>
    </form>

    {{-- COMPTEUR --}}
    <div style="margin-bottom:20px; color:var(--gris-texte); font-size:14px;">
      <strong style="color:var(--orange);">{{ $etablissements->total() }}</strong> établissement(s) trouvé(s)
      @if(request('search'))
        pour <em>"{{ request('search') }}"</em>
      @endif
      @if(request('region'))
        dans <em>{{ request('region') }}</em>
      @endif
    </div>

    {{-- TABLEAU --}}
    @if($etablissements->count() > 0)
      <div style="background:#fff; border-radius:var(--radius-lg); box-shadow:var(--shadow-md); overflow:hidden;">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead style="background:linear-gradient(135deg, var(--vert), var(--vert-dark));">
              <tr>
                <!-- <th style="color:#fff; font-size:13px; text-transform:uppercase; letter-spacing:1px; border:none; padding:18px 15px; width:70px;">
                  <i class="fa fa-trophy me-1"></i> Rang
                </th> -->
                <th style="color:#fff; font-size:13px; text-transform:uppercase; letter-spacing:1px; border:none; padding:18px 15px;">
                  Établissement
                </th>
                <th style="color:#fff; font-size:13px; text-transform:uppercase; letter-spacing:1px; border:none; padding:18px 15px;">
                  <i class="fa fa-map-marker-alt me-1"></i> Région
                </th>
                <th style="color:#fff; font-size:13px; text-transform:uppercase; letter-spacing:1px; border:none; padding:18px 15px;">
                  <i class="fa fa-phone me-1"></i> Contact
                </th>
              </tr>
            </thead>
            <tbody>
              @foreach($etablissements as $i => $etablissement)
                {{-- Le vrai rang global = position sur la page courante + offset de pagination --}}
                @php $rang = ($etablissements->currentPage() - 1) * $etablissements->perPage() + $i + 1; @endphp
                <tr style="border-bottom:1px solid #f0f0f0;">

                  {{-- Rang --}}
                  <!-- <td style="padding:18px 15px; vertical-align:middle;">
                    <div style="
                      width:{{ $rang <= 3 ? '40px' : '36px' }}; height:{{ $rang <= 3 ? '40px' : '36px' }};
                      border-radius:50%; display:flex; align-items:center; justify-content:center;
                      font-weight:{{ $rang <= 3 ? '800' : '600' }};
                      font-size:{{ $rang <= 3 ? '16px' : '14px' }};
                      background:{{ $rang <= 3 ? 'var(--orange)' : 'var(--gris-clair)' }};
                      color:{{ $rang <= 3 ? '#fff' : 'var(--gris-texte)' }};
                      {{ $rang <= 3 ? 'box-shadow:0 4px 15px rgba(255,128,0,0.3);' : '' }}
                    ">{{ $rang }}</div>
                  </td> -->

                  {{-- Établissement --}}
                  <td style="padding:18px 15px; vertical-align:middle;">
                    <div style="font-size:15px; font-weight:700; color:var(--noir-titre); margin-bottom:3px;">
                      {{ $etablissement->nom ?? '—' }}
                    </div>
                    <!-- <div style="font-size:12px; color:#999;">
                      Code : {{ $etablissement->code ?? 'N/A' }}
                    </div> -->
                  </td>

                  {{-- Région --}}
                  <td style="padding:18px 15px; vertical-align:middle;">
                    <i class="fa fa-map-marker-alt" style="color:var(--orange); font-size:12px; margin-right:6px;"></i>
                    <span style="font-size:13px; color:var(--gris-texte); font-weight:500;">
                      {{ $etablissement->directions_regionale->chef_lieu ?? '—' }}
                    </span>
                  </td>

                  {{-- Contact --}}
                  <td style="padding:18px 15px; vertical-align:middle;">
                    <i class="fa fa-phone" style="color:var(--vert); font-size:12px; margin-right:6px;"></i>
                    <span style="font-size:13px; color:var(--gris-texte);">
                      {{ $etablissement->contact ?? 'Non renseigné' }}
                    </span>
                  </td>

                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>

      {{-- PAGINATION --}}
      <div class="d-flex justify-content-center mt-4">
        {{ $etablissements->appends(request()->query())->links() }}
      </div>

    @else
      {{-- AUCUN RÉSULTAT --}}
      <div style="text-align:center; padding:60px 20px; background:#fff; border-radius:var(--radius-lg); box-shadow:var(--shadow-md);">
        <i class="fa fa-search" style="font-size:40px; color:#ddd; display:block; margin-bottom:16px;"></i>
        <h4 style="color:#888; font-weight:700; margin-bottom:8px;">Aucun résultat</h4>
        <p style="color:#aaa; font-size:14px; margin-bottom:20px;">
          Aucun établissement ne correspond à votre recherche.
        </p>
        <a href="{{ route('annuaire.etablissements') }}" class="btn" style="background:var(--orange); color:#fff; border:none; padding:10px 24px; border-radius:8px;">
          <i class="fa fa-refresh me-2"></i> Réinitialiser
        </a>
      </div>
    @endif

  </div>
</section>


@endsection