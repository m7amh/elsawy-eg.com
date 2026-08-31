<?php $title = Language::isRtl() && !empty($project['title_ar']) ? $project['title_ar'] : $project['title']; ?>
<?= View::breadcrumbs($breadcrumbs ?? []) ?>

<?php if (!empty($project)): ?>
    <?= SEO::projectSchema($project) ?>
<?php endif; ?>

<section style="padding: 8rem 0 4rem; background: linear-gradient(135deg, rgba(10,12,16,0.92), rgba(18,22,31,0.85)), url('https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;">
  <div class="container">
    <h1 class="reveal-slide-up"><?= View::e($title) ?></h1>
  </div>
</section>

<section class="section-padding container">
  <div style="display: grid; grid-template-columns: 1fr 350px; gap: 3rem;">
    <div class="reveal-slide-up">
      <div style="color: var(--text-secondary); line-height: 1.9; font-size: 1.05rem;">
        <?= $project['description'] ?>
      </div>
    </div>
    <aside>
      <div class="glass-card" style="padding: 2rem;">
        <h4 style="margin-bottom: 1.5rem;"><?= Language::isRtl() ? 'تفاصيل المشروع' : 'Project Details' ?></h4>
        <div style="display: flex; flex-direction: column; gap: 1rem; color: var(--text-secondary);">
          <?php if ($project['client']): ?><div>👤 <strong><?= Language::isRtl() ? 'العميل:' : 'Client:' ?></strong> <?= View::e($project['client']) ?></div><?php endif; ?>
          <?php if ($project['location']): ?><div>📍 <strong><?= Language::isRtl() ? 'الموقع:' : 'Location:' ?></strong> <?= View::e($project['location']) ?></div><?php endif; ?>
          <?php if ($project['area']): ?><div>📐 <strong><?= Language::isRtl() ? 'المساحة:' : 'Area:' ?></strong> <?= View::e($project['area']) ?></div><?php endif; ?>
          <?php if ($project['duration']): ?><div>⏱ <strong><?= Language::isRtl() ? 'المدة:' : 'Duration:' ?></strong> <?= View::e($project['duration']) ?></div><?php endif; ?>
          <?php if ($project['completion_date']): ?><div>📅 <strong><?= Language::isRtl() ? 'تاريخ الإنجاز:' : 'Completed:' ?></strong> <?= View::date($project['completion_date']) ?></div><?php endif; ?>
        </div>
      </div>
      <div class="glass-card" style="padding: 2rem; margin-top: 1.5rem; border-color: var(--glass-border);" aria-labelledby="similar-project-heading">
        <h4 id="similar-project-heading" style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'مشروع مشابه؟' : 'Similar project?' ?></h4>
        <a href="<?= View::url('contact') ?>" class="btn btn-gold" style="width: 100%; text-align: center;"><?= __('free_inspection') ?></a>
      </div>

      <!-- Related Links -->
      <div class="glass-card" style="padding: 2rem; margin-top: 1.5rem;" aria-labelledby="related-links-heading">
        <h4 id="related-links-heading" style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'روابط ذات صلة' : 'Related Links' ?></h4>
        <nav aria-label="<?= Language::isRtl() ? 'روابط ذات صلة' : 'Related links' ?>">
          <ul style="list-style: none; padding: 0; display: flex; flex-direction: column; gap: 0.75rem;">
            <li><a href="<?= View::url('projects') ?>" style="color: var(--text-secondary); text-decoration: none;"><?= Language::isRtl() ? 'جميع المشاريع' : 'All Projects' ?></a></li>
            <li><a href="<?= View::url('services') ?>" style="color: var(--text-secondary); text-decoration: none;"><?= Language::isRtl() ? 'خدماتنا' : 'Our Services' ?></a></li>
            <li><a href="<?= View::url('about') ?>" style="color: var(--text-secondary); text-decoration: none;"><?= Language::isRtl() ? 'من نحن' : 'About Us' ?></a></li>
          </ul>
        </nav>
      </div>
    </aside>
  </div>
</section>
