let current = 0;/* mémorise l'index de l'image actuellement affichée (0, 1 ou 2). C'est let car sa valeur va changer.*/
const total = 3;/*le nombre total d'images.*/

function nextSlide() {
    // Masquer l'image actuelle
    document.getElementById(`slide-${current}`).classList.remove('active');/* retire la classe CSS active → l'image disparaît (opacity revient à 0).*/

    // Passer à la suivante
    current = (current + 1) % total;

    // Afficher la nouvelle
    document.getElementById(`slide-${current}`).classList.add('active');
    }

setInterval(nextSlide, 3000);// setInterval() method repeatedly calls a function or executes a code snippet with a fixed time delay between each call