<?php
// Démarrage de la session
session_start();

// Crée une nouvelle partie : grille + case de départ + compteurs
function demarrerPartie() {
    $grille = genererGrille(TAILLE_GRILLE, NB_BLOQUEES);

    // Case de départ : on tire au hasard jusqu'à tomber sur une case non bloquée
    do {
        $x = rand(0, TAILLE_GRILLE - 1);
        $y = rand(0, TAILLE_GRILLE - 1);
    } while ($grille[$y][$x]['type'] == T_BLOQUEE);

    // La case de départ compte comme déjà visitée, sans points
    $grille[$y][$x]['type'] = T_VISITEE;

    $_SESSION['grille'] = $grille;
    $_SESSION['x'] = $x;
    $_SESSION['y'] = $y;
    $_SESSION['score'] = 0;
    $_SESSION['coups'] = 0;
    $_SESSION['trouvees'] = 1;   // la case de départ
    unset($_SESSION['score_enregistre']);      // le score de cette partie n'est pas encore sauvegardé
    unset($_SESSION['question_en_attente']);   // pas de question au début d'une partie

    reveler();
}
