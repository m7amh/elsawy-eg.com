<?php 
$title = Language::isRtl() ? 'خدمات عزل الأسطح الاحترافية | شركة الصاوي' : 'Professional Roof Waterproofing Services | Al Sawy Waterproofing';
$description = Language::isRtl() ? 'شركة الصاوي لعزل الأسطح في المنصورة، مصر. عزل أسطح احترافي بضمان 10 سنوات. حلول عزل مائي وحراري للأسطح المسطحة والمائلة.' : 'Al Sawy Waterproofing provides professional roof waterproofing services in Mansoura, Egypt. Expert roof waterproofing with 10-year warranty. Waterproofing and thermal insulation solutions for flat and sloped roofs.';
?>
<?= View::breadcrumbs($breadcrumbs ?? []) ?>

<!-- Hero Section -->
<section style="padding: 8rem 0 4rem; background: linear-gradient(135deg, rgba(10,12,16,0.92), rgba(18,22,31,0.85)), url('https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;" aria-labelledby="roof-hero-title">
  <div class="container" style="text-align: center;">
    <span class="gold-text reveal-slide-up" style="font-weight: 700; text-transform: uppercase; letter-spacing: 2px;"><?= Language::isRtl() ? 'خدماتنا' : 'Our Services' ?></span>
    <h1 id="roof-hero-title" class="reveal-slide-up" style="margin-top: 0.5rem; font-size: clamp(2.5rem, 5vw, 4rem);"><?= Language::isRtl() ? 'عزل الأسطح الاحترافي' : 'Professional Roof Waterproofing' ?></h1>
    <p class="reveal-slide-up" style="color: var(--text-secondary); font-size: 1.2rem; max-width: 700px; margin: 1.5rem auto 0;">
      <?= Language::isRtl() ? 'حلول عزل أسطح شاملة ومضمونة لحماية منشأتك من تسريبات الأمطار والأضرار المناخية. خبرة 10+ سنوات في مصر بضمان يصل إلى 10 سنوات.' : 'Comprehensive and guaranteed roof waterproofing solutions to protect your property from rain leaks and climate damage. 10+ years of experience in Egypt with up to 10-year warranty.' ?>
    </p>
    <div class="reveal-slide-up" style="display: flex; gap: 1rem; flex-wrap: wrap; justify-content: center; margin-top: 2rem;">
      <a href="<?= View::url('contact') ?>" class="btn btn-gold" style="font-size: 1.1rem; padding: 1rem 2rem;"><?= Language::isRtl() ? 'احصل على معاينة مجانية' : 'Get Free Inspection' ?></a>
      <a href="https://wa.me/201558711004" onclick="return gtag_report_conversion('https://wa.me/201558711004')" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="font-size: 1.1rem; padding: 1rem 2rem;"><?= Language::isRtl() ? 'تواصل واتساب' : 'WhatsApp Us' ?></a>
    </div>
  </div>
</section>

<!-- Statistics Section -->
<section class="section-padding container" style="text-align: center;" aria-labelledby="roof-stats-heading">
  <h2 id="roof-stats-heading" class="sr-only"><?= Language::isRtl() ? 'إحصائياتنا' : 'Our Statistics' ?></h2>
  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem;">
    <div class="glass-card reveal-scale" style="padding: 2rem;">
      <span class="stat-number"><span class="counter-value" data-target="700">0</span>+</span>
      <p style="color: var(--text-secondary); margin-top: 0.5rem;"><?= Language::isRtl() ? 'مشروع عزل أسطح' : 'Roof Projects' ?></p>
    </div>
    <div class="glass-card reveal-scale" style="padding: 2rem;">
      <span class="stat-number"><span class="counter-value" data-target="10">0</span>+</span>
      <p style="color: var(--text-secondary); margin-top: 0.5rem;"><?= Language::isRtl() ? 'سنوات ضمان' : 'Years Warranty' ?></p>
    </div>
    <div class="glass-card reveal-scale" style="padding: 2rem;">
      <span class="stat-number"><span class="counter-value" data-target="100">0</span>%</span>
      <p style="color: var(--text-secondary); margin-top: 0.5rem;"><?= Language::isRtl() ? 'نسبة النجاح' : 'Success Rate' ?></p>
    </div>
    <div class="glass-card reveal-scale" style="padding: 2rem;">
      <span class="stat-number"><span class="counter-value" data-target="24">0</span>/7</span>
      <p style="color: var(--text-secondary); margin-top: 0.5rem;"><?= Language::isRtl() ? 'دعم فني' : 'Support Available' ?></p>
    </div>
  </div>
</section>

<!-- What is Roof Waterproofing -->
<section class="section-padding container" aria-labelledby="what-is-roof">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'ما هو عزل الأسطح' : 'What is Roof Waterproofing' ?></span>
    <h2 id="what-is-roof" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'ما هو عزل الأسطح؟' : 'What is Roof Waterproofing?' ?></h2>
    <div style="color: var(--text-secondary); line-height: 1.9; margin-top: 1.5rem; font-size: 1.05rem;">
      <p style="margin-bottom: 1rem;">
        <?= Language::isRtl() ? 'عزل الأسطح هو عملية إنشاء حاجز مانع لتسرب المياه على الأسطح المسطحة والمائلة، مما يحمي المبنى من تسريبات الأمطار والأضرار المناخية. يختلف عن السقف التقليدي الذي يوفر الحماية فقط من الظروف الجوية العادية.' : 'Roof waterproofing is the process of creating a water barrier on flat and sloped roofs, protecting the building from rain leaks and climate damage. It differs from traditional roofing that only provides protection from normal weather conditions.' ?>
      </p>
      <p style="margin-bottom: 1rem;">
        <?= Language::isRtl() ? 'في المناخ المصرية، حيث تسقط الأمطار بشكل مكثف أحياناً وتصل درجات الحرارة إلى 40°C في الصيف، يصبح عزل الأسطح ضرورة حماية. الأسطح تتعرض لأشعة الشمس الحارقة، الرياح القوية، والرطوبة المتغيرة، مما يتطلب مواد وتقنيات متخصصة.' : 'In the Egyptian climate, where rain sometimes falls intensely and temperatures reach 40°C in summer, roof waterproofing becomes essential protection. Roofs are exposed to scorching sun, strong winds, and variable humidity, requiring specialized materials and techniques.' ?>
      </p>
      <p>
        <?= Language::isRtl() ? 'تقدم شركة الصاوي لعزل الأسطح حلولاً شاملة تشمل: عزل الأسطح المسطحة، عزل الأسطح المائلة، عزل الأسقف المعلقة، عزل المصاعد، والدمج مع العزل الحراري. نستخدم أحدث المواد والتقنيات المعتمدة دولياً لضمان الأداء العالي الجودة.' : 'Al Sawy Waterproofing provides comprehensive roof solutions including: flat roof waterproofing, sloped roof waterproofing, suspended ceiling waterproofing, elevator waterproofing, and integration with thermal insulation. We use the latest internationally certified materials and techniques to ensure high-quality performance.' ?>
      </p>
    </div>
  </div>
</section>

<!-- Types of Roof Waterproofing -->
<section class="section-padding" style="background: var(--bg-secondary);" aria-labelledby="roof-types">
  <div class="container">
    <div class="reveal-slide-up">
      <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'أنظمة العزل' : 'Waterproofing Systems' ?></span>
      <h2 id="roof-types" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'أنظمة عزل الأسطح' : 'Types of Roof Waterproofing Systems' ?></h2>
      
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2rem; margin-top: 2rem;">
        <!-- Modified Bitumen -->
        <article class="glass-card reveal-slide-up" style="padding: 2.5rem;">
          <div style="font-size: 3rem; margin-bottom: 1rem;" aria-hidden="true">🏗️</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'الأسفلت المعدل' : 'Modified Bitumen' ?></h3>
          <p style="color: var(--text-secondary); margin-bottom: 1rem; line-height: 1.7;">
            <?= Language::isRtl() ? 'أغشية الأسفلت المعدل ببوليمرات (APP أو SBS) مثالية للأسطح المسطحة. توفر مقاومة ممتازة للأشعة فوق البنفسجية والحرارة.' : 'Polymer-modified bitumen membranes (APP or SBS) ideal for flat roofs. Provide excellent UV and heat resistance.' ?>
          </p>
          <ul style="color: var(--text-secondary); margin-top: 1rem; padding-left: 1.5rem;">
            <li><?= Language::isRtl() ? 'عمر افتراضي: 15-20 سنة' : 'Service life: 15-20 years' ?></li>
            <li><?= Language::isRtl() ? 'مناسب: الأسطح المسطحة' : 'Suitable: Flat roofs' ?></li>
            <li><?= Language::isRtl() ? 'المقاومة: عالية للأشعة' : 'Resistance: High UV' ?></li>
          </ul>
        </article>
        
        <!-- PVC Membranes -->
        <article class="glass-card reveal-slide-up" style="padding: 2.5rem;">
          <div style="font-size: 3rem; margin-bottom: 1rem;" aria-hidden="true">🧱</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'أغشية PVC' : 'PVC Membranes' ?></h3>
          <p style="color: var(--text-secondary); margin-bottom: 1rem; line-height: 1.7;">
            <?= Language::isRtl() ? 'أغشية أحادية الطبقة من كلوريد الفينيل كلوريد توفر مقاومة كيميائية ممتازة ومرونة جيدة. مثالية للأسطح المعقدة.' : 'Single-ply polyvinyl chloride membranes offering excellent chemical resistance and good flexibility. Ideal for complex roofs.' ?>
          </p>
          <ul style="color: var(--text-secondary); margin-top: 1rem; padding-left: 1.5rem;">
            <li><?= Language::isRtl() ? 'عمر افتراضي: 20-25 سنة' : 'Service life: 20-25 years' ?></li>
            <li><?= Language::isRtl() ? 'مناسب: الأسطح المعقدة' : 'Suitable: Complex roofs' ?></li>
            <li><?= Language::isRtl() ? 'المقاومة: كيميائية ممتازة' : 'Resistance: Excellent chemical' ?></li>
          </ul>
        </article>
        
        <!-- Polyurethane Coatings -->
        <article class="glass-card reveal-slide-up" style="padding: 2.5rem;">
          <div style="font-size: 3rem; margin-bottom: 1rem;" aria-hidden="true">🎨</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'طلاء البولي يوريثان' : 'Polyurethane Coatings' ?></h3>
          <p style="color: var(--text-secondary); margin-bottom: 1rem; line-height: 1.7;">
            <?= Language::isRtl() ? 'أنظمة طلاء سائلة تشكل غشاءً مرناً بدون فواصل. مثالية للأسطح الشكلية والترميم.' : 'Liquid-applied systems forming flexible seamless membranes. Ideal for shaped roofs and restoration.' ?>
          </p>
          <ul style="color: var(--text-secondary); margin-top: 1rem; padding-left: 1.5rem;">
            <li><?= Language::isRtl() ? 'عمر افتراضي: 15-20 سنة' : 'Service life: 15-20 years' ?></li>
            <li><?= Language::isRtl() ? 'مناسب: الأسطح الشكلية' : 'Suitable: Shaped roofs' ?></li>
            <li><?= Language::isRtl() ? 'التطبيق: بدون فواصل' : 'Application: Seamless' ?></li>
          </ul>
        </article>
        
        <!-- Thermal Insulation Combined -->
        <article class="glass-card reveal-slide-up" style="padding: 2.5rem;">
          <div style="font-size: 3rem; margin-bottom: 1rem;" aria-hidden="true">🌡️</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'عزل حراري مدمج' : 'Combined Thermal Insulation' ?></h3>
          <p style="color: var(--text-secondary); margin-bottom: 1rem; line-height: 1.7;">
            <?= Language::isRtl() ? 'دمج العزل المائي مع العزل الحراري للحصول على حماية شاملة وتوفير الطاقة. مثالي للمناخ الحار.' : 'Combining waterproofing with thermal insulation for comprehensive protection and energy savings. Ideal for hot climate.' ?>
          </p>
          <ul style="color: var(--text-secondary); margin-top: 1rem; padding-left: 1.5rem;">
            <li><?= Language::isRtl() ? 'توفير: 30-50% كهرباء' : 'Savings: 30-50% electricity' ?></li>
            <li><?= Language::isRtl() ? 'مناسب: المناخ الحار' : 'Suitable: Hot climate' ?></li>
            <li><?= Language::isRtl() ? 'الفائدة: حماية شاملة' : 'Benefit: Comprehensive protection' ?></li>
          </ul>
        </article>
      </div>
    </div>
  </div>
</section>

<!-- Roof Types -->
<section class="section-padding container" aria-labelledby="roof-applications">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'أنواع الأسطح' : 'Roof Types' ?></span>
    <h2 id="roof-applications" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'أنواع الأسطح التي نعزلها' : 'Types of Roofs We Waterproof' ?></h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 2rem;">
      <div class="glass-card reveal-slide-up" style="padding: 2rem;">
        <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏠</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'الأسطح المسطحة' : 'Flat Roofs' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'أكثر أنواع الأسطح شيوعاً في مصر. نستخدم أغشية الأسفلت المعدل أو PVC مع نظام تصريف مناسب.' : 'Most common roof type in Egypt. We use modified bitumen or PVC membranes with proper drainage system.' ?>
        </p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem;">
        <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏔️</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'الأسطح المائلة' : 'Sloped Roofs' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'الأسطح المائلة تتطلب أنظمة خاصة للتصريف. نستخدم أغشية TPO أو طلاءات البولي يوريثان.' : 'Sloped roofs require special drainage systems. We use TPO membranes or polyurethane coatings.' ?>
        </p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem;">
        <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏢</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'الأسقف المعلقة' : 'Suspended Ceilings' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'حماية الأسقف المعلقة من التسريبات وتقليل انتقال الحرارة بين الطوابق.' : 'Protecting suspended ceilings from leaks and reducing heat transfer between floors.' ?>
        </p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem;">
        <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🚀</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'المصاعد' : 'Elevator Shafts' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'عزل بئر المصعد لمنع تسرب المياه والضوضاء بين الطوابق. ضروري للبنايات متعددة الطوابق.' : 'Waterproofing elevator shafts to prevent water and noise transfer between floors. Essential for multi-story buildings.' ?>
        </p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem;">
        <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏪</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'الأسطح التجارية' : 'Commercial Roofs' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'أنظمة متقدمة للأسطح التجارية مع متانة عالية لتحمل الحركة والأحمال الثقيلة.' : 'Advanced systems for commercial roofs with high durability to handle movement and heavy loads.' ?>
        </p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem;">
        <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏡</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'الأسطح السكنية' : 'Residential Roofs' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'حلول اقتصادية وفعالة للأسطح السكنية مع ضمان طويل الأمد وأداء عالي.' : 'Economical and effective solutions for residential roofs with long-term warranty and high performance.' ?>
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Installation Process -->
<section class="section-padding" style="background: var(--bg-secondary);" aria-labelledby="roof-process">
  <div class="container">
    <div class="reveal-slide-up">
      <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'عملية التنفيذ' : 'Installation Process' ?></span>
      <h2 id="roof-process" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'عملية تنفيذ عزل الأسطح' : 'Roof Waterproofing Installation Process' ?></h2>
      
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-top: 2rem;">
        <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
          <div style="width: 60px; height: 60px; background: var(--gold-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">1</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'التفتيش والتقييم' : 'Inspection & Assessment' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'فحص شامل للسطح وتحديد المشاكل والمسارات والتصريف.' : 'Comprehensive roof inspection to identify problems, slopes, and drainage.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
          <div style="width: 60px; height: 60px; background: var(--gold-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">2</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'إعداد السطح' : 'Surface Preparation' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'تنظيف السطح وإصلاح التلفيات وإزالة المواد القديمة.' : 'Surface cleaning, damage repair, and removal of old materials.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
          <div style="width: 60px; height: 60px; background: var(--gold-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">3</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'إصلاح التصريف' : 'Drainage Repair' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'إصلاح أو إنشاء نظام تصريف مناسب لتجنب تراكم المياه.' : 'Repairing or creating proper drainage system to avoid water accumulation.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
          <div style="width: 60px; height: 60px; background: var(--gold-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">4</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'تطبيق البرايمر' : 'Primer Application' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'تطبيق مادة البرايمر لتحسين الالتصاق والمتانة.' : 'Applying primer material to enhance adhesion and durability.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
          <div style="width: 60px; height: 60px; background: var(--gold-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">5</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'تطبيق الغشاء' : 'Membrane Installation' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'تطبيق نظام العزل المائي المختار مع معالجة التفاصيل.' : 'Installing selected waterproofing system with proper detailing.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
          <div style="width: 60px; height: 60px; background: var(--gold-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">6</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'المعاينة النهائية' : 'Final Inspection' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'المعاينة النهائية والاختبار للتأكد من عدم وجود تسريبات.' : 'Final inspection and testing to ensure no leaks.' ?>
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Benefits Section -->
<section class="section-padding container" aria-labelledby="roof-benefits">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'المميزات' : 'Benefits' ?></span>
    <h2 id="roof-benefits" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'مميزات عزل الأسطح من الصاوي' : 'Why Choose Our Roof Waterproofing' ?></h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 2rem;">
      <div class="glass-card reveal-slide-up" style="padding: 2rem;">
        <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🛡️</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'ضمان حتى 10 سنوات' : 'Up to 10-Year Warranty' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'نقدم ضماناً شاملاً على جميع أعمال عزل الأسطح حتى 10 سنوات، مما يضمن راحة بالك.' : 'We provide comprehensive warranty on all roof waterproofing work up to 10 years, ensuring complete peace of mind.' ?>
        </p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem;">
        <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏆</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'مواد معتمدة عالمية' : 'Certified Materials' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'نستخدم مواد عزل معتمدة من شركات عالمية مثل Sika وFosroc وMBT.' : 'We use certified waterproofing materials from global companies like Sika, Fosroc, and MBT.' ?>
        </p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem;">
        <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">👷</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'فريق خبراء متخصص' : 'Expert Team' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'فريق عملنا مدرب على أحدث تقنيات عزل الأسطح ويتمتع بخبرة 10+ سنوات.' : 'Our team is trained on the latest roof waterproofing techniques and has 10+ years of experience.' ?>
        </p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem;">
        <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">⚡</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'تنفيذ سريع' : 'Fast Execution' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'نلتزم بإنجاز المشاريع في الوقت المحدد مع الحفاظ على أعلى معايير الجودة.' : 'We commit to completing projects within the specified timeline while maintaining the highest quality standards.' ?>
        </p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem;">
        <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">💰</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'أسعار تنافسية' : 'Competitive Pricing' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'نقدم أسعاراً تنافسية دون التضحية على الجودة. احصل على عرض سعر مجاني شفاف.' : 'We offer competitive pricing without compromising quality. Get a transparent free quote.' ?>
        </p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem;">
        <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">📍</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'خدمة في جميع محافظات مصر' : 'Egypt-Wide Service' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'نخدم جميع محافظات جمهورية مصر العربية مع التركيز على المنصورة والدلتا.' : 'We serve all governorates of the Arab Republic of Egypt with focus on Mansoura and the Delta region.' ?>
        </p>
      </div>
    </div>
  </div>
</section>

<!-- FAQ Section -->
<section class="section-padding" style="background: var(--bg-secondary);" aria-labelledby="roof-faq">
  <div class="container">
    <div class="reveal-slide-up">
      <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'الأسئلة الشائعة' : 'FAQ' ?></span>
      <h2 id="roof-faq" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'الأسئلة الشائعة عن عزل الأسطح' : 'Frequently Asked Questions About Roof Waterproofing' ?></h2>
      
      <div style="max-width: 850px; margin-top: 2rem;">
        <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
          <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'كم يستغرق عزل السطح؟' : 'How long does roof waterproofing take?' ?></summary>
          <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
            <?= Language::isRtl() ? 'يعتمد على حجم السطح ونوع النظام. عزل السطح مساحة 100 متر يستغرق 2-4 أيام. المشاريع الكبيرة قد تستغرق أسبوعين.' : 'Depends on roof size and system type. Roof waterproofing for 100 square meters takes 2-4 days. Large projects may take weeks.' ?>
          </p>
        </details>
        
        <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
          <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'ما هو الضمان الذي تقدمونه؟' : 'What warranty do you offer?' ?></summary>
          <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
            <?= Language::isRtl() ? 'نقدم ضماناً شاملاً حتى 10 سنوات على جميع أعمال عزل الأسطح، حسب نوع النظام.' : 'We offer comprehensive warranty up to 10 years on all roof waterproofing work, depending on system type.' ?>
          </p>
        </details>
        
        <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
          <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'هل يمكن عزل الأسطح في الشتاء؟' : 'Can waterproofing be applied in winter?' ?></summary>
          <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
            <?= Language::isRtl() ? 'نعم، لكن يتطلب ذلك مواد خاصة وإجراءات حماية إضافية. نفضل العمل في الربيع والخريف لظروف مثالية.' : 'Yes, but requires special materials and additional protection procedures. We prefer working in spring and autumn for ideal conditions.' ?>
          </p>
        </details>
        
        <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
          <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'ما هو أفضل نظام للأسطح المسطحة؟' : 'What is the best system for flat roofs?' ?></summary>
          <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
            <?= Language::isRtl() ? 'للأسطح المسطحة في المناخ المصرية، نوصي بأغشية الأسفلت المعدل أو PVC مع حماية أشعة فوق البنفسجية.' : 'For flat roofs in Egyptian climate, we recommend modified bitumen or PVC membranes with UV protection.' ?>
          </p>
        </details>
        
        <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
          <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'كم تكلفة عزل السطح؟' : 'How much does roof waterproofing cost?' ?></summary>
          <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
            <?= Language::isRtl() ? 'السعر يعتمد على المساحة ونوع النظام والحالة الحالية. الأسعار تتراوح من 250-600 جنيه للمتر المربع.' : 'Cost depends on area, system type, and current condition. Prices range from 250-600 EGP per square meter.' ?>
          </p>
        </details>
        
        <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
          <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'هل تقدمون معاينة مجانية؟' : 'Do you offer free inspections?' ?></summary>
          <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
            <?= Language::isRtl() ? 'نعم، نقدم معاينة مجانية شاملة للمشاريع في المنصورة والدلتاوية. سيقوم مهندسنا بتقييم السطح.' : 'Yes, we offer free comprehensive inspections for projects in Mansoura and the Delta region. Our engineers will assess the roof.' ?>
          </p>
        </details>
      </div>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="section-padding" style="background: linear-gradient(135deg, rgba(212,168,67,0.15), rgba(10,12,16,0.85)), url('https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;">
  <div class="container" style="text-align: center;">
    <h2 class="reveal-slide-up" style="margin-bottom: 1.5rem;"><?= Language::isRtl() ? 'هل لديك تسرب في السطح؟ احصل على حلول احترافية!' : 'Have a Roof Leak? Get Professional Solutions!' ?></h2>
    <p class="reveal-slide-up" style="color: var(--text-secondary); font-size: 1.2rem; max-width: 600px; margin: 0 auto 2rem;">
      <?= Language::isRtl() ? 'احصل على معاينة مجانية من خبرائنا وتقييم شامل لمشروعك. فريقنا جاهز لحماية سطحك.' : 'Get a free inspection from our experts and comprehensive project assessment. Our team is ready to protect your roof.' ?>
    </p>
    <div class="reveal-slide-up" style="display: flex; gap: 1rem; flex-wrap: wrap; justify-content: center;">
      <a href="<?= View::url('contact') ?>" class="btn btn-gold" style="font-size: 1.1rem; padding: 1rem 2rem;"><?= Language::isRtl() ? 'احصل على معاينة مجانية' : 'Get Free Inspection' ?></a>
      <a href="https://wa.me/201558711004" onclick="return gtag_report_conversion('https://wa.me/201558711004')" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="font-size: 1.1rem; padding: 1rem 2rem;"><?= Language::isRtl() ? 'تواصل واتساب' : 'WhatsApp Us' ?></a>
      <a href="<?= View::url('projects') ?>" class="btn" style="font-size: 1.1rem; padding: 1rem 2rem; border: 1px solid var(--card-border); color: var(--text-secondary);"><?= Language::isRtl() ? 'شاهد مشاريعنا' : 'View Our Projects' ?></a>
    </div>
  </div>
</section>

<!-- Related Services -->
<section class="section-padding container" aria-labelledby="roof-related">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'خدمات ذات صلة' : 'Related Services' ?></span>
    <h2 id="roof-related" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'خدماتنا الأخرى' : 'Our Other Services' ?></h2>
    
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
      
      <a href="<?= View::url('services/fiberglass-mesh-waterproofing') ?>" class="glass-card reveal-slide-up" style="padding: 2rem; text-decoration: none; color: inherit; transition: transform 0.3s ease;">
        <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🧱</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'عزل بالشبك فايبر جلاس' : 'Fiberglass Mesh Waterproofing' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'تقوية إضافية للأسطح بشبك فايبر جلاس' : 'Additional surface reinforcement with fiberglass mesh' ?>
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
<section class="section-padding container" aria-labelledby="roof-contact">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'تواصل معنا' : 'Contact Us' ?></span>
    <h2 id="roof-contact" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'احصل على استشارة مجانية اليوم' : 'Get Free Consultation Today' ?></h2>
    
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