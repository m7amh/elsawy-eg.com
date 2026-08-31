/**
 * ==========================================================
 * Apple-Style Diagonal Clip-Path & Laser Scan Engine
 * ==========================================================
 */

function initFullwidthRoofReveal() {
  const banner = document.querySelector('.fullwidth-roof-reveal-banner');
  if (!banner) return;

  const insulatedLayer = banner.querySelector('.roof-insulated-banner');
  const laserLine = banner.querySelector('.scan-line-laser');
  const badgeText = banner.querySelector('.banner-status-badge');

  window.addEventListener('scroll', () => {
    const rect = banner.getBoundingClientRect();
    const windowHeight = window.innerHeight;

    if (rect.top < windowHeight && rect.bottom > 0) {
      const totalDistance = windowHeight + rect.height;
      const scrollProgress = (windowHeight - rect.top) / totalDistance;

      // Smooth percentage from 0 to 100
      const percentage = Math.min(Math.max((scrollProgress - 0.15) * 150, 0), 100);

      // Modern diagonal polygon clip-path reveal (Apple Style)
      const topRight = Math.min(percentage + 15, 100);
      const bottomRight = Math.max(percentage - 15, 0);

      insulatedLayer.style.clipPath = `polygon(0 0, ${topRight}% 0, ${bottomRight}% 100%, 0 100%)`;

      // Position glowing laser line along the diagonal seam
      if (laserLine) {
        if (percentage > 2 && percentage < 98) {
          laserLine.style.opacity = '1';
          laserLine.style.left = `${percentage}%`;
        } else {
          laserLine.style.opacity = '0';
        }
      }

      if (badgeText) {
        if (percentage > 50) {
          badgeText.textContent = badgeText.getAttribute('data-insulated-text');
          badgeText.style.borderColor = 'var(--gold-accent)';
          badgeText.style.boxShadow = '0 0 20px var(--gold-glow)';
        } else {
          badgeText.textContent = badgeText.getAttribute('data-damaged-text');
          badgeText.style.borderColor = 'rgba(239, 68, 68, 0.6)';
          badgeText.style.boxShadow = 'none';
        }
      }
    }
  });
}

document.addEventListener('DOMContentLoaded', initFullwidthRoofReveal);
