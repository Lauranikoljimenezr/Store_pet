let slideIndex = 0;
const slides = document.querySelectorAll('.slide');

function showSlide(index) {
  slides.forEach(slide => slide.classList.remove('active'));
  slides[index].classList.add('active');
}

function moveSlide(step) {
  slideIndex = (slideIndex + step + slides.length) % slides.length;
  showSlide(slideIndex);
}

// Cambio automático cada 5 segundos
setInterval(() => {
  moveSlide(3);
}, 3000);

// Mostrar primer slide al cargar
showSlide(slideIndex);
