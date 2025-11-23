// ===== 🌙 DARK MODE =====
const darkToggle = document.getElementById("darkToggle");
const body = document.body;

// Kiểm tra trạng thái Dark Mode lưu trong localStorage
if (localStorage.getItem("darkMode") === "enabled") {
  body.classList.add("dark-mode");
  if (darkToggle) darkToggle.textContent = "☀️ Light";
}

// Khi click nút bật/tắt
if (darkToggle) {
  darkToggle.addEventListener("click", () => {
    body.classList.toggle("dark-mode");
    if (body.classList.contains("dark-mode")) {
      localStorage.setItem("darkMode", "enabled");
      darkToggle.textContent = "☀️ Light";
    } else {
      localStorage.setItem("darkMode", "disabled");
      darkToggle.textContent = "🌙 Dark";
    }
  });
}

// ===== 🎞️ BANNER CAROUSEL =====
document.addEventListener("DOMContentLoaded", function () {
  const mainCarouselEl = document.querySelector("#mainCarousel");
  if (!mainCarouselEl) return;

  const mainCarousel = new bootstrap.Carousel(mainCarouselEl, {
    interval: 4000, // đổi slide sau 4s
    ride: "carousel", // tự động chạy
    pause: false, // không dừng khi hover
    wrap: true, // chạy vòng lặp
  });

  // Dừng khi rê chuột
  mainCarouselEl.addEventListener("mouseenter", () => mainCarousel.pause());
  // Chạy tiếp khi rời chuột
  mainCarouselEl.addEventListener("mouseleave", () => mainCarousel.cycle());

  // Hiệu ứng fade mượt
  const slides = mainCarouselEl.querySelectorAll(".carousel-item img");
  slides.forEach((img) => {
    img.style.transition = "transform 1s ease, opacity 1s ease";
  });

  mainCarouselEl.addEventListener("slide.bs.carousel", (e) => {
    slides.forEach((img) => (img.style.opacity = "0.7"));
    const active = e.relatedTarget.querySelector("img");
    if (active) active.style.opacity = "1";
  });
});
