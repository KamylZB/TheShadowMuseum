const msg = document.getElementById("msg");
let timer;

// Affiche un message en haut de l'écran pendant 1,8 seconde
function afficher(texte) {
  msg.textContent = texte;
  msg.classList.add("show");
  clearTimeout(timer);
  timer = setTimeout(() => msg.classList.remove("show"), 1800);
}

// Envoie la direction à PHP et affiche le résultat
async function bouger(direction) {
  const reponse = await fetch("api.php?dir=" + direction);
  const etat = await reponse.json();
  dessinerCarte(etat);
  if (etat.ok) {
    afficher(
      "Score : " +
        etat.score +
        " | Coups : " +
        etat.coups +
        " | Salles : " +
        etat.trouvees +
        "/" +
        etat.total,
    );
  } else {
    afficher("Impossible d'aller par là");
  }
  console.log(etat); // pour voir la réponse complète dans la console du navigateur (F12)
}

// Chaque flèche appelle bouger() avec sa direction (haut, bas, gauche, droite)
document.querySelectorAll(".arrow").forEach(function (bouton) {
  bouton.addEventListener("click", function () {
    bouger(bouton.dataset.id);
  });
});

const carte = document.getElementById("carte");

// Dessine la carte : crée les cases la première fois, puis colore les cases visitées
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
      caseCarte.className = valeur == 1 ? 'visitee' : (valeur == 2 ? 'mur' : '');
      if (x == etat.x && y == etat.y) {
        caseCarte.classList.add("ici");
      }
    }
  }
}
// Cache les flèches vers les endroits où on ne peut pas aller
function majFleches(etat) {
  document.querySelectorAll('.arrow').forEach(function (bouton) {
    bouton.hidden = !etat.portes.includes(bouton.dataset.id);
  });
}

// Au chargement de la page : on affiche la carte de la partie en cours
async function charger() {
  const reponse = await fetch("api.php");
  dessinerCarte(await reponse.json());
}
charger();
