<?php

const T_HISTOIRE = 1;   // salle avec une histoire, pas encore visitée
const T_BLOQUEE = 2;    // case grisée : on ne peut pas y aller
const T_VISITEE = 3;    // salle d'histoire déjà visitée (utilisée plus tard)

// Dit si une des 8 cases autour de (x, y) est déjà bloquée
function voisinBloque($grille, $x, $y) {
    $taille = count($grille);
    for ($dy = -1; $dy <= 1; $dy++) {
        for ($dx = -1; $dx <= 1; $dx++) {
            $nx = $x + $dx;
            $ny = $y + $dy;
            $dansLaGrille = $nx >= 0 && $nx < $taille && $ny >= 0 && $ny < $taille;
            if ($dansLaGrille && $grille[$ny][$nx]['type'] == T_BLOQUEE) {
                return true;
            }
        }
    }
    return false;
}

function genererGrille($taille, $nbBloquees) {

    // Toutes les cases qui ne sont pas bloquées ont une histoire
    $nbHistoires = $taille * $taille - $nbBloquees;

    // 1. Grille où toutes les cases sont des histoires + liste de toutes les coordonnées
    $grille = [];
    $coords = [];
    for ($y = 0; $y < $taille; $y++) {
        for ($x = 0; $x < $taille; $x++) {
            $grille[$y][$x] = ['type' => T_HISTOIRE, 'id' => 0];
            $coords[] = [$x, $y];
        }
    }

    // 2. On mélange les coordonnées
    shuffle($coords);

    // 3. Cases bloquées (jamais deux qui se touchent, même en diagonale)
    $placees = 0;
    foreach ($coords as $c) {
        if ($placees == $nbBloquees) break;
        $x = $c[0];
        $y = $c[1];
        if (!voisinBloque($grille, $x, $y)) {
            $grille[$y][$x]['type'] = T_BLOQUEE;
            $placees++;
        }
    }
    // Tirage raté (très rare) : on recommence
    if ($placees < $nbBloquees) {
        return genererGrille($taille, $nbBloquees);
    }

    // 4. Ids : les histoires reçoivent 1, 2, 3... et les cases bloquées les ids suivants
    $idHistoire = 1;
    $idBloquee = $nbHistoires + 1;
    foreach ($coords as $c) {
        $x = $c[0];
        $y = $c[1];
        if ($grille[$y][$x]['type'] == T_HISTOIRE) {
            $grille[$y][$x]['id'] = $idHistoire;
            $idHistoire++;
        } else {
            $grille[$y][$x]['id'] = $idBloquee;
            $idBloquee++;
        }
    }

    return $grille;
}