<?php

// À appeler après un déplacement réussi : visite la case où se trouve le joueur
function visiter() {
    $x = $_SESSION['x'];
    $y = $_SESSION['y'];

    $_SESSION['coups']++;

    if ($_SESSION['grille'][$y][$x]['type'] == T_HISTOIRE) {
        // Nouvelle salle : on la marque visitée et on gagne des points
        $_SESSION['grille'][$y][$x]['type'] = T_VISITEE;
        $_SESSION['score'] += PTS_DECOUVERTE;
        $_SESSION['trouvees']++;
    } else {
        // Salle déjà visitée : pénalité
        $_SESSION['score'] -= PTS_PENALITE;
    }
}