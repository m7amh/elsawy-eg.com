<?= View::breadcrumbs($breadcrumbs ?? []) ?>

<section style="padding: 8rem 0 4rem; background: var(--bg-secondary);">
  <div class="container" style="text-align: center;">
    <h1 class="reveal-slide-up"><?= Language::isRtl() ? 'الشهادات والاعتمادات' : 'Certificates & Credentials' ?></h1>
  </div>
</section>

<section class="section-padding container">
  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
    <?php if (!empty($certificates)): ?>
      <?php foreach ($certificates as $cert): ?>
        <div class="glass-card reveal-scale" style="padding: 2rem; text-align: center;">
          <img src="<?= $cert['image'] ? View::upload($cert['image']) : 'https://images.unsplash.com/photo-1586281380349-632531db7ed4?auto=format&fit=crop&w=400&q=80' ?>" alt="<?= View::e($cert['title']) ?>" loading="lazy" style="width: 100%; border-radius: var(--radius-sm); margin-bottom: 1.5rem; cursor: pointer;" onclick="openLightbox(this.src)">
          <h3 style="font-size: 1.1rem;"><?= View::e(Language::isRtl() && !empty($cert['title_ar']) ? $cert['title_ar'] : $cert['title']) ?></h3>
          <?php if (!empty($cert['issuer'])): ?>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.5rem;"><?= View::e($cert['issuer']) ?></p>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p style="grid-column: 1/-1; text-align: center; color: var(--text-muted);"><?= Language::isRtl() ? 'لا توجد شهادات حالياً.' : 'No certificates available yet.' ?></p>
    <?php endif; ?>
  </div>
</section>

<!-- Lightbox Modal -->
<div id="lightbox" class="lightbox" onclick="closeLightbox()">
  <span class="lightbox-close">&times;</span>
  <img id="lightbox-img" src="" alt="Fullscreen Certificate" onclick="event.stopPropagation()">
</div>

<style>
.lightbox {
  display: none;
  position: fixed;
  z-index: 9999;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background-color: rgba(0, 0, 0, 0.95);
  align-items: center;
  justify-content: center;
  backdrop-filter: blur(5px);
  -webkit-backdrop-filter: blur(5px);
}
.lightbox.active {
  display: flex;
}
.lightbox img {
  max-width: 90vw;
  max-height: 90vh;
  object-fit: contain;
  border-radius: var(--radius-sm);
  box-shadow: 0 0 30px rgba(0, 0, 0, 0.8);
}
.lightbox-close {
  position: absolute;
  top: 15px;
  right: 25px;
  color: rgba(255, 255, 255, 0.8);
  font-size: 40px;
  font-weight: 300;
  cursor: pointer;
  z-index: 10000;
  transition: color 0.3s;
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: rgba(255,255,255,0.1);
  border-radius: 50%;
}
.lightbox-close:hover {
  color: var(--gold-accent);
  background: rgba(255,255,255,0.2);
}
[dir="rtl"] .lightbox-close {
  right: auto;
  left: 25px;
}
</style>

<script>
function openLightbox(imgSrc) {
  document.getElementById('lightbox-img').src = imgSrc;
  document.getElementById('lightbox').classList.add('active');
  document.body.style.overflow = 'hidden'; 
}
function closeLightbox() {
  document.getElementById('lightbox').classList.remove('active');
  document.body.style.overflow = '';
}
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') closeLightbox();
});
</script>
