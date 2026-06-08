/*   1. DONNÉES DU JEU
   Chaque objet contient un emoji et un label.
   On a 8 paires disponibles */
const ALL_ITEMS = [
  { emoji: '💊', label: 'Doliprane'    },
  { emoji: '🩺', label: 'Stéthoscope' },
  { emoji: '💉', label: 'Seringue'    },
  { emoji: '🩹', label: 'Pansement'   },
  { emoji: '🧬', label: 'ADN'         },
  { emoji: '🫀', label: 'Cœur'        },
  { emoji: '🧪', label: 'Analyse'     },
  { emoji: '🩸', label: 'Sang'        },
];


const gameEl   = document.getElementById('game');
const gameZone = document.querySelector(".game_part")
const msgEl    = document.getElementById('message');
const movesEl  = document.getElementById('coups_value');
const pairsEl  = document.getElementById('nbr_pairs');



let firstCard    = null;     // première carte retournée
let secondCard   = null;     // deuxième carte retournée
let moves        = 0;        // compteur de coups
let matchedPairs = 0;        // nombre de paires trouvées
let test= false;    // empêche un 3e clic pendant la comparaison


//Retourne une copie mélangée du ALL_ITEMS.
function shuffle(arr) {
  const a = [...arr];                         // copie du tableau original
  for (let i = 7; i > 0; i--) {   // de la fin vers le début
    const j = Math.floor(Math.random() * (i + 1)); // index aléatoire
    [a[i], a[j]] = [a[j], a[i]];              // échange des deux éléments
  }
  return a;
}


/*  . DÉMARRAGE / REDÉMARRAGE DU JEU*/
function restart(){
    const items_1=shuffle(ALL_ITEMS);
    const items=[...items_1,...items_1];

    // Remet l'affichage à zéro
    movesEl.textContent = '0';
    pairsEl.textContent = '0 / ' + "8";
    msgEl.textContent    = '👀 Mémorise les cartes !';

    // Vide la grille
    gameEl.innerHTML = '';

    // Crée une carte pour chaque item

    items.forEach(item =>{

/*      .card → conteneur          */
        const card = document.createElement('div');
        card.className    = 'card_e flipped'; // "flipped" = face visible au départ (aperçu)
        card.dataset.value = item.label;   // on stocke le label 
        card.dataset.emoji = item.emoji;    // on stocke le l'emoji


        // Structure HTML de la carte flipped
        card.innerHTML = `
           <span class="emoji_e">${item.emoji}</span>
           <b>
           <span class="lbl_e">${item.label}</span>
          `;

            /* GESTION DES ÉVÉNEMENTS :
          addEventListener() écoute le clic sur chaque carte.
          On passe la carte en paramètre à onCardClick().       */
         card.addEventListener('click', (event) => {

        /*  stopPropagation() :
         On empêche le clic de remonter vers #game et #game_part.
         Sans ça, le listener sur #game_part se déclencherait
         à chaque clic sur une carte.                          */
         event.stopPropagation();
         //clic sur card => déclenche card=> déclenche #game=>déclenche .game_part
         // l'objet `event` qui contient **toutes les infos** sur le clic.

          onCardClick(card); 
    });

    // Ajoute la carte dans la grille
    gameEl.appendChild(card);
  });

  /* Après 2 secondes, on cache toutes les cartes (retournement).
     L'utilisateur a eu le temps de les mémoriser.             */
//La fonction setTimeout() en JavaScript permet d'exécuter un code ou une fonction après un délai spécifié en millisecondes
  setTimeout(() => {document.querySelectorAll('.card_e').forEach(c =>{
                                c.classList.remove('flipped');
                                c.querySelector('.emoji_e').textContent = '?';
                                c.querySelector('.lbl_e').textContent = '';}); msgEl.textContent = '🎮 Commence à jouer !';}, 2000);}



function onCardClick(card){

    if(test)return;

    // On ignore les cartes déjà trouvées ou déjà retournées
    if (card.classList.contains('matched')) return;
    if (card.classList.contains('flipped')) return;

    // Retourne la carte 
    card.querySelector('.emoji_e').textContent = card.dataset.emoji;
    card.querySelector('.lbl_e').textContent = card.dataset.value;
    card.classList.add('flipped');

      /*  Premier clic : mémorise la carte  */
    if (!firstCard) {
        firstCard = card;
    return; // on attend le deuxième clic
  }
  /* ── Deuxième clic : comparaison ── */
  secondCard = card;
  moves++;                                  // incrémente le compteur de coups
  movesEl.textContent = moves;              // met à jour l'affichage

  if (firstCard.dataset.value === secondCard.dataset.value) {
    /*  PAIRE TROUVÉE ── */
    firstCard.classList.add('matched');     // applique le style "trouvée"
    secondCard.classList.add('matched');
    matchedPairs++;
    pairsEl.textContent = matchedPairs + ' / 8 ' ;
    msgEl.textContent = '✅ Bonne paire !';
    firstCard  = null;                      // remet les variables à zéro
    secondCard = null;
    test       = false;
    if (matchedPairs ==8) onWin(); // vérifie si la partie est terminée

}
else{
    /*  MAUVAISE PAIRE ── */
    msgEl.textContent = '❌ Pas la bonne paire…';
    
    test=true; // pause pendant 900 ms

    setTimeout(() => {
      firstCard.classList.remove('flipped'); // retourne les cartes face cachée
      secondCard.classList.remove('flipped');
      firstCard.querySelector('.emoji_e').textContent = '?';
      firstCard.querySelector('.lbl_e').textContent = '';
      secondCard.querySelector('.emoji_e').textContent = '?';
      secondCard.querySelector('.lbl_e').textContent = '';
      firstCard  = null;
      secondCard = null;
      test       = false;
      msgEl.textContent = '🎮 Continue !';
    }, 1000);
}}

/* FIN DE PARTIE*/

function onWin() {
  msgEl.textContent = '🎉 Bravo, toutes les paires trouvées !';
}


/* LANCEMENT INITIAL
   On démarre le jeu dès que la page est chargée.*/
restart();

