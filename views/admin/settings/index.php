<div class="glass-card" style="padding: 1.5rem; max-width: 800px; margin: 0 auto;">
  <h2 style="margin-bottom: 1.5rem;"><?= Language::isRtl() ? 'الإعدادات' : 'Settings' ?></h2>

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

  <form method="POST" action="<?= View::url('admin/settings/update') ?>">
    <?= Security::csrfField() ?>

    <h3 style="margin-bottom: 1rem; color: var(--gold-accent);"><?= Language::isRtl() ? 'معلومات الموقع' : 'Site Information' ?></h3>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; margin-bottom: 1.25rem;">
      <div>
        <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'اسم الموقع (إنجليزي)' : 'Site Name (English)' ?></label>
        <input type="text" name="site_name" value="<?= View::e($config['site_name'] ?? '') ?>" required style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);">
      </div>
      <div>
        <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'اسم الموقع (عربي)' : 'Site Name (Arabic)' ?></label>
        <input type="text" name="site_name_ar" value="<?= View::e($config['site_name_ar'] ?? '') ?>" style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);">
      </div>
    </div>

    <div style="margin-bottom: 1.25rem;">
      <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'وصف الموقع (إنجليزي)' : 'Site Description (English)' ?></label>
      <textarea name="site_description" rows="2" style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);"><?= View::e($config['site_description'] ?? '') ?></textarea>
    </div>

    <div style="margin-bottom: 1.25rem;">
      <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'وصف الموقع (عربي)' : 'Site Description (Arabic)' ?></label>
      <textarea name="site_description_ar" rows="2" style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);"><?= View::e($config['site_description_ar'] ?? '') ?></textarea>
    </div>

    <h3 style="margin-bottom: 1rem; color: var(--gold-accent); margin-top: 2rem;"><?= Language::isRtl() ? 'SEO' : 'SEO' ?></h3>

    <div style="margin-bottom: 1.25rem;">
      <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'Meta Description' : 'Meta Description' ?></label>
      <textarea name="meta_description" rows="3" style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);"><?= View::e($config['meta_description'] ?? '') ?></textarea>
    </div>

    <div style="margin-bottom: 1.25rem;">
      <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'Meta Keywords' : 'Meta Keywords' ?></label>
      <input type="text" name="meta_keywords" value="<?= View::e($config['meta_keywords'] ?? '') ?>" style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);">
    </div>

    <h3 style="margin-bottom: 1rem; color: var(--gold-accent); margin-top: 2rem;"><?= Language::isRtl() ? 'معلومات الاتصال' : 'Contact Information' ?></h3>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; margin-bottom: 1.25rem;">
      <div>
        <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'البريد الإلكتروني' : 'Email' ?></label>
        <input type="email" name="contact_email" value="<?= View::e($config['contact_email'] ?? '') ?>" required style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);">
      </div>
      <div>
        <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'رقم الهاتف (إنجليزي)' : 'Phone (English)' ?></label>
        <input type="text" name="contact_phone" value="<?= View::e($config['contact_phone'] ?? '') ?>" style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);">
      </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; margin-bottom: 1.25rem;">
      <div>
        <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'رقم الهاتف (عربي)' : 'Phone (Arabic)' ?></label>
        <input type="text" name="contact_phone_ar" value="<?= View::e($config['contact_phone_ar'] ?? '') ?>" style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);">
      </div>
      <div>
        <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'واتساب' : 'WhatsApp' ?></label>
        <input type="text" name="whatsapp_number" value="<?= View::e($config['whatsapp_number'] ?? '') ?>" style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);">
      </div>
    </div>

    <div style="margin-bottom: 1.25rem;">
      <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'العنوان (إنجليزي)' : 'Address (English)' ?></label>
      <textarea name="address" rows="2" style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);"><?= View::e($config['address'] ?? '') ?></textarea>
    </div>

    <div style="margin-bottom: 1.25rem;">
      <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'العنوان (عربي)' : 'Address (Arabic)' ?></label>
      <textarea name="address_ar" rows="2" style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);"><?= View::e($config['address_ar'] ?? '') ?></textarea>
    </div>

    <h3 style="margin-bottom: 1rem; color: var(--gold-accent); margin-top: 2rem;"><?= Language::isRtl() ? 'خرائط جوجل' : 'Google Maps' ?></h3>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; margin-bottom: 1.25rem;">
      <div>
        <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'خط العرض (Latitude)' : 'Latitude' ?></label>
        <input type="text" name="google_maps_lat" value="<?= View::e($config['google_maps_lat'] ?? '') ?>" style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);">
      </div>
      <div>
        <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'خط الطول (Longitude)' : 'Longitude' ?></label>
        <input type="text" name="google_maps_lng" value="<?= View::e($config['google_maps_lng'] ?? '') ?>" style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);">
      </div>
    </div>

    <button type="submit" class="btn btn-gold" style="width: 100%; margin-top: 2rem;"><?= Language::isRtl() ? 'حفظ الإعدادات' : 'Save Settings' ?></button>
  </form>
</div>
