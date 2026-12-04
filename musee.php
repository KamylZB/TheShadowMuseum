<?php
require_once 'includes/include.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<script src="./js/actions.js" defer></script>
<link rel="stylesheet" href="CSS/style.css">
<title>La salle</title>


</head>
<body>
<div class="stage">
  <!-- La salle : une simple image (ici dessinée en SVG). Remplaçable plus tard par un vrai fond. -->
  <svg id="room" viewBox="0 0 1600 900" preserveAspectRatio="xMidYMid slice" role="img" aria-label="Une salle vue à la première personne">
    <defs>
      <linearGradient id="wall" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#34464f"/><stop offset="1" stop-color="#22313a"/></linearGradient>
      <linearGradient id="side" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#141d23"/><stop offset="1" stop-color="#2a3b44"/></linearGradient>
      <linearGradient id="sideR" x1="1" y1="0" x2="0" y2="0"><stop offset="0" stop-color="#141d23"/><stop offset="1" stop-color="#2a3b44"/></linearGradient>
      <linearGradient id="floorg" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#4a3326"/><stop offset="1" stop-color="#1c120c"/></linearGradient>
      <linearGradient id="ceil" x1="0" y1="1" x2="0" y2="0"><stop offset="0" stop-color="#1b262c"/><stop offset="1" stop-color="#0b1013"/></linearGradient>
      <radialGradient id="lamp" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#ffd48a" stop-opacity=".55"/><stop offset="1" stop-color="#ffd48a" stop-opacity="0"/></radialGradient>
      <linearGradient id="win" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#9ec7d8"/><stop offset="1" stop-color="#3f6a80"/></linearGradient>
    </defs>
    <polygon points="0,0 1600,0 1080,230 520,230" fill="url(#ceil)"/>
    <polygon points="0,0 520,230 520,560 0,900" fill="url(#side)"/>
    <polygon points="1600,0 1080,230 1080,560 1600,900" fill="url(#sideR)"/>
    <rect x="520" y="230" width="560" height="330" fill="url(#wall)"/>
    <polygon points="0,900 1600,900 1080,560 520,560" fill="url(#floorg)"/>
    <!-- lames de parquet -->
    <g stroke="#0f0905" stroke-opacity=".55" stroke-width="2">
      <line x1="520" y1="560" x2="0" y2="900"/><line x1="660" y1="560" x2="400" y2="900"/>
      <line x1="800" y1="560" x2="800" y2="900"/><line x1="940" y1="560" x2="1200" y2="900"/>
      <line x1="1080" y1="560" x2="1600" y2="900"/>
      <line x1="590" y1="560" x2="200" y2="900"/><line x1="730" y1="560" x2="600" y2="900"/>
      <line x1="870" y1="560" x2="1000" y2="900"/><line x1="1010" y1="560" x2="1400" y2="900"/>
    </g>
    <g stroke="#0f0905" stroke-opacity=".5" stroke-width="2">
      <line x1="500" y1="590" x2="1100" y2="590"/><line x1="440" y1="630" x2="1160" y2="630"/>
      <line x1="360" y1="690" x2="1240" y2="690"/><line x1="240" y1="770" x2="1360" y2="770"/>
      <line x1="60" y1="880" x2="1540" y2="880"/>
    </g>
    <!-- porte au fond -->
    <!-- porte du fond -->
    <rect x="730" y="330" width="140" height="230" fill="#171f24" stroke="#6a7f8a" stroke-width="6"/>
    <circle cx="850" cy="450" r="6" fill="#c9a35c"/>
    <!-- porte de gauche -->
    <polygon points="170,232 400,278 400,638 170,789" fill="#171f24" stroke="#6a7f8a" stroke-width="6"/>
    <circle cx="380" cy="434" r="7" fill="#c9a35c"/>
    <!-- porte de droite -->
    <polygon points="1430,232 1200,278 1200,638 1430,789" fill="#171f24" stroke="#6a7f8a" stroke-width="6"/>
    <circle cx="1220" cy="434" r="7" fill="#c9a35c"/>
    <!-- plinthes -->
    <polyline points="0,900 520,560 1080,560 1600,900" fill="none" stroke="#10181d" stroke-width="10"/>
    <!-- lampe au plafond -->
    <ellipse cx="800" cy="250" rx="420" ry="190" fill="url(#lamp)"/>
    <ellipse cx="800" cy="130" rx="40" ry="10" fill="#ffe3a8"/>
  </svg>

    <div class="msg" id="msg" role="status" aria-live="polite"></div>
    <div id="carte"></div>
    <button class="nouvelle coin">Nouvelle partie</button>

        <div id="pseudo" hidden>
    <h2>Qui visite le musée ?</h2>
    <input id="pseudoSaisie" type="text" maxlength="20" placeholder="Votre pseudo" autocomplete="off">
    <button id="pseudoOk" class="rep">Commencer</button>
    </div>

        <div id="histoire" hidden>
    <h2 id="hTitre"></h2>
    <div id="hEtape1">
        <div id="hTexte"></div>
        <button id="hContinuer" class="rep">Continuer</button>
    </div>
    <div id="hEtape2" hidden>
        <div id="hQuestion"></div>
        <div>
            <button class="rep" data-rep="1">Vrai</button>
            <button class="rep" data-rep="0">Faux</button>
        </div>
    </div>
    </div>

    <div id="fin" hidden>
    <h2>Musée terminé !</h2>
    <div>Score : <span id="finScore"></span></div>
    <div>Coups : <span id="finCoups"></span></div>
    <div id="finEnreg"></div>
    <button class="nouvelle">Rejouer</button>
    </div>
    <div class="floor" role="group" aria-label="Flèches au sol">
    <svg width="0" height="0" style="position:absolute" aria-hidden="true">
      <symbol id="fleche" viewBox="0 0 100 100"><path fill-rule="evenodd" d="M50 14.4 Q52.5 14.6 54.5 17.5 L81 47.5 Q83 50 81 51.2 Q73 52.5 64.5 50.8 L64.2 83.5 Q64.2 85.5 62 85.7 L38.2 85.2 Q37 85 36.9 83.5 L37 52 Q30 52.5 19.8 51.5 Q18 51 19.5 48.5 L45 17.5 Q47.5 14.5 50 14.4 Z M50 19.8 L74.8 47.6 L59.8 47.5 L59.2 81 L41.6 81.2 L41.7 48.3 L26.4 46.7 Z"/></symbol>
      <filter id="paint" x="-5%" y="-5%" width="110%" height="110%">
        <feTurbulence type="fractalNoise" baseFrequency="0.05" numOctaves="2" seed="3" result="n1"/>
        <feDisplacementMap in="SourceGraphic" in2="n1" scale="1.2" result="rough"/>
        <feTurbulence type="fractalNoise" baseFrequency="0.9" numOctaves="2" seed="8" result="n2"/>
        <feColorMatrix in="n2" type="matrix" values="0 0 0 0 0  0 0 0 0 0  0 0 0 0 0  1.2 0 0 0 0.4" result="wear"/>
        <feComposite in="rough" in2="wear" operator="in"/>
        <feGaussianBlur stdDeviation="0.35"/>
      </filter>
    </svg>
    <button class="arrow haut"   data-id="haut"   aria-label="Flèche vers la porte du fond"><svg viewBox="0 0 100 100"><use href="#fleche"/></svg> </button>
    <button class="arrow gauche" data-id="gauche" aria-label="Flèche vers la porte de gauche"><svg viewBox="0 0 100 100"><use href="#fleche"/></svg></button>
    <button class="arrow droite" data-id="droite" aria-label="Flèche vers la porte de droite"><svg viewBox="0 0 100 100"><use href="#fleche"/></svg></button>
    <button class="arrow bas"    data-id="bas"    aria-label="Flèche vers la porte derrière vous"><svg viewBox="0 0 100 100"><use href="#fleche"/></svg></button>
  </div>
</div>


</body>
</html>
