<div class="glass-card" style="padding: 1.5rem;">
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <h2><?= Language::isRtl() ? 'المشاريع' : 'Projects' ?></h2>
    <a href="<?= View::url('admin/projects/create') ?>" class="btn btn-gold"><?= Language::isRtl() ? '+ إضافة مشروع' : '+ Add Project' ?></a>
  </div>
  <p style="color: var(--text-muted);"><?= Language::isRtl() ? 'إدارة مشاريع العزل' : 'Manage insulation projects' ?></p>
</div>

<?php if (isset($_SESSION['success'])): ?>
  <div style="background: rgba(72, 187, 120, 0.2); border: 1px solid #48bb78; color: #68d391; padding: 0.75rem; border-radius: var(--radius-sm); margin-bottom: 1rem;">
    <?= View::e($_SESSION['success']) ?>
  </div>
  <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
  <div style="background: rgba(229, 62, 62, 0.2); border: 1px solid #e53e3e; color: #fc8181; padding: 0.75rem; border-radius: var(--radius-sm); margin-bottom: 1rem;">
    <?= View::e($_SESSION['error']) ?>
  </div>
  <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<?php if (!empty($projects)): ?>
  <div style="overflow-x: auto; margin-top: 2rem;">
    <table style="width: 100%; border-collapse: collapse;">
      <thead>
        <tr style="border-bottom: 1px solid var(--card-border);">
          <th style="padding: 1rem; text-align: left; color: var(--text-muted);"><?= Language::isRtl() ? 'العنوان' : 'Title' ?></th>
          <th style="padding: 1rem; text-align: left; color: var(--text-muted);"><?= Language::isRtl() ? 'العميل' : 'Client' ?></th>
          <th style="padding: 1rem; text-align: left; color: var(--text-muted);"><?= Language::isRtl() ? 'الموقع' : 'Location' ?></th>
          <th style="padding: 1rem; text-align: left; color: var(--text-muted);"><?= Language::isRtl() ? 'الحالة' : 'Status' ?></th>
          <th style="padding: 1rem; text-align: center; color: var(--text-muted);"><?= Language::isRtl() ? 'إجراءات' : 'Actions' ?></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($projects as $project): ?>
          <tr style="border-bottom: 1px solid var(--card-border);">
            <td style="padding: 1rem;">
              <p style="font-weight: 600;"><?= View::e(Language::isRtl() && !empty($project['title_ar']) ? $project['title_ar'] : $project['title']) ?></p>
              <?php if (!empty($project['category_name'])): ?>
                <p style="font-size: 0.85rem; color: var(--text-muted);"><?= View::e(Language::isRtl() && !empty($project['category_name_ar']) ? $project['category_name_ar'] : $project['category_name']) ?></p>
              <?php endif; ?>
            </td>
            <td style="padding: 1rem;"><?= View::e($project['client']) ?></td>
            <td style="padding: 1rem;"><?= View::e($project['location']) ?></td>
            <td style="padding: 1rem;">
              <span style="padding: 0.25rem 0.75rem; border-radius: var(--radius-sm); font-size: 0.85rem; <?= $project['is_active'] ? 'background: rgba(72, 187, 120, 0.2); color: #68d391;' : 'background: rgba(229, 62, 62, 0.2); color: #fc8181;' ?>">
                <?= $project['is_active'] ? (Language::isRtl() ? 'نشط' : 'Active') : (Language::isRtl() ? 'غير نشط' : 'Inactive') ?>
              </span>
            </td>
            <td style="padding: 1rem; text-align: center;">
              <div style="display: flex; gap: 0.5rem; justify-content: center;">
                <a href="<?= View::url('admin/projects/edit/' . $project['id']) ?>" class="btn" style="padding: 0.5rem 1rem; border: 1px solid var(--card-border); font-size: 0.85rem;"><?= Language::isRtl() ? 'تعديل' : 'Edit' ?></a>
                <a href="<?= View::url('admin/projects/delete/' . $project['id']) ?>" class="btn" style="padding: 0.5rem 1rem; background: rgba(229, 62, 62, 0.2); border: 1px solid #e53e3e; color: #fc8181; font-size: 0.85rem;" onclick="return confirm('<?= Language::isRtl() ? 'هل أنت متأكد من الحذف؟' : 'Are you sure you want to delete?' ?>')"><?= Language::isRtl() ? 'حذف' : 'Delete' ?></a>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php else: ?>
  <div style="text-align: center; padding: 3rem; color: var(--text-muted);">
    <p><?= Language::isRtl() ? 'لا توجد مشاريع' : 'No projects' ?></p>
    <a href="<?= View::url('admin/projects/create') ?>" class="btn btn-gold" style="margin-top: 1rem;"><?= Language::isRtl() ? '+ إضافة أول مشروع' : '+ Add first project' ?></a>
  </div>
<?php endif; ?>
