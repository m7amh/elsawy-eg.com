<?= View::breadcrumbs($breadcrumbs ?? []) ?>

<?php if (!empty($contactSchema)): ?>
    <?= $contactSchema ?>
<?php endif; ?>

<section style="padding: 8rem 0 4rem; background: var(--bg-secondary);">
  <div class="container" style="text-align: center;">
    <h1 class="reveal-slide-up"><?= __('contact') ?></h1>
  </div>
</section>

<section class="section-padding container" aria-labelledby="contact-heading">
  <h2 id="contact-heading" class="sr-only"><?= Language::isRtl() ? 'معلومات التواصل' : 'Contact Information' ?></h2>
  <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem;">
    <!-- WhatsApp Direct Button -->
    <div class="glass-card reveal-slide-up" style="padding: 3rem; text-align: center;" role="region" aria-label="<?= Language::isRtl() ? 'تواصل عبر واتساب' : 'WhatsApp contact' ?>">
      <div style="font-size: 4rem; margin-bottom: 1rem;" aria-hidden="true">💬</div>
      <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'تواصل معنا عبر واتساب' : 'Contact Us via WhatsApp' ?></h3>
      <p style="color: var(--text-secondary); margin-bottom: 2rem;"><?= Language::isRtl() ? 'اضغط على الزر أدناه للتواصل معنا مباشرة عبر واتساب' : 'Click the button below to contact us directly via WhatsApp' ?></p>
      <a href="https://wa.me/201558711004" onclick="return gtag_report_conversion('https://wa.me/201558711004')" target="_blank" rel="noopener noreferrer" class="btn btn-gold" style="display: inline-flex; align-items: center; gap: 0.5rem; font-size: 1.1rem; padding: 1rem 2rem;" aria-label="<?= Language::isRtl() ? 'تواصل معنا عبر واتساب' : 'Contact us via WhatsApp' ?>">
        <span style="font-size: 1.3rem;" aria-hidden="true">📱</span>
        <?= Language::isRtl() ? 'تواصل واتساب' : 'WhatsApp Us' ?>
      </a>
    </div>

    <!-- Contact Info -->
    <div class="reveal-slide-up">
      <div class="glass-card" style="padding: 2.5rem; margin-bottom: 2rem;" itemscope itemtype="https://schema.org/LocalBusiness">
        <h3 style="margin-bottom: 1.5rem;"><?= Language::isRtl() ? 'معلومات التواصل' : 'Contact Information' ?></h3>
        <div style="display: flex; flex-direction: column; gap: 1.25rem; color: var(--text-secondary);">
          <div style="display: flex; align-items: center; gap: 1rem;" itemprop="telephone">
            <span style="font-size: 1.5rem;" aria-hidden="true">📞</span>
            <div>
              <a href="tel:+201558711004" onclick="return gtag_report_conversion('tel:+201558711004')" style="color: var(--white); font-weight: 600;">01558711004</a><br>
              <a href="tel:+201001345291" onclick="return gtag_report_conversion('tel:+201001345291')" style="color: var(--text-secondary);">01001345291</a><br>
              <a href="tel:+20502052256" onclick="return gtag_report_conversion('tel:+20502052256')" style="color: var(--text-secondary);">0502052256</a>
            </div>
          </div>
          <div style="display: flex; align-items: center; gap: 1rem;" itemprop="address" itemscope itemtype="https://schema.org/PostalAddress">
            <span style="font-size: 1.5rem;" aria-hidden="true">📍</span>
            <address style="font-style: normal;">
              <span itemprop="addressLocality"><?= Language::isRtl() ? 'مدينة مبارك، المنصورة' : 'Mubarak City, Mansoura' ?></span>,
              <span itemprop="addressRegion"><?= Language::isRtl() ? 'الدقهلية' : 'Dakahlia' ?></span>,
              <span itemprop="addressCountry"><?= Language::isRtl() ? 'مصر' : 'Egypt' ?></span>
            </address>
          </div>
          <div style="display: flex; align-items: center; gap: 1rem;" itemprop="openingHours" itemscope itemtype="https://schema.org/OpeningHoursSpecification">
            <span style="font-size: 1.5rem;" aria-hidden="true">🕐</span>
            <time itemprop="opens" datetime="09:00"><?= Language::isRtl() ? 'السبت - الخميس: 9 ص - 6 م' : 'Saturday - Thursday: 9 AM - 6 PM' ?></time>
          </div>
        </div>
      </div>

      <div style="display: flex; gap: 1rem;" role="group" aria-label="<?= Language::isRtl() ? 'روابط التواصل الاجتماعي' : 'Social media links' ?>">
        <a href="https://wa.me/201558711004" onclick="return gtag_report_conversion('https://wa.me/201558711004')" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="flex: 1; text-align: center;" aria-label="<?= __('whatsapp_us') ?>"><?= __('whatsapp_us') ?></a>
        <a href="https://www.facebook.com/profile.php?id=61567787082800" onclick="return gtag_report_conversion('https://www.facebook.com/profile.php?id=61567787082800')" target="_blank" rel="noopener noreferrer" class="btn" style="flex: 1; text-align: center; border: 1px solid var(--card-border); color: var(--text-secondary);" aria-label="Facebook"><?= Language::isRtl() ? 'فيسبوك' : 'Facebook' ?></a>
      </div>

      <!-- Google Maps Embed -->
      <div class="glass-card" style="margin-top: 2rem; overflow: hidden; border-radius: var(--radius-md);" role="img" aria-label="<?= Language::isRtl() ? 'خريطة موقع شركة الصاوي في المنصورة' : 'Map of Al Sawy location in Mansoura' ?>">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d27336.775!2d31.3527851!3d31.0461044!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMzHCsDAyJzQ2LjAiTiAzMcKwMjEnMTAuMCJF!5e0!3m2!1sen!2seg!4v1700000000000!5m2!1sen!2seg" width="100%" height="280" style="border:0; filter: brightness(0.8) contrast(1.1);" allowfullscreen loading="lazy" title="<?= Language::isRtl() ? 'خريطة الموقع' : 'Location map' ?>"></iframe>
      </div>
    </div>
  </div>
</section>

