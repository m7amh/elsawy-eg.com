<div class="glass-card" style="padding: 1.5rem;">
  <h2><?= Language::isRtl() ? 'الرسائل' : 'Messages' ?></h2>
  <p style="color: var(--text-muted);"><?= Language::isRtl() ? 'إدارة رسائل العملاء' : 'Manage customer messages' ?></p>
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

<?php if (!empty($messages)): ?>
  <div style="overflow-x: auto; margin-top: 2rem;">
    <table style="width: 100%; border-collapse: collapse;">
      <thead>
        <tr style="border-bottom: 1px solid var(--card-border);">
          <th style="padding: 1rem; text-align: left; color: var(--text-muted);"><?= Language::isRtl() ? 'الاسم' : 'Name' ?></th>
          <th style="padding: 1rem; text-align: left; color: var(--text-muted);"><?= Language::isRtl() ? 'البريد الإلكتروني' : 'Email' ?></th>
          <th style="padding: 1rem; text-align: left; color: var(--text-muted);"><?= Language::isRtl() ? 'الموضوع' : 'Subject' ?></th>
          <th style="padding: 1rem; text-align: left; color: var(--text-muted);"><?= Language::isRtl() ? 'التاريخ' : 'Date' ?></th>
          <th style="padding: 1rem; text-align: left; color: var(--text-muted);"><?= Language::isRtl() ? 'الحالة' : 'Status' ?></th>
          <th style="padding: 1rem; text-align: center; color: var(--text-muted);"><?= Language::isRtl() ? 'إجراءات' : 'Actions' ?></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($messages as $message): ?>
          <tr style="border-bottom: 1px solid var(--card-border); <?= !$message['is_read'] ? 'background: rgba(245, 158, 11, 0.1);' : '' ?>">
            <td style="padding: 1rem; font-weight: <?= !$message['is_read'] ? '600' : '400' ?>;"><?= View::e($message['name']) ?></td>
            <td style="padding: 1rem;"><?= View::e($message['email']) ?></td>
            <td style="padding: 1rem;"><?= View::e($message['subject'] ?? '-') ?></td>
            <td style="padding: 1rem;"><?= View::e(date('Y-m-d', strtotime($message['created_at']))) ?></td>
            <td style="padding: 1rem;">
              <span style="padding: 0.25rem 0.75rem; border-radius: var(--radius-sm); font-size: 0.85rem; <?= $message['is_read'] ? 'background: rgba(72, 187, 120, 0.2); color: #68d391;' : 'background: rgba(245, 158, 11, 0.2); color: #fbbf24;' ?>">
                <?= $message['is_read'] ? (Language::isRtl() ? 'مقروء' : 'Read') : (Language::isRtl() ? 'جديد' : 'New') ?>
              </span>
            </td>
            <td style="padding: 1rem; text-align: center;">
              <div style="display: flex; gap: 0.5rem; justify-content: center;">
                <a href="<?= View::url('admin/messages/view/' . $message['id']) ?>" class="btn" style="padding: 0.5rem 1rem; border: 1px solid var(--card-border); font-size: 0.85rem;"><?= Language::isRtl() ? 'عرض' : 'View' ?></a>
                <a href="<?= View::url('admin/messages/delete/' . $message['id']) ?>" class="btn" style="padding: 0.5rem 1rem; background: rgba(229, 62, 62, 0.2); border: 1px solid #e53e3e; color: #fc8181; font-size: 0.85rem;" onclick="return confirm('<?= Language::isRtl() ? 'هل أنت متأكد من الحذف؟' : 'Are you sure you want to delete?' ?>')"><?= Language::isRtl() ? 'حذف' : 'Delete' ?></a>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php else: ?>
  <div style="text-align: center; padding: 3rem; color: var(--text-muted);">
    <p><?= Language::isRtl() ? 'لا توجد رسائل' : 'No messages' ?></p>
  </div>
<?php endif; ?>
