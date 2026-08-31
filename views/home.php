<!-- Hero Section -->
<section class="hero-section" aria-label="Hero section">
  <div class="container hero-content">
    <div>
      <span class="gold-text reveal-slide-up" style="font-weight: 700; letter-spacing: 2px; text-transform: uppercase;">
        <?= __('hero_tag') ?>
      </span>
      <h1 class="hero-title reveal-slide-up" style="margin-top: 0.5rem;">
        <?= __('hero_title_1') ?> <span class="gold-text"><?= __('hero_title_2') ?></span>
      </h1>
      <p class="hero-subtitle reveal-slide-up">
        <?= __('hero_subtitle') ?>
      </p>

      <div class="reveal-slide-up" style="display: flex; gap: 1rem; flex-wrap: wrap;" role="group" aria-label="Call to action buttons">
        <a href="<?= View::url('contact') ?>" class="btn btn-gold" aria-label="<?= __('free_inspection') ?>"><?= __('free_inspection') ?></a>
        <a href="https://wa.me/201558711004" onclick="return gtag_report_conversion('https://wa.me/201558711004')" target="_blank" rel="noopener noreferrer" class="btn btn-primary" aria-label="<?= __('whatsapp_us') ?>"><?= __('whatsapp_us') ?></a>
      </div>

      <!-- Live Animated Stats -->
      <div class="hero-stats reveal-fade" role="region" aria-label="Company statistics">
        <div class="stat-card">
          <span class="stat-number"><span class="counter-value" data-target="100">0</span>%</span>
          <span class="stat-label"><?= __('guarantee') ?></span>
        </div>
        <div class="stat-card">
          <span class="stat-number"><span class="counter-value" data-target="85">0</span>%</span>
          <span class="stat-label"><?= __('heat_reduction') ?></span>
        </div>
        <div class="stat-card">
          <span class="stat-number"><span class="counter-value" data-target="10">0</span>+</span>
          <span class="stat-label"><?= __('experience_years') ?></span>
        </div>
        <div class="stat-card">
          <span class="stat-number"><span class="counter-value" data-target="500">0</span>+</span>
          <span class="stat-label"><?= __('completed_projects') ?></span>
        </div>
      </div>
    </div>

    <!-- Decorative Illustration Card -->
    <div class="reveal-scale" style="position: relative;">
      <div class="glass-card" style="padding: 2.5rem; text-align: center; border-color: var(--glass-border);" role="complementary" aria-label="Quality guarantee">
        <div style="font-size: 4rem; color: var(--gold-accent); margin-bottom: 1rem;" aria-hidden="true">🛡️</div>
        <h3><?= Language::isRtl() ? 'حماية مضمونة 100%' : '100% Guaranteed Protection' ?></h3>
        <p style="color: var(--text-secondary); margin-top: 1rem;">
          <?= Language::isRtl() ? 'أحدث أنظمة العزل الشفاف للحوائط والشبك فايبر جلاس تحت إشراف فريق المهندس سامح الصاوي.' : 'Latest transparent wall insulation and fiber glass mesh systems under Eng. Sameh Al Sawy\'s supervision.' ?>
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Modern Apple-Style Clip-Path Laser Reveal Banner -->
<section class="fullwidth-roof-reveal-banner" aria-label="<?= Language::isRtl() ? 'عرض تفاعلي لتقنية العزل الحديثة' : 'Interactive modern insulation technology demonstration' ?>">
  <!-- Base Damaged Roof Layer -->
  <div class="roof-banner-layer roof-damaged-banner"></div>

  <!-- Insulated Waterproof Roof Layer (Modern Clip-Path Polygon Reveal) -->
  <div class="roof-banner-layer roof-insulated-banner"></div>

  <!-- Laser Beam Line Moving Across -->
  <div class="scan-line-laser" aria-hidden="true"></div>

  <!-- Centered Floating Text Content -->
  <div class="roof-banner-overlay-content">
    <div style="display: inline-block; padding: 0.68rem 1.8rem; border-radius: var(--radius-full); background: rgba(10, 12, 16, 0.85); backdrop-filter: blur(16px); border: 1px solid var(--gold-accent); margin-bottom: 1.25rem; transition: all 0.3s ease;"
         class="banner-status-badge"
         data-damaged-text="<?= Language::isRtl() ? '⚠️ حالة السطح: متآكل ومصاب بالتسريبات والتشققات' : '⚠️ Surface Status: Damaged & Leaking Roof' ?>"
         data-insulated-text="<?= Language::isRtl() ? '✨ حالة السطح: تم العزل بنجاح وحماية 100%' : '✨ Surface Status: Fully Insulated & Protected' ?>"
         role="status"
         aria-live="polite">
      <?= Language::isRtl() ? '⚠️ حالة السطح: متآكل ومصاب بالتسريبات والتشققات' : '⚠️ Surface Status: Damaged & Leaking Roof' ?>
    </div>

    <h2 style="font-size: clamp(2.2rem, 4.5vw, 3.5rem); text-shadow: 0 4px 20px rgba(0,0,0,0.9); font-weight: 800;">
      <?= Language::isRtl() ? 'تقنية المسح والعزل الحديثة' : 'Modern Laser Insulation Reveal' ?>
    </h2>
    <p style="color: #e2e8f0; font-size: 1.2rem; max-width: 620px; margin: 0.75rem auto 0; text-shadow: 0 2px 12px rgba(0,0,0,0.95);">
      <?= Language::isRtl() ? 'شاهد بالمسح التفاعلي كيف يتم تحويل ومعالجة أسطح المباني إلى طبقات معزولة بنسبة 100% ضد الحرارة والأمطار.' : 'Experience the futuristic scan reveal as raw surfaces transform into 100% insulated protection.' ?>
    </p>
  </div>
</section>

<!-- Featured Services Overview -->
<section class="section-padding container" aria-labelledby="services-heading">
  <div style="text-align: center; margin-bottom: 4rem;" class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= __('engineering_excellence') ?></span>
    <h2 id="services-heading"><?= __('core_services') ?></h2>
  </div>

  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;" role="list">
    <?php if (!empty($featuredServices)): ?>
      <?php foreach ($featuredServices as $service): ?>
        <article class="glass-card reveal-slide-up" style="padding: 2rem; transition: transform 0.3s ease;" role="listitem">
          <div style="font-size: 2.5rem; color: var(--gold-accent); margin-bottom: 1rem;" aria-hidden="true">💧</div>
          <h3 style="margin-bottom: 1rem;">
            <?= View::e(Language::isRtl() && !empty($service['title_ar']) ? $service['title_ar'] : $service['title']) ?>
          </h3>
          <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">
            <?= View::e(Language::isRtl() && !empty($service['short_description_ar']) ? $service['short_description_ar'] : $service['short_description']) ?>
          </p>
          <a href="<?= View::url('services/' . $service['slug']) ?>" style="color: var(--gold-accent); font-weight: 600;" aria-label="<?= __('learn_more') ?>: <?= View::e(Language::isRtl() && !empty($service['title_ar']) ? $service['title_ar'] : $service['title']) ?>"><?= __('learn_more') ?></a>
        </article>
      <?php endforeach; ?>
    <?php else: ?>
      <p style="text-align: center; grid-column: 1/-1; color: var(--text-muted);">Services loading...</p>
    <?php endif; ?>
  </div>
</section>
