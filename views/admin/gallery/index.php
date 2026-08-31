<div class="glass-card" style="padding: 1.5rem;">
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <h2><?= Language::isRtl() ? 'معرض الصور' : 'Gallery' ?></h2>
    <a href="<?= View::url('admin/gallery/upload') ?>" class="btn btn-gold"><?= Language::isRtl() ? '+ رفع صورة' : '+ Upload Image' ?></a>
  </div>
  <p style="color: var(--text-muted);"><?= Language::isRtl() ? 'إدارة معرض مشاريع العزل' : 'Manage project gallery' ?></p>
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

<?php if (!empty($gallery)): ?>
  <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 1.5rem; margin-top: 2rem;">
    <?php foreach ($gallery as $item): ?>
      <div class="glass-card" style="overflow: hidden;">
        <img src="<?= View::upload($item['image']) ?>" alt="<?= View::e(Language::isRtl() && !empty($item['title_ar']) ? $item['title_ar'] : $item['title']) ?>" style="width: 100%; height: 200px; object-fit: cover;">
        <div style="padding: 1rem;">
          <p style="font-weight: 600; margin-bottom: 0.25rem;"><?= View::e(Language::isRtl() && !empty($item['title_ar']) ? $item['title_ar'] : $item['title']) ?></p>
          <?php if (!empty($item['category_name'])): ?>
            <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.5rem;">
              <?= View::e(Language::isRtl() && !empty($item['category_name_ar']) ? $item['category_name_ar'] : $item['category_name']) ?>
            </p>
          <?php endif; ?>
          <div style="display: flex; gap: 0.5rem; margin-top: 1rem;">
            <a href="<?= View::upload($item['image']) ?>" target="_blank" class="btn" style="flex: 1; text-align: center; border: 1px solid var(--card-border); font-size: 0.85rem;"><?= Language::isRtl() ? 'عرض' : 'View' ?></a>
            <a href="<?= View::url('admin/gallery/delete/' . $item['id']) ?>" class="btn" style="flex: 1; text-align: center; background: rgba(229, 62, 62, 0.2); border: 1px solid #e53e3e; color: #fc8181; font-size: 0.85rem;" onclick="return confirm('<?= Language::isRtl() ? 'هل أنت متأكد من الحذف؟' : 'Are you sure you want to delete?' ?>')"><?= Language::isRtl() ? 'حذف' : 'Delete' ?></a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php else: ?>
  <div style="text-align: center; padding: 3rem; color: var(--text-muted);">
    <p><?= Language::isRtl() ? 'لا توجد صور في المعرض' : 'No images in gallery' ?></p>
    <a href="<?= View::url('admin/gallery/upload') ?>" class="btn btn-gold" style="margin-top: 1rem;"><?= Language::isRtl() ? '+ رفع أول صورة' : '+ Upload first image' ?></a>
  </div>
<?php endif; ?>
