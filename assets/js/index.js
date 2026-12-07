const menuToggle = document.getElementById("menuToggle");
const navMenu = document.getElementById("navMenu");

const pageLoader = document.getElementById("pageLoader");
const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

document.body.classList.add("motion-ready");

function closeMenu() {
  if (!menuToggle || !navMenu) return;
  navMenu.classList.remove("show");
  menuToggle.setAttribute("aria-expanded", "false");
  menuToggle.setAttribute("aria-label", "Buka menu");
  menuToggle.textContent = "☰";
}

if (menuToggle && navMenu) {
  menuToggle.addEventListener("click", function () {
    const isOpen = navMenu.classList.toggle("show");
    menuToggle.setAttribute("aria-expanded", String(isOpen));
    menuToggle.setAttribute("aria-label", isOpen ? "Tutup menu" : "Buka menu");
    menuToggle.textContent = isOpen ? "✕" : "☰";
  });

  navMenu.querySelectorAll("a").forEach((link) => {
    link.addEventListener("click", closeMenu);
  });

  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape") closeMenu();
  });

  window.addEventListener("resize", () => {
    if (window.innerWidth > 700) closeMenu();
  });
}

function updateNavbar() {
  const navbar = document.querySelector(".navbar");
  if (navbar) navbar.classList.toggle("scrolled", window.scrollY > 12);
}

updateNavbar();
window.addEventListener("scroll", updateNavbar, { passive: true });

const revealElements = document.querySelectorAll("[data-reveal]");
if (reducedMotion || !("IntersectionObserver" in window)) {
  revealElements.forEach((element) => element.classList.add("is-visible"));
} else {
  const revealObserver = new IntersectionObserver(
    (entries, observer) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("is-visible");
          observer.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.12, rootMargin: "0px 0px -30px 0px" }
  );

  revealElements.forEach((element) => revealObserver.observe(element));
}

if (pageLoader) {
  const dismissLoader = () => {
    pageLoader.classList.add("is-hidden");
    window.setTimeout(() => pageLoader.remove(), reducedMotion ? 0 : 450);
  };

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", dismissLoader, { once: true });
  } else {
    dismissLoader();
  }
}
