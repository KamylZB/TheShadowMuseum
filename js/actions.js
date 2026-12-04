document.title = "Musée v3";
window.addEventListener("error", (e) => alert("Erreur JS : " + e.message + " (ligne " + e.lineno + ")"));
window.addEventListener("unhandledrejection", (e) => alert("Erreur : " + e.reason));

const msg = document.getElementById("msg");
const carte = document.getElementById("carte");
const fin = document.getElementById("fin");
const panneau = document.getElementById("histoire");
const panneauPseudo = document.getElementById("pseudo");
const saisie = document.getElementById("pseudoSaisie");
const pingouin = document.getElementById("pingouin");
const bulleInfo = document.getElementById("bulleInfo");
const etape2 = document.getElementById("hEtape2");
let scoreActuel = 0;     // dernier score connu (pour repérer une pénalité)
let infoImage = null;    // image du pingouin pendant un message court (null = pas de message)
let timerInfo;

// Précharge les images du pingouin (évite le clignotement)
["presente", "detective", "surpris"].forEach(function (nom) {
  new Image().src = "images/pingouin_" + nom + ".png";
});

// Affiche ou cache le pingouin selon ce qui est ouvert : pseudo, histoire, question ou message court
function majPingouin() {
  let image = null;
  if (!panneauPseudo.hidden) {
    image = "presente";
  } else if (!panneau.hidden) {
    image = etape2.hidden ? "presente" : "detective";   // texte = il présente, question = il enquête
  } else if (infoImage) {
    image = infoImage;
  }

  bulleInfo.hidden = !(infoImage && panneauPseudo.hidden && panneau.hidden);
  pingouin.hidden = !image;
  if (image) {
    pingouin.src = "images/pingouin_" + image + ".png";
  }
}

// Le pingouin dit une phrase courte (réaction à une réponse, à un mur...)
function parler(texte, image) {
  if (!panneau.hidden || !panneauPseudo.hidden) {
    return;   // une histoire ou le pseudo est déjà en cours
  }
  infoImage = image;
  bulleInfo.textContent = texte;
  majPingouin();
  clearTimeout(timerInfo);
  timerInfo = setTimeout(function () {
    infoImage = null;
    majPingouin();
  }, 3500);
}
let timer;

// Affiche un message en haut de l'écran pendant 1,8 seconde
function afficher(texte) {
  msg.textContent = texte;
  msg.classList.add("show");
  clearTimeout(timer);
  timer = setTimeout(() => msg.classList.remove("show"), 1800);
}

// Dessine la carte : crée les cases la première fois, puis les colore
function dessinerCarte(etat) {
  const taille = etat.carte.length;

  if (carte.children.length == 0) {
    carte.style.setProperty("--n", taille);
    for (let i = 0; i < taille * taille; i++) {
      carte.appendChild(document.createElement("div"));
    }
  }

  for (let y = 0; y < taille; y++) {
    for (let x = 0; x < taille; x++) {
      const caseCarte = carte.children[y * taille + x];
      const valeur = etat.carte[y][x];
      caseCarte.className = valeur == 1 ? "visitee" : valeur == 2 ? "mur" : "";
      if (x == etat.x && y == etat.y) {
        caseCarte.classList.add("ici");
      }
    }
  }
}

// Cache les flèches vers les endroits où on ne peut pas aller
function majFleches(etat) {
  document.querySelectorAll(".arrow").forEach(function (bouton) {
    bouton.hidden = !etat.portes.includes(bouton.dataset.id);
  });
}

// Met à jour toute la page avec la réponse de PHP : carte, flèches, histoire, écran de fin
function majPage(etat) {
  scoreActuel = etat.score;
  document.getElementById("score").textContent = etat.score;

  // Pas encore de pseudo : on le demande avant de jouer
  if (etat.pseudo === null) {
    if (panneauPseudo.hidden) {
      saisie.value = etat.dernier;
      panneauPseudo.hidden = false;
      saisie.focus();
    }
  } else {
    panneauPseudo.hidden = true;
  }

  dessinerCarte(etat);
  majFleches(etat);

  // Histoire à lire + question Vrai/Faux
  if (etat.histoire) {
    document.getElementById("hTitre").textContent = etat.histoire.titre;
    document.getElementById("hTexte").textContent = etat.histoire.texte;
    document.getElementById("hQuestion").textContent = etat.histoire.question;
    if (panneau.hidden) {
      // Nouvelle histoire : on commence par le texte, la question vient après
      document.getElementById("hEtape1").hidden = false;
      document.getElementById("hEtape2").hidden = true;
    }
    panneau.hidden = false;
    infoImage = null;
  } else {
    panneau.hidden = true;
  }
  majPingouin();

  // Fin de partie
  if (etat.fini) {
    document.getElementById("finScore").textContent = etat.score;
    document.getElementById("finCoups").textContent = etat.coups;
    document.getElementById("finEnreg").textContent =
      etat.enregistre ? "Score enregistré pour " + etat.pseudo + " !" : "Enregistrement du score impossible.";
    fin.hidden = false;
  } else {
    fin.hidden = true;
  }
}

// Envoie la direction à PHP et affiche le résultat
async function bouger(direction) {
  const scoreAvant = scoreActuel;
  const reponse = await fetch("api.php?dir=" + direction);
  const etat = await reponse.json();
  majPage(etat);

  if (etat.histoire || etat.fini) {
    return;   // le panneau de l'histoire (ou l'écran de fin) s'occupe de tout
  }
  if (etat.ok) {
    afficher("Coups : " + etat.coups + " | Salles : " + etat.trouvees + "/" + etat.total);
    if (etat.score < scoreAvant) {
      parler("Tu es déjà passé par ici ! Pénalité : " + (etat.score - scoreAvant) + " points.", "surpris");
    }
  } else {
    parler("Impossible d'aller par là !", "surpris");
  }
}

// Envoie la réponse (1 = Vrai, 0 = Faux) à PHP
async function repondre(valeur) {
  const reponse = await fetch("api.php?reponse=" + valeur);
  const etat = await reponse.json();
  majPage(etat);

  if (etat.juste === true) {
    parler("Bonne réponse ! Tu gagnes des points. Continue ta visite !", "presente");
  } else if (etat.juste === false) {
    parler("Raté ! Pas de point cette fois. Avance, il y a d'autres salles !", "surpris");
  }
}

// Envoie le pseudo choisi et lance la partie
async function validerPseudo() {
  const pseudo = saisie.value.trim();
  if (pseudo == "") {
    saisie.focus();
    return;
  }
  const reponse = await fetch("api.php?pseudo=" + encodeURIComponent(pseudo));
  majPage(await reponse.json());
}

// Recommence une partie de zéro
async function nouvellePartie() {
  // Si la partie n'est pas finie, on demande confirmation
  if (fin.hidden && !confirm("Recommencer une partie de zéro ?")) {
    return;
  }
  const reponse = await fetch("api.php?nouvelle=1");
  majPage(await reponse.json());
  afficher("Nouvelle partie !");
}

// Chaque flèche appelle bouger() avec sa direction
document.querySelectorAll(".arrow").forEach(function (bouton) {
  bouton.addEventListener("click", function () {
    bouger(bouton.dataset.id);
  });
});

// Bouton "Commencer" du pseudo (ou touche Entrée)
document.getElementById("pseudoOk").addEventListener("click", validerPseudo);
saisie.addEventListener("keydown", function (e) {
  if (e.key == "Enter") {
    validerPseudo();
  }
});

// Bouton "Continuer" : passe du texte de l'histoire à la question
document.getElementById("hContinuer").addEventListener("click", function () {
  document.getElementById("hEtape1").hidden = true;
  etape2.hidden = false;
  majPingouin();
});

// Boutons Vrai / Faux
document.querySelectorAll(".rep[data-rep]").forEach(function (bouton) {
  bouton.addEventListener("click", function () {
    repondre(bouton.dataset.rep);
  });
});

// Boutons "nouvelle partie" (dans le coin et sur l'écran de fin)
document.querySelectorAll(".nouvelle").forEach(function (bouton) {
  bouton.addEventListener("click", nouvellePartie);
});

// Au chargement de la page : on affiche la partie en cours
async function charger() {
  const reponse = await fetch("api.php");
  majPage(await reponse.json());
}
charger();
