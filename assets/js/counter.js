/**
 * ==========================================================
 * Al Sawy Waterproofing — Animated Counter Engine
 * ==========================================================
 */

function initCounters() {
  const counters = document.querySelectorAll('.counter-value');
  if (!counters.length) return;

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        animateCounter(entry.target);
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.5 });

  counters.forEach(counter => observer.observe(counter));
}

function animateCounter(counterEl) {
  const target = parseInt(counterEl.getAttribute('data-target'), 10) || 0;
  const duration = 2000; // ms
  const start = performance.now();

  function update(now) {
    const elapsed = now - start;
    const progress = Math.min(elapsed / duration, 1);
    
    // Ease out quad formula
    const current = Math.floor(progress * (2 - progress) * target);
    counterEl.textContent = current;

    if (progress < 1) {
      requestAnimationFrame(update);
    } else {
      counterEl.textContent = target;
    }
  }

  requestAnimationFrame(update);
}
