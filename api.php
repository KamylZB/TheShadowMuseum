<?php
require_once 'includes/include.php';

header('Content-Type: application/json');

// Pas encore de partie ? On en crée une
if (!isset($_SESSION['grille'])) {
    demarrerPartie();
}

// Bouton Rejouer : on repart d'une nouvelle partie
if (isset($_GET['nouvelle'])) {
    demarrerPartie();
}

// On essaie de déplacer le joueur (deplacer() renvoie true ou false)
$ok = false;
if (isset($_GET['dir'])) {
    $ok = deplacer($_GET['dir']);
}

// La carte : 1 = case visitée, 0 = pas visitée
$carte = [];
for ($y = 0; $y < TAILLE_GRILLE; $y++) {
    for ($x = 0; $x < TAILLE_GRILLE; $x++) {
        $type = $_SESSION['grille'][$y][$x]['type'];
        if ($type == T_VISITEE) {
            $carte[$y][$x] = 1;        // salle visitée
        } elseif ($type == T_BLOQUEE && isset($_SESSION['grille'][$y][$x]['vue'])) {
            $carte[$y][$x] = 2;        // case bloquée repérée
        } else {
            $carte[$y][$x] = 0;        // inconnue
        }
    }
}

// La réponse envoyée au navigateur
echo json_encode([
    'ok'       => $ok,
    'x'        => $_SESSION['x'],
    'y'        => $_SESSION['y'],
    'score'    => $_SESSION['score'],
    'coups'    => $_SESSION['coups'],
    'trouvees' => $_SESSION['trouvees'],
    'total'    => TOTAL_SALLES,
    'fini'     => $_SESSION['trouvees'] >= TOTAL_SALLES,
    'portes'   => portes(),
    'carte'    => $carte
]);