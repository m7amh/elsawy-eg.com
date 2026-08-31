/**
 * ==========================================================
 * Interactive Before / After Comparison Slider Engine
 * ==========================================================
 */

function initBeforeAfterSlider() {
  const container = document.querySelector('.interactive-slider-wrapper');
  if (!container) return;

  const afterImage = container.querySelector('.after-image');
  const handle = container.querySelector('.slider-handle');

  let isDragging = false;

  function setSliderPosition(x) {
    const rect = container.getBoundingClientRect();
    let position = ((x - rect.left) / rect.width) * 100;

    if (position < 0) position = 0;
    if (position > 100) position = 100;

    afterImage.style.width = `${position}%`;
    handle.style.left = `${position}%`;
  }

  container.addEventListener('mousedown', (e) => {
    isDragging = true;
    setSliderPosition(e.clientX);
  });

  window.addEventListener('mousemove', (e) => {
    if (!isDragging) return;
    setSliderPosition(e.clientX);
  });

  window.addEventListener('mouseup', () => {
    isDragging = false;
  });

  // Touch Support for Mobile
  container.addEventListener('touchstart', (e) => {
    isDragging = true;
    setSliderPosition(e.touches[0].clientX);
  });

  window.addEventListener('touchmove', (e) => {
    if (!isDragging) return;
    setSliderPosition(e.touches[0].clientX);
  });

  window.addEventListener('touchend', () => {
    isDragging = false;
  });
}

document.addEventListener('DOMContentLoaded', initBeforeAfterSlider);
