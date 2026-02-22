/* =============================================
   app-file.js
   Handles: theme toggle, mobile menu, carousel
============================================= */

document.addEventListener("DOMContentLoaded", () => {

  /* ── THEME TOGGLE ─────────────────────────── */
  const themeBtn  = document.getElementById("theme-btn");
  const moonIcon  = document.getElementById("moon-icon");
  const sunIcon   = document.getElementById("sun-icon");
  const body      = document.body;

  // Apply saved theme on load
  if (localStorage.getItem("theme") === "dark") {
    body.classList.replace("light", "dark");
    moonIcon?.classList.add("hidden");
    sunIcon?.classList.remove("hidden");
  }

  themeBtn?.addEventListener("click", () => {
    const isDark = body.classList.contains("dark");

    body.classList.toggle("dark",  !isDark);
    body.classList.toggle("light",  isDark);

    moonIcon?.classList.toggle("hidden",  isDark);
    sunIcon?.classList.toggle("hidden",  !isDark);

    localStorage.setItem("theme", isDark ? "light" : "dark");
  });


  /* ── MOBILE MENU TOGGLE ───────────────────── */
  const navToggle   = document.getElementById("nav-toggle");
  const mobileMenu  = document.getElementById("mobile-menu");
  const menuIcon    = document.getElementById("menu-icon");
  const closeIcon   = document.getElementById("close-icon");

  navToggle?.addEventListener("click", () => {
    const isOpen = !mobileMenu.classList.contains("hidden");

    mobileMenu.classList.toggle("hidden", isOpen);
    menuIcon?.classList.toggle("hidden",  !isOpen);
    closeIcon?.classList.toggle("hidden",  isOpen);
  });


  /* ── MOBILE SUBMENU TOGGLE ────────────────── */

});

// Called inline via onclick="toggleMobile('id')"
function toggleMobile(id) {
  const el = document.getElementById(id);
  if (el) el.classList.toggle("hidden");
}


/* ── HERO CAROUSEL ──────────────────────────── */
const images = [
  "./images/bg messiah.jpg",
  "./images/schoolBG.png",
  "./images/landing bg.jpg",
];

let currentSlide = 0;
const landingPage = document.getElementById("landingPage");
const dots = document.querySelectorAll(".dot");

function goToSlide(index) {
  currentSlide = index;
  if (landingPage && images[index]) {
    landingPage.style.backgroundImage = `url('${images[index]}')`;
  }
  dots.forEach((dot, i) => {
    dot.classList.toggle("active", i === index);
  });
}

// Click on dots
dots.forEach((dot) => {
  dot.addEventListener("click", () => {
    goToSlide(parseInt(dot.dataset.index));
  });
});

// Auto-advance every 5s
if (landingPage && images.length > 0) {
  goToSlide(0); // Set first image
  setInterval(() => {
    goToSlide((currentSlide + 1) % images.length);
  }, 5000);
}