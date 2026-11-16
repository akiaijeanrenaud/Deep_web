<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="description" content="@yield('description', "METFPA-DEEP - Direction des Établissements d'Enseignement Privés")">
  <title>@yield('title', 'METFPA-DEEP')</title>

  <link rel="shortcut icon" href="{{ asset('FRONTEND/images/images.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Source+Serif+4:opsz,wght@8..60,500..800&family=Source+Sans+3:wght@400..700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/deep-site.css') }}">
  @stack('styles')
</head>
<body class="page-interne">
<a class="skip-link" href="#contenu">Aller au contenu</a>

{{-- Barre institutionnelle, flash info et menu : communs à toutes les pages --}}
@include('partials.site-header')

<main id="contenu">
  @yield('content')
</main>

{{-- Bandeau d'appel, pied de page et bouton « retour en haut » --}}
@include('partials.site-footer')

<script src="{{ asset('js/deep-site.js') }}"></script>
@stack('scripts')
</body>
</html>
