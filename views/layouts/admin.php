<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard | <?= SITE_NAME ?></title>
  
  <link rel="stylesheet" href="<?= View::asset('css/variables.css') ?>">
  <link rel="stylesheet" href="<?= View::asset('css/base.css') ?>">
  <link rel="stylesheet" href="<?= View::asset('css/admin.css') ?>">
  
  <!-- FontAwesome for icons -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
</head>
<body>
  <div class="admin-layout">
    <!-- Sidebar -->
    <aside class="admin-sidebar">
      <a href="<?= View::url('admin/dashboard') ?>" class="admin-brand">AL SAWY ADMIN</a>
      <ul class="admin-nav">
        <?php $userRole = Session::userRole(); ?>
        <?php if ($userRole !== 'analytics_viewer'): ?>
          <li class="admin-nav-item"><a href="<?= View::url('admin/dashboard') ?>" class="<?= View::isActive('admin/dashboard') ?>">📊 Dashboard</a></li>
        <?php endif; ?>
        <li class="admin-nav-item"><a href="<?= View::url('admin/analytics') ?>" class="<?= View::isActive('admin/analytics') ?>">📈 Analytics</a></li>
        <?php if ($userRole !== 'analytics_viewer'): ?>
          <li class="admin-nav-item"><a href="<?= View::url('admin/projects') ?>" class="<?= View::isActive('admin/projects') ?>">📁 Projects</a></li>
          <li class="admin-nav-item"><a href="<?= View::url('admin/services') ?>" class="<?= View::isActive('admin/services') ?>">💧 Services</a></li>
          <li class="admin-nav-item"><a href="<?= View::url('admin/messages') ?>" class="<?= View::isActive('admin/messages') ?>">✉️ Messages</a></li>
          <li class="admin-nav-item"><a href="<?= View::url('admin/settings') ?>" class="<?= View::isActive('admin/settings') ?>">⚙️ Settings</a></li>
        <?php endif; ?>
        <li class="admin-nav-item" style="margin-top: auto;"><a href="<?= View::url('admin/logout') ?>" style="color: #fc8181;">🚪 Logout</a></li>
      </ul>
    </aside>

    <!-- Main Admin Content Area -->
    <main class="admin-main">
      <header class="admin-header">
        <h2>Dashboard Overview</h2>
        <div>Logged in as: <strong><?= View::e(Session::get('user_name', 'Admin')) ?></strong></div>
      </header>

      <?= $content ?>
    </main>
  </div>
  
  <!-- Chart.js for analytics charts -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</body>
</html>
