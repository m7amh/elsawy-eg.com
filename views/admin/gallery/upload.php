<div class="glass-card" style="padding: 1.5rem; max-width: 600px; margin: 0 auto;">
  <h2 style="margin-bottom: 1.5rem;"><?= Language::isRtl() ? 'رفع صورة جديدة' : 'Upload New Image' ?></h2>

  <form method="POST" action="<?= View::url('admin/gallery/upload') ?>" enctype="multipart/form-data">
    <?= Security::csrfField() ?>

    <div style="margin-bottom: 1.25rem;">
      <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'العنوان (إنجليزي)' : 'Title (English)' ?></label>
      <input type="text" name="title" required style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);">
    </div>

    <div style="margin-bottom: 1.25rem;">
      <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'العنوان (عربي)' : 'Title (Arabic)' ?></label>
      <input type="text" name="title_ar" style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);">
    </div>

    <div style="margin-bottom: 1.25rem;">
      <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'الفئة' : 'Category' ?></label>
      <select name="category_id" style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);">
        <option value=""><?= Language::isRtl() ? 'اختر الفئة' : 'Select Category' ?></option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= $cat['id'] ?>"><?= View::e(Language::isRtl() && !empty($cat['name_ar']) ? $cat['name_ar'] : $cat['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div style="margin-bottom: 1.25rem;">
      <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'الوصف (إنجليزي)' : 'Description (English)' ?></label>
      <textarea name="description" rows="3" style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);"></textarea>
    </div>

    <div style="margin-bottom: 1.25rem;">
      <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'الوصف (عربي)' : 'Description (Arabic)' ?></label>
      <textarea name="description_ar" rows="3" style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);"></textarea>
    </div>

    <div style="margin-bottom: 1.25rem;">
      <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'الصورة' : 'Image' ?></label>
      <input type="file" name="image" required accept="image/*" style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);">
    </div>

    <div style="display: flex; gap: 1rem; margin-top: 2rem;">
      <button type="submit" class="btn btn-gold" style="flex: 1;"><?= Language::isRtl() ? 'رفع الصورة' : 'Upload Image' ?></button>
      <a href="<?= View::url('admin/gallery') ?>" class="btn" style="flex: 1; text-align: center; border: 1px solid var(--card-border);"><?= Language::isRtl() ? 'إلغاء' : 'Cancel' ?></a>
    </div>
  </form>
</div>
