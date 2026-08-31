<?php 
$title = Language::isRtl() ? 'خدمات كشف وإصلاح التسريبات | شركة الصاوي' : 'Leak Detection & Repair Services | Al Sawy Waterproofing';
$description = Language::isRtl() ? 'شركة الصاوي لكشف وإصلاح التسريبات في المنصورة، مصر. خدمات متقدمة لكشف التسريبات بمعدات حديثة وإصلاح فوري بضمان 10 سنوات.' : 'Al Sawy Waterproofing provides leak detection and repair services in Mansoura, Egypt. Advanced leak detection with modern equipment and immediate repair with 10-year warranty.';
?>
<?= View::breadcrumbs($breadcrumbs ?? []) ?>

<!-- Hero Section -->
<section style="padding: 8rem 0 4rem; background: linear-gradient(135deg, rgba(10,12,16,0.92), rgba(18,22,31,0.85)), url('https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;" aria-labelledby="leak-hero-title">
  <div class="container" style="text-align: center;">
    <span class="gold-text reveal-slide-up" style="font-weight: 700; text-transform: uppercase; letter-spacing: 2px;"><?= Language::isRtl() ? 'خدماتنا' : 'Our Services' ?></span>
    <h1 id="leak-hero-title" class="reveal-slide-up" style="margin-top: 0.5rem; font-size: clamp(2.5rem, 5vw, 4rem);"><?= Language::isRtl() ? 'كشف وإصلاح التسريبات' : 'Leak Detection & Repair' ?></h1>
    <p class="reveal-slide-up" style="color: var(--text-secondary); font-size: 1.2rem; max-width: 700px; margin: 1.5rem auto 0;">
      <?= Language::isRtl() ? 'خدمات متقدمة لكشف التسريبات بمعدات حديثة وإصلاح فوري للحد من الأضرار. خبرة 10+ سنوات في مصر بضمان 10 سنوات على الإصلاحات.' : 'Advanced leak detection services with modern equipment and immediate repair to minimize damage. 10+ years of experience in Egypt with 10-year warranty on repairs.' ?>
    </p>
    <div class="reveal-slide-up" style="display: flex; gap: 1rem; flex-wrap: wrap; justify-content: center; margin-top: 2rem;">
      <a href="<?= View::url('contact') ?>" class="btn btn-gold" style="font-size: 1.1rem; padding: 1rem 2rem;"><?= Language::isRtl() ? 'احصل على معاينة مجانية' : 'Get Free Inspection' ?></a>
      <a href="https://wa.me/201558711004" onclick="return gtag_report_conversion('https://wa.me/201558711004')" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="font-size: 1.1rem; padding: 1rem 2rem;"><?= Language::isRtl() ? 'تواصل واتساب' : 'WhatsApp Us' ?></a>
    </div>
  </div>
</section>

<!-- Statistics Section -->
<section class="section-padding container" style="text-align: center;" aria-labelledby="leak-stats-heading">
  <h2 id="leak-stats-heading" class="sr-only"><?= Language::isRtl() ? 'إحصائياتنا' : 'Our Statistics' ?></h2>
  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem;">
    <div class="glass-card reveal-scale" style="padding: 2rem;">
      <span class="stat-number"><span class="counter-value" data-target="300">0</span>+</span>
      <p style="color: var(--text-secondary); margin-top: 0.5rem;"><?= Language::isRtl() ? 'حالة تسرب محلولة' : 'Leaks Resolved' ?></p>
    </div>
    <div class="glass-card reveal-scale" style="padding: 2rem;">
      <span class="stat-number"><span class="counter-value" data-target="95">0</span>%</span>
      <p style="color: var(--text-secondary); margin-top: 0.5rem;"><?= Language::isRtl() ? 'دقة الكشف' : 'Detection Accuracy' ?></p>
    </div>
    <div class="glass-card reveal-scale" style="padding: 2rem;">
      <span class="stat-number"><span class="counter-value" data-target="10">0</span>+</span>
      <p style="color: var(--text-secondary); margin-top: 0.5rem;"><?= Language::isRtl() ? 'سنوات ضمان' : 'Years Warranty' ?></p>
    </div>
    <div class="glass-card reveal-scale" style="padding: 2rem;">
      <span class="stat-number"><span class="counter-value" data-target="24">0</span>/7</span>
      <p style="color: var(--text-secondary); margin-top: 0.5rem;"><?= Language::isRtl() ? 'خدمة طوارئ' : 'Emergency Service' ?></p>
    </div>
  </div>
</section>

<!-- What is Leak Detection -->
<section class="section-padding container" aria-labelledby="what-is-leak">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'ما هو كشف التسريبات' : 'What is Leak Detection' ?></span>
    <h2 id="what-is-leak" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'ما هو كشف وإصلاح التسريبات؟' : 'What is Leak Detection & Repair?' ?></h2>
    <div style="color: var(--text-secondary); line-height: 1.9; margin-top: 1.5rem; font-size: 1.05rem;">
      <p style="margin-bottom: 1rem;">
        <?= Language::isRtl() ? 'كشف التسريبات هو عملية تحديد موقع تسرب المياه باستخدام معدات متقدمة وتقنيات غير مدمرة. يشمل الكشف استخدام الأشعة تحت الحمراء، الكاميرات الحرارية، وأجهزة الاستماع الصوتي لتحديد مصدر التسرب بدقة.' : 'Leak detection is the process of locating water leaks using advanced equipment and non-destructive techniques. Detection includes using infrared, thermal cameras, and acoustic listening devices to accurately locate leak sources.' ?>
      </p>
      <p style="margin-bottom: 1rem;">
        <?= Language::isRtl() ? 'في المباني المصرية، يمكن أن تسبب التسريبات أضراراً جسيمة إذا لم تُعالج فوراً. التسريبات تؤدي إلى تآكل حديد التسليح، نمو العفن، وفقدان المياه، مما يكلف آلاف الجنيهات إذا تُرك دون معالجة.' : 'In Egyptian buildings, leaks can cause severe damage if not addressed immediately. Leaks lead to reinforcement corrosion, mold growth, and water loss, costing thousands of EGP if left untreated.' ?>
      </p>
      <p>
        <?= Language::isRtl() ? 'تقدم شركة الصاوي لكشف وإصلاح التسريبات حلولاً متكاملة تشمل: كشف تسريبات الأسطح، كشف تسريبات الحمامات، كشف تسريبات الأنابيب، كشف تسريبات القواعد، وإصلاح فوري للمشاكل المكتشفة.' : 'Al Sawy Waterproofing provides comprehensive leak detection and repair solutions including: roof leak detection, bathroom leak detection, pipe leak detection, foundation leak detection, and immediate repair of discovered problems.' ?>
      </p>
    </div>
  </div>
</section>

<!-- Detection Methods -->
<section class="section-padding" style="background: var(--bg-secondary);" aria-labelledby="detection-methods">
  <div class="container">
    <div class="reveal-slide-up">
      <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'طرق الكشف' : 'Detection Methods' ?></span>
      <h2 id="detection-methods" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'طرق كشف التسريبات المتقدمة' : 'Advanced Leak Detection Methods' ?></h2>
      
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2rem; margin-top: 2rem;">
        <!-- Thermal Imaging -->
        <article class="glass-card reveal-slide-up" style="padding: 2.5rem;">
          <div style="font-size: 3rem; margin-bottom: 1rem;" aria-hidden="true">🔥</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'التصوير الحراري' : 'Thermal Imaging' ?></h3>
          <p style="color: var(--text-secondary); margin-bottom: 1rem; line-height: 1.7;">
            <?= Language::isRtl() ? 'الكاميرات الحرارية تكشف الفروقات في درجات الحرارة التي تشير إلى التسريبات. غير مدمرة وسريعة.' : 'Thermal cameras detect temperature differences indicating leaks. Non-destructive and fast.' ?>
          </p>
          <ul style="color: var(--text-secondary); margin-top: 1rem; padding-left: 1.5rem;">
            <li><?= Language::isRtl() ? 'الدقة: عالية' : 'Accuracy: High' ?></li>
            <li><?= Language::isRtl() ? 'السرعة: سريع جداً' : 'Speed: Very fast' ?></li>
            <li><?= Language::isRtl() ? 'التدمير: بدون' : 'Damage: None' ?></li>
          </ul>
        </article>
        
        <!-- Acoustic Detection -->
        <article class="glass-card reveal-slide-up" style="padding: 2.5rem;">
          <div style="font-size: 3rem; margin-bottom: 1rem;" aria-hidden="true">🔊</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'الكشف الصوتي' : 'Acoustic Detection' ?></h3>
          <p style="color: var(--text-secondary); margin-bottom: 1rem; line-height: 1.7;">
            <?= Language::isRtl() ? 'أجهزة الاستماع الصوتي تكشف صوت تسرب المياه في الأنابيب والأنظمة المخفية.' : 'Acoustic listening devices detect water leak sounds in pipes and hidden systems.' ?>
          </p>
          <ul style="color: var(--text-secondary); margin-top: 1rem; padding-left: 1.5rem;">
            <li><?= Language::isRtl() ? 'الدقة: عالية جداً' : 'Accuracy: Very high' ?></li>
            <li><?= Language::isRtl() ? 'العمق: حتى 2 متر' : 'Depth: Up to 2 meters' ?></li>
            <li><?= Language::isRtl() ? 'المناسبة: الأنابيب' : 'Suitable: Pipes' ?></li>
          </ul>
        </article>
        
        <!-- Infrared Scanning -->
        <article class="glass-card reveal-slide-up" style="padding: 2.5rem;">
          <div style="font-size: 3rem; margin-bottom: 1rem;" aria-hidden="true">🌡️</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'المسح بالأشعة تحت الحمراء' : 'Infrared Scanning' ?></h3>
          <p style="color: var(--text-secondary); margin-bottom: 1rem; line-height: 1.7;">
            <?= Language::isRtl() ? 'الأشعة تحت الحمراء تكشف الرطوبة الخفية داخل الجدران والأسقف والأسطح.' : 'Infrared scanning detects hidden moisture within walls, ceilings, and roofs.' ?>
          </p>
          <ul style="color: var(--text-secondary); margin-top: 1rem; padding-left: 1.5rem;">
            <li><?= Language::isRtl() ? 'الدقة: عالية' : 'Accuracy: High' ?></li>
            <li><?= Language::isRtl() ? 'النطاق: واسع' : 'Range: Wide' ?></li>
            <li><?= Language::isRtl() ? 'المناسبة: الجدران والأسقف' : 'Suitable: Walls and ceilings' ?></li>
          </ul>
        </article>
        
        <!-- Moisture Meters -->
        <article class="glass-card reveal-slide-up" style="padding: 2.5rem;">
          <div style="font-size: 3rem; margin-bottom: 1rem;" aria-hidden="true">💧</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'أجهزة قياس الرطوبة' : 'Moisture Meters' ?></h3>
          <p style="color: var(--text-secondary); margin-bottom: 1rem; line-height: 1.7;">
            <?= Language::isRtl() ? 'أجهزة قياس الرطوبة تحدد نسبة الرطوبة في المواد وتحدد المناطق المشبعة بالماء.' : 'Moisture meters determine moisture content in materials and identify water-saturated areas.' ?>
          </p>
          <ul style="color: var(--text-secondary); margin-top: 1rem; padding-left: 1.5rem;">
            <li><?= Language::isRtl() ? 'الدقة: دقيق جداً' : 'Accuracy: Very precise' ?></li>
            <li><?= Language::isRtl() ? 'السهولة: سهل الاستخدام' : 'Ease: Easy to use' ?></li>
            <li><?= Language::isRtl() ? 'المناسبة: جميع المواد' : 'Suitable: All materials' ?></li>
          </ul>
        </article>
      </div>
    </div>
  </div>
</section>

<!-- Types of Leaks -->
<section class="section-padding container" aria-labelledby="leak-types">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'أنواع التسريبات' : 'Leak Types' ?></span>
    <h2 id="leak-types" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'أنواع التسريبات التي نكشفها' : 'Types of Leaks We Detect' ?></h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 2rem;">
      <div class="glass-card reveal-slide-up" style="padding: 2rem;">
        <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏠</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'تسريبات الأسطح' : 'Roof Leaks' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'تسريبات من الأسطح المسطحة والمائلة نتيجة تلف العزل أو تلف المفصلات.' : 'Leaks from flat and sloped roofs due to waterproofing damage or joint deterioration.' ?>
        </p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem;">
        <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🚿</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'تسريبات الحمامات' : 'Bathroom Leaks' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'تسريبات من الحمامات والمطابخ نتيجة تلف الدهانات المائية أو التوصيلات.' : 'Leaks from bathrooms and kitchens due to waterproofing coating damage or connections.' ?>
        </p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem;">
        <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🔧</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'تسريبات الأنابيب' : 'Pipe Leaks' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'تسريبات من الأنابيب والتوصيلات الخفية داخل الجدران والأسقف.' : 'Leaks from pipes and hidden connections within walls and ceilings.' ?>
        </p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem;">
        <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏗️</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'تسريبات القواعد' : 'Foundation Leaks' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'تسريبات من القواعد والبدرومات نتيجة ضغط المياه الجوفية أو تلف العزل.' : 'Leaks from foundations and basements due to groundwater pressure or waterproofing damage.' ?>
        </p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem;">
        <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">💧</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'تسريبات الخزانات' : 'Water Tank Leaks' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'تسريبات من خزانات المياه نتيجة تلف الدهانات أو التآكل المعدني.' : 'Leaks from water tanks due to coating damage or metal corrosion.' ?>
        </p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem;">
        <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏢</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'تسريبات المباني التجارية' : 'Commercial Building Leaks' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'تسريبات معقدة في المباني التجارية متعددة الطوابق تتطلب معدات متخصصة.' : 'Complex leaks in multi-story commercial buildings requiring specialized equipment.' ?>
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Detection Process -->
<section class="section-padding" style="background: var(--bg-secondary);" aria-labelledby="detection-process">
  <div class="container">
    <div class="reveal-slide-up">
      <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'عملية الكشف' : 'Detection Process' ?></span>
      <h2 id="detection-process" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'عملية كشف التسريبات' : 'Leak Detection Process' ?></h2>
      
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-top: 2rem;">
        <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
          <div style="width: 60px; height: 60px; background: var(--gold-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">1</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'التفتيش الأولي' : 'Initial Inspection' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'فحص شامل للموقع وجمع معلومات عن المشكلة وتاريخ المبنى.' : 'Comprehensive site inspection gathering problem information and building history.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
          <div style="width: 60px; height: 60px; background: var(--gold-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">2</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'اختيار الطريقة المناسبة' : 'Method Selection' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'اختيار طريقة الكشف المناسبة حسب نوع المشكلة وموقع التسرب المتوقع.' : 'Selecting appropriate detection method based on problem type and expected leak location.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
          <div style="width: 60px; height: 60px; background: var(--gold-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">3</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'الكشف المتقدم' : 'Advanced Detection' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'استخدام المعدات المتقدمة للكشف عن مصدر التسرب بدقة عالية.' : 'Using advanced equipment to detect leak source with high accuracy.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
          <div style="width: 60px; height: 60px; background: var(--gold-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">4</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'تحديد الموقع' : 'Location Identification' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'تحديد دقيق لموقع التسرب وتوثيق الخريطة للموقع.' : 'Precise leak location identification and site mapping documentation.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
          <div style="width: 60px; height: 60px; background: var(--gold-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">5</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'توصية الإصلاح' : 'Repair Recommendation' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'تقديم توصية مفصلة لطريقة الإصلاح الأنسب والتكلفة المتوقعة.' : 'Providing detailed recommendation for optimal repair method and expected cost.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
          <div style="width: 60px; height: 60px; background: var(--gold-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">6</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'الإصلاح الفوري' : 'Immediate Repair' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'إصلاح فوري للتسرب لمنع المزيد من الأضرار.' : 'Immediate leak repair to prevent further damage.' ?>
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Why Choose Al Sawy -->
<section class="section-padding container" aria-labelledby="why-al-sawy-leak">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'لماذا الصاوي' : 'Why Choose Al Sawy' ?></span>
    <h2 id="why-al-sawy-leak" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'لماذا تختار خدمات كشف التسريبات من الصاوي' : 'Why Choose Our Leak Detection Services' ?></h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 2rem;">
      <div class="glass-card reveal-slide-up" style="padding: 2rem;">
        <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🛡️</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'ضمان 10 سنوات' : '10-Year Warranty' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'نقدم ضماناً شاملاً على جميع أعمال الإصلاح 10 سنوات، مما يضمن الأداء.' : 'We provide comprehensive warranty on all repair work for 10 years, ensuring performance.' ?>
        </p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem;">
        <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🔧</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'معدات متقدمة' : 'Advanced Equipment' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'نستخدم أحدث معدات الكشف الحراري والصوتي والأشعة تحت الحمراء.' : 'We use the latest thermal, acoustic, and infrared detection equipment.' ?>
        </p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem;">
        <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">👷</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'فريق خبراء' : 'Expert Team' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'فريق عملنا مدرب على أحدث تقنيات الكشف والإصلاح ويتمتع بخبرة واسعة.' : 'Our team is trained on the latest detection and repair techniques and has extensive experience.' ?>
        </p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem;">
        <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">⚡</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'خدمة طوارئ' : 'Emergency Service' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'نقدم خدمة طوارئ 24/7 للتسريبات الحرجة التي تتطلب تدخلاً فورياً.' : 'We offer 24/7 emergency service for critical leaks requiring immediate intervention.' ?>
        </p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem;">
        <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">💰</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'أسعار شفافة' : 'Transparent Pricing' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'نقدم أسعاراً شفافة مع شرح مفصل للتكاليف بدون مفاجآت.' : 'We offer transparent pricing with detailed cost explanation without surprises.' ?>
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
</section>

<!-- FAQ Section -->
<section class="section-padding" style="background: var(--bg-secondary);" aria-labelledby="leak-faq">
  <div class="container">
    <div class="reveal-slide-up">
      <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'الأسئلة الشائعة' : 'FAQ' ?></span>
      <h2 id="leak-faq" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'الأسئلة الشائعة عن كشف التسريبات' : 'Frequently Asked Questions About Leak Detection' ?></h2>
      
      <div style="max-width: 850px; margin-top: 2rem;">
        <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
          <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'كم يستغرق كشف التسريبات؟' : 'How long does leak detection take?' ?></summary>
          <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
            <?= Language::isRtl() ? 'يعتمد على حجم المشكلة ونوع الكشف المطلوب. عادةً ما يستغرق 1-4 ساعات للكشف، مع الإصلاح الفوري.' : 'Depends on problem size and detection type required. Usually takes 1-4 hours for detection, with immediate repair.' ?>
          </p>
        </details>
        
        <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
          <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'هل الكشف يسبب تدمير؟' : 'Does detection cause damage?' ?></summary>
          <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
            <?= Language::isRtl() ? 'لا، معظم طرق الكشف لدينا غير مدمرة. نستخدم التصوير الحراري والكشف الصوتي والأشعة تحت الحمراء.' : 'No, most of our detection methods are non-destructive. We use thermal imaging, acoustic detection, and infrared scanning.' ?>
          </p>
        </details>
        
        <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
          <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'ما الضمان على الإصلاحات؟' : 'What warranty do you offer on repairs?' ?></summary>
          <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
            <?= Language::isRtl() ? 'نقدم ضماناً شاملاً 10 سنوات على جميع أعمال الإصلاح، يغطي أي عيوب ناتجة عن الإصلاح.' : 'We offer comprehensive 10-year warranty on all repair work, covering any defects resulting from repair.' ?>
          </p>
        </details>
        
        <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
          <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'كم تكلفة كشف التسريبات؟' : 'How much does leak detection cost?' ?></summary>
          <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
            <?= Language::isRtl() ? 'التكلفة تعتمد على نوع الكشف والمساحة والتعقيد. الأسعار تبدأ من 500 جنيه للكشف البسيط. احصل على عرض سعر مجاني.' : 'Cost depends on detection type, area, and complexity. Prices start from 500 EGP for simple detection. Get a free quote.' ?>
          </p>
        </details>
        
        <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
          <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'هل تقدمون خدمة طوارئ؟' : 'Do you offer emergency service?' ?></summary>
          <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
            <?= Language::isRtl() ? 'نعم، نقدم خدمة طوارئ 24/7 للتسريبات الحرجة. اتصل بنا للحصول على تدخل فوري.' : 'Yes, we offer 24/7 emergency service for critical leaks. Contact us for immediate intervention.' ?>
          </p>
        </details>
        
        <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
          <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'هل تقدمون معاينة مجانية؟' : 'Do you offer free inspections?' ?></summary>
          <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
            <?= Language::isRtl() ? 'نعم، نقدم معاينة مجانية أولية للتقييم الأساسي. الكشف المتقدم يكلف رسوم اعتمد على التعقيد.' : 'Yes, we offer free initial inspection for basic assessment. Advanced detection incurs fees based on complexity.' ?>
          </p>
        </details>
      </div>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="section-padding" style="background: linear-gradient(135deg, rgba(212,168,67,0.15), rgba(10,12,16,0.85)), url('https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;">
  <div class="container" style="text-align: center;">
    <h2 class="reveal-slide-up" style="margin-bottom: 1.5rem;"><?= Language::isRtl() ? 'هل لديك تسرب؟ احصل على كشف وإصلاح فوري!' : 'Have a Leak? Get Immediate Detection & Repair!' ?></h2>
    <p class="reveal-slide-up" style="color: var(--text-secondary); font-size: 1.2rem; max-width: 600px; margin: 0 auto 2rem;">
      <?= Language::isRtl() ? 'احصل على معاينة مجانية من خبرائنا وتقييم شامل. فريقنا جاهز لحل مشكلتك فوراً.' : 'Get a free inspection from our experts and comprehensive assessment. Our team is ready to solve your problem immediately.' ?>
    </p>
    <div class="reveal-slide-up" style="display: flex; gap: 1rem; flex-wrap: wrap; justify-content: center;">
      <a href="<?= View::url('contact') ?>" class="btn btn-gold" style="font-size: 1.1rem; padding: 1rem 2rem;"><?= Language::isRtl() ? 'احصل على معاينة مجانية' : 'Get Free Inspection' ?></a>
      <a href="https://wa.me/201558711004" onclick="return gtag_report_conversion('https://wa.me/201558711004')" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="font-size: 1.1rem; padding: 1rem 2rem;"><?= Language::isRtl() ? 'تواصل واتساب' : 'WhatsApp Us' ?></a>
      <a href="tel:01558711004" onclick="return gtag_report_conversion('tel:01558711004')" class="btn" style="font-size: 1.1rem; padding: 1rem 2rem; border: 1px solid var(--card-border); color: var(--text-secondary);"><?= Language::isRtl() ? 'اتصل طوارئ' : 'Emergency Call' ?></a>
    </div>
  </div>
</section>

<!-- Related Services -->
<section class="section-padding container" aria-labelledby="leak-related">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'خدمات ذات صلة' : 'Related Services' ?></span>
    <h2 id="leak-related" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'خدماتنا الأخرى' : 'Our Other Services' ?></h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 2rem;">
      <a href="<?= View::url('services/waterproofing') ?>" class="glass-card reveal-slide-up" style="padding: 2rem; text-decoration: none; color: inherit; transition: transform 0.3s ease;">
        <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">💧</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'العزل المائي' : 'Waterproofing' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'حلول عزل مائي شاملة لحماية من التسريبات' : 'Comprehensive waterproofing solutions to protect from leaks' ?>
        </p>
      </a>
      
      <a href="<?= View::url('services/roof-waterproofing') ?>" class="glass-card reveal-slide-up" style="padding: 2rem; text-decoration: none; color: inherit; transition: transform 0.3s ease;">
        <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏠</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'عزل الأسطح' : 'Roof Waterproofing' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'حماية شاملة للأسطح من التسريبات والأضرار' : 'Comprehensive roof protection from leaks and damage' ?>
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
    </div>
  </div>
</section>

<!-- Contact Section -->
<section class="section-padding container" aria-labelledby="leak-contact">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'تواصل معنا' : 'Contact Us' ?></span>
    <h2 id="leak-contact" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'احصل على استشارة مجانية اليوم' : 'Get Free Consultation Today' ?></h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 2rem;">
      <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
        <div style="font-size: 3rem; margin-bottom: 1rem;" aria-hidden="true">📞</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'اتصل بنا هاتفياً' : 'Call Us' ?></h3>
        <p style="color: var(--text-secondary); margin-bottom: 1rem;">01558711004 / 01001345291</p>
        <a href="tel:01558711004" class="btn btn-primary" style="width: 100%; text-align: center;"><?= Language::isRtl() ? 'اتصل الآن' : 'Call Now' ?></a>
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