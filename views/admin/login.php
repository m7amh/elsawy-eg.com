<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login | Al Sawy Waterproofing</title>
  <link rel="stylesheet" href="<?= View::asset('css/variables.css') ?>">
  <link rel="stylesheet" href="<?= View::asset('css/base.css') ?>">
  <link rel="stylesheet" href="<?= View::asset('css/components.css') ?>">
</head>
<body style="display: flex; align-items: center; justify-content: center; min-height: 100vh; background: var(--bg-primary);">
  <div class="glass-card" style="padding: 3rem; width: 100%; max-width: 420px; text-align: center;">
    <h2 class="gold-text" style="margin-bottom: 0.5rem;">AL SAWY</h2>
    <p style="color: var(--text-secondary); margin-bottom: 2rem;">Enterprise Admin Login</p>

    <?php if (!empty($error)): ?>
      <div style="background: rgba(229, 62, 62, 0.2); border: 1px solid #e53e3e; color: #fc8181; padding: 0.75rem; border-radius: var(--radius-sm); margin-bottom: 1.5rem; font-size: 0.9rem;">
        <?= View::e($error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="<?= View::url('admin/login') ?>">
      <?= Security::csrfField() ?>
      <div style="display: flex; flex-direction: column; gap: 1.25rem; text-align: left;">
        <div>
          <label style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem; display: block;">Email Address</label>
          <input type="email" name="email" required placeholder="admin@elsawy-eg.com" style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);">
        </div>
        <div>
          <label style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem; display: block;">Password</label>
          <input type="password" name="password" required placeholder="••••••••" style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);">
        </div>
        <button type="submit" class="btn btn-gold" style="width: 100%; margin-top: 0.5rem;">Sign In to Dashboard</button>
      </div>
    </form>
  </div>
</body>
</html>
