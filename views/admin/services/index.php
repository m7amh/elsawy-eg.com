<div class="glass-card" style="padding: 1.5rem;">
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <h2><?= Language::isRtl() ? 'الخدمات' : 'Services' ?></h2>
    <a href="<?= View::url('admin/services/create') ?>" class="btn btn-gold"><?= Language::isRtl() ? '+ إضافة خدمة' : '+ Add Service' ?></a>
  </div>
  <p style="color: var(--text-muted);"><?= Language::isRtl() ? 'إدارة خدمات العزل' : 'Manage insulation services' ?></p>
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

<?php if (!empty($services)): ?>
  <div style="overflow-x: auto; margin-top: 2rem;">
    <table style="width: 100%; border-collapse: collapse;">
      <thead>
        <tr style="border-bottom: 1px solid var(--card-border);">
          <th style="padding: 1rem; text-align: left; color: var(--text-muted);"><?= Language::isRtl() ? 'العنوان' : 'Title' ?></th>
          <th style="padding: 1rem; text-align: left; color: var(--text-muted);"><?= Language::isRtl() ? 'الرابط' : 'Slug' ?></th>
          <th style="padding: 1rem; text-align: left; color: var(--text-muted);"><?= Language::isRtl() ? 'مميز' : 'Featured' ?></th>
          <th style="padding: 1rem; text-align: left; color: var(--text-muted);"><?= Language::isRtl() ? 'الحالة' : 'Status' ?></th>
          <th style="padding: 1rem; text-align: center; color: var(--text-muted);"><?= Language::isRtl() ? 'إجراءات' : 'Actions' ?></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($services as $service): ?>
          <tr style="border-bottom: 1px solid var(--card-border);">
            <td style="padding: 1rem;">
              <p style="font-weight: 600;"><?= View::e(Language::isRtl() && !empty($service['title_ar']) ? $service['title_ar'] : $service['title']) ?></p>
              <p style="font-size: 0.85rem; color: var(--text-muted);"><?= View::e($service['short_description']) ?></p>
            </td>
            <td style="padding: 1rem;"><?= View::e($service['slug']) ?></td>
            <td style="padding: 1rem;">
              <span style="padding: 0.25rem 0.75rem; border-radius: var(--radius-sm); font-size: 0.85rem; <?= $service['is_featured'] ? 'background: rgba(245, 158, 11, 0.2); color: #fbbf24;' : 'background: rgba(107, 114, 128, 0.2); color: #9ca3af;' ?>">
                <?= $service['is_featured'] ? (Language::isRtl() ? 'نعم' : 'Yes') : (Language::isRtl() ? 'لا' : 'No') ?>
              </span>
            </td>
            <td style="padding: 1rem;">
              <span style="padding: 0.25rem 0.75rem; border-radius: var(--radius-sm); font-size: 0.85rem; <?= $service['is_active'] ? 'background: rgba(72, 187, 120, 0.2); color: #68d391;' : 'background: rgba(229, 62, 62, 0.2); color: #fc8181;' ?>">
                <?= $service['is_active'] ? (Language::isRtl() ? 'نشط' : 'Active') : (Language::isRtl() ? 'غير نشط' : 'Inactive') ?>
              </span>
            </td>
            <td style="padding: 1rem; text-align: center;">
              <div style="display: flex; gap: 0.5rem; justify-content: center;">
                <a href="<?= View::url('admin/services/edit/' . $service['id']) ?>" class="btn" style="padding: 0.5rem 1rem; border: 1px solid var(--card-border); font-size: 0.85rem;"><?= Language::isRtl() ? 'تعديل' : 'Edit' ?></a>
                <a href="<?= View::url('admin/services/delete/' . $service['id']) ?>" class="btn" style="padding: 0.5rem 1rem; background: rgba(229, 62, 62, 0.2); border: 1px solid #e53e3e; color: #fc8181; font-size: 0.85rem;" onclick="return confirm('<?= Language::isRtl() ? 'هل أنت متأكد من الحذف؟' : 'Are you sure you want to delete?' ?>')"><?= Language::isRtl() ? 'حذف' : 'Delete' ?></a>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php else: ?>
  <div style="text-align: center; padding: 3rem; color: var(--text-muted);">
    <p><?= Language::isRtl() ? 'لا توجد خدمات' : 'No services' ?></p>
    <a href="<?= View::url('admin/services/create') ?>" class="btn btn-gold" style="margin-top: 1rem;"><?= Language::isRtl() ? '+ إضافة أول خدمة' : '+ Add first service' ?></a>
  </div>
<?php endif; ?>
