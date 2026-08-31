<?= View::breadcrumbs($breadcrumbs ?? []) ?>

<!-- Image Schema for Google Images -->
<?= $imageSchema ?? '' ?>

<section style="padding: 8rem 0 4rem; background: var(--bg-secondary);">
  <div class="container" style="text-align: center;">
    <h1 class="reveal-slide-up"><?= __('gallery') ?></h1>
  </div>
</section>

<section class="section-padding container">
  <div class="reveal-slide-up" style="display: flex; gap: 1rem; flex-wrap: wrap; margin-bottom: 3rem; justify-content: center;">
    <a href="<?= View::url('gallery') ?>" class="btn <?= empty($currentCategory) ? 'btn-gold' : '' ?>" style="<?= !empty($currentCategory) ? 'border: 1px solid var(--card-border); color: var(--text-secondary);' : '' ?>"><?= Language::isRtl() ? 'الكل' : 'All' ?></a>
    <?php foreach ($categories as $cat): ?>
      <a href="<?= View::url('gallery?category=' . $cat['id']) ?>" class="btn <?= ($currentCategory == $cat['id']) ? 'btn-gold' : '' ?>" style="<?= ($currentCategory != $cat['id']) ? 'border: 1px solid var(--card-border); color: var(--text-secondary);' : '' ?>">
        <?= View::e(Language::isRtl() && !empty($cat['name_ar']) ? $cat['name_ar'] : $cat['name']) ?>
      </a>
    <?php endforeach; ?>
  </div>

  <div style="columns: 3; column-gap: 1.5rem;">
    <?php if (!empty($gallery)): ?>
      <?php foreach ($gallery as $item): ?>
        <div class="glass-card reveal-scale" style="break-inside: avoid; margin-bottom: 1.5rem; overflow: hidden; cursor: pointer;" onclick="openLightbox(this.querySelector('img').src)">
          <img src="<?= $item['image'] ? View::upload($item['image']) : 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=600&q=80' ?>" alt="<?= View::e($item['title'] ?? 'Gallery') ?>" loading="lazy" style="width: 100%; display: block; transition: transform 0.4s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
          <?php if (!empty($item['title'])): ?>
            <div style="padding: 1rem;">
              <p style="font-weight: 600;"><?= View::e(Language::isRtl() && !empty($item['title_ar']) ? $item['title_ar'] : $item['title']) ?></p>
            </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p style="text-align: center; color: var(--text-muted);"><?= Language::isRtl() ? 'لا توجد صور حالياً.' : 'No images yet.' ?></p>
    <?php endif; ?>
  </div>
</section>

<!-- Lightbox Modal -->
<div id="lightbox" class="lightbox" onclick="closeLightbox()">
  <span class="lightbox-close">&times;</span>
  <img id="lightbox-img" src="" alt="Fullscreen Image" onclick="event.stopPropagation()">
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
