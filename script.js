const slides = document.querySelectorAll('.carousel-item');
let index = 0;

function showSlide(i){
    slides.forEach(slide => slide.style.display = 'none');
    slides[i].style.display = 'block';
}

document.querySelector('.next').addEventListener('click', ()=>{
    index = (index + 1) % slides.length;
    showSlide(index);
});

document.querySelector('.prev').addEventListener('click', ()=>{
    index = (index - 1 + slides.length) % slides.length;
    showSlide(index);
});

showSlide(index);




