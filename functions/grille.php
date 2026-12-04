<?php

    function genererGrille($taille) {
        $grille = array();
        for ($i = 0; $i < $taille; $i++) {
            for ($j = 0; $j < $taille; $j++) {
                $grille[$i][$j] = 0; // Initialisation de la grille avec des zéros
            }
        }
        return $grille;
    }

