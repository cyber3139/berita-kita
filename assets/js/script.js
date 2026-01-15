document.addEventListener("DOMContentLoaded", function() {
  let slides = document.querySelectorAll(".hero-slide");
  let prevBtn = document.querySelector(".hero-prev");
  let nextBtn = document.querySelector(".hero-next");
  let dotsContainer = document.querySelector(".hero-dots");
  let current = 0;

  // Buat dot sesuai jumlah slide
  slides.forEach((_, i) => {
    let dot = document.createElement("span");
    dot.addEventListener("click", () => showSlide(i));
    dotsContainer.appendChild(dot);
  });
  let dots = dotsContainer.querySelectorAll("span");

  function showSlide(index) {
    slides.forEach((s, i) => {
      s.classList.toggle("active", i === index);
      dots[i].classList.toggle("active", i === index);
    });
    current = index;
  }

  function nextSlide() {
    current = (current + 1) % slides.length;
    showSlide(current);
  }

  function prevSlide() {
    current = (current - 1 + slides.length) % slides.length;
    showSlide(current);
  }

  // Event tombol
  nextBtn.addEventListener("click", nextSlide);
  prevBtn.addEventListener("click", prevSlide);

  // tampilkan slide pertama
  showSlide(current);

  // auto slide tiap 5 detik
  setInterval(nextSlide, 5000);
});