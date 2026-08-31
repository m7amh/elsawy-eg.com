<?= View::breadcrumbs($breadcrumbs ?? []) ?>
<?= $schemaFaq ?? '' ?>

<section style="padding: 8rem 0 4rem; background: var(--bg-secondary);" aria-labelledby="faq-hero-title">
  <div class="container" style="text-align: center;">
    <h1 id="faq-hero-title" class="reveal-slide-up"><?= Language::isRtl() ? 'الأسئلة الشائعة' : 'Frequently Asked Questions' ?></h1>
    <p class="reveal-slide-up" style="color: var(--text-secondary); max-width: 600px; margin: 1rem auto;">
      <?= Language::isRtl() ? 'إجابات على أكثر الأسئلة شيوعاً حول خدمات العزل المائي والحراري.' : 'Answers to common questions about our waterproofing and insulation services.' ?>
    </p>
  </div>
</section>

<section class="section-padding container" style="max-width: 850px;" aria-labelledby="faq-section-heading">
  <h2 id="faq-section-heading" class="sr-only"><?= Language::isRtl() ? 'قائمة الأسئلة والإجابات' : 'Questions and answers list' ?></h2>
  <?php if (!empty($faqs)): ?>
    <?php foreach ($faqs as $i => $faq): ?>
      <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer; transition: box-shadow 0.3s ease;" <?= $i === 0 ? 'open' : '' ?> itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
        <summary style="font-weight: 700; color: var(--white); font-size: 1.1rem; display: flex; align-items: center; gap: 0.75rem;" itemprop="name">
          <span style="color: var(--gold-accent);" aria-hidden="true">Q</span>
          <?= View::e(Language::isRtl() && !empty($faq['question_ar']) ? $faq['question_ar'] : $faq['question']) ?>
        </summary>
        <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
          <p style="color: var(--text-secondary); margin-top: 1.25rem; line-height: 1.8; padding-left: 2rem;" itemprop="text">
            <?= View::e(Language::isRtl() && !empty($faq['answer_ar']) ? $faq['answer_ar'] : $faq['answer']) ?>
          </p>
        </div>
      </details>
    <?php endforeach; ?>
  <?php else: ?>
    <p style="text-align: center; color: var(--text-muted);"><?= Language::isRtl() ? 'لا توجد أسئلة شائعة حالياً.' : 'No FAQs available.' ?></p>
  <?php endif; ?>
</section>
