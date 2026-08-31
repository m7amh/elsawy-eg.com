<?php $title = Language::isRtl() && !empty($service['title_ar']) ? $service['title_ar'] : $service['title']; ?>
<?= View::breadcrumbs($breadcrumbs ?? []) ?>

<?php if (!empty($faqs)): ?>
    <?= SEO::faqSchema($faqs) ?>
<?php endif; ?>

<?php if (!empty($service)): ?>
    <?= SEO::serviceSchema($service) ?>
<?php endif; ?>

<section style="padding: 8rem 0 4rem; background: linear-gradient(135deg, rgba(10,12,16,0.92), rgba(18,22,31,0.85)), url('https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;">
  <div class="container">
    <h1 class="reveal-slide-up"><?= View::e($title) ?></h1>
  </div>
</section>

<section class="section-padding container" aria-labelledby="service-description-heading">
  <div style="display: grid; grid-template-columns: 1fr 380px; gap: 3rem;">
    <!-- Main Content -->
    <div class="reveal-slide-up">
      <h2 id="service-description-heading" class="sr-only"><?= Language::isRtl() ? 'وصف الخدمة' : 'Service description' ?></h2>
      <div style="color: var(--text-secondary); line-height: 1.9; font-size: 1.05rem;" itemprop="description">
        <?= Language::isRtl() && !empty($service['description_ar']) ? $service['description_ar'] : $service['description'] ?>
      </div>

      <?php if (!empty($service['specifications']) || !empty($service['specifications_ar'])): ?>
        <div class="glass-card" style="padding: 2rem; margin-top: 2.5rem;" aria-labelledby="specs-heading">
          <h3 id="specs-heading" style="margin-bottom: 1rem;"><span aria-hidden="true">📋</span> <?= Language::isRtl() ? 'المواصفات الفنية' : 'Technical Specifications' ?></h3>
          <pre style="color: var(--text-secondary); white-space: pre-wrap; font-family: var(--font-body);"><?= View::e(Language::isRtl() && !empty($service['specifications_ar']) ? $service['specifications_ar'] : $service['specifications']) ?></pre>
        </div>
      <?php endif; ?>

      <?php if (!empty($faqs)): ?>
        <div style="margin-top: 3rem;" aria-labelledby="service-faq-heading">
          <h3 id="service-faq-heading" style="margin-bottom: 1.5rem;"><?= Language::isRtl() ? 'الأسئلة الشائعة' : 'Frequently Asked Questions' ?></h3>
          <?php foreach ($faqs as $faq): ?>
            <details class="glass-card" style="padding: 1.5rem; margin-bottom: 1rem; cursor: pointer;" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
              <summary style="font-weight: 600; color: var(--white);" itemprop="name">
                <?= View::e(Language::isRtl() && !empty($faq['question_ar']) ? $faq['question_ar'] : $faq['question']) ?>
              </summary>
              <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;" itemprop="text">
                  <?= View::e(Language::isRtl() && !empty($faq['answer_ar']) ? $faq['answer_ar'] : $faq['answer']) ?>
                </p>
              </div>
            </details>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <!-- Sidebar -->
    <aside aria-label="<?= Language::isRtl() ? 'معلومات إضافية عن الخدمة' : 'Additional service information' ?>">
      <?php if (!empty($benefits)): ?>
        <div class="glass-card reveal-scale" style="padding: 2rem; margin-bottom: 2rem;" aria-labelledby="benefits-heading">
          <h4 id="benefits-heading" style="margin-bottom: 1.5rem;"><?= Language::isRtl() ? 'المميزات' : 'Key Benefits' ?></h4>
          <ul style="list-style: none; padding: 0;">
            <?php foreach ($benefits as $benefit): ?>
              <li style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
                <span style="color: var(--gold-accent); font-size: 1.3rem;" aria-hidden="true">✓</span>
                <span style="color: var(--text-secondary);"><?= View::e(Language::isRtl() && !empty($benefit['benefit_ar']) ? $benefit['benefit_ar'] : $benefit['benefit']) ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <div class="glass-card" style="padding: 2rem; border-color: var(--glass-border);" aria-labelledby="quote-heading">
        <h4 id="quote-heading" style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'طلب عرض سعر' : 'Request a Quote' ?></h4>
        <p style="color: var(--text-secondary); margin-bottom: 1.5rem;"><?= Language::isRtl() ? 'احصل على عرض سعر مجاني لهذه الخدمة' : 'Get a free quote for this service' ?></p>
        <a href="<?= View::url('contact') ?>" class="btn btn-gold" style="width: 100%; text-align: center;"><?= __('free_inspection') ?></a>
        <a href="https://wa.me/201558711004" onclick="return gtag_report_conversion('https://wa.me/201558711004')" rel="noopener noreferrer" class="btn btn-primary" style="width: 100%; text-align: center; margin-top: 0.75rem;"><?= __('whatsapp_us') ?></a>
      </div>

      <!-- Related Services -->
      <div class="glass-card" style="padding: 2rem; margin-top: 1.5rem;" aria-labelledby="related-services-heading">
        <h4 id="related-services-heading" style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'خدمات ذات صلة' : 'Related Services' ?></h4>
        <nav aria-label="<?= Language::isRtl() ? 'خدمات ذات صلة' : 'Related services' ?>">
          <ul style="list-style: none; padding: 0; display: flex; flex-direction: column; gap: 0.75rem;">
            <li><a href="<?= View::url('services') ?>" style="color: var(--text-secondary); text-decoration: none;"><?= Language::isRtl() ? 'جميع الخدمات' : 'All Services' ?></a></li>
            <li><a href="<?= View::url('projects') ?>" style="color: var(--text-secondary); text-decoration: none;"><?= Language::isRtl() ? 'معرض المشاريع' : 'Projects Gallery' ?></a></li>
            <li><a href="<?= View::url('about') ?>" style="color: var(--text-secondary); text-decoration: none;"><?= Language::isRtl() ? 'من نحن' : 'About Us' ?></a></li>
          </ul>
        </nav>
      </div>
    </aside>
  </div>
</section>
