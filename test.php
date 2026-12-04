<?php
require_once 'includes/include.php';

if (!isset($_SESSION['grille']) || isset($_GET['nouvelle'])) {
    demarrerPartie();
}

if (isset($_GET['dir'])) {
    if (deplacer($_GET['dir'])) {
        echo 'Déplacé<br>';
    } else {
        echo 'Impossible<br>';
    }
}

$total = TAILLE_GRILLE * TAILLE_GRILLE - NB_BLOQUEES;
echo 'Position : x = ' . $_SESSION['x'] . ', y = ' . $_SESSION['y'] . '<br>';
echo 'Score : ' . $_SESSION['score'] . ' | Coups : ' . $_SESSION['coups']
   . ' | Salles : ' . $_SESSION['trouvees'] . '/' . $total . '<br>';

// P = joueur, # = bloquée, o = histoire visitée, . = histoire pas encore visitée
echo '<pre>';
for ($y = 0; $y < TAILLE_GRILLE; $y++) {
    for ($x = 0; $x < TAILLE_GRILLE; $x++) {
        $type = $_SESSION['grille'][$y][$x]['type'];
        if ($x == $_SESSION['x'] && $y == $_SESSION['y']) {
            echo 'P ';
        } elseif ($type == T_BLOQUEE) {
            echo '# ';
        } elseif ($type == T_VISITEE) {
            echo 'o ';
        } else {
            echo '. ';
        }
    }
    echo "\n";
}
echo '</pre>';
?>
<a href="?dir=haut">Haut</a> |
<a href="?dir=bas">Bas</a> |
<a href="?dir=gauche">Gauche</a> |
<a href="?dir=droite">Droite</a> |
<a href="?nouvelle=1">Nouvelle partie</a>