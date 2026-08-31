<div class="glass-card" style="padding: 1.5rem;">
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <h2><?= Language::isRtl() ? 'تفاصيل الرسالة' : 'Message Details' ?></h2>
    <a href="<?= View::url('admin/messages') ?>" class="btn" style="border: 1px solid var(--card-border);"><?= Language::isRtl() ? 'عودة' : 'Back' ?></a>
  </div>

  <?php if (!empty($message)): ?>
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
      <div>
        <p style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 0.25rem;"><?= Language::isRtl() ? 'الاسم' : 'Name' ?></p>
        <p style="font-weight: 600;"><?= View::e($message['name']) ?></p>
      </div>
      <div>
        <p style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 0.25rem;"><?= Language::isRtl() ? 'البريد الإلكتروني' : 'Email' ?></p>
        <p style="font-weight: 600;"><a href="mailto:<?= View::e($message['email']) ?>" style="color: var(--gold-accent);"><?= View::e($message['email']) ?></a></p>
      </div>
      <div>
        <p style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 0.25rem;"><?= Language::isRtl() ? 'الهاتف' : 'Phone' ?></p>
        <p style="font-weight: 600;"><?= View::e($message['phone'] ?? '-') ?></p>
      </div>
      <div>
        <p style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 0.25rem;"><?= Language::isRtl() ? 'التاريخ' : 'Date' ?></p>
        <p style="font-weight: 600;"><?= View::e(date('Y-m-d H:i', strtotime($message['created_at']))) ?></p>
      </div>
    </div>

    <?php if (!empty($message['subject'])): ?>
      <div style="margin-bottom: 1.5rem;">
        <p style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 0.25rem;"><?= Language::isRtl() ? 'الموضوع' : 'Subject' ?></p>
        <p style="font-weight: 600;"><?= View::e($message['subject']) ?></p>
      </div>
    <?php endif; ?>

    <div style="margin-bottom: 2rem;">
      <p style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 0.25rem;"><?= Language::isRtl() ? 'الرسالة' : 'Message' ?></p>
      <div style="background: var(--bg-secondary); padding: 1.5rem; border-radius: var(--radius-sm); border: 1px solid var(--card-border);">
        <p style="white-space: pre-wrap;"><?= View::e($message['message']) ?></p>
      </div>
    </div>

    <div style="display: flex; gap: 1rem;">
      <a href="mailto:<?= View::e($message['email']) ?>" class="btn btn-gold" style="flex: 1; text-align: center;"><?= Language::isRtl() ? 'الرد عبر البريد' : 'Reply via Email' ?></a>
      <a href="<?= View::url('admin/messages/delete/' . $message['id']) ?>" class="btn" style="flex: 1; text-align: center; background: rgba(229, 62, 62, 0.2); border: 1px solid #e53e3e; color: #fc8181;" onclick="return confirm('<?= Language::isRtl() ? 'هل أنت متأكد من الحذف؟' : 'Are you sure you want to delete?' ?>')"><?= Language::isRtl() ? 'حذف' : 'Delete' ?></a>
    </div>
  <?php else: ?>
    <p style="color: var(--text-muted);"><?= Language::isRtl() ? 'الرسالة غير موجودة' : 'Message not found' ?></p>
  <?php endif; ?>
</div>
