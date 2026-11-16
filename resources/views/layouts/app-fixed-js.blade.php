<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'METFPA-DEEP')</title>
    
    <!-- CSS Critical Inline -->
    <style>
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
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            line-height: 1.6;
            color: var(--noir-titre);
        }
        
        .page-section-ptb {
            padding: 80px 0;
        }
        
        .black-bg {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: #fff;
        }
        
        .text-center {
            text-align: center;
        }
        
        .btn-orange {
            background: linear-gradient(135deg, var(--orange), var(--orange-dark));
            color: #fff;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
            box-shadow: 0 5px 15px rgba(255,128,0,0.3);
        }
        
        .btn-orange:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255,128,0,0.4);
        }
        
        .quick-card-base {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
            transition: all 0.3s ease;
            height: 100%;
        }
        
        .quick-card-base:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }
        
        .icon-wrap {
            width: 70px;
            height: 70px;
            background: var(--orange-light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        
        .icon-wrap i {
            color: var(--orange);
            font-size: 28px;
        }
        
        .stat-card {
            text-align: center;
            padding: 30px;
            background: rgba(255,255,255,0.1);
            border-radius: 15px;
            border: 1px solid rgba(255,255,255,0.2);
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            background: rgba(255,255,255,0.15);
        }
        
        .stat-card .icon-wrap {
            width: 80px;
            height: 80px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        
        .stat-card .icon-wrap i {
            color: #fff;
            font-size: 32px;
        }
        
        .stat-card .value {
            font-size: 36px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 10px;
        }
        
        .stat-card .label {
            font-size: 14px;
            color: rgba(255,255,255,0.8);
            font-weight: 600;
        }
        
        @media (max-width: 768px) {
            .page-section-ptb {
                padding: 60px 0;
            }
            
            .quick-card-base, .stat-card {
                margin-bottom: 30px;
            }
        }
    </style>
    
    <!-- Preload CSS -->
    <link rel="preload" href="{{ asset('FRONTEND/css/style.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('FRONTEND/css/style.css') }}"></noscript>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>

{{-- PRELOADER --}}
<div id="pre-loader">
  <img src="frontend/images/pre-loader/loader-01.svg" alt="">
</div>

{{-- ===== HEADER ===== --}}
<header id="main-header" class="header default">
  <div class="menu">
    <nav id="menu" class="mega-menu">
      <section class="menu-list-items">
        <div class="container">
          <div class="row">
            <div class="col-lg-12 col-md-12 position-relative">
              <ul class="menu-logo">
                <li><a href="/"><img id="logo_img" src="frontend/images/LOGODEEP.png" alt="DEEP" height="70" width="70"></a></li>
              </ul>
              <div class="menu-bar">
                <ul class="menu-links">
                  <li><a href="/">Accueil <i class="fa fa-angle-down fa-indicator"></i></a></li>
                  <li>
                    <a href="javascript:void(0)">À propos <i class="ti-plus fa-indicator"></i></a>
                    <ul class="drop-down-multilevel">
                      <li><a href="{{ route('missions.index') }}">Nos missions</a></li>
                      <li><a href="{{ route('organisation.index') }}">Organisation de la DEEP</a></li>
                    </ul>
                  </li>
                  <li>
                    <a href="javascript:void(0)">Nos activités <i class="fa fa-angle-down fa-indicator"></i></a>
                    <ul class="drop-down-multilevel">
                      <li>
                        <a href="{{ route('cncsep.index') }}">CNCSEP <i class="ti-plus fa-indicator"></i></a>
                        <ul class="drop-down-multilevel">
                          <li><a href="{{ route('cncsep.communique') }}">Communiqué</a></li>
                          <li><a href="{{ route('cncsep.documents') }}">Documents annexes</a></li>
                        </ul>
                      </li>
                      <li>
                        <a href="{{ route('autorisations.index') }}">Autorisations d'exercer <i class="ti-plus fa-indicator"></i></a>
                        <ul class="drop-down-multilevel">
                          <li><a href="{{ route('autorisations.communique') }}">Communiqué</a></li>
                          <li><a href="{{ route('autorisations.documents') }}">Documents annexes</a></li>
                        </ul>
                      </li>
                      <li><a href="#">Autorisations de sortie du territoire</a></li>
                      <li><a href="#">Authentification des bulletins</a></li>
                    </ul>
                  </li>
                  <li>
                    <a href="javascript:void(0)">Annuaire <i class="fa fa-angle-down fa-indicator"></i></a>
                    <ul class="drop-down-multilevel left-side">
                      <li><a href="{{ route('annuaire.etablissements') }}">Établissements</a></li>
                      <li><a href="{{ route('annuaire.classement') }}">Classement</a></li>
                      <li><a href="{{ route('annuaire.liste-dr') }}">Directions Régionales</a></li>
                    </ul>
                  </li>
                </ul>
                <div class="menu-extras">
                  <div class="menu-item">
                    <a href="#" class="menu-btn">
                      <span class="menu-btn-icon"></span>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </nav>
  </div>
</header>

{{-- ===== FLASH INFO ===== --}}
@if(isset($flashInfos) && $flashInfos->count() > 0)
<div id="flashInfoContainer" class="flash-info-container">
  <div class="flash-info-content">
    <div class="flash-info-icon">
      <i class="fa fa-bullhorn"></i>
    </div>
    <div class="flash-info-text">
      <span id="flashInfoText">{{ $flashInfos->first()->titre ?? '' }}</span>
    </div>
    <div class="flash-info-close">
      <button onclick="closeFlashInfo()" class="flash-info-btn">
        <i class="fa fa-times"></i>
      </button>
    </div>
  </div>
</div>

<style>
.flash-info-container {
  background: linear-gradient(135deg, var(--orange), var(--orange-dark));
  color: #fff;
  padding: 15px 0;
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  z-index: 9999;
  box-shadow: 0 4px 20px rgba(255,128,0,0.3);
  animation: slideDown 0.5s ease;
}

.flash-info-content {
  display: flex;
  align-items: center;
  justify-content: space-between;
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 20px;
}

.flash-info-icon {
  margin-right: 15px;
}

.flash-info-icon i {
  font-size: 20px;
  animation: pulse 2s infinite;
}

.flash-info-text {
  flex: 1;
  font-weight: 600;
  font-size: 14px;
}

.flash-info-close {
  margin-left: 15px;
}

.flash-info-btn {
  background: rgba(255,255,255,0.2);
  border: none;
  color: #fff;
  padding: 5px 10px;
  border-radius: 5px;
  cursor: pointer;
  transition: all 0.3s ease;
}

.flash-info-btn:hover {
  background: rgba(255,255,255,0.3);
}

@keyframes slideDown {
  from {
    transform: translateY(-100%);
  }
  to {
    transform: translateY(0);
  }
}

@keyframes pulse {
  0%, 100% {
    transform: scale(1);
  }
  50% {
    transform: scale(1.1);
  }
}

@media (max-width: 768px) {
  .flash-info-content {
    flex-direction: column;
    text-align: center;
    gap: 10px;
  }
  
  .flash-info-icon,
  .flash-info-close {
    margin: 0;
  }
}
</style>

<script>
function closeFlashInfo() {
  const container = document.getElementById('flashInfoContainer');
  if (container) {
    container.style.animation = 'slideUp 0.5s ease';
    setTimeout(() => {
      container.style.display = 'none';
    }, 500);
  }
}

// Auto-close after 10 seconds
setTimeout(closeFlashInfo, 10000);

// Rotate through flashInfos
@if($flashInfos->count() > 1)
const flashInfos = @json($flashInfos->pluck('titre'));
let currentIndex = 0;

function rotateFlashInfo() {
  currentIndex = (currentIndex + 1) % flashInfos.length;
  const textElement = document.getElementById('flashInfoText');
  if (textElement) {
    textElement.style.opacity = '0';
    setTimeout(() => {
      textElement.textContent = flashInfos[currentIndex];
      textElement.style.opacity = '1';
    }, 300);
  }
}

setInterval(rotateFlashInfo, 5000);
@endif

@keyframes slideUp {
  from {
    transform: translateY(0);
  }
  to {
    transform: translateY(-100%);
  }
}
</script>
@endif

{{-- ===== MAIN CONTENT ===== --}}
<main id="main-content">
  @yield('content')
</main>

{{-- ===== FOOTER ===== --}}
<footer id="footer" class="footer">
  <div class="container">
    <div class="row">
      <div class="col-lg-12 text-center">
        <p>&copy; {{ date('Y') }} METFPA-DEEP. Tous droits réservés.</p>
      </div>
    </div>
  </div>
</footer>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('FRONTEND/js/custom-fixed.js') }}"></script>

<!-- Performance Optimization Script -->
<script>
// Preloader
window.addEventListener('load', function() {
  const preloader = document.getElementById('pre-loader');
  if (preloader) {
    preloader.style.display = 'none';
  }
});

// Intersection Observer for animations
const observerOptions = {
  threshold: 0.1,
  rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver(function(entries) {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.style.opacity = '1';
      entry.target.style.transform = 'translateY(0)';
    }
  });
}, observerOptions);

// Observe elements for animation
document.addEventListener('DOMContentLoaded', function() {
  const animatedElements = document.querySelectorAll('.quick-card-base, .stat-card');
  animatedElements.forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(30px)';
    el.style.transition = 'all 0.6s ease';
    observer.observe(el);
  });
});
</script>

</body>
</html>
