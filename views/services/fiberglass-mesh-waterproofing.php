<?php 
$title = Language::isRtl() ? 'خدمات عزل الشبك فايبر جلاس | شركة الصاوي' : 'Fiberglass Mesh Waterproofing Services | Al Sawy Waterproofing';
$description = Language::isRtl() ? 'شركة الصاوي لعزل الشبك فايبر جلاس في المنصورة، مصر. تقوية إضافية للأسطح بشبك فايبر جلاس عالي الجودة مع ضمان 10 سنوات.' : 'Al Sawy Waterproofing provides fiberglass mesh waterproofing services in Mansoura, Egypt. Additional surface reinforcement with high-quality fiberglass mesh with 10-year warranty.';
?>
<?= View::breadcrumbs($breadcrumbs ?? []) ?>

<!-- Hero Section -->
<section style="padding: 8rem 0 4rem; background: linear-gradient(135deg, rgba(10,12,16,0.92), rgba(18,22,31,0.85)), url('https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;" aria-labelledby="fiberglass-hero-title">
  <div class="container" style="text-align: center;">
    <span class="gold-text reveal-slide-up" style="font-weight: 700; text-transform: uppercase; letter-spacing: 2px;"><?= Language::isRtl() ? 'خدماتنا' : 'Our Services' ?></span>
    <h1 id="fiberglass-hero-title" class="reveal-slide-up" style="margin-top: 0.5rem; font-size: clamp(2.5rem, 5vw, 4rem);"><?= Language::isRtl() ? 'عزل الشبك فايبر جلاس' : 'Fiberglass Mesh Waterproofing' ?></h1>
    <p class="reveal-slide-up" style="color: var(--text-secondary); font-size: 1.2rem; max-width: 700px; margin: 1.5rem auto 0;">
      <?= Language::isRtl() ? 'تقوية إضافية احترافية للأسطح بشبك فايبر جلاس عالي الجودة تمنع الشقوق وتطيل عمر العزل. خبرة 10+ سنوات في مصر بضمان 10 سنوات.' : 'Professional additional surface reinforcement with high-quality fiberglass mesh preventing cracks and extending waterproofing life. 10+ years of experience in Egypt with 10-year warranty.' ?>
    </p>
    <div class="reveal-slide-up" style="display: flex; gap: 1rem; flex-wrap: wrap; justify-content: center; margin-top: 2rem;">
      <a href="<?= View::url('contact') ?>" class="btn btn-gold" style="font-size: 1.1rem; padding: 1rem 2rem;"><?= Language::isRtl() ? 'احصل على معاينة مجانية' : 'Get Free Inspection' ?></a>
      <a href="https://wa.me/201558711004" onclick="return gtag_report_conversion('https://wa.me/201558711004')" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="font-size: 1.1rem; padding: 1rem 2rem;"><?= Language::isRtl() ? 'تواصل واتساب' : 'WhatsApp Us' ?></a>
    </div>
  </div>
</section>

<!-- Statistics Section -->
<section class="section-padding container" style="text-align: center;" aria-labelledby="fiberglass-stats-heading">
  <h2 id="fiberglass-stats-heading" class="sr-only"><?= Language::isRtl() ? 'إحصائياتنا' : 'Our Statistics' ?></h2>
  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem;">
    <div class="glass-card reveal-scale" style="padding: 2rem;">
      <span class="stat-number"><span class="counter-value" data-target="600">0</span>+</span>
      <p style="color: var(--text-secondary); margin-top: 0.5rem;"><?= Language::isRtl() ? 'مشروع شبك فايبر جلاس' : 'Fiberglass Projects' ?></p>
    </div>
    <div class="glass-card reveal-scale" style="padding: 2rem;">
      <span class="stat-number"><span class="counter-value" data-target="10">0</span>+</span>
      <p style="color: var(--text-secondary); margin-top: 0.5rem;"><?= Language::isRtl() ? 'سنوات ضمان' : 'Years Warranty' ?></p>
    </div>
    <div class="glass-card reveal-scale" style="padding: 2rem;">
      <span class="stat-number"><span class="counter-value" data-target="95">0</span>%</span>
      <p style="color: var(--text-secondary); margin-top: 0.5rem;"><?= Language::isRtl() ? 'منع الشقوق' : 'Crack Prevention' ?></p>
    </div>
    <div class="glass-card reveal-scale" style="padding: 2rem;">
      <span class="stat-number"><span class="counter-value" data-target="100">0</span>%</span>
      <p style="color: var(--text-secondary); margin-top: 0.5rem;"><?= Language::isRtl() ? 'مواد معتمدة' : 'Certified Materials' ?></p>
    </div>
  </div>
</section>

<!-- What is Fiberglass Mesh Waterproofing -->
<section class="section-padding container" aria-labelledby="what-is-fiberglass">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'ما هو الشبك فايبر جلاس' : 'What is Fiberglass Mesh' ?></span>
    <h2 id="what-is-fiberglass" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'ما هو عزل الشبك فايبر جلاس؟' : 'What is Fiberglass Mesh Waterproofing?' ?></h2>
    <div style="color: var(--text-secondary); line-height: 1.9; margin-top: 1.5rem; font-size: 1.05rem;">
      <p style="margin-bottom: 1rem;">
        <?= Language::isRtl() ? 'عزل الشبك فايبر جلاس هو تقنية متقدمة تدمج شبك الفايبر جلاس عالي الجودة مع مواد العزل لتقوية السطح ومنع الشقوق. الشبك الفايبر جلاس مصنوع من ألياف الزجاج المقاومة للمواد الكيميائية والحرارة.' : 'Fiberglass mesh waterproofing is an advanced technique integrating high-quality fiberglass mesh with waterproofing materials to reinforce the surface and prevent cracks. Fiberglass mesh is made from glass fibers resistant to chemicals and heat.' ?>
      </p>
      <p style="margin-bottom: 1rem;">
        <?= Language::isRtl() ? 'في المناخ المصرية، حيث تتعرض الأسطح لدرجات حرارة عالية وتقلبات حرارية، يصبح استخدام الشبك الفايبر جلاس ضرورة لمنع الشقوق وتطيل عمر العزل. الشبك يمتص الإجهاد الحراري والميكانيكي مما يمنع تشققات المواد.' : 'In the Egyptian climate, where surfaces are exposed to high temperatures and thermal fluctuations, using fiberglass mesh becomes essential to prevent cracks and extend waterproofing life. The mesh absorbs thermal and mechanical stress preventing material cracking.' ?>
      </p>
      <p>
        <?= Language::isRtl() ? 'تقدم شركة الصاوي لعزل الشبك فايبر جلاس حلولاً متكاملة تشمل: تقوية الأسطح، تقوية الحوائط، تقوية الأسقف، ودمج مع العزل المائي والحراري. نستخدم شبك فايبر جلاس معتمد من شركات عالمية like Saint-Gobain وOwens Corning وJohns Manville.' : 'Al Sawy Waterproofing provides comprehensive fiberglass mesh solutions including: surface reinforcement, wall reinforcement, ceiling reinforcement, and integration with waterproofing and thermal insulation. We use certified fiberglass mesh from global companies like Saint-Gobain, Owens Corning, and Johns Manville.' ?>
      </p>
    </div>
  </div>
</section>

<!-- Benefits of Fiberglass Mesh -->
<section class="section-padding" style="background: var(--bg-secondary);" aria-labelledby="fiberglass-benefits">
  <div class="container">
    <div class="reveal-slide-up">
      <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'المميزات' : 'Benefits' ?></span>
      <h2 id="fiberglass-benefits" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'مميزات عزل الشبك فايبر جلاس' : 'Benefits of Fiberglass Mesh Waterproofing' ?></h2>
      
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 2rem;">
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🛡️</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'منع الشقوق' : 'Crack Prevention' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'الشبك الفايبر جلاس يمتص الإجهاد الحراري والميكانيكي، مما يمنع تشققات السطح والعزل.' : 'Fiberglass mesh absorbs thermal and mechanical stress, preventing surface and waterproofing cracks.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">💪</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'تقوية إضافية' : 'Additional Reinforcement' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'تقوية ميكانيكية للسطح تزيد من المتانة وتطيل عمر العزل بشكل كبير.' : 'Mechanical surface reinforcement increasing durability and significantly extending waterproofing life.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🔧</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'سهولة التطبيق' : 'Easy Application' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'سهولة في التطبيق بالدمج مع مواد العزل المختلفة، مما يقلل وقت التنفيذ.' : 'Easy application integrated with various waterproofing materials, reducing installation time.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🧪</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'مقاومة كيميائية' : 'Chemical Resistance' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'مقاومة عالية للمواد الكيميائية والملوحة، مما يجعلها مناسبة للمناطق الساحلية.' : 'High resistance to chemicals and salinity, making it suitable for coastal areas.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🌡️</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'مقاومة حرارية' : 'Thermal Resistance' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'مقاومة عالية لدرجات الحرارة المتطرفة، مما يضمن الأداء في المناخ المصرية الحار.' : 'High resistance to extreme temperatures, ensuring performance in hot Egyptian climate.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">♻️</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'صديق للبيئة' : 'Eco-Friendly' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'مواد صديقة للبيئة وغير سامة، مناسبة للاستخدام في جميع أنواع المباني.' : 'Eco-friendly and non-toxic materials, suitable for use in all building types.' ?>
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Types of Fiberglass Mesh -->
<section class="section-padding container" aria-labelledby="fiberglass-types">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'أنواع الشبك' : 'Mesh Types' ?></span>
    <h2 id="fiberglass-types" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'أنواع الشبك الفايبر جلاس' : 'Types of Fiberglass Mesh' ?></h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2rem; margin-top: 2rem;">
      <!-- Standard Mesh -->
      <article class="glass-card reveal-slide-up" style="padding: 2.5rem;">
        <div style="font-size: 3rem; margin-bottom: 1rem;" aria-hidden="true">🧱</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'الشبك القياسي' : 'Standard Mesh' ?></h3>
        <p style="color: var(--text-secondary); margin-bottom: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'شبك فايبر جلاس قياسي بفتحات 4x4 مم، مثالي للتطبيقات العامة والتقوية الأساسية.' : 'Standard fiberglass mesh with 4x4 mm openings, ideal for general applications and basic reinforcement.' ?>
        </p>
        <ul style="color: var(--text-secondary); margin-top: 1rem; padding-left: 1.5rem;">
          <li><?= Language::isRtl() ? 'الفتحات: 4x4 مم' : 'Openings: 4x4 mm' ?></li>
          <li><?= Language::isRtl() ? 'الوزن: 145-165 جم/م²' : 'Weight: 145-165 g/m²' ?></li>
          <li><?= Language::isRtl() ? 'مناسب: التطبيقات العامة' : 'Suitable: General applications' ?></li>
        </ul>
      </article>
      
      <!-- Heavy Duty Mesh -->
      <article class="glass-card reveal-slide-up" style="padding: 2.5rem;">
        <div style="font-size: 3rem; margin-bottom: 1rem;" aria-hidden="true">🏗️</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'الشبك الثقيل' : 'Heavy Duty Mesh' ?></h3>
        <p style="color: var(--text-secondary); margin-bottom: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'شبك فايبر جلاس ثقيل بفتحات 5x5 مم، مثالي للمناطق عالية الإجهاد والتقوية المكثفة.' : 'Heavy fiberglass mesh with 5x5 mm openings, ideal for high-stress areas and intensive reinforcement.' ?>
        </p>
        <ul style="color: var(--text-secondary); margin-top: 1rem; padding-left: 1.5rem;">
          <li><?= Language::isRtl() ? 'الفتحات: 5x5 مم' : 'Openings: 5x5 mm' ?></li>
          <li><?= Language::isRtl() ? 'الوزن: 200-250 جم/م²' : 'Weight: 200-250 g/m²' ?></li>
          <li><?= Language::isRtl() ? 'مناسب: مناطق عالية الإجهاد' : 'Suitable: High-stress areas' ?></li>
        </ul>
      </article>
      
      <!-- Alkali-Resistant Mesh -->
      <article class="glass-card reveal-slide-up" style="padding: 2.5rem;">
        <div style="font-size: 3rem; margin-bottom: 1rem;" aria-hidden="true">🧪</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'الشبك المقاوم للقلويات' : 'Alkali-Resistant Mesh' ?></h3>
        <p style="color: var(--text-secondary); margin-bottom: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'شبك فايبر جلاس مقاوم للقلويات للدمج مع الإسمنت والخرسانة، مثالي للأسقف والجدران.' : 'Alkali-resistant fiberglass mesh for integration with cement and concrete, ideal for ceilings and walls.' ?>
        </p>
        <ul style="color: var(--text-secondary); margin-top: 1rem; padding-left: 1.5rem;">
          <li><?= Language::isRtl() ? 'المقاومة: عالية للقلويات' : 'Resistance: High alkali' ?></li>
          <li><?= Language::isRtl() ? 'الوزن: 160-180 جم/م²' : 'Weight: 160-180 g/m²' ?></li>
          <li><?= Language::isRtl() ? 'مناسب: الإسمنت والخرسانة' : 'Suitable: Cement and concrete' ?></li>
        </ul>
      </article>
      
      <!-- Fire-Resistant Mesh -->
      <article class="glass-card reveal-slide-up" style="padding: 2.5rem;">
        <div style="font-size: 3rem; margin-bottom: 1rem;" aria-hidden="true">🔥</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'الشبك المقاوم للحريق' : 'Fire-Resistant Mesh' ?></h3>
        <p style="color: var(--text-secondary); margin-bottom: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'شبك فايبر جلاس مقاوم للحريق مع تقييم منخفض لانتشار اللهب، مثالي للمباني التجارية.' : 'Fire-resistant fiberglass mesh with low flame spread rating, ideal for commercial buildings.' ?>
        </p>
        <ul style="color: var(--text-secondary); margin-top: 1rem; padding-left: 1.5rem;">
          <li><?= Language::isRtl() ? 'المقاومة: عالية للحريق' : 'Resistance: High fire' ?></li>
          <li><?= Language::isRtl() ? 'التقييم: منخفض انتشار اللهب' : 'Rating: Low flame spread' ?></li>
          <li><?= Language::isRtl() ? 'مناسب: المباني التجارية' : 'Suitable: Commercial buildings' ?></li>
        </ul>
      </article>
    </div>
  </div>
</section>

<!-- Applications -->
<section class="section-padding" style="background: var(--bg-secondary);" aria-labelledby="fiberglass-applications">
  <div class="container">
    <div class="reveal-slide-up">
      <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'التطبيقات' : 'Applications' ?></span>
      <h2 id="fiberglass-applications" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'تطبيقات عزل الشبك فايبر جلاس' : 'Fiberglass Mesh Applications' ?></h2>
      
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 2rem;">
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏠</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'تقوية الأسطح' : 'Roof Reinforcement' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'تقوية الأسطح لمنع الشقوق الحرارية والميكانيكية، مما يطيل عمر العزل المائي.' : 'Reinforcing roofs to prevent thermal and mechanical cracks, extending waterproofing life.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏢</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'تقوية الحوائط' : 'Wall Reinforcement' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'تقوية الحوائط الداخلية والخارجية لمنع التشققات وتحسين المتانة.' : 'Reinforcing interior and exterior walls to prevent cracking and improve durability.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏗️</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'تقوية الأسقف' : 'Ceiling Reinforcement' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'تقوية الأسقف المعلقة والأرضية لمنع التشققات وتحمل الأحمال الإضافية.' : 'Reinforcing suspended and flooring ceilings to prevent cracks and handle additional loads.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏢</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'تقوية البدرومات' : 'Basement Reinforcement' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'تقوية جدران وأسقف البدرومات لمنع التشققات بسبب الضغط الترابي.' : 'Reinforcing basement walls and ceilings to prevent cracks from earth pressure.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏊</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'تقوية المسابح' : 'Pool Reinforcement' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'تقوية جدران وأرضيات المسابح لمنع التشققات بسبب التغيرات الحرارية.' : 'Reinforcing pool walls and floors to prevent cracks from thermal changes.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏭</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'تقوية الصناعية' : 'Industrial Reinforcement' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'تقوية الأرضيات والجدران الصناعية لتحمل الأحمال الثقيلة والاستخدام المكثف.' : 'Reinforcing industrial floors and walls to handle heavy loads and intensive use.' ?>
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Installation Process -->
<section class="section-padding container" aria-labelledby="fiberglass-process">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'عملية التنفيذ' : 'Installation Process' ?></span>
    <h2 id="fiberglass-process" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'عملية تنفيذ عزل الشبك فايبر جلاس' : 'Fiberglass Mesh Installation Process' ?></h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-top: 2rem;">
      <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
        <div style="width: 60px; height: 60px; background: var(--gold-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">1</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'التفتيش والتقييم' : 'Inspection & Assessment' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'فحص شامل للسطح وتحديد نوع الشبك المناسب وطريقة التركيب المثلى.' : 'Comprehensive surface inspection to determine appropriate mesh type and optimal installation method.' ?>
        </p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
        <div style="width: 60px; height: 60px; background: var(--gold-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">2</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'إعداد السطح' : 'Surface Preparation' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'تنظيف السطح وإصلاح التلفيات وإزالة العوائق لضمان الالتصاق الجيد.' : 'Surface cleaning, damage repair, and obstacle removal to ensure good adhesion.' ?>
        </p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
        <div style="width: 60px; height: 60px; background: var(--gold-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">3</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'تطبيق المادة الربط' : 'Adhesive Application' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'تطبيق طبقة من مادة الربط لتركيب الشبك الفايبر جلاس بشكل آمن.' : 'Applying a layer of adhesive material to securely install fiberglass mesh.' ?>
        </p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
        <div style="width: 60px; height: 60px; background: var(--gold-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">4</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'تركيب الشبك' : 'Mesh Installation' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'تركيب الشبك الفايبر جلاس بنظام محكم مع تداخل 10 سم بين القطع.' : 'Installing fiberglass mesh with tight system and 10 cm overlap between pieces.' ?>
        </p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
        <div style="width: 60px; height: 60px; background: var(--gold-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">5</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'تطبيق العزل' : 'Waterproofing Application' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'تطبيق طبقات العزل المائي بالدمج مع الشبك للحصول على حماية شاملة.' : 'Applying waterproofing layers integrated with mesh for comprehensive protection.' ?>
        </p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
        <div style="width: 60px; height: 60px; background: var(--gold-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">6</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'المعاينة النهائية' : 'Final Inspection' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'المعاينة النهائية للتأكد من التركيب الصحيح والتصاق والتماسك المطلوب.' : 'Final inspection to ensure correct installation, adhesion, and required cohesion.' ?>
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Why Choose Al Sawy -->
<section class="section-padding" style="background: var(--bg-secondary);" aria-labelledby="why-al-sawy-fiberglass">
  <div class="container">
    <div class="reveal-slide-up">
      <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'لماذا الصاوي' : 'Why Choose Al Sawy' ?></span>
      <h2 id="why-al-sawy-fiberglass" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'لماذا تختار عزلنا بالشبك فايبر جلاس' : 'Why Choose Our Fiberglass Mesh Waterproofing' ?></h2>
      
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 2rem;">
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🛡️</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'ضمان 10 سنوات' : '10-Year Warranty' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'نقدم ضماناً شاملاً على جميع أعمال الشبك الفايبر جلاس 10 سنوات، مما يضمن المتانة.' : 'We provide comprehensive warranty on all fiberglass mesh work for 10 years, ensuring durability.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏆</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'مواد عالمية' : 'Global Materials' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'نستخدم شبك فايبر جلاس معتمد من شركات عالمية مثل Saint-Gobain وOwens Corning.' : 'We use certified fiberglass mesh from global companies like Saint-Gobain and Owens Corning.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">👷</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'فريق متخصص' : 'Specialized Team' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'فريق عملنا مدرب على تقنيات الشبك الفايبر جلاس المتقدمة ويتمتع بخبرة واسعة.' : 'Our team is trained on advanced fiberglass mesh techniques and has extensive experience.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🔧</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'تنفيذ دقيق' : 'Precise Execution' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'نهتم بالتفاصيل الدقيقة في التركيب لضمان الأداء الأمثل ومنع الشقوق.' : 'We pay attention to precise installation details to ensure optimal performance and prevent cracks.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">💰</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'أسعار تنافسية' : 'Competitive Pricing' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'نقدم أسعاراً تنافسية لشبك فايبر جلاس عالي الجودة مع ضمان الأداء.' : 'We offer competitive pricing for high-quality fiberglass mesh with performance guarantee.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🇪🇬</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'متخصصون في مصر' : 'Egypt Specialists' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'فهمنا المناخ المصرية والبناء المحلي يجعلنا الأنسب للحلول المخصصة.' : 'Our understanding of Egyptian climate and local construction makes us ideal for customized solutions.' ?>
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FAQ Section -->
<section class="section-padding container" aria-labelledby="fiberglass-faq">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'الأسئلة الشائعة' : 'FAQ' ?></span>
    <h2 id="fiberglass-faq" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'الأسئلة الشائعة عن عزل الشبك فايبر جلاس' : 'Frequently Asked Questions About Fiberglass Mesh Waterproofing' ?></h2>
    
    <div style="max-width: 850px; margin-top: 2rem;">
      <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
        <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'هل الشبك الفايبر جلاس يمنع الشقوق تماماً؟' : 'Does fiberglass mesh prevent cracks completely?' ?></summary>
        <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'الشبك الفايبر جلاس يقلل بشكل كبير من الشقوق ويمتص الإجهاد الحراري والميكانيكي، لكنه لا يمنعها تماماً. مع التركيب الصحيح، يمكن تقليل الشقوق بنسبة 80-90%.' : 'Fiberglass mesh significantly reduces cracks and absorbs thermal and mechanical stress, but does not prevent them completely. With proper installation, cracks can be reduced by 80-90%.' ?>
        </p>
      </details>
      
      <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
        <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'كم يكلف عزل الشبك فايبر جلاس؟' : 'How much does fiberglass mesh waterproofing cost?' ?></summary>
        <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'التكلفة تعتمد على نوع الشبك والمساحة ونوع العزل المائي. الأسعار تتراوح من 30-80 جنيه للمتر المربع للشبك فقط. احصل على عرض سعر مجاني.' : 'Cost depends on mesh type, area, and waterproofing type. Prices range from 30-80 EGP per square meter for mesh only. Get a free quote.' ?>
        </p>
      </details>
      
      <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
        <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'هل يمكن استخدامه مع جميع أنواع العزل؟' : 'Can it be used with all waterproofing types?' ?></summary>
        <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'نعم، يمكن دمج الشبك الفايبر جلاس مع معظم أنواع العزل المائي والحراري بما في ذلك الأسفلت، البولي يوريثان، والإسمنت المعدل.' : 'Yes, fiberglass mesh can be integrated with most waterproofing and thermal insulation types including bitumen, polyurethane, and modified cement.' ?>
        </p>
      </details>
      
      <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
        <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'ما الفرق بين أنواع الشبك الفايبر جلاس؟' : 'What is the difference between fiberglass mesh types?' ?></summary>
        <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'الفرق في الوزن، حجم الفتحات، والمقاومة الكيميائية. الشبك الثقيل أقوى لكن أغلى، الشبك المقاوم للقلويات مناسب للإسمنت، والشبك المقاوم للحريق مناسب للمباني التجارية.' : 'Differences include weight, opening size, and chemical resistance. Heavy mesh is stronger but more expensive, alkali-resistant mesh suits cement, and fire-resistant mesh suits commercial buildings.' ?>
        </p>
      </details>
      
      <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
        <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'كم تدوم الشبك الفايبر جلاس؟' : 'How long does fiberglass mesh last?' ?></summary>
        <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'مع التركيب الصحيح والصيانة المناسبة، تدوم الشبك الفايبر جلاس طوال عمر العزل المائي، عادة 15-25 سنة. نقدم ضمان 10 سنوات.' : 'With proper installation and maintenance, fiberglass mesh lasts the waterproofing life, typically 15-25 years. We offer 10-year warranty.' ?>
        </p>
      </details>
      
      <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
        <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'هل مناسب للمناطق الساحلية؟' : 'Is it suitable for coastal areas?' ?></summary>
        <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'نعم، الشبك الفايبر جلاس المقاوم للملويات مثالي للمناطق الساحلية. نوصي باستخدام الشبك المقاوم للمواد الكيميائية والملويات.' : 'Yes, salt-resistant fiberglass mesh is ideal for coastal areas. We recommend using chemical and salt-resistant mesh.' ?>
        </p>
      </details>
      
      <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
        <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'هل تقدمون معاينة مجانية؟' : 'Do you offer free inspections?' ?></summary>
        <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'نعم، نقدم معاينة مجانية شاملة للمشاريع في المنصورة والدلتاوية. سيقوم مهندسنا بتقييم احتياجات الشبك الفايبر جلاس.' : 'Yes, we offer free comprehensive inspections for projects in Mansoura and the Delta region. Our engineers will assess fiberglass mesh needs.' ?>
        </p>
      </details>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="section-padding" style="background: linear-gradient(135deg, rgba(212,168,67,0.15), rgba(10,12,16,0.85)), url('https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;">
  <div class="container" style="text-align: center;">
    <h2 class="reveal-slide-up" style="margin-bottom: 1.5rem;"><?= Language::isRtl() ? 'هل تريد تقوية سطحك ومنع الشقوق؟ احصل على عزل الشبك فايبر جلاس!' : 'Want to Reinforce Your Surface and Prevent Cracks? Get Fiberglass Mesh Waterproofing!' ?></h2>
    <p class="reveal-slide-up" style="color: var(--text-secondary); font-size: 1.2rem; max-width: 600px; margin: 0 auto 2rem;">
      <?= Language::isRtl() ? 'احصل على معاينة مجانية من خبرائنا وتقييم شامل. فريقنا جاهز لتقوية سطحك مع الحفاظ على الأداء.' : 'Get a free inspection from our experts and comprehensive assessment. Our team is ready to reinforce your surface while maintaining performance.' ?>
    </p>
    <div class="reveal-slide-up" style="display: flex; gap: 1rem; flex-wrap: wrap; justify-content: center;">
      <a href="<?= View::url('contact') ?>" class="btn btn-gold" style="font-size: 1.1rem; padding: 1rem 2rem;"><?= Language::isRtl() ? 'احصل على معاينة مجانية' : 'Get Free Inspection' ?></a>
      <a href="https://wa.me/201558711004" onclick="return gtag_report_conversion('https://wa.me/201558711004')" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="font-size: 1.1rem; padding: 1rem 2rem;"><?= Language::isRtl() ? 'تواصل واتساب' : 'WhatsApp Us' ?></a>
      <a href="<?= View::url('projects') ?>" class="btn" style="font-size: 1.1rem; padding: 1rem 2rem; border: 1px solid var(--card-border); color: var(--text-secondary);"><?= Language::isRtl() ? 'شاهد مشاريعنا' : 'View Our Projects' ?></a>
    </div>
  </div>
</section>

<!-- Related Services -->
<section class="section-padding container" aria-labelledby="fiberglass-related">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'خدمات ذات صلة' : 'Related Services' ?></span>
    <h2 id="fiberglass-related" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'خدماتنا الأخرى' : 'Our Other Services' ?></h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 2rem;">
      <a href="<?= View::url('services/waterproofing') ?>" class="glass-card reveal-slide-up" style="padding: 2rem; text-decoration: none; color: inherit; transition: transform 0.3s ease;">
        <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">💧</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'العزل المائي' : 'Waterproofing' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'حلول عزل مائي شاملة لحماية من التسريبات' : 'Comprehensive waterproofing solutions to protect from leaks' ?>
        </p>
      </a>
      
      <a href="<?= View::url('services/thermal-insulation') ?>" class="glass-card reveal-slide-up" style="padding: 2rem; text-decoration: none; color: inherit; transition: transform 0.3s ease;">
        <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🌡️</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'العزل الحراري' : 'Thermal Insulation' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'حلول عزل حراري لتقليل استهلاك الكهرباء' : 'Thermal insulation solutions to reduce electricity consumption' ?>
        </p>
      </a>
      
      <a href="<?= View::url('services/transparent-wall-waterproofing') ?>" class="glass-card reveal-slide-up" style="padding: 2rem; text-decoration: none; color: inherit; transition: transform 0.3s ease;">
        <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏠</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'العزل الشفاف للحوائط' : 'Transparent Wall Waterproofing' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'عزل شفاف يحافظ على المظهر الجمالي' : 'Transparent insulation maintaining aesthetic appearance' ?>
        </p>
      </a>
      
      <a href="<?= View::url('services/roof-waterproofing') ?>" class="glass-card reveal-slide-up" style="padding: 2rem; text-decoration: none; color: inherit; transition: transform 0.3s ease;">
        <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏠</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'عزل الأسطح' : 'Roof Waterproofing' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'حماية شاملة للأسطح من التسريبات والأضرار' : 'Comprehensive roof protection from leaks and damage' ?>
        </p>
      </a>
      
      <a href="<?= View::url('services/leak-detection-repair') ?>" class="glass-card reveal-slide-up" style="padding: 2rem; text-decoration: none; color: inherit; transition: transform 0.3s ease;">
        <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🔍</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'كشف وإصلاح التسريبات' : 'Leak Detection & Repair' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'خدمات متقدمة لكشف وإصلاح التسريبات' : 'Advanced leak detection and repair services' ?>
        </p>
      </a>
    </div>
  </div>
</section>

<!-- Contact Section -->
<section class="section-padding container" aria-labelledby="fiberglass-contact">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'تواصل معنا' : 'Contact Us' ?></span>
    <h2 id="fiberglass-contact" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'احصل على استشارة مجانية اليوم' : 'Get Free Consultation Today' ?></h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 2rem;">
      <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
        <div style="font-size: 3rem; margin-bottom: 1rem;" aria-hidden="true">📞</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'اتصل بنا هاتفياً' : 'Call Us' ?></h3>
        <p style="color: var(--text-secondary); margin-bottom: 1rem;">01558711004 / 01001345291</p>
        <a href="tel:01558711004" onclick="return gtag_report_conversion('tel:01558711004')" class="btn btn-primary" style="width: 100%; text-align: center;"><?= Language::isRtl() ? 'اتصل الآن' : 'Call Now' ?></a>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
        <div style="font-size: 3rem; margin-bottom: 1rem;" aria-hidden="true">💬</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'واتساب' : 'WhatsApp' ?></h3>
        <p style="color: var(--text-secondary); margin-bottom: 1rem;"><?= Language::isRtl() ? 'استشعار سريع ومباشر' : 'Instant messaging' ?></p>
        <a href="https://wa.me/201558711004" target="_blank" rel="noopener noreferrer" class="btn btn-gold" style="width: 100%; text-align: center;"><?= Language::isRtl() ? 'واتساب الآن' : 'WhatsApp Now' ?></a>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
        <div style="font-size: 3rem; margin-bottom: 1rem;" aria-hidden="true">📍</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'زرونا' : 'Visit Us' ?></h3>
        <p style="color: var(--text-secondary); margin-bottom: 1rem;"><?= Language::isRtl() ? 'مدينة مبارك، المنصورة' : 'Mubarak City, Mansoura' ?></p>
        <a href="<?= View::url('contact') ?>" class="btn" style="width: 100%; text-align: center; border: 1px solid var(--card-border); color: var(--text-secondary);"><?= Language::isRtl() ? 'الحصول على الاتجاهات' : 'Get Directions' ?></a>
      </div>
    </div>
  </div>
</section>