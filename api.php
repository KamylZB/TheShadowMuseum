<?php
require_once 'includes/include.php';

header('Content-Type: application/json');

// Pas encore de partie ? On en crée une
if (!isset($_SESSION['grille'])) {
    demarrerPartie();
}

// Bouton Rejouer : on repart d'une nouvelle partie, et on redemande le pseudo
if (isset($_GET['nouvelle'])) {
    demarrerPartie();
    unset($_SESSION['pseudo']);
}

// Pseudo choisi : on le garde (20 caractères max) et on lance une partie neuve
if (isset($_GET['pseudo'])) {
    $pseudo = mb_substr(trim($_GET['pseudo']), 0, 20);
    if ($pseudo !== '') {
        $_SESSION['pseudo'] = $pseudo;
        $_SESSION['dernier_pseudo'] = $pseudo;
        demarrerPartie();
    }
}

// Tant qu'il n'y a pas de pseudo, on ne peut ni bouger ni répondre
$ok = false;
$juste = null;
if (isset($_SESSION['pseudo'])) {
    // Déplacement
    if (isset($_GET['dir'])) {
        $ok = deplacer($_GET['dir']);
    }

    // Réponse à la question Vrai/Faux (1 ou 0)
    if (isset($_GET['reponse'])) {
        $juste = repondre($_GET['reponse']);
    }
}

// Histoire à afficher s'il y en a une en attente (sans la bonne réponse !)
$histoire = null;
if (isset($_SESSION['question_en_attente'])) {
    $h = getHistoire($_SESSION['question_en_attente']);
    if ($h) {
        $histoire = ['titre' => $h['libelle'], 'texte' => $h['texteHistoire'], 'question' => $h['question']];
    } else {
        unset($_SESSION['question_en_attente']);   // histoire absente de la base : on passe
    }
}

// La carte : 1 = visitée, 2 = case bloquée repérée, 0 = inconnue
$carte = [];
for ($y = 0; $y < TAILLE_GRILLE; $y++) {
    for ($x = 0; $x < TAILLE_GRILLE; $x++) {
        $type = $_SESSION['grille'][$y][$x]['type'];
        if ($type == T_VISITEE) {
            $carte[$y][$x] = 1;
        } elseif ($type == T_BLOQUEE && isset($_SESSION['grille'][$y][$x]['vue'])) {
            $carte[$y][$x] = 2;
        } else {
            $carte[$y][$x] = 0;
        }
    }
}

// Partie finie = toutes les salles visitées ET plus de question en attente
$fini = $_SESSION['trouvees'] >= TOTAL_SALLES && !isset($_SESSION['question_en_attente']);

// Fin de partie : on enregistre le score final une seule fois
if ($fini && isset($_SESSION['pseudo']) && !isset($_SESSION['score_enregistre'])) {
    try {
        enregistrerScore($_SESSION['pseudo'], $_SESSION['score']);
        $_SESSION['score_enregistre'] = true;
    } catch (PDOException $e) {
        // base indisponible : on réessaiera à la prochaine requête
    }
}

echo json_encode([
    'pseudo'   => $_SESSION['pseudo'] ?? null,
    'dernier'  => $_SESSION['dernier_pseudo'] ?? '',
    'enregistre' => isset($_SESSION['score_enregistre']),
    'ok'       => $ok,
    'juste'    => $juste,
    'histoire' => $histoire,
    'x'        => $_SESSION['x'],
    'y'        => $_SESSION['y'],
    'score'    => $_SESSION['score'],
    'coups'    => $_SESSION['coups'],
    'trouvees' => $_SESSION['trouvees'],
    'total'    => TOTAL_SALLES,
    'fini'     => $fini,
    'portes'   => portes(),
    'carte'    => $carte
]);
