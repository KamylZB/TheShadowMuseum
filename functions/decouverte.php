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

        // On retient l'id de la salle : sa question attend une réponse
        $_SESSION['question_en_attente'] = $_SESSION['grille'][$y][$x]['id'];
    } else {
        // Salle déjà visitée : pénalité
        $_SESSION['score'] -= PTS_PENALITE;
    }

    reveler();
}

// Vérifie la réponse du joueur (1 = Vrai, 0 = Faux).
// Renvoie true / false, ou null s'il n'y avait pas de question en attente.
function repondre($reponseJoueur) {
    if (!isset($_SESSION['question_en_attente'])) {
        return null;
    }

    $histoire = getHistoire($_SESSION['question_en_attente']);
    unset($_SESSION['question_en_attente']);

    $juste = $histoire && ((int)$histoire['reponse'] == (int)$reponseJoueur);
    if ($juste) {
        $_SESSION['score'] += PTS_BONNE_REPONSE;
    }
    return $juste;
}

// Marque comme "vues" les cases bloquées juste à côté du joueur (haut, bas, gauche, droite)
function reveler() {
    $dirs = [[0, -1], [0, 1], [-1, 0], [1, 0]];
    foreach ($dirs as $d) {
        $x = $_SESSION['x'] + $d[0];
        $y = $_SESSION['y'] + $d[1];
        $dansGrille = $x >= 0 && $x < TAILLE_GRILLE && $y >= 0 && $y < TAILLE_GRILLE;
        if ($dansGrille && $_SESSION['grille'][$y][$x]['type'] == T_BLOQUEE) {
            $_SESSION['grille'][$y][$x]['vue'] = true;
        }
    }
}
