<div class="glass-card" style="padding: 1.5rem;">
  <h2 style="margin-bottom: 1.5rem;"><?= Language::isRtl() ? 'التحليلات' : 'Analytics' ?></h2>
  
  <!-- Statistics Cards -->
  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
    <div class="glass-card" style="padding: 1.5rem; background: linear-gradient(135deg, var(--bg-secondary) 0%, var(--bg-tertiary) 100%);">
      <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
          <div style="color: var(--text-muted); font-size: 0.85rem;"><?= Language::isRtl() ? 'إجمالي الزوار' : 'Total Visitors' ?></div>
          <div style="font-size: 2rem; font-weight: 700; margin-top: 0.5rem;"><?= number_format($data['total_visitors']) ?></div>
        </div>
        <div style="width: 50px; height: 50px; border-radius: 10px; background: rgba(59, 130, 246, 0.2); display: flex; align-items: center; justify-content: center; color: #3b82f6; font-size: 1.5rem;">
          <i class="fas fa-users"></i>
        </div>
      </div>
    </div>
    
    <div class="glass-card" style="padding: 1.5rem; background: linear-gradient(135deg, var(--bg-secondary) 0%, var(--bg-tertiary) 100%);">
      <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
          <div style="color: var(--text-muted); font-size: 0.85rem;"><?= Language::isRtl() ? 'إجمالي الزيارات' : 'Total Visits' ?></div>
          <div style="font-size: 2rem; font-weight: 700; margin-top: 0.5rem;"><?= number_format($data['total_visits']) ?></div>
        </div>
        <div style="width: 50px; height: 50px; border-radius: 10px; background: rgba(139, 92, 246, 0.2); display: flex; align-items: center; justify-content: center; color: #8b5cf6; font-size: 1.5rem;">
          <i class="fas fa-chart-line"></i>
        </div>
      </div>
    </div>
    
    <div class="glass-card" style="padding: 1.5rem; background: linear-gradient(135deg, var(--bg-secondary) 0%, var(--bg-tertiary) 100%);">
      <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
          <div style="color: var(--text-muted); font-size: 0.85rem;"><?= Language::isRtl() ? 'زيارات اليوم' : "Today's Visits" ?></div>
          <div style="font-size: 2rem; font-weight: 700; margin-top: 0.5rem;"><?= number_format($data['today_visits']) ?></div>
        </div>
        <div style="width: 50px; height: 50px; border-radius: 10px; background: rgba(16, 185, 129, 0.2); display: flex; align-items: center; justify-content: center; color: #10b981; font-size: 1.5rem;">
          <i class="fas fa-calendar-day"></i>
        </div>
      </div>
    </div>
    
    <div class="glass-card" style="padding: 1.5rem; background: linear-gradient(135deg, var(--bg-secondary) 0%, var(--bg-tertiary) 100%);">
      <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
          <div style="color: var(--text-muted); font-size: 0.85rem;"><?= Language::isRtl() ? 'زوار متصلين' : 'Online Visitors' ?></div>
          <div style="font-size: 2rem; font-weight: 700; margin-top: 0.5rem;"><?= number_format($data['online_visitors']) ?></div>
        </div>
        <div style="width: 50px; height: 50px; border-radius: 10px; background: rgba(6, 182, 212, 0.2); display: flex; align-items: center; justify-content: center; color: #06b6d4; font-size: 1.5rem;">
          <i class="fas fa-wifi"></i>
        </div>
      </div>
    </div>
  </div>

  <!-- Additional Stats -->
  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
    <div class="glass-card" style="padding: 1rem;">
      <div style="color: var(--text-muted); font-size: 0.85rem;"><?= Language::isRtl() ? 'هذا الأسبوع' : 'This Week' ?></div>
      <div style="font-size: 1.5rem; font-weight: 700;"><?= number_format($data['week_visits']) ?></div>
    </div>
    <div class="glass-card" style="padding: 1rem;">
      <div style="color: var(--text-muted); font-size: 0.85rem;"><?= Language::isRtl() ? 'هذا الشهر' : 'This Month' ?></div>
      <div style="font-size: 1.5rem; font-weight: 700;"><?= number_format($data['month_visits']) ?></div>
    </div>
    <div class="glass-card" style="padding: 1rem;">
      <div style="color: var(--text-muted); font-size: 0.85rem;"><?= Language::isRtl() ? 'هذه السنة' : 'This Year' ?></div>
      <div style="font-size: 1.5rem; font-weight: 700;"><?= number_format($data['year_visits']) ?></div>
    </div>
    <div class="glass-card" style="padding: 1rem;">
      <div style="color: var(--text-muted); font-size: 0.85rem;"><?= Language::isRtl() ? 'آخر زيارة' : 'Last Visit' ?></div>
      <div style="font-size: 0.9rem; font-weight: 600;"><?= $data['last_visit'] ? date('M d, H:i', strtotime($data['last_visit'])) : '-' ?></div>
    </div>
  </div>

  <!-- Charts Row -->
  <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
    <div class="glass-card" style="padding: 1.5rem;">
      <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'الزيارات آخر 30 يوم' : 'Visits Last 30 Days' ?></h3>
      <div style="height: 300px;">
        <canvas id="visitsChart"></canvas>
      </div>
    </div>
    
    <div class="glass-card" style="padding: 1.5rem;">
      <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'الزوار حسب الدولة' : 'Visitors by Country' ?></h3>
      <div style="height: 300px;">
        <canvas id="countriesChart"></canvas>
      </div>
    </div>
  </div>

  <!-- Second Charts Row -->
  <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
    <div class="glass-card" style="padding: 1.5rem;">
      <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'الزوار حسب الجهاز' : 'Visitors by Device' ?></h3>
      <div style="height: 300px;">
        <canvas id="devicesChart"></canvas>
      </div>
    </div>
    
    <div class="glass-card" style="padding: 1.5rem;">
      <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'مصادر الزيارات' : 'Traffic Sources' ?></h3>
      <div style="height: 300px;">
        <canvas id="sourcesChart"></canvas>
      </div>
    </div>
  </div>

  <!-- Filter Section -->
  <div class="glass-card" style="padding: 1.5rem; margin-bottom: 2rem;">
    <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'تصفية الزيارات' : 'Filter Visits' ?></h3>
    <form method="GET" action="">
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
        <div>
          <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'من تاريخ' : 'Date From' ?></label>
          <input type="date" name="date_from" value="<?= htmlspecialchars($filters['date_from']) ?>" style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);">
        </div>
        <div>
          <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'إلى تاريخ' : 'Date To' ?></label>
          <input type="date" name="date_to" value="<?= htmlspecialchars($filters['date_to']) ?>" style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);">
        </div>
        <div>
          <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'الدولة' : 'Country' ?></label>
          <select name="country" style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);">
            <option value=""><?= Language::isRtl() ? 'كل الدول' : 'All Countries' ?></option>
            <?php foreach ($countriesList as $country): ?>
              <option value="<?= htmlspecialchars($country['country_code']) ?>" <?= $filters['country'] === $country['country_code'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($country['country_name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'المتصفح' : 'Browser' ?></label>
          <select name="browser" style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);">
            <option value=""><?= Language::isRtl() ? 'كل المتصفحات' : 'All Browsers' ?></option>
            <?php foreach ($browsersList as $browser): ?>
              <option value="<?= htmlspecialchars($browser['browser']) ?>" <?= $filters['browser'] === $browser['browser'] ? 'selected' : '' ?>>
                <?= ucfirst(htmlspecialchars($browser['browser'])) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'رابط الصفحة' : 'Page URL' ?></label>
          <input type="text" name="page" value="<?= htmlspecialchars($filters['page']) ?>" placeholder="<?= Language::isRtl() ? 'بحث في رابط الصفحة...' : 'Search page URL...' ?>" style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);">
        </div>
        <div>
          <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.35rem;"><?= Language::isRtl() ? 'عنوان IP' : 'IP Address' ?></label>
          <input type="text" name="ip" value="<?= htmlspecialchars($filters['ip']) ?>" placeholder="<?= Language::isRtl() ? 'بحث في IP...' : 'Search IP...' ?>" style="width: 100%; padding: 0.85rem; background: var(--bg-secondary); border: 1px solid var(--card-border); color: white; border-radius: var(--radius-sm);">
        </div>
      </div>
      <div style="display: flex; gap: 1rem; margin-top: 1rem;">
        <button type="submit" class="btn btn-gold" style="flex: 1;"><?= Language::isRtl() ? 'تصفية' : 'Filter' ?></button>
        <a href="<?= View::url('admin/analytics') ?>" class="btn" style="flex: 1; text-align: center; border: 1px solid var(--card-border);"><?= Language::isRtl() ? 'مسح الفلاتر' : 'Clear Filters' ?></a>
      </div>
    </form>
  </div>

  <!-- Top Pages Table -->
  <div class="glass-card" style="padding: 1.5rem; margin-bottom: 2rem;">
    <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'أكثر الصفحات زيارة' : 'Top Pages' ?></h3>
    <div style="overflow-x: auto;">
      <table style="width: 100%; border-collapse: collapse;">
        <thead>
          <tr style="border-bottom: 1px solid var(--card-border);">
            <th style="padding: 1rem; text-align: left; color: var(--text-muted);"><?= Language::isRtl() ? 'رابط الصفحة' : 'Page URL' ?></th>
            <th style="padding: 1rem; text-align: left; color: var(--text-muted);"><?= Language::isRtl() ? 'عنوان الصفحة' : 'Page Title' ?></th>
            <th style="padding: 1rem; text-align: left; color: var(--text-muted);"><?= Language::isRtl() ? 'الزيارات' : 'Visits' ?></th>
            <th style="padding: 1rem; text-align: left; color: var(--text-muted);"><?= Language::isRtl() ? 'زوار فريدين' : 'Unique Visitors' ?></th>
            <th style="padding: 1rem; text-align: left; color: var(--text-muted);"><?= Language::isRtl() ? 'آخر زيارة' : 'Last Visit' ?></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($data['top_pages'] as $page): ?>
            <tr style="border-bottom: 1px solid var(--card-border);">
              <td style="padding: 1rem;">
                <a href="<?= htmlspecialchars($page['page_url']) ?>" target="_blank" style="color: var(--gold-accent); text-decoration: none;">
                  <?= htmlspecialchars(substr($page['page_url'], 0, 50)) ?>
                  <?= strlen($page['page_url']) > 50 ? '...' : '' ?>
                </a>
              </td>
              <td style="padding: 1rem;"><?= htmlspecialchars($page['page_title'] ?? '-') ?></td>
              <td style="padding: 1rem;"><?= number_format($page['visit_count']) ?></td>
              <td style="padding: 1rem;"><?= number_format($page['unique_visitors']) ?></td>
              <td style="padding: 1rem;"><?= $page['last_visit'] ? date('M d, H:i', strtotime($page['last_visit'])) : '-' ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Top Countries Table -->
  <div class="glass-card" style="padding: 1.5rem; margin-bottom: 2rem;">
    <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'أكثر الدول زيارة' : 'Top Countries' ?></h3>
    <div style="overflow-x: auto;">
      <table style="width: 100%; border-collapse: collapse;">
        <thead>
          <tr style="border-bottom: 1px solid var(--card-border);">
            <th style="padding: 1rem; text-align: left; color: var(--text-muted);"><?= Language::isRtl() ? 'الدولة' : 'Country' ?></th>
            <th style="padding: 1rem; text-align: left; color: var(--text-muted);"><?= Language::isRtl() ? 'الكود' : 'Code' ?></th>
            <th style="padding: 1rem; text-align: left; color: var(--text-muted);"><?= Language::isRtl() ? 'الزيارات' : 'Visits' ?></th>
            <th style="padding: 1rem; text-align: left; color: var(--text-muted);"><?= Language::isRtl() ? 'زوار فريدين' : 'Unique Visitors' ?></th>
            <th style="padding: 1rem; text-align: left; color: var(--text-muted);"><?= Language::isRtl() ? 'آخر زيارة' : 'Last Visit' ?></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($data['top_countries'] as $country): ?>
            <tr style="border-bottom: 1px solid var(--card-border);">
              <td style="padding: 1rem;"><?= htmlspecialchars($country['country_name'] ?? 'Unknown') ?></td>
              <td style="padding: 1rem;"><?= strtoupper(htmlspecialchars($country['country_code'] ?? 'N/A')) ?></td>
              <td style="padding: 1rem;"><?= number_format($country['visit_count']) ?></td>
              <td style="padding: 1rem;"><?= number_format($country['unique_visitors']) ?></td>
              <td style="padding: 1rem;"><?= $country['last_visit'] ? date('M d, H:i', strtotime($country['last_visit'])) : '-' ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Recent Visits Table -->
  <div class="glass-card" style="padding: 1.5rem;">
    <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'الزيارات الأخيرة' : 'Recent Visits' ?> (<?= $totalFilteredVisits ?> <?= Language::isRtl() ? 'إجمالي' : 'total' ?>)</h3>
    <div style="overflow-x: auto;">
      <table style="width: 100%; border-collapse: collapse;">
        <thead>
          <tr style="border-bottom: 1px solid var(--card-border);">
            <th style="padding: 1rem; text-align: left; color: var(--text-muted);"><?= Language::isRtl() ? 'التاريخ' : 'Date' ?></th>
            <th style="padding: 1rem; text-align: left; color: var(--text-muted);"><?= Language::isRtl() ? 'رابط الصفحة' : 'Page URL' ?></th>
            <th style="padding: 1rem; text-align: left; color: var(--text-muted);"><?= Language::isRtl() ? 'عنوان IP' : 'IP Address' ?></th>
            <th style="padding: 1rem; text-align: left; color: var(--text-muted);"><?= Language::isRtl() ? 'الدولة' : 'Country' ?></th>
            <th style="padding: 1rem; text-align: left; color: var(--text-muted);"><?= Language::isRtl() ? 'الجهاز' : 'Device' ?></th>
            <th style="padding: 1rem; text-align: left; color: var(--text-muted);"><?= Language::isRtl() ? 'المتصفح' : 'Browser' ?></th>
            <th style="padding: 1rem; text-align: left; color: var(--text-muted);"><?= Language::isRtl() ? 'المصدر' : 'Source' ?></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($filteredVisits as $visit): ?>
            <tr style="border-bottom: 1px solid var(--card-border);">
              <td style="padding: 1rem;"><?= $visit['created_at'] ? date('M d, H:i', strtotime($visit['created_at'])) : '-' ?></td>
              <td style="padding: 1rem;">
                <a href="<?= htmlspecialchars($visit['page_url']) ?>" target="_blank" style="color: var(--gold-accent); text-decoration: none;">
                  <?= htmlspecialchars(substr($visit['page_url'], 0, 40)) ?>
                  <?= strlen($visit['page_url']) > 40 ? '...' : '' ?>
                </a>
              </td>
              <td style="padding: 1rem;"><?= htmlspecialchars($visit['ip_address']) ?></td>
              <td style="padding: 1rem;"><?= htmlspecialchars($visit['country_name'] ?? 'Unknown') ?></td>
              <td style="padding: 1rem;"><?= ucfirst(htmlspecialchars($visit['device_type'])) ?></td>
              <td style="padding: 1rem;"><?= ucfirst(htmlspecialchars($visit['browser'])) ?></td>
              <td style="padding: 1rem;"><?= ucfirst(htmlspecialchars($visit['source'])) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    
    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
      <div style="display: flex; justify-content: center; gap: 0.5rem; margin-top: 2rem;">
        <?php if ($currentPage > 1): ?>
          <a href="?page=<?= $currentPage - 1 ?>&<?= http_build_query($filters) ?>" class="btn" style="border: 1px solid var(--card-border);"><?= Language::isRtl() ? 'السابق' : 'Previous' ?></a>
        <?php endif; ?>
        
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <?php if ($i == $currentPage): ?>
            <span class="btn" style="background: var(--gold-accent); border: 1px solid var(--gold-accent);"><?= $i ?></span>
          <?php elseif ($i == 1 || $i == $totalPages || ($i >= $currentPage - 2 && $i <= $currentPage + 2)): ?>
            <a href="?page=<?= $i ?>&<?= http_build_query($filters) ?>" class="btn" style="border: 1px solid var(--card-border);"><?= $i ?></a>
          <?php elseif ($i == $currentPage - 3 || $i == $currentPage + 3): ?>
            <span class="btn" style="border: 1px solid var(--card-border);">...</span>
          <?php endif; ?>
        <?php endfor; ?>
        
        <?php if ($currentPage < $totalPages): ?>
          <a href="?page=<?= $currentPage + 1 ?>&<?= http_build_query($filters) ?>" class="btn" style="border: 1px solid var(--card-border);"><?= Language::isRtl() ? 'التالي' : 'Next' ?></a>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<script>
// Chart.js configuration
Chart.defaults.color = '#94a3b8';
Chart.defaults.borderColor = '#334155';

// Visits Chart
const visitsCtx = document.getElementById('visitsChart').getContext('2d');
const visitsData = <?= json_encode($data['daily_visits']) ?>;
const visitsLabels = visitsData.map(d => d.date);
const visitsValues = visitsData.map(d => d.visits);
const uniqueVisitorsValues = visitsData.map(d => d.unique_visitors);

new Chart(visitsCtx, {
  type: 'line',
  data: {
    labels: visitsLabels,
    datasets: [{
      label: '<?= Language::isRtl() ? 'إجمالي الزيارات' : 'Total Visits' ?>',
      data: visitsValues,
      borderColor: '#3b82f6',
      backgroundColor: 'rgba(59, 130, 246, 0.1)',
      fill: true,
      tension: 0.4
    }, {
      label: '<?= Language::isRtl() ? 'زوار فريدين' : 'Unique Visitors' ?>',
      data: uniqueVisitorsValues,
      borderColor: '#8b5cf6',
      backgroundColor: 'rgba(139, 92, 246, 0.1)',
      fill: true,
      tension: 0.4
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: {
        position: 'top',
      }
    },
    scales: {
      y: {
        beginAtZero: true
      }
    }
  }
});

// Countries Chart
const countriesCtx = document.getElementById('countriesChart').getContext('2d');
const countriesData = <?= json_encode($data['top_countries']) ?>;
const countryLabels = countriesData.map(c => c.country_name || 'Unknown');
const countryValues = countriesData.map(c => c.visit_count);
const countryColors = ['#3b82f6', '#8b5cf6', '#10b981', '#f59e0b', '#ef4444', '#06b6d4', '#ec4899', '#84cc16', '#f97316', '#6366f1'];

new Chart(countriesCtx, {
  type: 'doughnut',
  data: {
    labels: countryLabels,
    datasets: [{
      data: countryValues,
      backgroundColor: countryColors,
      borderWidth: 0
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: {
        position: 'right',
      }
    }
  }
});

// Devices Chart
const devicesCtx = document.getElementById('devicesChart').getContext('2d');
const devicesData = <?= json_encode($data['device_stats']) ?>;
const deviceLabels = devicesData.map(d => d.device_type);
const deviceValues = devicesData.map(d => d.visit_count);
const deviceColors = ['#3b82f6', '#10b981', '#f59e0b', '#6b7280'];

new Chart(devicesCtx, {
  type: 'pie',
  data: {
    labels: deviceLabels,
    datasets: [{
      data: deviceValues,
      backgroundColor: deviceColors,
      borderWidth: 0
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: {
        position: 'right',
      }
    }
  }
});

// Sources Chart
const sourcesCtx = document.getElementById('sourcesChart').getContext('2d');
const sourcesData = <?= json_encode($data['source_stats']) ?>;
const sourceLabels = sourcesData.map(s => s.source);
const sourceValues = sourcesData.map(s => s.visit_count);

new Chart(sourcesCtx, {
  type: 'bar',
  data: {
    labels: sourceLabels,
    datasets: [{
      label: '<?= Language::isRtl() ? 'الزيارات' : 'Visits' ?>',
      data: sourceValues,
      backgroundColor: ['#3b82f6', '#8b5cf6', '#10b981', '#f59e0b', '#ef4444', '#06b6d4', '#ec4899', '#84cc16', '#f97316', '#6366f1'],
      borderWidth: 0
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: {
        display: false
      }
    },
    scales: {
      y: {
        beginAtZero: true
      }
    }
  }
});
</script>
