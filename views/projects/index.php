<?= View::breadcrumbs($breadcrumbs ?? []) ?>

<section style="padding: 8rem 0 4rem; background: linear-gradient(135deg, rgba(10,12,16,0.92), rgba(18,22,31,0.85)), url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;" aria-labelledby="projects-hero-title">
  <div class="container" style="text-align: center;">
    <h1 id="projects-hero-title" class="reveal-slide-up"><?= __('projects') ?></h1>
    <p class="reveal-slide-up" style="color: var(--text-secondary); font-size: 1.15rem; max-width: 650px; margin: 1rem auto;">
      <?= Language::isRtl() ? 'معرض مشاريع العزل والحماية المنفذة في مختلف أنحاء مصر.' : 'Our portfolio of insulation and protection projects completed across Egypt.' ?>
    </p>
  </div>
</section>

<section class="section-padding container" aria-labelledby="projects-filter-heading">
  <h2 id="projects-filter-heading" class="sr-only"><?= Language::isRtl() ? 'تصفية المشاريع' : 'Filter projects' ?></h2>
  <!-- Filter & Search Bar -->
  <nav class="reveal-slide-up" style="display: flex; gap: 1rem; flex-wrap: wrap; margin-bottom: 3rem; justify-content: center;" role="navigation" aria-label="<?= Language::isRtl() ? 'تصفية حسب الفئة' : 'Filter by category' ?>">
    <a href="<?= View::url('projects') ?>" class="btn <?= empty($currentCategory) ? 'btn-gold' : '' ?>" style="<?= !empty($currentCategory) ? 'border: 1px solid var(--card-border); color: var(--text-secondary);' : '' ?>" aria-label="<?= Language::isRtl() ? 'عرض جميع المشاريع' : 'Show all projects' ?>">
      <?= Language::isRtl() ? 'الكل' : 'All' ?>
    </a>
    <?php foreach ($categories as $cat): ?>
      <a href="<?= View::url('projects?category=' . $cat['id']) ?>" class="btn <?= ($currentCategory == $cat['id']) ? 'btn-gold' : '' ?>" style="<?= ($currentCategory != $cat['id']) ? 'border: 1px solid var(--card-border); color: var(--text-secondary);' : '' ?>" aria-label="<?= Language::isRtl() ? 'تصفية حسب' : 'Filter by' ?>: <?= View::e(Language::isRtl() && !empty($cat['name_ar']) ? $cat['name_ar'] : $cat['name']) ?>">
        <?= View::e(Language::isRtl() && !empty($cat['name_ar']) ? $cat['name_ar'] : $cat['name']) ?>
      </a>
    <?php endforeach; ?>
  </nav>

  <!-- Project Grid -->
  <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 2rem;" role="list">
    <?php if (!empty($projects['data'])): ?>
      <?php foreach ($projects['data'] as $project): ?>
        <a href="<?= View::url('projects/' . $project['slug']) ?>" class="glass-card reveal-slide-up" style="overflow: hidden; text-decoration: none; transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-8px)'" onmouseout="this.style.transform='translateY(0)'" role="listitem" aria-label="<?= View::e(Language::isRtl() && !empty($project['title_ar']) ? $project['title_ar'] : $project['title']) ?> - <?= View::e($project['location'] ?? '') ?>">
          <div style="height: 220px; background: linear-gradient(rgba(10,12,16,0.3), rgba(10,12,16,0.7)), url('https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=600&q=80') center/cover; display: flex; align-items: flex-end; padding: 1.5rem;" role="img" aria-label="<?= Language::isRtl() ? 'صورة المشروع' : 'Project image' ?>">
            <span style="background: var(--gold-accent); color: var(--black); padding: 4px 14px; border-radius: var(--radius-full); font-size: 0.85rem; font-weight: 600;">
              <?= View::e($project['area'] ?? '') ?>
            </span>
          </div>
          <div style="padding: 1.5rem;">
            <h3 style="font-size: 1.15rem; margin-bottom: 0.5rem;">
              <?= View::e(Language::isRtl() && !empty($project['title_ar']) ? $project['title_ar'] : $project['title']) ?>
            </h3>
            <p style="color: var(--text-muted); font-size: 0.9rem;">
              <span aria-hidden="true">📍</span> <?= View::e($project['location'] ?? '') ?> · <?= View::e($project['duration'] ?? '') ?>
            </p>
          </div>
        </a>
      <?php endforeach; ?>
    <?php else: ?>
      <p style="grid-column: 1/-1; text-align: center; color: var(--text-muted);"><?= Language::isRtl() ? 'لا توجد مشاريع حالياً.' : 'No projects found.' ?></p>
    <?php endif; ?>
  </div>

  <?= View::pagination($projects ?? [], 'projects') ?>
</section>
