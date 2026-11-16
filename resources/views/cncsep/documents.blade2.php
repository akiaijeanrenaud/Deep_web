@extends('layouts.app')

@section('title', 'Documents Annexes CNCSEP - METFPA-DEEP')

@section('content')
<!-- ===== PAGE HEADER ===== -->
<section class="page-section-ptb bg-overlay-black-70" data-img-src="https://picsum.photos/seed/cncsep-doc/1920/800.jpg">
  <div class="container">
    <div class="row">
      <div class="col-lg-12 text-center mt-80 mb-80 position-relative">
        <small style="color:var(--orange);letter-spacing:4px;text-transform:uppercase;font-size:11px;font-weight:700;">CNCSEP</small>
        <h1 class="text-white fw-6" style="font-size:42px;margin:15px 0 12px;">Documents Annexes</h1>
        <p class="text-white" style="opacity:0.85;max-width:600px;margin:0 auto;">
          Accédez à tous les formulaires, guides et documents administratifs du CNCSEP.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- ===== CATÉGORIES DE DOCUMENTS ===== -->
<section class="page-section-ptb">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="section-header">
          <span class="s-label">Ressources</span>
          <h2>Documents Disponibles</h2>
          <div class="s-divider"></div>
          <p>Tous les documents nécessaires pour vos démarches administratives</p>
        </div>
      </div>
    </div>
    
    @if($documents->count() > 0)
      <div class="row">
        @foreach($documents as $document)
          <div class="col-lg-4 col-md-6 mb-30">
            <div class="document-card" style="background:#fff;padding:35px;border-radius:18px;
                        box-shadow:0 12px 35px rgba(0,0,0,0.08);text-align:center;height:100%;
                        transition:all 0.4s ease;border-bottom:4px solid var(--vert);position:relative;">
              
              <!-- Badge NOUVEAU pour les documents récents -->
              @if($document->created_at && $document->created_at->diffInDays(now()) <= 7)
                <div style="position:absolute;top:15px;right:15px;z-index:10;">
                  <span style="background:linear-gradient(135deg, #ff4444, #cc0000);color:#fff;
                               font-size:9px;font-weight:700;padding:3px 10px;border-radius:15px;
                               text-transform:uppercase;letter-spacing:1px;animation:pulse-badge 2s infinite;">
                    NOUVEAU
                  </span>
                </div>
              @endif
              
              <!-- Icône du document -->
              <div style="width:90px;height:90px;background:linear-gradient(135deg, var(--vert-light), #e8f5ee);
                          border-radius:50%;display:flex;align-items:center;justify-content:center;
                          margin:0 auto 25px;box-shadow:0 8px 20px rgba(26,107,60,0.15);">
                <i class="far fa-file-pdf" style="color:var(--vert);font-size:40px;"></i>
              </div>
              
              <!-- Titre et description -->
              <h3 style="color:var(--noir-titre);font-size:18px;font-weight:800;margin:0 0 15px;line-height:1.3;">
                {{ $document->titre }}
              </h3>
              
              <div style="margin-bottom:20px;">
                @if($document->categorie)
                  <span style="display:inline-block;background:var(--vert-light);color:var(--vert);
                               padding:5px 12px;border-radius:15px;font-size:11px;font-weight:600;">
                    <i class="fas fa-folder"></i> {{ ucfirst($document->categorie) }}
                  </span>
                @endif
              </div>
              
              <p style="color:#666;font-size:13px;line-height:1.6;margin:0 0 20px;">
                {{ Str::limit($document->description ?? 'Document administratif important pour vos démarches', 80) }}
              </p>
              
              <!-- Date et taille -->
              <div style="margin-bottom:25px;">
                <p style="color:#999;font-size:11px;margin:0;">
                  <i class="fas fa-calendar"></i> 
                  {{ \Carbon\Carbon::parse($document->date_publication)->format('d F Y') }}
                </p>
                @if($document->fichier)
                  <p style="color:#999;font-size:11px;margin:5px 0 0;">
                    <i class="far fa-file"></i> {{ strtoupper(pathinfo($document->fichier, PATHINFO_EXTENSION)) }} 
                    ({{ number_format(($document->taille ?? 0) / 1024, 1) }} KB)
                  </p>
                @endif
              </div>
              
              <!-- Bouton de téléchargement -->
              @if($document->fichier)
                <a href="{{ route('communiques.telecharger', $document->id) }}" download
                   class="blink-download-btn" style="display:inline-block;background:linear-gradient(135deg, var(--vert), var(--vert-dark));
                          color:#fff;padding:15px 25px;border-radius:8px;text-decoration:none;
                          font-weight:700;transition:all 0.3s ease;width:100%;box-shadow:0 5px 15px rgba(26,107,60,0.3);
                          animation:blink-download 3s infinite;">
                  <i class="fas fa-download"></i> Télécharger PDF
                </a>
              @else
                <div style="background:#f8f9fa;padding:15px;border-radius:8px;">
                  <span style="color:#999;font-size:13px;">
                    <i class="fa fa-clock-o"></i> Document en préparation
                  </span>
                </div>
              @endif
            </div>
          </div>
        @endforeach
      </div>
      
      <!-- Pagination -->
      <div class="row">
        <div class="col-lg-12">
          <div style="text-align:center;">
            {{ $documents->links() }}
          </div>
        </div>
      </div>
    @else
      <!-- Message si aucun document -->
      <div class="row">
        <div class="col-lg-12">
          <div style="background:#fff;padding:80px;border-radius:20px;text-align:center;
                      box-shadow:0 15px 40px rgba(0,0,0,0.08);">
            <div style="width:100px;height:100px;background:#f8f9fa;border-radius:50%;
                        display:flex;align-items:center;justify-content:center;margin:0 auto 30px;">
              <i class="fas fa-folder-open" style="color:#ddd;font-size:45px;"></i>
            </div>
            <h3 style="color:#666;font-size:28px;font-weight:800;margin:0 0 15px;">
              Documents en préparation
            </h3>
            <p style="color:#999;font-size:16px;margin:0 0 25px;">
              Les documents annexes du CNCSEP seront bientôt disponibles.
            </p>
            <div style="display:inline-block;background:var(--vert-light);color:var(--vert);
                        padding:10px 20px;border-radius:25px;font-size:12px;font-weight:600;">
              <i class="far fa-clock"></i> Prochainement disponible
            </div>
          </div>
        </div>
      </div>
    @endif
  </div>
</section>

<!-- ===== GUIDE UTILISATION ===== -->
<section class="page-section-ptb bg-light">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="section-header">
          <span class="s-label">Aide</span>
          <h2>Guide d'Utilisation</h2>
          <div class="s-divider"></div>
          <p>Comment utiliser les documents du CNCSEP</p>
        </div>
      </div>
    </div>
    
    <div class="row">
      <div class="col-lg-4 col-md-6 mb-30">
        <div style="background:#fff;padding:35px;border-radius:18px;text-align:center;height:100%;
                    box-shadow:0 8px 25px rgba(0,0,0,0.06);transition:all 0.3s ease;">
          <div style="width:70px;height:70px;background:var(--orange-light);
                      border-radius:50%;display:flex;align-items:center;justify-content:center;
                      margin:0 auto 25px;box-shadow:0 5px 15px rgba(255,128,0,0.2);">
            <i class="fa fa-download" style="color:var(--orange);font-size:28px;"></i>
          </div>
          <h4 style="color:var(--noir-titre);font-size:16px;font-weight:800;margin:0 0 15px;">
            1. Télécharger
          </h4>
          <p style="color:#666;font-size:14px;line-height:1.6;margin:0;">
            Cliquez sur le bouton de téléchargement clignotant pour obtenir le document au format PDF
          </p>
        </div>
      </div>
      
      <div class="col-lg-4 col-md-6 mb-30">
        <div style="background:#fff;padding:35px;border-radius:18px;text-align:center;height:100%;
                    box-shadow:0 8px 25px rgba(0,0,0,0.06);transition:all 0.3s ease;">
          <div style="width:70px;height:70px;background:var(--vert-light);
                      border-radius:50%;display:flex;align-items:center;justify-content:center;
                      margin:0 auto 25px;box-shadow:0 5px 15px rgba(26,107,60,0.2);">
            <i class="fa fa-print" style="color:var(--vert);font-size:28px;"></i>
          </div>
          <h4 style="color:var(--noir-titre);font-size:16px;font-weight:800;margin:0 0 15px;">
            2. Imprimer
          </h4>
          <p style="color:#666;font-size:14px;line-height:1.6;margin:0;">
            Imprimez le document remplissable pour le compléter manuellement si nécessaire
          </p>
        </div>
      </div>
      
      <div class="col-lg-4 col-md-6 mb-30">
        <div style="background:#fff;padding:35px;border-radius:18px;text-align:center;height:100%;
                    box-shadow:0 8px 25px rgba(0,0,0,0.06);transition:all 0.3s ease;">
          <div style="width:70px;height:70px;background:var(--orange-light);
                      border-radius:50%;display:flex;align-items:center;justify-content:center;
                      margin:0 auto 25px;box-shadow:0 5px 15px rgba(255,128,0,0.2);">
            <i class="fa fa-envelope" style="color:var(--orange);font-size:28px;"></i>
          </div>
          <h4 style="color:var(--noir-titre);font-size:16px;font-weight:800;margin:0 0 15px;">
            3. Soumettre
          </h4>
          <p style="color:#666;font-size:14px;line-height:1.6;margin:0;">
            Soumettez votre dossier complété selon les instructions du document
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== RETOUR ===== -->
<section class="page-section-ptb">
  <div class="container">
    <div class="row">
      <div class="col-lg-12 text-center">
        <a href="{{ route('cncsep.index') }}" 
           style="display:inline-block;background:var(--vert);color:#fff;padding:15px 35px;
                  border-radius:8px;text-decoration:none;font-weight:700;transition:all 0.3s ease;
                  box-shadow:0 5px 15px rgba(26,107,60,0.3);">
          <i class="fa fa-arrow-left"></i> Retour au CNCSEP
        </a>
      </div>
    </div>
  </div>
</section>

<style>
/* Animation de clignotement pour les boutons de téléchargement */
@keyframes blink-download {
  0%, 100% { 
    opacity: 1; 
    transform: translateY(0);
    box-shadow: 0 5px 15px rgba(26,107,60,0.3);
  }
  50% { 
    opacity: 0.8; 
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(26,107,60,0.5);
  }
}

.blink-download-btn {
  animation: blink-download 3s infinite;
}

/* Animation pour le badge NOUVEAU */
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

/* Effet hover sur les cartes de documents */
.document-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 25px 60px rgba(26,107,60,0.25);
  border-bottom-color: var(--orange);
}

.document-card:hover .blink-download-btn {
  animation: none;
  background: linear-gradient(135deg, var(--orange), var(--orange-dark));
  transform: translateY(-2px);
}

/* Effet hover sur les cartes du guide */
.document-card:hover, .guide-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 15px 40px rgba(0,0,0,0.15);
}

/* Style pour les liens de pagination */
.pagination .page-link {
  color: var(--vert);
  border-color: var(--vert-light);
}

.pagination .page-item.active .page-link {
  background: var(--vert);
  border-color: var(--vert);
}

.pagination .page-link:hover {
  color: var(--orange);
  background: var(--vert-light);
}
</style>
@endsection
