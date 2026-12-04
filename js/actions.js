
// Pour l'instant, chaque flèche ne fait que réagir au clic.
// Plus tard : remplir "action" (ce qu'elle fait) et "fond" (le nouveau décor).
const FLECHES = {
  haut:   { nom: "Porte du fond",   fond: null, action: () => {} },
  bas:    { nom: "Porte derrière vous (invisible)", fond: null, action: () => {} },
  gauche: { nom: "Porte de gauche", fond: null, action: () => {} },
  droite: { nom: "Porte de droite", fond: null, action: () => {} }
};

const msg = document.getElementById('msg');
let timer;
function afficher(texte){
  msg.textContent = texte;
  msg.classList.add('show');
  clearTimeout(timer);
  timer = setTimeout(() => msg.classList.remove('show'), 1800);
}


document.getElementByClassName("arrow top").addEventListener('click', topRoom());

document.getElementByClassName("arrow bot").addEventListener('click', botRoom());

document.getElementByClassName("arrow right").addEventListener('click', rightRoom());

document.getElementByClassName("arrow left").addEventListener('click', leftRoom());




function topRoom(){

}

function botRoom(){

}

function rightRoom(){

}

function leftRoom(){

}