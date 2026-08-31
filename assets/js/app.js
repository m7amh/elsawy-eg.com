/**
 * ==========================================================
 * Al Sawy Waterproofing — Main JS Engine & Module Initializer
 * ==========================================================
 */

document.addEventListener('DOMContentLoaded', () => {
  console.log('Al Sawy Waterproofing System Initialized.');

  // Initialize Modules
  initScrollAnimations();
  initNavbar();
  initCounters();
});

// Scroll Reveal with Intersection Observer
function initScrollAnimations() {
  const elements = document.querySelectorAll('.reveal-fade, .reveal-slide-up, .reveal-scale, .reveal-blur');
  
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-revealed');
        observer.unobserve(entry.target);
      }
    });
  }, {
    threshold: 0.15
  });

  elements.forEach(el => observer.observe(el));
}

// Sticky Navbar shrink
function initNavbar() {
  const navbar = document.querySelector('.navbar');
  if (!navbar) return;

  window.addEventListener('scroll', () => {
    if (window.scrollY > 50) {
      navbar.classList.add('scrolled');
    } else {
      navbar.classList.remove('scrolled');
    }
  });

  // Mobile Menu
  const mobileBtn = document.getElementById('mobileMenuBtn');
  const mobileNav = document.getElementById('mobileNavOverlay');

  if (mobileBtn && mobileNav) {
    mobileBtn.addEventListener('click', () => {
      mobileBtn.classList.toggle('open');
      mobileNav.classList.toggle('open');
      
      // Prevent scrolling when menu is open
      if (mobileNav.classList.contains('open')) {
        document.body.style.overflow = 'hidden';
      } else {
        document.body.style.overflow = '';
      }
    });

    // Close when clicking a link inside the mobile menu
    const links = mobileNav.querySelectorAll('a');
    links.forEach(link => {
      link.addEventListener('click', () => {
        mobileBtn.classList.remove('open');
        mobileNav.classList.remove('open');
        document.body.style.overflow = '';
      });
    });
  }
}
