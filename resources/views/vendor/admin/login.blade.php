<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ config('admin.title') }} | Connexion</title>

  @if(!is_null($favicon = Admin::favicon()))
  <link rel="shortcut icon" href="{{ $favicon }}">
  @endif

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Source+Serif+4:opsz,wght@8..60,500..800&family=Source+Sans+3:wght@400..700&display=swap" rel="stylesheet">

  <style>
    *{box-sizing:border-box}
    body{margin:0;background:#F3F5F1;font-family:'Source Sans 3', system-ui, sans-serif;color:#14201A;font-size:15px}
    a{color:inherit;text-decoration:none}
    .d{font-family:'Source Serif 4', Georgia, 'Times New Roman', serif}
    .page{width:100%;min-height:100vh;display:flex;flex-wrap:wrap}

    /* Formulaire */
    .fl{display:flex;flex-direction:column;gap:6px;font-size:13px;font-weight:700}
    .fl input[type=text],.fl input[type=password]{font:inherit;font-size:16px;font-weight:500;min-height:50px;border:1.5px solid #C9D2C8;border-radius:12px;padding:0 14px;color:#14201A;background:#fff;width:100%;transition:border-color .2s,box-shadow .2s,transform .2s}
    .fl input:focus{border-color:#14663B;box-shadow:0 0 0 4px rgba(20,102,59,.15);transform:translateY(-1px);outline:0}
    .fl.has-error input{border-color:#B3261E}
    .err{display:block;color:#9A1F18;font-size:13px;font-weight:600}
    .btn{display:inline-flex;align-items:center;justify-content:center;min-height:52px;border-radius:12px;font-weight:700;font-size:16px;border:0;cursor:pointer;font-family:inherit;background:#FF8000;color:#1A1208;width:100%;position:relative;overflow:hidden;transition:transform .15s,box-shadow .2s,background .2s}
    .btn:hover{background:#FF9529;box-shadow:0 10px 24px rgba(255,128,0,.35);transform:translateY(-2px)}
    .btn:active{transform:translateY(0) scale(.98)}
    .btn::after{content:"";position:absolute;inset:0;width:40%;background:linear-gradient(100deg,transparent,rgba(255,255,255,.55),transparent);animation:sheen 3.6s ease-in-out 1.6s infinite}
    .back{display:inline-block;transition:transform .2s}
    a:hover .back{transform:translateX(-4px)}
    a:focus-visible,button:focus-visible,input:focus-visible,label:focus-visible{outline:3px solid #FF8000;outline-offset:2px}

    /* Animations d'entrée */
    @keyframes rise{from{opacity:0;transform:translateY(18px)}to{opacity:1;transform:none}}
    @keyframes slideIn{from{opacity:0;transform:translateX(28px)}to{opacity:1;transform:none}}
    @keyframes floatA{0%,100%{transform:translate(0,0)}50%{transform:translate(24px,-30px)}}
    @keyframes floatB{0%,100%{transform:translate(0,0) scale(1)}50%{transform:translate(-30px,22px) scale(1.08)}}
    @keyframes ring{0%{transform:scale(.6);opacity:.5}100%{transform:scale(1.6);opacity:0}}
    @keyframes sheen{0%{transform:translateX(-120%)}60%,100%{transform:translateX(120%)}}
    .rise{animation:rise .8s cubic-bezier(.2,.7,.2,1) both}
    .slide{animation:slideIn .7s cubic-bezier(.2,.7,.2,1) both}
    .blob{position:absolute;border-radius:50%;pointer-events:none}

    /* Présentation institutionnelle : 4 séquences de 7 s, boucle de 28 s */
    @keyframes scn{0%{opacity:0}3%{opacity:1}21%{opacity:1}24%{opacity:0}100%{opacity:0}}
    @keyframes itm{0%{opacity:0;transform:translateY(22px)}4%{opacity:1;transform:none}21%{opacity:1;transform:none}24%{opacity:0;transform:translateY(-14px)}100%{opacity:0}}
    @keyframes grow{0%{transform:scaleX(0)}8%{transform:scaleX(1)}21%{transform:scaleX(1)}24%{transform:scaleX(0)}100%{transform:scaleX(0)}}
    @keyframes s1{0%{width:0}25%{width:100%}99.9%{width:100%}100%{width:0}}
    @keyframes s2{0%,25%{width:0}50%{width:100%}99.9%{width:100%}100%{width:0}}
    @keyframes s3{0%,50%{width:0}75%{width:100%}99.9%{width:100%}100%{width:0}}
    @keyframes s4{0%,75%{width:0}100%{width:100%}}
    .brand{position:relative;overflow:hidden;flex:1 1 480px;min-width:0;background:#0B3B24;color:#fff;padding:48px 56px;display:flex;flex-direction:column;gap:20px}
    .stage{position:relative;flex:1 1 auto;min-height:380px}
    .sc{position:absolute;inset:0;display:flex;flex-direction:column;justify-content:center;gap:18px;opacity:0;animation:scn 28s linear infinite both}
    .it{opacity:0;animation:itm 28s cubic-bezier(.2,.7,.2,1) infinite both}
    .gl{height:4px;border-radius:2px;background:#FF8000;transform-origin:left;transform:scaleX(0);animation:grow 28s ease infinite both}
    .eyebrow{font-size:13px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:#FFB366}
    .dot{width:10px;height:10px;border-radius:50%;background:#FF8000;flex:none}
    .chip{padding:8px 16px;border-radius:999px;border:1.5px solid rgba(255,255,255,.45);font-weight:600}
    .num{font-size:56px;font-weight:800;line-height:1;color:#FF9529}
    .lab{margin-top:6px;color:#D6E8DD;font-weight:600}
    .seg{flex:1;height:4px;border-radius:2px;background:rgba(255,255,255,.22);overflow:hidden}
    .seg i{display:block;height:100%;width:0;background:#FF8000}
    .vs{position:relative;display:flex;align-items:center;gap:14px;padding:14px 0;border-top:1px solid rgba(255,255,255,.18)}
    .pp{position:absolute;opacity:0;width:1px;height:1px;left:0;top:0}
    .pp:checked ~ *,.pp:checked ~ * *,.pp:checked ~ * *::after{animation-play-state:paused!important}
    .pbtn{display:inline-flex;align-items:center;gap:8px;min-height:40px;padding:0 14px;border-radius:10px;border:1.5px solid rgba(255,255,255,.4);color:#fff;font-weight:700;font-size:13px;cursor:pointer}
    .pbtn:hover{background:rgba(255,255,255,.12)}
    .pp:focus-visible ~ .vs .pbtn{outline:3px solid #FF8000;outline-offset:2px}
    .pp:checked ~ .vs .lp{display:none}
    .pp:not(:checked) ~ .vs .ll{display:none}

    .panel{flex:1 1 480px;min-width:0;display:flex;align-items:center;justify-content:center;padding:48px 24px}
    .panel form{width:100%;max-width:400px;display:flex;flex-direction:column;gap:22px}

    @media (prefers-reduced-motion:reduce){
      .rise,.slide,.blob,.btn::after,.sc,.it,.gl,.seg i{animation:none!important}
      .btn,.fl input,.back{transition:none}
      .sc1,.sc1 .it{opacity:1}
      .sc1 .gl{transform:none}
      .pbtn{display:none}
    }
    @media (max-width:640px){
      .brand{padding:32px 24px}
      .stage{min-height:420px}
    }
  </style>
</head>
<body>
<div class="page">

  <section class="brand" aria-label="Présentation institutionnelle de la DEEP">
    <input type="checkbox" class="pp" id="pause" aria-label="Mettre la présentation en pause">

    <div class="blob" aria-hidden="true" style="width:380px;height:380px;right:-120px;top:-100px;background:radial-gradient(circle,#14663B 0%,rgba(20,102,59,0) 70%);animation:floatA 11s ease-in-out infinite"></div>
    <div class="blob" aria-hidden="true" style="width:120px;height:120px;right:70px;top:150px;border:2px solid #FF8000;animation:ring 4s ease-out infinite"></div>
    <div class="blob" aria-hidden="true" style="width:120px;height:120px;right:70px;top:150px;border:2px solid #FF8000;animation:ring 4s ease-out 2s infinite"></div>

    <div class="rise" style="position:relative;display:flex;align-items:center;gap:12px;animation-delay:.1s">
      <span style="width:72px;height:72px;flex:none;border-radius:18px;background:#fff;padding:7px;display:flex;align-items:center;justify-content:center;box-shadow:0 8px 24px rgba(0,0,0,.22)"><img src="{{ asset('FRONTEND/images/logo-deep-etfp.png') }}" alt="Logo DEEP-ETFP" width="58" height="58" style="width:100%;height:100%;object-fit:contain;display:block"></span>
      <span style="display:flex;flex-direction:column;line-height:1.2"><span class="d" style="font-weight:800;font-size:22px">{{ config('admin.name') }}</span><h1 style="margin:0;font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:#FFB366">Espace d'administration</h1></span>
    </div>

    <div class="stage">
      <div class="sc sc1" style="animation-delay:0s">
        <span class="it eyebrow" style="animation-delay:.2s">Présentation institutionnelle</span>
        <span class="it d" style="animation-delay:.45s;font-size:52px;line-height:1.02;font-weight:800;letter-spacing:-.01em;text-wrap:balance;max-width:520px">Au service de l'enseignement privé</span>
        <div class="gl" style="animation-delay:.7s;width:96px"></div>
        <span class="it" style="animation-delay:.9s;font-size:18px;line-height:1.55;color:#D6E8DD;max-width:460px">Direction des Établissements d'Enseignement Privés, Ministère de l'Enseignement Technique, de la Formation Professionnelle et de l'Apprentissage.</span>
      </div>

      <div class="sc" style="animation-delay:7s">
        <span class="it eyebrow" style="animation-delay:7.2s">Notre mission</span>
        <span class="it d" style="animation-delay:7.4s;font-size:38px;line-height:1.1;font-weight:800;letter-spacing:-.01em;max-width:520px">Garantir la qualité de chaque établissement</span>
        <div style="display:flex;flex-direction:column;gap:12px;max-width:460px">
          <span class="it" style="animation-delay:7.9s;display:flex;gap:12px;align-items:center;font-size:17px"><span class="dot"></span>Agréer les établissements</span>
          <span class="it" style="animation-delay:8.2s;display:flex;gap:12px;align-items:center;font-size:17px"><span class="dot"></span>Autoriser et suivre leur activité</span>
          <span class="it" style="animation-delay:8.5s;display:flex;gap:12px;align-items:center;font-size:17px"><span class="dot"></span>Informer les familles et les promoteurs</span>
        </div>
      </div>

      <div class="sc" style="animation-delay:14s">
        <span class="it eyebrow" style="animation-delay:14.2s">La DEEP en chiffres</span>
        <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:26px 28px;max-width:520px">
          <div class="it" style="animation-delay:14.5s"><div class="d num">1 250</div><div class="lab">Établissements</div></div>
          <div class="it" style="animation-delay:14.8s"><div class="d num">320</div><div class="lab">Agréments délivrés</div></div>
          <div class="it" style="animation-delay:15.1s"><div class="d num">45</div><div class="lab">Directions régionales</div></div>
          <div class="it" style="animation-delay:15.4s"><div class="d num">12 500</div><div class="lab">Élèves suivis</div></div>
        </div>
      </div>

      <div class="sc" style="animation-delay:21s">
        <span class="it eyebrow" style="animation-delay:21.2s">Toutes les démarches en ligne</span>
        <span class="it d" style="animation-delay:21.45s;font-size:44px;line-height:1.05;font-weight:800;letter-spacing:-.01em;max-width:520px;text-wrap:balance">Simples, suivies, transparentes</span>
        <div style="display:flex;gap:10px;flex-wrap:wrap;max-width:480px">
          <span class="it chip" style="animation-delay:21.9s">Agréments</span>
          <span class="it chip" style="animation-delay:22.1s">Autorisations</span>
          <span class="it chip" style="animation-delay:22.3s">Annuaire</span>
          <span class="it chip" style="animation-delay:22.5s">Classement</span>
        </div>
      </div>
    </div>

    <div class="vs">
      <div style="flex:1;display:flex;gap:6px" aria-hidden="true">
        <span class="seg"><i style="animation:s1 28s linear infinite"></i></span>
        <span class="seg"><i style="animation:s2 28s linear infinite"></i></span>
        <span class="seg"><i style="animation:s3 28s linear infinite"></i></span>
        <span class="seg"><i style="animation:s4 28s linear infinite"></i></span>
      </div>
      <label for="pause" class="pbtn"><span class="lp">❚❚ Pause</span><span class="ll">▶ Lecture</span></label>
    </div>
  </section>

  <section class="panel">
    <form action="{{ admin_url('auth/login') }}" method="post" aria-label="Connexion">
      <input type="hidden" name="_token" value="{{ csrf_token() }}">

      <div class="slide" style="animation-delay:.2s">
        <h2 class="d" style="margin:0 0 6px;font-size:32px;font-weight:800;letter-spacing:-.01em">Connexion</h2>
        <p style="margin:0;color:#4D5B53">Entrez vos identifiants d'agent.</p>
      </div>

      <label class="fl slide {{ $errors->has('username') ? 'has-error' : '' }}" for="username" style="animation-delay:.35s">
        Identifiant
        @foreach($errors->get('username') as $message)
          <span class="err" role="alert">{{ $message }}</span>
        @endforeach
        <input id="username" type="text" name="username" value="{{ old('username') }}" placeholder="Votre identifiant" autocomplete="username" autofocus>
      </label>

      <label class="fl slide {{ $errors->has('password') ? 'has-error' : '' }}" for="password" style="animation-delay:.5s">
        Mot de passe
        @foreach($errors->get('password') as $message)
          <span class="err" role="alert">{{ $message }}</span>
        @endforeach
        <input id="password" type="password" name="password" placeholder="Votre mot de passe" autocomplete="current-password">
      </label>

      @if(config('admin.auth.remember'))
      <label class="slide" for="remember" style="display:flex;gap:10px;align-items:center;font-weight:500;min-height:44px;animation-delay:.65s">
        <input id="remember" type="checkbox" name="remember" value="1" style="width:18px;height:18px;accent-color:#14663B" {{ (!old('username') || old('remember')) ? 'checked' : '' }}>
        Rester connecté
      </label>
      @endif

      <button type="submit" class="btn slide" style="animation-delay:.8s">Se connecter</button>
      <a href="{{ url('/') }}" class="slide" style="text-align:center;color:#14663B;font-weight:700;animation-delay:.95s"><span class="back">←</span> Retour au site</a>
    </form>
  </section>

</div>
</body>
</html>
