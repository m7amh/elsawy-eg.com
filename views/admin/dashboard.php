<div class="admin-card-grid">
  <?php if (isset($_SESSION['error'])): ?>
    <div style="background: rgba(229, 62, 62, 0.2); border: 1px solid #e53e3e; color: #fc8181; padding: 1rem; border-radius: var(--radius-sm); margin-bottom: 1.5rem;">
      <?= View::e($_SESSION['error']) ?>
    </div>
    <?php unset($_SESSION['error']); ?>
  <?php endif; ?>

  <?php if (isset($_SESSION['success'])): ?>
    <div style="background: rgba(72, 187, 120, 0.2); border: 1px solid #48bb78; color: #68d391; padding: 1rem; border-radius: var(--radius-sm); margin-bottom: 1.5rem;">
      <?= View::e($_SESSION['success']) ?>
    </div>
    <?php unset($_SESSION['success']); ?>
  <?php endif; ?>

  <div class="admin-stat-card">
    <div style="color: var(--text-muted); font-size: 0.85rem;"><?= Language::isRtl() ? 'رسائل جديدة' : 'NEW MESSAGES' ?></div>
    <div style="font-size: 2.25rem; font-weight: 800; color: var(--gold-accent); margin-top: 0.5rem;"><?= $stats['messages'] ?></div>
  </div>
  <div class="admin-stat-card">
    <div style="color: var(--text-muted); font-size: 0.85rem;"><?= Language::isRtl() ? 'عروض أسعار جديدة' : 'NEW QUOTES' ?></div>
    <div style="font-size: 2.25rem; font-weight: 800; color: var(--royal-blue); margin-top: 0.5rem;"><?= $stats['quotes'] ?></div>
  </div>
  <div class="admin-stat-card">
    <div style="color: var(--text-muted); font-size: 0.85rem;"><?= Language::isRtl() ? 'إجمالي المشاريع' : 'TOTAL PROJECTS' ?></div>
    <div style="font-size: 2.25rem; font-weight: 800; color: var(--white); margin-top: 0.5rem;"><?= $stats['projects'] ?></div>
  </div>
  <div class="admin-stat-card">
    <div style="color: var(--text-muted); font-size: 0.85rem;"><?= Language::isRtl() ? 'الخدمات النشطة' : 'ACTIVE SERVICES' ?></div>
    <div style="font-size: 2.25rem; font-weight: 800; color: var(--white); margin-top: 0.5rem;"><?= $stats['services'] ?></div>
  </div>
</div>

<div class="glass-card" style="padding: 1.5rem;">
  <h3><?= Language::isRtl() ? 'اختصارات سريعة' : 'Quick Action Shortcuts' ?></h3>
  <div style="display: flex; gap: 1rem; margin-top: 1rem;">
    <a href="<?= View::url('admin/projects/create') ?>" class="btn btn-gold"><?= Language::isRtl() ? '+ إضافة مشروع جديد' : '+ Add New Project' ?></a>
    <a href="<?= View::url('admin/services/create') ?>" class="btn btn-primary"><?= Language::isRtl() ? '+ إضافة خدمة جديدة' : '+ Add New Service' ?></a>
    <a href="<?= View::url('/') ?>" target="_blank" class="btn" style="border: 1px solid var(--card-border); color: var(--text-secondary);"><?= Language::isRtl() ? '🌐 عرض الموقع' : '🌐 View Live Site' ?></a>
  </div>
</div>
