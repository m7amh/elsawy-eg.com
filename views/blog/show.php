<?php $title = Language::isRtl() && !empty($post['title_ar']) ? $post['title_ar'] : $post['title']; ?>
<?= View::breadcrumbs($breadcrumbs ?? []) ?>
<?= SEO::articleSchema($post) ?>

<section style="padding: 8rem 0 4rem; background: linear-gradient(rgba(10,12,16,0.85), rgba(10,12,16,0.9)), url('https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;">
  <div class="container" style="max-width: 850px;">
    <span style="color: var(--gold-accent); font-weight: 600;"><?= View::e($post['category_name'] ?? '') ?></span>
    <h1 style="margin-top: 0.5rem;" class="reveal-slide-up"><?= View::e($title) ?></h1>
    <p style="color: var(--text-muted); margin-top: 1rem;"><?= $post['published_at'] ? View::date($post['published_at'], 'F j, Y') : '' ?> · <?= $post['views'] ?> views</p>
  </div>
</section>

<section class="section-padding container" style="max-width: 850px;">
  <article class="reveal-slide-up" style="color: var(--text-secondary); line-height: 2; font-size: 1.05rem;">
    <?= $post['content'] ?>
  </article>

  <?php if (!empty($related)): ?>
    <div style="margin-top: 4rem; border-top: 1px solid var(--card-border); padding-top: 3rem;">
      <h3 style="margin-bottom: 2rem;"><?= Language::isRtl() ? 'مقالات ذات صلة' : 'Related Articles' ?></h3>
      <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 1.5rem;">
        <?php foreach ($related as $r): ?>
          <a href="<?= View::url('blog/' . $r['slug']) ?>" class="glass-card" style="padding: 1.5rem; text-decoration: none;">
            <h4 style="font-size: 1rem;"><?= View::e(Language::isRtl() && !empty($r['title_ar']) ? $r['title_ar'] : $r['title']) ?></h4>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endif; ?>
</section>
