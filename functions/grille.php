

 <?php
include_once 'includes/include.php';
const T_VIDE = 0;
const T_HISTOIRE = 1;
const T_BLOQUEE = 2;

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

function genererGrille($taille, $nbHistoires, $nbBloquees) {

    // 1. Grille vide + liste de toutes les coordonnées
    $grille = [];
    $coords = [];
    for ($y = 0; $y < $taille; $y++) {
        for ($x = 0; $x < $taille; $x++) {
            $grille[$y][$x] = ['type' => T_VIDE, 'id' => 0];
            $coords[] = [$x, $y];
        }
    }

    // 2. On mélange les coordonnées : parcourir cette liste = parcourir la grille au hasard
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
        return genererGrille($taille, $nbHistoires, $nbBloquees);
    }

    // 4. Salles d'histoire : ids de 1 à $nbHistoires, sur des cases encore vides
    $nb = 0;
    foreach ($coords as $c) {
        if ($nb == $nbHistoires) break;
        $x = $c[0];
        $y = $c[1];
        if ($grille[$y][$x]['type'] == T_VIDE) {
            $nb++;
            $grille[$y][$x]['type'] = T_HISTOIRE;
            $grille[$y][$x]['id'] = $nb;
        }
    }

    // 5. Toutes les autres cases reçoivent les ids suivants ($nbHistoires + 1, +2, ...)
    $idSuivant = $nbHistoires + 1;
    foreach ($coords as $c) {
        $x = $c[0];
        $y = $c[1];
        if ($grille[$y][$x]['type'] != T_HISTOIRE) {
            $grille[$y][$x]['id'] = $idSuivant;
            $idSuivant++;
        }
    }

    return $grille;
}

