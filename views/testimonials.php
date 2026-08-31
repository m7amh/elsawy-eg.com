<?= View::breadcrumbs($breadcrumbs ?? []) ?>

<section style="padding: 8rem 0 4rem; background: var(--bg-secondary);">
  <div class="container" style="text-align: center;">
    <h1 class="reveal-slide-up"><?= Language::isRtl() ? 'آراء العملاء' : 'Client Testimonials' ?></h1>
    <p class="reveal-slide-up" style="color: var(--text-secondary); max-width: 600px; margin: 1rem auto;">
      <?= Language::isRtl() ? 'اقرأ ما يقوله عملاؤنا عن جودة خدماتنا وأعمالنا.' : 'Read what our satisfied clients say about our work and services.' ?>
    </p>
  </div>
</section>

<section class="section-padding container">
  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2rem;">
    <?php if (!empty($testimonials)): ?>
      <?php foreach ($testimonials as $t): ?>
        <div class="glass-card reveal-slide-up" style="padding: 2.5rem; transition: transform 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
          <div style="font-size: 2.5rem; color: var(--gold-accent); margin-bottom: 1rem; opacity: 0.5;">❝</div>
          <p style="color: var(--text-secondary); line-height: 1.8; margin-bottom: 1.5rem; font-style: italic;">
            <?= View::e(Language::isRtl() && !empty($t['content_ar']) ? $t['content_ar'] : $t['content']) ?>
          </p>
          <div style="display: flex; align-items: center; gap: 1rem; border-top: 1px solid var(--card-border); padding-top: 1.5rem;">
            <div style="width: 48px; height: 48px; background: linear-gradient(135deg, var(--royal-blue), var(--gold-accent)); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.2rem; color: var(--white);">
              <?= mb_substr(View::e($t['client_name']), 0, 1) ?>
            </div>
            <div>
              <strong><?= View::e(Language::isRtl() && !empty($t['client_name_ar']) ? $t['client_name_ar'] : $t['client_name']) ?></strong>
              <?php if (!empty($t['client_title'])): ?>
                <p style="color: var(--text-muted); font-size: 0.85rem;"><?= View::e($t['client_title']) ?></p>
              <?php endif; ?>
            </div>
          </div>
          <div style="margin-top: 1rem;"><?= View::stars($t['rating']) ?></div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p style="grid-column: 1/-1; text-align: center; color: var(--text-muted);">No testimonials yet.</p>
    <?php endif; ?>
  </div>
</section>
