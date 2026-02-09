const items = document.getElementsByClassName("slide");
const nbSlide = items.length;
const suivant = document.querySelector('.right');
const precedent = document.querySelector('.left');
let count = 0;

function showSlides(){
    suivant.addEventListener('click', slideSuivante);
    precedent.addEventListener('click', slidePrecedente);
    document.addEventListener('keydown', keyPress);
    slideSuivante();
    setTimeout(showSlides,5000); 
}
showSlides();
 
function slideSuivante(){
    items[count].classList.remove('active');
    if(count < nbSlide - 1){
        count++;
    } else {
        count = 0;
    }
    items[count].classList.add('active');
}

function slidePrecedente(){
    items[count].classList.remove('active');
    if(count > 0){
        count--;
    } else {
        count = nbSlide - 1;
    }
    items[count].classList.add('active')
}

function keyPress(e){
    if(e.keyCode === 37){
        slidePrecedente();
    } else if(e.keyCode === 39){
        slideSuivante();
    }
}
