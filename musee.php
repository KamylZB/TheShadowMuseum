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
  <svg id="room" viewBox="0 0 1600 900" preserveAspectRatio="xMidYMid slice" role="img" aria-label="Galerie de musée classique avec piliers grecs et portes">
    <defs>
      <!-- Murs pierre beige / blanc cassé -->
      <linearGradient id="wallBack" x1="0" y1="0" x2="0" y2="1">
        <stop offset="0" stop-color="#f7f2e7"/>
        <stop offset="1" stop-color="#e5dac3"/>
      </linearGradient>
      <linearGradient id="wallLeft" x1="0" y1="0" x2="1" y2="0">
        <stop offset="0" stop-color="#d4c5a9"/>
        <stop offset="1" stop-color="#ede4d3"/>
      </linearGradient>
      <linearGradient id="wallRight" x1="1" y1="0" x2="0" y2="0">
        <stop offset="0" stop-color="#d4c5a9"/>
        <stop offset="1" stop-color="#ede4d3"/>
      </linearGradient>

      <!-- Plafond à caissons clairs -->
      <linearGradient id="ceilMuseum" x1="0" y1="0" x2="0" y2="1">
        <stop offset="0" stop-color="#dfd5c0"/>
        <stop offset="1" stop-color="#f5efe2"/>
      </linearGradient>

      <!-- Sol en marbre crème poli -->
      <linearGradient id="marbleFloor" x1="0" y1="0" x2="0" y2="1">
        <stop offset="0" stop-color="#e8decb"/>
        <stop offset="0.5" stop-color="#f5efe4"/>
        <stop offset="1" stop-color="#d8ccb4"/>
      </linearGradient>

      <!-- Dégradé cylindrique 3D pour les piliers grecs -->
      <linearGradient id="greekPillar" x1="0" y1="0" x2="1" y2="0">
        <stop offset="0%" stop-color="#cfc3ab"/>
        <stop offset="25%" stop-color="#fcf9f2"/>
        <stop offset="55%" stop-color="#efe7d6"/>
        <stop offset="85%" stop-color="#c4b59b"/>
        <stop offset="100%" stop-color="#dfd4be"/>
      </linearGradient>

      <!-- Portes en bois acajou noble -->
      <linearGradient id="woodDoor" x1="0" y1="0" x2="1" y2="1">
        <stop offset="0%" stop-color="#6d432a"/>
        <stop offset="100%" stop-color="#422515"/>
      </linearGradient>

      <!-- Halo de verrière / lustre lumineux -->
      <radialGradient id="skylightGlow" cx=".5" cy=".35" r=".6">
        <stop offset="0" stop-color="#ffffff" stop-opacity=".75"/>
        <stop offset="1" stop-color="#fff8e7" stop-opacity="0"/>
      </radialGradient>
    </defs>

    <!-- 1. SURFACES PRINCIPALES DE LA PIÈCE -->
    <!-- Plafond -->
    <polygon points="0,0 1600,0 1080,230 520,230" fill="url(#ceilMuseum)"/>
    <!-- Verrière centrale au plafond -->
    <polygon points="560,35 1040,35 940,175 660,175" fill="#fffdf7" stroke="#c59b27" stroke-width="5"/>
    <line x1="800" y1="35" x2="800" y2="175" stroke="#c59b27" stroke-width="3"/>
    <line x1="610" y1="105" x2="990" y2="105" stroke="#c59b27" stroke-width="3"/>

    <!-- Murs gauche, droit et fond -->
    <polygon points="0,0 520,230 520,560 0,900" fill="url(#wallLeft)"/>
    <polygon points="1600,0 1080,230 1080,560 1600,900" fill="url(#wallRight)"/>
    <rect x="520" y="230" width="560" height="330" fill="url(#wallBack)"/>

    <!-- Corniches moulurées en haut des murs -->
    <polyline points="0,12 520,235 1080,235 1600,12" fill="none" stroke="#c59b27" stroke-width="6"/>
    <polyline points="0,24 520,245 1080,245 1600,24" fill="none" stroke="#b8a88a" stroke-width="4"/>

    <!-- Sol en marbre -->
    <polygon points="0,900 1600,900 1080,560 520,560" fill="url(#marbleFloor)"/>

    <!-- Dalles de marbre en perspective -->
    <g stroke="#b8aa90" stroke-opacity="0.55" stroke-width="2">
      <line x1="520" y1="560" x2="0" y2="900"/>
      <line x1="660" y1="560" x2="400" y2="900"/>
      <line x1="800" y1="560" x2="800" y2="900"/>
      <line x1="940" y1="560" x2="1200" y2="900"/>
      <line x1="1080" y1="560" x2="1600" y2="900"/>
      <line x1="470" y1="595" x2="1130" y2="595"/>
      <line x1="400" y1="640" x2="1200" y2="640"/>
      <line x1="305" y1="702" x2="1295" y2="702"/>
      <line x1="175" y1="786" x2="1425" y2="786"/>
    </g>

    <!-- Plinthes en marbre sculpté -->
    <polyline points="0,900 520,560 1080,560 1600,900" fill="none" stroke="#a6967a" stroke-width="12"/>

    <!-- 2. LES TROIS PORTES DU MUSÉE (Mêmes emplacements que l'original) -->
    <!-- Porte du fond (avec fronton triangulaire grec et cadre doré) -->
    <polygon points="715,320 800,280 885,320" fill="#e5dac3" stroke="#c59b27" stroke-width="4"/>
    <rect x="725" y="320" width="150" height="240" fill="#f7f2e7" stroke="#c59b27" stroke-width="5"/>
    <rect x="735" y="330" width="130" height="230" fill="url(#woodDoor)" stroke="#3b2010" stroke-width="3"/>
    <!-- Moulures intérieures porte du fond -->
    <rect x="748" y="345" width="46" height="85" fill="none" stroke="#c59b27" stroke-width="2" stroke-opacity="0.7"/>
    <rect x="806" y="345" width="46" height="85" fill="none" stroke="#c59b27" stroke-width="2" stroke-opacity="0.7"/>
    <rect x="748" y="445" width="46" height="95" fill="none" stroke="#c59b27" stroke-width="2" stroke-opacity="0.7"/>
    <rect x="806" y="445" width="46" height="95" fill="none" stroke="#c59b27" stroke-width="2" stroke-opacity="0.7"/>
    <circle cx="852" cy="450" r="6" fill="#ffd700" stroke="#8c6218" stroke-width="1.5"/>

    <!-- Porte de gauche (en perspective) -->
    <polygon points="160,218 408,268 408,642 160,802" fill="#f7f2e7" stroke="#c59b27" stroke-width="5"/>
    <polygon points="172,232 398,278 398,638 172,788" fill="url(#woodDoor)" stroke="#3b2010" stroke-width="3"/>
    <circle cx="378" cy="435" r="7" fill="#ffd700" stroke="#8c6218" stroke-width="1.5"/>

    <!-- Porte de droite (en perspective) -->
    <polygon points="1440,218 1192,268 1192,642 1440,802" fill="#f7f2e7" stroke="#c59b27" stroke-width="5"/>
    <polygon points="1428,232 1202,278 1202,638 1428,788" fill="url(#woodDoor)" stroke="#3b2010" stroke-width="3"/>
    <circle cx="1222" cy="435" r="7" fill="#ffd700" stroke="#8c6218" stroke-width="1.5"/>

    <!-- 3. PILIERS GRECS DORIQUE (4 Colonnes : 2 au fond, 2 au premier plan) -->
    <!-- Pilier Fond Gauche (encadre le mur du fond à x=520) -->
    <g>
      <!-- Chapiteau dorique -->
      <rect x="492" y="230" width="56" height="10" rx="2" fill="#efe7d6" stroke="#b5a486" stroke-width="2"/>
      <polygon points="494,240 546,240 540,252 500,252" fill="#dfd4be" stroke="#b5a486" stroke-width="2"/>
      <!-- Fût cannelé -->
      <rect x="502" y="252" width="36" height="296" fill="url(#greekPillar)" stroke="#b5a486" stroke-width="2"/>
      <line x1="511" y1="254" x2="511" y2="546" stroke="#b5a486" stroke-width="1.5"/>
      <line x1="520" y1="254" x2="520" y2="546" stroke="#b5a486" stroke-width="1.5"/>
      <line x1="529" y1="254" x2="529" y2="546" stroke="#b5a486" stroke-width="1.5"/>
      <!-- Base -->
      <rect x="494" y="548" width="52" height="12" rx="2" fill="#dfd4be" stroke="#b5a486" stroke-width="2"/>
    </g>

    <!-- Pilier Fond Droit (encadre le mur du fond à x=1080) -->
    <g>
      <rect x="1052" y="230" width="56" height="10" rx="2" fill="#efe7d6" stroke="#b5a486" stroke-width="2"/>
      <polygon points="1054,240 1106,240 1100,252 1060,252" fill="#dfd4be" stroke="#b5a486" stroke-width="2"/>
      <rect x="1062" y="252" width="36" height="296" fill="url(#greekPillar)" stroke="#b5a486" stroke-width="2"/>
      <line x1="1071" y1="254" x2="1071" y2="546" stroke="#b5a486" stroke-width="1.5"/>
      <line x1="1080" y1="254" x2="1080" y2="546" stroke="#b5a486" stroke-width="1.5"/>
      <line x1="1089" y1="254" x2="1089" y2="546" stroke="#b5a486" stroke-width="1.5"/>
      <rect x="1054" y="548" width="52" height="12" rx="2" fill="#dfd4be" stroke="#b5a486" stroke-width="2"/>
    </g>

    <!-- Grand Pilier Premier Plan Gauche (au bord de l'écran) -->
    <g>
      <rect x="18" y="0" width="114" height="22" fill="#efe7d6" stroke="#b5a486" stroke-width="3"/>
      <polygon points="22,22 128,22 115,48 35,48" fill="#dfd4be" stroke="#b5a486" stroke-width="3"/>
      <rect x="38" y="48" width="74" height="822" fill="url(#greekPillar)" stroke="#b5a486" stroke-width="3"/>
      <line x1="56" y1="52" x2="56" y2="866" stroke="#b5a486" stroke-width="2.5"/>
      <line x1="75" y1="52" x2="75" y2="866" stroke="#b5a486" stroke-width="2.5"/>
      <line x1="94" y1="52" x2="94" y2="866" stroke="#b5a486" stroke-width="2.5"/>
      <rect x="20" y="870" width="110" height="30" fill="#dfd4be" stroke="#b5a486" stroke-width="3"/>
    </g>

    <!-- Grand Pilier Premier Plan Droit (au bord de l'écran) -->
    <g>
      <rect x="1468" y="0" width="114" height="22" fill="#efe7d6" stroke="#b5a486" stroke-width="3"/>
      <polygon points="1472,22 1578,22 1565,48 1485,48" fill="#dfd4be" stroke="#b5a486" stroke-width="3"/>
      <rect x="1488" y="48" width="74" height="822" fill="url(#greekPillar)" stroke="#b5a486" stroke-width="3"/>
      <line x1="1506" y1="52" x2="1506" y2="866" stroke="#b5a486" stroke-width="2.5"/>
      <line x1="1525" y1="52" x2="1525" y2="866" stroke="#b5a486" stroke-width="2.5"/>
      <line x1="1544" y1="52" x2="1544" y2="866" stroke="#b5a486" stroke-width="2.5"/>
      <rect x="1470" y="870" width="110" height="30" fill="#dfd4be" stroke="#b5a486" stroke-width="3"/>
    </g>

    <!-- Lumière zénithale douce de la verrière -->
    <ellipse cx="800" cy="360" rx="680" ry="380" fill="url(#skylightGlow)" pointer-events="none"/>
  </svg>

    <div class="hud-score">Score : <span id="score">0</span> pts</div>
    <div class="msg" id="msg" role="status" aria-live="polite"></div>
    <img id="pingouin" src="images/pingouin_presente.png" alt="Le pingouin guide du musée" hidden>
    <div id="bulleInfo" hidden></div>
    <div id="carte"></div>
    <button class="nouvelle coin">Nouvelle partie</button>

        <div id="pseudo" hidden>
    <h2>Bienvenue au musée !</h2>
    <div>Je suis ton guide. Quel est ton pseudo ?</div>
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
