<?php

// Ouvre la connexion à la base de données
function connexionBD() {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    return new PDO($dsn, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
}

// Renvoie l'histoire d'une salle (libelle, texteHistoire, question, reponse), ou false si elle n'existe pas
function getHistoire($id) {
    $bd = connexionBD();
    $requete = $bd->prepare('SELECT libelle, texteHistoire, question, reponse FROM salle WHERE id = ?');
    $requete->execute([$id]);
    return $requete->fetch(PDO::FETCH_ASSOC);
}

// Enregistre le score final d'un joueur dans la table players (id automatique)
function enregistrerScore($pseudo, $points) {
    $bd = connexionBD();
    $requete = $bd->prepare('INSERT INTO players (pseudo, points) VALUES (?, ?)');
    $requete->execute([$pseudo, $points]);
}
