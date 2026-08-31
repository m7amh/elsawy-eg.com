<?= View::breadcrumbs($breadcrumbs ?? []) ?>

<?php if (!empty($aboutSchema)): ?>
    <?= $aboutSchema ?>
<?php endif; ?>

<!-- About Hero Banner -->
<header style="padding: 8rem 0 4rem; background: linear-gradient(135deg, rgba(10,12,16,0.92), rgba(18,22,31,0.85)), url('https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;" aria-labelledby="about-hero-title">
  <div class="container" style="text-align: center;">
    <h1 id="about-hero-title" class="reveal-slide-up"><?= Language::isRtl() ? 'من نحن' : 'About Us' ?></h1>
    <p class="reveal-slide-up" style="color: var(--text-secondary); font-size: 1.2rem; max-width: 700px; margin: 1rem auto 0;">
      <?= Language::isRtl() ? 'تعرف على شركة الصاوي للعزل المائي والحراري — أكثر من 10 سنوات من الخبرة والتميز في حماية المنشآت.' : 'Discover Al Sawy Waterproofing — Over 10 years of excellence in protecting structures across Egypt.' ?>
    </p>
  </div>
</header>

<!-- Company Story -->
<section class="section-padding container" aria-labelledby="company-story-heading">
  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 4rem; align-items: center;">
    <div class="reveal-slide-up">
      <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'قصتنا' : 'Our Story' ?></span>
      <h2 id="company-story-heading" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'بُنيت على الخبرة والجودة' : 'Built on Expertise & Quality' ?></h2>
      <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.8;">
        <?= Language::isRtl() ? 'تأسست شركة الصاوي للعزل المائي والحراري في مدينة المنصورة، مصر، تحت إشراف المهندس سامح الصاوي. نقدم حلول عزل شاملة ومتكاملة للمباني السكنية والتجارية والصناعية باستخدام أحدث المواد والتقنيات المعتمدة دولياً. نفخر بأكثر من 1000 مشروع ناجح وفريق عمل متخصص يضمن أعلى معايير الجودة.' : 'Al Sawy Waterproofing was founded in Mansoura, Egypt, under the leadership of Engineer Sameh Al Sawy. We provide comprehensive insulation solutions for residential, commercial, and industrial buildings using the latest internationally certified materials and technologies. We proudly boast over 1,000 successful projects and a specialized team ensuring the highest quality standards.' ?>
      </p>
    </div>
    <div class="reveal-scale">
      <div class="glass-card" style="padding: 2rem; text-align: center;">
        <picture>
          <source srcset="https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1200&q=80 1200w,
                          https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=800&q=80 800w,
                          https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=600&q=80 600w" 
                  sizes="(max-width: 600px) 100vw, (max-width: 1200px) 50vw, 600px">
          <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=600&q=80" 
               alt="<?= Language::isRtl() ? 'فريق عمل شركة الصاوي للعزل المائي والحراري في المنصورة' : 'Al Sawy Waterproofing and Thermal Insulation team in Mansoura' ?>" 
               style="border-radius: var(--radius-md); width: 100%; height: 300px; object-fit: cover;" 
               loading="lazy" 
               decoding="async" 
               width="600" 
               height="300"
               fetchpriority="low">
        </picture>
      </div>
    </div>
  </div>
</section>

<!-- Mission, Vision, Values -->
<section class="section-padding" style="background: var(--bg-secondary);" aria-labelledby="mission-vision-heading">
  <div class="container">
    <h2 id="mission-vision-heading" class="sr-only"><?= Language::isRtl() ? 'رسالتنا ورؤيتنا وقيمنا' : 'Our Mission, Vision, and Values' ?></h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem;">
      <article class="glass-card reveal-slide-up" style="padding: 2.5rem; text-align: center;">
        <div style="font-size: 3rem; margin-bottom: 1rem;" aria-hidden="true">🎯</div>
        <h3><?= Language::isRtl() ? 'رسالتنا' : 'Our Mission' ?></h3>
        <p style="color: var(--text-secondary); margin-top: 1rem;"><?= Language::isRtl() ? 'توفير أفضل حلول العزل المائي والحراري بأعلى جودة وأسعار تنافسية لحماية المنشآت والمباني في مصر.' : 'Deliver premium waterproofing and thermal insulation solutions at competitive prices to protect buildings across Egypt.' ?></p>
      </article>
      <article class="glass-card reveal-slide-up" style="padding: 2.5rem; text-align: center;">
        <div style="font-size: 3rem; margin-bottom: 1rem;" aria-hidden="true">🔭</div>
        <h3><?= Language::isRtl() ? 'رؤيتنا' : 'Our Vision' ?></h3>
        <p style="color: var(--text-secondary); margin-top: 1rem;"><?= Language::isRtl() ? 'أن نكون الشركة الرائدة في مجال العزل المائي والحراري في منطقة الدلتا ومصر بأكملها.' : 'To become the leading waterproofing and thermal insulation company across the Delta region and all of Egypt.' ?></p>
      </article>
      <article class="glass-card reveal-slide-up" style="padding: 2.5rem; text-align: center;">
        <div style="font-size: 3rem; margin-bottom: 1rem;" aria-hidden="true">💎</div>
        <h3><?= Language::isRtl() ? 'قيمنا' : 'Our Values' ?></h3>
        <p style="color: var(--text-secondary); margin-top: 1rem;"><?= Language::isRtl() ? 'الجودة العالية، الأمانة، الالتزام بالمواعيد، خدمة العملاء المتميزة، والابتكار المستمر.' : 'High quality, integrity, on-time delivery, outstanding customer service, and continuous innovation.' ?></p>
      </article>
    </div>
  </div>
</section>

<!-- Animated Counters -->
<section class="section-padding container" style="text-align: center;" aria-labelledby="achievements-heading">
  <h2 id="achievements-heading" class="reveal-slide-up" style="margin-bottom: 3rem;"><?= Language::isRtl() ? 'إنجازاتنا بالأرقام' : 'Our Achievements in Numbers' ?></h2>
  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem;" role="region" aria-label="Company statistics">
    <div class="glass-card reveal-scale" style="padding: 2rem;">
      <span class="stat-number"><span class="counter-value" data-target="1000">0</span>+</span>
      <p style="color: var(--text-secondary); margin-top: 0.5rem;"><?= Language::isRtl() ? 'مشروع مكتمل' : 'Projects Completed' ?></p>
    </div>
    <div class="glass-card reveal-scale" style="padding: 2rem;">
      <span class="stat-number"><span class="counter-value" data-target="850">0</span>+</span>
      <p style="color: var(--text-secondary); margin-top: 0.5rem;"><?= Language::isRtl() ? 'عميل سعيد' : 'Happy Clients' ?></p>
    </div>
    <div class="glass-card reveal-scale" style="padding: 2rem;">
      <span class="stat-number"><span class="counter-value" data-target="10">0</span>+</span>
      <p style="color: var(--text-secondary); margin-top: 0.5rem;"><?= Language::isRtl() ? 'سنوات خبرة' : 'Years Experience' ?></p>
    </div>
    <div class="glass-card reveal-scale" style="padding: 2rem;">
      <span class="stat-number"><span class="counter-value" data-target="8">0</span></span>
      <p style="color: var(--text-secondary); margin-top: 0.5rem;"><?= Language::isRtl() ? 'خدمات متخصصة' : 'Specialized Services' ?></p>
    </div>
  </div>
</section>
