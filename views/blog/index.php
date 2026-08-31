<?= View::breadcrumbs($breadcrumbs ?? []) ?>

<section style="padding: 8rem 0 4rem; background: var(--bg-secondary);">
  <div class="container" style="text-align: center;">
    <h1 class="reveal-slide-up"><?= Language::isRtl() ? 'المدونة' : 'Blog' ?></h1>
  </div>
</section>

<section class="section-padding container">
  <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 2rem;">
    <?php if (!empty($posts['data'])): ?>
      <?php foreach ($posts['data'] as $post): ?>
        <a href="<?= View::url('blog/' . $post['slug']) ?>" class="glass-card reveal-slide-up" style="overflow: hidden; text-decoration: none; transition: transform 0.3s ease;" onmouseover="this.style.transform='translateY(-6px)'" onmouseout="this.style.transform='translateY(0)'">
          <div style="height: 200px; background: linear-gradient(rgba(10,12,16,0.3), rgba(10,12,16,0.7)), url('https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=600&q=80') center/cover;"></div>
          <div style="padding: 1.5rem;">
            <span style="color: var(--gold-accent); font-size: 0.85rem; font-weight: 600;"><?= $post['published_at'] ? View::date($post['published_at']) : '' ?></span>
            <h3 style="margin: 0.5rem 0; font-size: 1.15rem;"><?= View::e(Language::isRtl() && !empty($post['title_ar']) ? $post['title_ar'] : $post['title']) ?></h3>
            <p style="color: var(--text-secondary); font-size: 0.95rem;"><?= View::truncate(View::e($post['excerpt'] ?? ''), 120) ?></p>
          </div>
        </a>
      <?php endforeach; ?>
    <?php else: ?>
      <p style="grid-column: 1/-1; text-align: center; color: var(--text-muted);">No blog posts yet.</p>
    <?php endif; ?>
  </div>
  <?= View::pagination($posts ?? [], 'blog') ?>
</section>
