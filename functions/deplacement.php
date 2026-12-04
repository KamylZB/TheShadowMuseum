<?php
include_once 'includes/include.php';

// Essaie de déplacer le joueur dans une direction.
// Renvoie true si le déplacement a eu lieu, false sinon.
function deplacer($direction) {
    // Partie terminée : plus aucun déplacement possible
    if ($_SESSION['trouvees'] >= TOTAL_SALLES) {
        return false;
    }
    $x = $_SESSION['x'];
    $x = $_SESSION['x'];
    $y = $_SESSION['y'];

    // 1. Calcul de la case d'arrivée
    if ($direction == 'haut') {
        $y--;
    } elseif ($direction == 'bas') {
        $y++;
    } elseif ($direction == 'gauche') {
        $x--;
    } elseif ($direction == 'droite') {
        $x++;
    } else {
        return false;   // direction inconnue
    }

    // 2. Hors de la grille ?
    if ($x < 0 || $x >= TAILLE_GRILLE || $y < 0 || $y >= TAILLE_GRILLE) {
        return false;
    }

    // 3. Case bloquée ?
    if ($_SESSION['grille'][$y][$x]['type'] == T_BLOQUEE) {
        return false;
    }

    // 4. Tout est bon : on enregistre la nouvelle position
    $_SESSION['x'] = $x;
    $_SESSION['y'] = $y;
    visiter();
    return true;
}
