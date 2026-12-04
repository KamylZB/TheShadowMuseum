<?php
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'theshadowmuseum');
    define('DB_USER', 'root');
    define('DB_PASS', '');

    define('TAILLE_GRILLE', 6);
    define('NB_BLOQUEES', 6);

    define('NB_HISTOIRES', 20);

    define('TOTAL_SALLES', TAILLE_GRILLE * TAILLE_GRILLE - NB_BLOQUEES);
    define('PTS_DECOUVERTE', 10);
    define('PTS_PENALITE', 2);
    
?>