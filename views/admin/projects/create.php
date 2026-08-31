<div class="glass-card" style="padding: 1.5rem; max-width: 800px; margin: 0 auto;">
  <h2 style="margin-bottom: 1.5rem;"><?= Language::isRtl() ? 'إضافة مشروع جديد' : 'Add New Project' ?></h2>

  <form method="POST" action="<?= View::url('admin/projects/store') ?>" enctype="multipart/form-data">
    <?= Security::csrfField() ?>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem;">
      <div>
        <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'العنوان (إنجليزي)' : 'Title (English)' ?></label>
        <input type="text" name="title" required style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);">
      </div>
      <div>
        <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'العنوان (عربي)' : 'Title (Arabic)' ?></label>
        <input type="text" name="title_ar" style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);">
      </div>
    </div>

    <div style="margin-bottom: 1.25rem;">
      <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'الرابط (Slug)' : 'Slug' ?></label>
      <input type="text" name="slug" required style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);">
    </div>

    <div style="margin-bottom: 1.25rem;">
      <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'الوصف (إنجليزي)' : 'Description (English)' ?></label>
      <textarea name="description" rows="4" style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);"></textarea>
    </div>

    <div style="margin-bottom: 1.25rem;">
      <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'الوصف (عربي)' : 'Description (Arabic)' ?></label>
      <textarea name="description_ar" rows="4" style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);"></textarea>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem;">
      <div>
        <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'العميل' : 'Client' ?></label>
        <input type="text" name="client" style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);">
      </div>
      <div>
        <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'الموقع' : 'Location' ?></label>
        <input type="text" name="location" style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);">
      </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem;">
      <div>
        <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'المساحة' : 'Area' ?></label>
        <input type="text" name="area" style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);">
      </div>
      <div>
        <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'المدة' : 'Duration' ?></label>
        <input type="text" name="duration" style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);">
      </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem;">
      <div>
        <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'تاريخ الإنجاز' : 'Completion Date' ?></label>
        <input type="date" name="completion_date" style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);">
      </div>
      <div>
        <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'الفئة' : 'Category' ?></label>
        <select name="category_id" style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);">
          <option value=""><?= Language::isRtl() ? 'اختر الفئة' : 'Select Category' ?></option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['id'] ?>"><?= View::e(Language::isRtl() && !empty($cat['name_ar']) ? $cat['name_ar'] : $cat['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div style="margin-bottom: 1.25rem;">
      <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'الصورة' : 'Image' ?></label>
      <input type="file" name="image" accept="image/*" style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);">
    </div>

    <div style="display: flex; gap: 1.5rem; margin-bottom: 1.25rem;">
      <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
        <input type="checkbox" name="is_featured" style="width: 1.2rem; height: 1.2rem;">
        <span><?= Language::isRtl() ? 'مشروع مميز' : 'Featured Project' ?></span>
      </label>
      <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
        <input type="checkbox" name="is_active" checked style="width: 1.2rem; height: 1.2rem;">
        <span><?= Language::isRtl() ? 'نشط' : 'Active' ?></span>
      </label>
    </div>

    <div style="display: flex; gap: 1rem; margin-top: 2rem;">
      <button type="submit" class="btn btn-gold" style="flex: 1;"><?= Language::isRtl() ? 'إضافة المشروع' : 'Add Project' ?></button>
      <a href="<?= View::url('admin/projects') ?>" class="btn" style="flex: 1; text-align: center; border: 1px solid var(--card-border);"><?= Language::isRtl() ? 'إلغاء' : 'Cancel' ?></a>
    </div>
  </form>
</div>
