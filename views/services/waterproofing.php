<?php 
$title = Language::isRtl() ? 'خدمات العزل المائي الاحترافية | شركة الصاوي' : 'Professional Waterproofing Services | Al Sawy Waterproofing';
$description = Language::isRtl() ? 'شركة الصاوي للعزل المائي في المنصورة، مصر. خبرة 10+ سنوات في عزل الأسطح، القواعد، الحمامات، والمباني بضمان 10 سنوات. حلول عزل مائي شاملة لجميع أنواع المباني.' : 'Al Sawy Waterproofing provides professional waterproofing services in Mansoura, Egypt. 10+ years of expertise in roof, foundation, bathroom, and building waterproofing with 10-year warranty. Comprehensive waterproofing solutions for all building types.';
?>
<?= View::breadcrumbs($breadcrumbs ?? []) ?>

<!-- Hero Section -->
<section style="padding: 8rem 0 4rem; background: linear-gradient(135deg, rgba(10,12,16,0.92), rgba(18,22,31,0.85)), url('https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;" aria-labelledby="waterproofing-hero-title">
  <div class="container" style="text-align: center;">
    <span class="gold-text reveal-slide-up" style="font-weight: 700; text-transform: uppercase; letter-spacing: 2px;"><?= Language::isRtl() ? 'خدماتنا' : 'Our Services' ?></span>
    <h1 id="waterproofing-hero-title" class="reveal-slide-up" style="margin-top: 0.5rem; font-size: clamp(2.5rem, 5vw, 4rem);"><?= Language::isRtl() ? 'العزل المائي الاحترافي' : 'Professional Waterproofing' ?></h1>
    <p class="reveal-slide-up" style="color: var(--text-secondary); font-size: 1.2rem; max-width: 700px; margin: 1.5rem auto 0;">
      <?= Language::isRtl() ? 'حلول عزل مائي شاملة ومضمونة لحماية منشأتك من التسريبات والمشاكل المائية. خبرة 10+ سنوات في مصر بضمان يصل إلى 10 سنوات.' : 'Comprehensive waterproofing solutions guaranteed to protect your property from leaks and water damage. 10+ years of experience in Egypt with up to 10-year warranty.' ?>
    </p>
    <div class="reveal-slide-up" style="display: flex; gap: 1rem; flex-wrap: wrap; justify-content: center; margin-top: 2rem;">
      <a href="<?= View::url('contact') ?>" class="btn btn-gold" style="font-size: 1.1rem; padding: 1rem 2rem;"><?= Language::isRtl() ? 'احصل على معاينة مجانية' : 'Get Free Inspection' ?></a>
      <a href="https://wa.me/201558711004" onclick="return gtag_report_conversion('https://wa.me/201558711004')" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="font-size: 1.1rem; padding: 1rem 2rem;"><?= Language::isRtl() ? 'تواصل واتساب' : 'WhatsApp Us' ?></a>
    </div>
  </div>
</section>

<!-- Statistics Section -->
<section class="section-padding container" style="text-align: center;" aria-labelledby="stats-heading">
  <h2 id="stats-heading" class="sr-only"><?= Language::isRtl() ? 'إحصائياتنا' : 'Our Statistics' ?></h2>
  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem;">
    <div class="glass-card reveal-scale" style="padding: 2rem;">
      <span class="stat-number"><span class="counter-value" data-target="1000">0</span>+</span>
      <p style="color: var(--text-secondary); margin-top: 0.5rem;"><?= Language::isRtl() ? 'مشروع عزل مائي' : 'Waterproofing Projects' ?></p>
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

<!-- What is Waterproofing -->
<section class="section-padding container" aria-labelledby="what-is-waterproofing">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'ما هو العزل المائي' : 'What is Waterproofing' ?></span>
    <h2 id="what-is-waterproofing" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'ما هو العزل المائي؟' : 'What is Waterproofing?' ?></h2>
    <div style="color: var(--text-secondary); line-height: 1.9; margin-top: 1.5rem; font-size: 1.05rem;">
      <p style="margin-bottom: 1rem;">
        <?= Language::isRtl() ? 'العزل المائي هو عملية إنشاء حاجز مانع لتسرب المياه في الخرسانة والمباني والأسطح. يختلف عن مقاومة الماء، التي تقلل فقط من مرور الماء، حيث أن العزل المائي يجب أن يقاوم الضغط الهيدروستاتي ويمنع الماء من المرور تحت أي ظرف.' : 'Waterproofing is the process of creating a barrier to prevent water penetration in concrete, buildings, and roofs. Unlike water resistance, which only slows water passage, waterproofing must withstand hydrostatic pressure and prevent water from passing under any conditions.' ?>
      </p>
      <p style="margin-bottom: 1rem;">
        <?= Language::isRtl() ? 'في المناخ المصرية، حيث تتعرض المباني لدرجات حرارة عالية ورطوبة متغيرة، يصبح العزل المائي ضرورة حماية. تتسبب الرطوبة والتسريبات في تآكل حديد التسليح وتدهور الخرسانة، مما يؤدي إلى مشاكل هيكلية خطيرة.' : 'In the Egyptian climate, where buildings are exposed to high temperatures and variable humidity, waterproofing becomes essential protection. Moisture and infiltration cause reinforcement corrosion and concrete deterioration, leading to serious structural problems.' ?>
      </p>
      <p>
        <?= Language::isRtl() ? 'تقدم شركة الصاوي للعزل المائي حلولاً شاملة تشمل: عزل الأسطح، عزل القواعد، عزل الحمامات والمطابخ، عزل الأساسات، وعزل الخزانات. نستخدم أحدث المواد والتقنيات المعتمدة دولياً لضمان أداء عالي الجودة وفعالية طويلة الأمد.' : 'Al Sawy Waterproofing provides comprehensive solutions including: roof waterproofing, foundation waterproofing, bathroom and kitchen waterproofing, basement waterproofing, and tank waterproofing. We use the latest internationally certified materials and techniques to ensure high performance and long-term effectiveness.' ?>
      </p>
    </div>
  </div>
</section>

<!-- Engineering Principles -->
<section class="section-padding" style="background: var(--bg-secondary);" aria-labelledby="engineering-principles">
  <div class="container">
    <div class="reveal-slide-up">
      <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'المبادئ الهندسية' : 'Engineering Principles' ?></span>
      <h2 id="engineering-principles" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'المبادئ الهندسية للعزل المائي' : 'Engineering Principles of Waterproofing' ?></h2>
      <div style="color: var(--text-secondary); line-height: 1.9; margin-top: 1.5rem; font-size: 1.05rem;">
        <p style="margin-bottom: 1rem;">
          <?= Language::isRtl() ? 'يعتم العزل المائي الفعال على مبادئ هندسية دقيقة تضمن الأداء الأمثل على المدى الطويل. يجب أن يتحمل نظام العزل الحركة الهيكلية، التوسع الحراري، والتغيرات البيئية دون أن يفقد قدرته على منع تسرب المياه.' : 'Effective waterproofing is based on precise engineering principles that ensure optimal performance over the long term. The waterproofing system must withstand structural movement, thermal expansion, and environmental changes without losing its ability to prevent water infiltration.' ?>
        </p>
        
        <h3 style="margin-top: 2rem;"><?= Language::isRtl() ? 'الضغط الهيدروستاتي' : 'Hydrostatic Pressure' ?></h3>
        <p style="margin-bottom: 1rem;">
          <?= Language::isRtl() ? 'الضغط الهيدروستاتي هو الضغط الذي تمارسه المياه على الأسطح بسبب وزنها. يزداد هذا الضغط بمقدار 0.43 باوند لكل قدم من عمق الماء. للأسفل من مستوى سطح الأرض، يجب أن يتحمل نظام العزل ضغطاً يصل إلى 4.3 باوند أو أكثر.' : 'Hydrostatic pressure is the pressure exerted by water on surfaces due to its weight. This pressure increases by approximately 0.43 psi per foot of water depth. Below grade, waterproofing systems must withstand pressures exceeding 4.3 psi.' ?>
        </p>
        
        <h3 style="margin-top: 2rem;"><?= Language::isRtl() ? 'انتقال البخار المائي' : 'Water Vapor Transmission' ?></h3>
        <p style="margin-bottom: 1rem;">
          <?= Language::isRtl() ? 'يجب أن يعالج العزل المائي انتقال بخار الماء أيضاً لمنع تكثف الرطوبة داخل تجميعات الجدر. في المناخ المصرية، حيث يمكن أن تصل فروقات درجات الحرارة بين الداخل والخارج إلى 20 درجة مئوية، يصبح التحكم في بخار الماء حاسماً.' : 'Waterproofing must also address water vapor transmission to prevent condensation within wall assemblies. In the Egyptian climate, where temperature differentials between interior and exterior can reach 20°C, vapor control becomes critical.' ?>
        </p>
        
        <h3 style="margin-top: 2rem;"><?= Language::isRtl() ? 'استيعاب الحركة الهيكلية' : 'Structural Movement Accommodation' ?></h3>
        <p>
          <?= Language::isRtl() ? 'تخضع المباني حركة مستمرة بسبب التوسع الحراري، الاستقرار، والأحمال الحية. يجب أن تتمتع مواد العزل بمرونة كافية لاستيعاب هذه الحركات دون تمزق. تتمتع الأغشية عالية الجودة بمرونة تصل إلى 200-400%.' : 'Buildings undergo continuous movement due to thermal expansion, settling, and live loads. Waterproofing materials must have sufficient flexibility to accommodate this movement without rupturing. High-quality membranes achieve elongation values of 200-400%.' ?>
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Types of Waterproofing -->
<section class="section-padding container" aria-labelledby="types-section">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'أنظمة العزل' : 'Waterproofing Types' ?></span>
    <h2 id="types-section" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'أنظمة العزل المائي' : 'Types of Waterproofing Systems' ?></h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2rem; margin-top: 2rem;">
      <!-- Modified Bitumen -->
      <article class="glass-card reveal-slide-up" style="padding: 2.5rem;">
        <div style="font-size: 3rem; margin-bottom: 1rem;" aria-hidden="true">🏗️</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'الأسفلت المعدل' : 'Modified Bitumen' ?></h3>
        <p style="color: var(--text-secondary); margin-bottom: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'أغشية الأسفلت المعدلة ببوليمرات (APP أو SBS) لتحسين المرونة ومقاومة درجات الحرارة. مثالية للأسطح والمباني تحت مستوى الأرض.' : 'Bitumen membranes modified with polymers (APP or SBS) to enhance flexibility and temperature resistance. Ideal for roofs and below-grade applications.' ?>
        </p>
        <ul style="color: var(--text-secondary); margin-top: 1rem; padding-left: 1.5rem;">
          <li><?= Language::isRtl() ? 'عمر افتراضي: 15-20 سنة' : 'Service life: 15-20 years' ?></li>
          <li><?= Language::isRtl() ? 'المرونة: 40-150%' : 'Elongation: 40-150%' ?></li>
          <li><?= Language::isRtl() ? 'السماكة: قليلة إلى متوسطة' : 'Cost: Low to medium' ?></li>
        </ul>
      </article>
      
      <!-- PVC Membranes -->
      <article class="glass-card reveal-slide-up" style="padding: 2.5rem;">
        <div style="font-size: 3rem; margin-bottom: 1rem;" aria-hidden="true">🧱</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'أغشية PVC' : 'PVC Membranes' ?></h3>
        <p style="color: var(--text-secondary); margin-bottom: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'أغشية أحادية الطبقة من كلوريد الفينيل كلوريد توفر مقاومة كيميائية ممتازة ومرونة جيدة في درجات الحرارة المنخفضة.' : 'Single-ply polyvinyl chloride membranes offering excellent chemical resistance and good flexibility at low temperatures.' ?>
        </p>
        <ul style="color: var(--text-secondary); margin-top: 1rem; padding-left: 1.5rem;">
          <li><?= Language::isRtl() ? 'عمر افتراضي: 20-25 سنة' : 'Service life: 20-25 years' ?></li>
          <li><?= Language::isRtl() ? 'المرونة: عالية' : 'Elongation: High' ?></li>
          <li><?= Language::isRtl() ? 'مقاومة الأشعة فوق البنفسجية: ممتازة' : 'UV resistance: Excellent' ?></li>
        </ul>
      </article>
      
      <!-- Polyurethane Coatings -->
      <article class="glass-card reveal-slide-up" style="padding: 2.5rem;">
        <div style="font-size: 3rem; margin-bottom: 1rem;" aria-hidden="true">🎨</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'طلاء البولي يوريثان' : 'Polyurethane Coatings' ?></h3>
        <p style="color: var(--text-secondary); margin-bottom: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'أنظمة طلاء سائلة تشكل غشاءً مرناً ومتاحاً بدون فواصل. مثالية للأسطح والشرفات والأسطح المعقدة.' : 'Liquid-applied systems forming flexible, seamless membranes. Ideal for roofs, balconies, and complex surfaces.' ?>
        </p>
        <ul style="color: var(--text-secondary); margin-top: 1rem; padding-left: 1.5rem;">
          <li><?= Language::isRtl() ? 'عمر افتراضي: 15-20 سنة' : 'Service life: 15-20 years' ?></li>
          <li><?= Language::isRtl() ? 'المرونة: عالية جداً' : 'Elongation: Very high' ?></li>
          <li><?= Language::isRtl() ? 'التطبيق: بدون فواصل' : 'Application: Seamless' ?></li>
        </ul>
      </article>
      
      <!-- Cementitious -->
      <article class="glass-card reveal-slide-up" style="padding: 2.5rem;">
        <div style="font-size: 3rem; margin-bottom: 1rem;" aria-hidden="true">🧱</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'الأنظمة الإسمنتية' : 'Cementitious Systems' ?></h3>
        <p style="color: var(--text-secondary); margin-bottom: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'طلاء الإسمنت المعدل بالبوليمرات تتحدد كيميائياً مع الخرسانة. مثالية للجوانب الإيجابية وقضية التسرب.' : 'Polymer-modified cement coatings that bond chemically with concrete. Ideal for positive-side applications and leak repairs.' ?>
        </p>
        <ul style="color: var(--text-secondary); margin-top: 1rem; padding-left: 1.5rem;">
          <li><?= Language::isRtl() ? 'عمر افتراضي: 10-15 سنة' : 'Service life: 10-15 years' ?></li>
          <li><?= Language::isRtl() ? 'الالتصاق بالخرسانة: ممتاز' : 'Adhesion: Excellent' ?></li>
          <li><?= Language::isRtl() ? 'التكلفة: منخفضة' : 'Cost: Low' ?></li>
        </ul>
      </article>
    </div>
  </div>
</section>

<!-- Applications -->
<section class="section-padding" style="background: var(--bg-secondary);" aria-labelledby="applications-section">
  <div class="container">
    <div class="reveal-slide-up">
      <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'التطبيقات' : 'Applications' ?></span>
      <h2 id="applications-section" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'تطبيقات العزل المائي' : 'Waterproofing Applications' ?></h2>
      
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 2rem;">
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏠</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'عزل الأسطح' : 'Roof Waterproofing' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'حماية الأسطح من تسرب مياه الأمطار والأضرار المناحية. مناسبة للأسطح المسطحة والمائلة.' : 'Protecting roofs from rainwater infiltration and environmental damage. Suitable for flat and sloped roofs.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏢</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'عزل القواعد والأساسات' : 'Foundation Waterproofing' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'حماية القواعد من المياه الجوفية وتراكم الرطوبة. ضروري للمباني ذات الطوابق السفلية.' : 'Protecting foundations from groundwater and moisture accumulation. Essential for buildings with basements.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🚿</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'عزل الحمامات والمطابخ' : 'Bathroom & Kitchen Waterproofing' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'حماية المناطق الرطبة من تسرب المياه ومنع نمو العفن. ضروري للسكن والمنشآت التجارية.' : 'Protecting wet areas from water leaks and preventing mold growth. Essential for residential and commercial properties.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏗️</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'عزل البدرومات' : 'Basement Waterproofing' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'حماية الأسفل من تسرب المياه والرطوبة. مع أنظمة تصريف متكاملة للمنشآت التجارية.' : 'Protecting basements from water infiltration and moisture. With integrated drainage systems for commercial properties.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">💧</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'عزل الخزانات' : 'Water Tank Waterproofing' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'حماية خزانات المياه من التسرب. مواد معتمدة للاستخدام مع مياه الشرب.' : 'Protecting water tanks from leakage. Certified materials for potable water contact.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏢</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'عزل مواقف السيارات' : 'Parking Garage Waterproofing' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'أنظمة مقاومة لحركة السيارات والمواد الكيميائية. مناسبة للجراجات ومواقف السيارات.' : 'Traffic-resistant systems for vehicle movement and chemical resistance. Suitable for garages and parking structures.' ?>
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Process Section -->
<section class="section-padding container" aria-labelledby="process-section">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'عملية التنفيذ' : 'Execution Process' ?></span>
    <h2 id="process-section" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'عملية تنفيذ العزل المائي' : 'Waterproofing Installation Process' ?></h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-top: 2rem;">
      <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
        <div style="width: 60px; height: 60px; background: var(--gold-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">1</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'التفتيش والتقييم' : 'Inspection & Assessment' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'فحص شامل للموقع وتحديد المشاكل المائية وحالة السطح.' : 'Comprehensive site inspection to identify water issues and surface condition.' ?>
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
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'تطبيق البرايمر' : 'Primer Application' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'تطبيق مادة البرايمر لتحسين الالتصاق والمتانة.' : 'Application of primer material to enhance adhesion and durability.' ?>
        </p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
        <div style="width: 60px; height: 60px; background: var(--gold-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">4</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'تطبيق غشاء العزل' : 'Membrane Installation' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'تطبيق نظام العزل المائي المختار وفقاً للمواصفات.' : 'Installation of selected waterproofing system according to specifications.' ?>
        </p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
        <div style="width: 60px; height: 60px; background: var(--gold-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">5</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'الفحص والاختبار' : 'Inspection & Testing' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'فحص شامل للتأكد من عدم وجود تسريبات واكتمال العزل.' : 'Comprehensive inspection to ensure no leaks and complete waterproofing.' ?>
        </p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
        <div style="width: 60px; height: 60px; background: var(--gold-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">6</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'المعاينة النهائية' : 'Final Inspection' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'المعاينة النهائية وتسليم العمل مع الضمان.' : 'Final inspection and project handover with warranty.' ?>
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Benefits Section -->
<section class="section-padding" style="background: var(--bg-secondary);" aria-labelledby="benefits-section">
  <div class="container">
    <div class="reveal-slide-up">
      <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'المميزات' : 'Benefits' ?></span>
      <h2 id="benefits-section" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'مميزات عزلنا المائي' : 'Why Choose Our Waterproofing' ?></h2>
      
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 2rem;">
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🛡️</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'ضمان حتى 10 سنوات' : 'Up to 10-Year Warranty' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'نقدم ضماناً شاملاً على جميع أعمال العزل المائي حتى 10 سنوات، مما يضمن راحة بالك وحماية طويلة الأمد.' : 'We provide comprehensive warranty on all waterproofing work up to 10 years, ensuring complete peace of mind and long-term protection.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏆</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'مواد معتمدة عالمية' : 'Certified Materials' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'نستخدم مواد عزل معتمدة من شركات عالمية مثل Sika وFosroc وMBT، مما يضمن الجودة والمتانة.' : 'We use certified waterproofing materials from global companies like Sika, Fosroc, and MBT, ensuring quality and durability.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">👷</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'فريق خبراء متخصص' : 'Expert Team' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'فريق عملنا مدرب على أحدث تقنيات العزل المائي ويتمتع بخبرة 10+ سنوات في المشاريع المصرية.' : 'Our team is trained on the latest waterproofing techniques and has 10+ years of experience in Egyptian projects.' ?>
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
  </div>
</section>

<!-- Common Problems & Solutions -->
<section class="section-padding container" aria-labelledby="problems-section">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'المشاكل والحلول' : 'Common Problems & Solutions' ?></span>
    <h2 id="problems-section" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'المشاكل الشائعة في العزل المائي وحلولنا' : 'Common Waterproofing Problems & Our Solutions' ?></h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 2rem; margin-top: 2rem;">
      <div class="glass-card reveal-slide-up" style="padding: 2rem;">
        <h3 style="margin-bottom: 1rem; color: var(--gold-accent);"><?= Language::isRtl() ? '❌ المشكلة' : '❌ Problem' ?></h3>
        <p style="color: var(--text-secondary); margin-bottom: 1rem;"><?= Language::isRtl() ? 'تسرب المياه من الأسطح أثناء الأمطار' : 'Water leakage from roofs during rainfall' ?></p>
        <h3 style="margin-bottom: 1rem; color: #22c55e;"><?= Language::isRtl() ? '✅ الحل' : '✅ Solution' ?></h3>
        <p style="color: var(--text-secondary);"><?= Language::isRtl() ? 'استخدام أغشية عالية الجودة مع معالجة التفاصيل والتصريف المناسب' : 'Using high-quality membranes with proper detailing and drainage' ?></p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem;">
        <h3 style="margin-bottom: 1rem; color: var(--gold-accent);"><?= Language::isRtl() ? '❌ المشكلة' : '❌ Problem' ?></h3>
        <p style="color: var(--text-secondary); margin-bottom: 1rem;"><?= Language::isRtl() ? 'تسرب الحمامات والحمامات الساخنة' : 'Bathroom and hot tub water leakage' ?></p>
        <h3 style="margin-bottom: 1rem; color: #22c55e;"><?= Language::isRtl() ? '✅ الحل' : '✅ Solution' ?></h3>
        <p style="color: var(--text-secondary);"><?= Language::isRtl() ? 'أنظمة عزل حمامات خاصة مقاومة للماء والرطوبة مع تزيين المناسب' : 'Specialized bathroom waterproofing systems resistant to water and humidity with proper tiling' ?></p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem;">
        <h3 style="margin-bottom: 1rem; color: var(--gold-accent);"><?= Language::isRtl() ? '❌ المشكلة' : '❌ Problem' ?></h3>
        <p style="color: var(--text-secondary); margin-bottom: 1rem;"><?= Language::isRtl() ? 'رطوبة القواعد والأساسات' : 'Foundation and basement moisture' ?></p>
        <h3 style="margin-bottom: 1rem; color: #22c55e;"><?= Language::isRtl() ? '✅ الحل' : '✅ Solution' ?></h3>
        <p style="color: var(--text-secondary);"><?= Language::isRtl() ? 'عزل خارجي مع نظام تصريف متكامل للقواعد' : 'Exterior waterproofing with integrated foundation drainage systems' ?></p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem;">
        <h3 style="margin-bottom: 1rem; color: var(--gold-accent);"><?= Language::isRtl() ? '❌ المشكلة' : '❌ Problem' ?></h3>
        <p style="color: var(--text-secondary); margin-bottom: 1rem;"><?= Language::isRtl() ? 'تآكل حديد التسليح بسبب الرطوبة' : 'Reinforcement corrosion due to moisture' ?></p>
        <h3 style="margin-bottom: 1rem; color: #22c55e;"><?= Language::isRtl() ? '✅ الحل' : '✅ Solution' ?></h3>
        <p style="color: var(--text-secondary);"><?= Language::isRtl() ? 'عزل فعال يمنع الرطوبة من الوصول إلى حديد التسليح' : 'Effective waterproofing preventing moisture from reaching reinforcement' ?></p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem;">
        <h3 style="margin-bottom: 1rem; color: var(--gold-accent);"><?= Language::isRtl() ? '❌ المشكلة' : '❌ Problem' ?></h3>
        <p style="color: var(--text-secondary); margin-bottom: 1rem;"><?= Language::isRtl() ? 'نمو العفن والفطريات بسبب الرطوبة' : 'Mold and fungus growth due to moisture' ?></p>
        <h3 style="margin-bottom: 1rem; color: #22c55e;"><?= Language::isRtl() ? '✅ الحل' : '✅ Solution' ?></h3>
        <p style="color: var(--text-secondary);"><?= Language::isRtl() ? 'عزل فعال يمنع الرطوبة مما يمنع نمو العفن' : 'Effective waterproofing preventing moisture, thereby inhibiting mold growth' ?></p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem;">
        <h3 style="margin-bottom: 1rem; color: var(--gold-accent);"><?= Language::isRtl() ? '❌ المشكلة' : '❌ Problem' ?></h3>
        <p style="color: var(--text-secondary); margin-bottom: 1rem;"><?= Language::isRtl() ? 'تسرب الخزانات وفقدان المياه' : 'Water tank leakage and water loss' ?></p>
        <h3 style="margin-bottom: 1rem; color: #22c55e;"><?= Language::isRtl() ? '✅ الحل' : '✅ Solution' ?></h3>
        <p style="color: var(--text-secondary);"><?= Language::isRtl() ? 'مواد معتمدة معتمدة الاستخدام مع مياه الشرب وضمان ضد التسرب' : 'NSF-certified materials for potable water contact with leakage prevention' ?></p>
      </div>
    </div>
  </div>
</section>

<!-- Materials Used -->
<section class="section-padding" style="background: var(--bg-secondary);" aria-labelledby="materials-section">
  <div class="container">
    <div class="reveal-slide-up">
      <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'المواد المستخدمة' : 'Materials Used' ?></span>
      <h2 id="materials-section" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'المواد المستخدمة في العزل المائي' : 'Waterproofing Materials We Use' ?></h2>
      
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 2rem;">
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <h3 style="margin-bottom: 1rem;">Sika</h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'مواد عزل سويسرية معتمدة عالمياً. تشمل أغشية الأسفلت المعدل، طلاء البولي يوريثان، والأنظمة الإسمنتية.' : 'Swiss waterproofing materials globally certified. Includes modified bitumen membranes, polyurethane coatings, and cementitious systems.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <h3 style="margin-bottom: 1rem;">Fosroc</h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'أغشية عزل فوسروك البريطانية عالية الجودة. تشمل TPO وPVC والمواد السائلة.' : 'British Fosroc high-quality waterproofing membranes. Includes TPO, PVC, and liquid-applied materials.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <h3 style="margin-bottom: 1rem;">MBT</h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'مواد عزل إيطالية منخفضة الأسعار مع أداء ممتاز. تشمل الأسفلت المعدل والإسمنت المعدل.' : 'Italian waterproofing materials with competitive pricing and excellent performance. Includes modified bitumen and cementitious products.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <h3 style="margin-bottom: 1rem;">BASF</h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRrl() ? 'أنظمة عزل باسف الألمانية معروفة عالمياً. تشمل المastersel وSealproof والتقنيات المتقدمة.' : 'German BASF waterproofing systems globally recognized. Includes Masterseal, Sealproof, and advanced technologies.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <h3 style="margin-bottom: 1rem;">Ceresit</h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'أغشية بنتونيت سويسرية للتعامل مع المياه الجوفية. مثالية للأساسات والبدرومات.' : 'Swiss Bentonite membranes for groundwater applications. Ideal for foundations and basements.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <h3 style="margin-bottom: 1rem;">GCP Applied Technologies</h3>
p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'مواد عزل GCP الكندية المبتكرة في أنظمة البناء الذكي. تشمل حلولاً مبتكرة للعزل والمقاومة.' : 'Canadian GCP materials specialized in smart building systems. Includes integrated waterproofing and protection solutions.' ?>
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Maintenance Tips -->
<section class="section-padding container" aria-labelledby="maintenance-section">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'الصيانة والصيانة' : 'Maintenance' ?></span>
    <h2 id="maintenance-section" style="margin-top: 0.5rem; <?= Language::isRtl() ? 'نصائح الصيانة للعزل المائي' : 'Waterproofing Maintenance Tips' ?></h2>
    
    <div style="color: var(--text-secondary); line-height: 1.9; margin-top: 1.5rem; font-size: 1.05rem;">
      <p style="margin-bottom: 1rem;">
        <?= Language::isRtl() ? 'للحفاظ على فعالية نظام العزل المائي، نوصي بالصيانة الدورية التالية:' : 'To maintain the effectiveness of your waterproofing system, we recommend the following regular maintenance:' ?>
      </p>
      
      <ul style="margin-top: 1rem; padding-left: 2rem;">
        <li style="margin-bottom: 1rem;"><strong><?= Language::isRtl() ? 'الفحص السنوي:' : 'Annual Inspection:' ?></strong> <?= Language::isRtl() => 'فحص سنوي شامل للأنظمة للكشف عن أي تلف أو تآكل.' : 'Comprehensive annual inspection of the system to identify any damage or deterioration.' ?></li>
        <li style="margin-bottom: 1rem;"><strong><?= Language::isRtl() ? 'تنظيف السطح:' : 'Surface Cleaning:' ?></strong> <?= Language::isRtl() => 'إزالة الحطام والأوراق من الأسطح والمواقف للحفاظ على التصريف السليم.' : 'Remove debris and leaves from roofs and surfaces to maintain proper drainage.' ?></li>
        <li style="margin-bottom: 1rem;"><strong><?= Language::isRtl() ? 'فحص التصريف:' : 'Drainage Inspection:' ?></strong> <?= Language::isIsRtl() => 'التأكد من أن أنظمة التصريف تعمل بشكل صحيح ولا يوجد انسداد.' : 'Ensure drainage systems function properly and are not clogged.' ?></li>
        <li style="margin-bottom: 1rem;"><strong><?= Language::isRtl() ? 'إصلاح التالفيات:' : 'Damage Repair:' : <?= Language::isRtl() => 'عالجة أي تلفات صغيرة فوراً لمنع تفاقم المشكلة.' : 'Address small damages immediately to prevent problem escalation.' ?></li>
        <li style="margin-bottom: 1rem;"><strong><?= Language::isRtl() ? 'فحص الشقوق:' : 'Crack Monitoring:' : ?></li> <?= Language::isRtl() => 'مراقبة أي شقوق في الخرسانة وإصلاحها قبل أن تتكبر.' : 'Monitor any cracks in concrete and repair them before they expand.' ?></li>
        <li style="margin-bottom: 1rem;"><strong><?= Language::isRtl() ? 'التهوية المناسبة:' : 'Proper Ventilation:' ?></strong> <?= Language::isRtl() => 'الحفاظ على تهوية مناسبة في الأماكن المغلقة للتحكم في الرطوبة.' : 'Maintain proper ventilation in enclosed areas to control humidity.' ?></li>
      </ul>
    </div>
  </div>
</section>

<!-- Egypt-Specific Recommendations -->
<section class="section-padding" style="background: var(--bg-secondary);" aria-labelledby="egypt-section">
  <div class="container">
    <div class="reveal-slide-up">
      <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'توصيات مصرية' : 'Egypt-Specific' ?></span>
      <h2 id="egypt-section" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'توصيات العزل المائي للمناخ المصرية' : 'Waterproofing Recommendations for Egyptian Climate' ?></h2>
      
      <div style="color: var(--text-secondary); line-height: 1.9; margin-top: 1.5rem; font-size: زل; 1.05rem;">
        <p style="margin-bottom: 1rem;">
          <?= Language::isRtl() ? 'بناءً على خبرتنا في السوق المصري، نوصي بالمواد والتقنيات التالية:' : 'Based on our experience in the Egyptian market, we recommend the following materials and techniques:' ?>
        </p>
        
        <h3 style="margin-top: 2rem;"><?= Language::isRtl() ? 'للأسطح المعرضة للشمس:' : 'For Sun-Exposed Roofs:' ?></h3>
        <p style="margin-bottom: 1rem;">
          <?= Language::isRtl() ? 'أغشية PVC أو TPO مع حماية أشعة فوق البنفسجية. هذه المواد تتحمل درجات الحرارة العالية المصرية وتوفر مقاومة ممتازة للأشعة فوق البنفسجية.' : 'PVC or TPO membranes with UV protection. These materials withstand Egypt's high temperatures and provide excellent UV resistance.' ?>
        </p>
        
        <h3 style="margin-top: 2rem;"><?= Language::isisRtl() ? 'للمناطق الساحلية:' : 'For Coastal Areas:' ?></h3>
        <p style="margin-bottom: 1rem;">
          <?= Language::isRtl() ? 'مواد مقاومة للملح ومتخصصة للبيئة البحرية. إضافة حماية إضافية ضد التآكل الكيميائي.' : 'Chemical-resistant materials specialized for marine environments. Additional protection against chemical degradation.' ?>
        </p>
        
        <h3 style="margin-top: 2rem;"><?= Language::isRtl() ? 'للمناطق الحضر:' : 'For Industrial Areas:' ?></h3>
 <p style="margin-bottom: 1rem;">
          <?= Language::isRtl() ? 'أنظمة مقاومة للتلوث ومواد عالية التحمل في ظروف صناعية صعبة.' : 'Pollution-resistant materials and high-performance systems for harsh industrial conditions.' ?>
        </p>
        
        <h3 style="margin-top: 2rem;"><?= Language::isRtl() ? 'للمناطق السكنية:' : 'For Residential Areas:' ?></h3>
        <p>
          <?= Language::isRtl() ? 'أنظمة غير سامة وآمنة مناسبة للسكن، مثل الأنظمة الإسمنتية مع تزيين مناسبة للحمامات.' : 'Non-toxic, safe materials suitable for residential use, such as cementitious systems with appropriate bathroom tiling.' ?>
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Cost Comparison Table -->
<section class="section-padding container" aria-labelledby="cost-table">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'مقارنة الأسعار' : 'Cost Comparison' ?></span>
    <h2 id="cost-table" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'مقارنة أسعار أنظمة العزل المائي' : 'Waterproofing System Cost Comparison' ?></h2>
    
    <div style="overflow-x: auto; margin-top: 2rem;">
      <table style="width: 100%; border-collapse: collapse; background: var(--card-bg); border-radius: var(--radius-md); overflow: hidden;">
        <thead>
          <tr style="background: var(--gold-accent); color: var(--black);">
            <th style="padding: 1rem; text-align: left;"><?= Language::isRtl() ? 'النظام' : 'System' ?></th>
            <th style="padding: 1rem; text-align: center;"><?= Language::isRtl() ? 'التكلفة (ج.م²)' : 'Cost (EGP/m²)' ?></th>
            <th style="padding: 1rem; text-align: center;"><?= Language::isRtl() ? 'العمر الافتراضي' : 'Lifespan' ?></th>
            <th style="padding: 1rem; text-align: center;"><?= Language::isRtl() ? 'الأداء في الحرارة' : 'Heat Performance' ?></th>
            <th style="padding: 1rem; text-align: center;"><?= Language::isRtl() ? 'سهولة التركيب' : 'Installation' ?></th>
          </tr>
        </thead>
        <tbody>
          <tr style="border-bottom: 1px solid var(--card-border);">
            <td style="padding: 1rem;"><?= Language::isRtl() ? 'الأسفلت المعدل' : 'Modified Bitumen' ?></td>
            <td style="padding: 1rem; text-align: center;">250-400</td>
            <td style="padding: 1rem; text-align: center;">15-20 <?= Language::isRtl() ? 'سنة' : 'years' ?></td>
            <td style="padding: 1rem; text-align: center;"><?= Language::isRtl() ? 'ممتاز' : 'Excellent' ?></td>
            <td style="padding: 1rem; text-align: center;"><?= Language::isRtl() ? 'متطلب مهارة' : 'Requires skill' ?></td>
          </tr>
          <tr style="border-bottom: 1px solid var(--card-border);">
            <td style="padding: 1rem;">PVC</td>
            <td style="padding: 1rem; text-align: center;">300-500</td>
            <td style="padding: 1rem; text-align: center;">20-25 <?= Language::isRtl() ? 'سنة' : 'years' ?></td>
            <td style="padding: 1rem; text-align: center;"><?= Language::isRtl() ? 'ممتاز' : 'Excellent' ?></td>
            <td style="padding: 1rem; text-align: center;"><?= Language::isRtl() ? 'متطلب مهارة' : 'Requires skill' ?></td>
          </tr>
          <tr style="border-bottom: 1px solid var(--card-border);">
            <td style="padding: 1rem;">TPO</td>
            <td style="padding: 1rem; text-align: center;">300-500</td>
            <td style="padding: 1rem; text-align: center;">20-25 <?= Language::isRtl() ? 'سنة' : 'years' ?></td>
            <td style="padding: 1rem; text-align: center;"><?= Language::isRtl() ? 'ممتاز' : 'Excellent' ?></td>
            <td style="padding: 1rem; text-align: center;"><?= Language::isRtl() ? 'متطلب مهارة' : 'Requires skill' ?></td>
          </tr>
          <tr style="border-bottom: 1px solid var(--card-border);">
            <td style="padding: 1rem;"><?= Language::isRtl() ? 'البولي يوريثان' : 'Polyurethane' ?></td>
            <td style="padding: 1rem; text-align: center;">400-600</td>
            <td style="padding: 1rem; text-align: center;">15-20 <?= Language::isRtl() ? 'سنة' : 'years' ?></td>
            <td style="padding: 1rem; text-align: center;"><?= Language::isRtl() ? 'جيد جداً' : 'Very Good' ?></td>
            <td style="padding: 1rem; text-align: center;"><?= Language::isRtl() ? 'سهل نسبياً' : 'Relatively easy' ?></td>
          </tr>
          <tr style="border-bottom: 1px solid var(--card-border);">
            <td style="padding: 1rem;"><?= Language::isRtl() ? 'الإسمنت المعدل' : 'Cementitious' ?></td>
            <td style="padding: 1rem; text-align: center;">100-250</td>
            <td style="padding: 1rem; text-align: center;">10-15 <?= Language::isRtl() ? 'سنة' : 'years' ?></td>
            <td style="padding: 1rem; text-align: center;"><?= Language::isRtl() ? 'متوسط' : 'Moderate' ?></td>
            <td style="padding: 1rem; text-align: center;"><?= Language::isRtl() ? 'سهل' : 'Easy' ?></td>
          </tr>
          <tr>
            <td style="padding: 1rem;">Bentonite</td>
            <td style="padding: 1rem; text-align: center;">350-550</td>
            <td style="padding: 1rem; text-align: center;">25+ <?= Language::isRtl() ? 'سنة' : 'years' ?></td>
            <td style="padding: 1rem; text-align: center;"><?= Language::isRtl() ? 'ممتاز' : 'Excellent' ?></td>
            <td style="padding: 1rem; text-align: center;"><?= Language::isRtl() ? 'سهل نسبياً' : 'Relatively easy' ?></td>
          </tr>
        </tbody>
      </table>
</div>
  </div>
</section>

<!-- FAQ Section -->
<section class="section-padding container" aria-labelledby="faq-section">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'الأسئلة الشائعة' : 'FAQ' ?></span>
    <h2 id="faq-section" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'الأسئلة الشائعة عن العزل المائي' : 'Frequently Asked Questions About Waterproofing' ?></h2>
    
    <div style="max-width: 850px; margin-top: 2rem;">
      <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
        <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'كم يستغرق تنفيذ العزل المائي؟' : 'How long does waterproofing installation take?' ?></summary>
        <p style="color: <var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'يعتمد وقت التنفيذ حسب حجم المشروع ونوع النظام. عادةً ما يستغرق عزل السطح من 2-5 أيام، بينما قد يستغرق عزل الحمامات 1-3 أيام. المشاريع الكبيرة قد تستغرق أسبوعين.' : 'Installation time depends on project size and system type. Roof waterproofing typically takes 2-5 days, while bathroom waterproofing may take 1-3 days. Large projects may take weeks.' ?>
        </p>
      </details>
      
      <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
        <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'ما هو الضمان الذي تقدمونه؟' : 'What warranty do you offer?' ?></summary>
        <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'نقدم ضماناً شاملاً حتى 10 سنوات على جميع أعمال العزل المائي، حسب نوع النظام والاستخدام. يغطي الضمان أي عيوب ناتجة عن عيوب التركيب.' : 'We offer comprehensive warranty up to 10 years on all waterproofing work, depending on system type and application. The warranty covers any defects resulting from installation workmanship.' ?>
        </p>
      </details>
      
      <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
        <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'هل يمكن عزل الأسطح في درجات الحرارة العالية؟' : 'Can waterproofing be applied in high temperatures?' ?></summary>
        <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'نعم، نستخدم مواد مصممة لدرجات الحرارة العالية مثل PVC وTPO التي تتحمل درجات حرارة تصل إلى 80°C. يمكننا أيضاً العمل في الصباح الباكر أو المساء في الشتاء الحار.' : 'Yes, we use high-temperature rated materials like PVC and TPO that can withstand temperatures up to 80°C. We can also work early morning or in the evening during hot weather.' ?>
        </p>
      </details>
      
      <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
        <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'هل يمكن عزل الأسطح من الداخل؟' : 'Can waterproofing be applied from the inside?' ?></summary>
        <p style="color: var(--text_secondary); margin-top: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'نعم، نقدم أنظمة عزل من الداخل باستخدام مواد كريستالية تخترق الشعيرات الدقيقة في الخرسانة. هذا مفيد عندما لا يمكن الوصول للسطح الخارجي.' : 'Yes, we offer interior waterproofing using crystalline materials that penetrate concrete capillaries. This is useful when exterior access is not possible.' ?>
        </p>
      </details>
      
      <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
        <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'ما هي المواد الأفضل للمناخ المصرية؟' : 'What materials are best for Egyptian climate?' ?></summary>
        <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'للأسطح المعرضة للشمس، نوصي بأغشية PVC أو TPO مع حماية أشعة. للمناطق الساحلية، نستخدم مواد مقاومة للملح. للمناطق الصناعية، نستخدم مواد مقاومة للتلوث.' : 'For sun-exposed roofs, we recommend PVC or TPO membranes with UV protection. For coastal areas, we use chemical-resistant materials. For industrial areas, we use pollution-resistant materials.' ?>
        </p>
      </details>
      
      <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
        <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'هل العزل المائي يحمي من العزل الحراري؟' : 'Does waterproofing provide thermal insulation?' ?></summary>
        <y style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'بعض أنظمة العزل توفر عزلاً حرارياً محدوداً، لكن للعزل الحراري الفعال ننصح باستخدام أنظمة مخصصة للعزل الحراري أو دمجها مع العزل المائي للحصول على حماية شاملة.' : 'Some waterproofing systems provide limited thermal insulation, but for effective thermal insulation, we recommend using dedicated thermal insulation systems or combining them with waterproofing for comprehensive protection.' ?>
        </p>
      </details>
      
      <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
        <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'ما هي علامات فشل العزل المائي؟' : 'What are the signs of waterproofing failure?' ?></summary>
        <p style="color: var(--ترعنsecondary); margin-top: 1rem; line-height: 1.7;">
          <?= Language::isRtl() => 'العلامات تشمل: بقع مائية على الأسقف، تلون غامق على الجدران، نمو العفن، روائح كريهة، وتقشر في الطلاء. إذا لاحظت أي من هذه العلامات، يجب معالجتها فوراً.' : 'Signs include: water stains on ceilings, dark patches on walls, mold growth, musty odors, and coating cracks. If you notice any of these signs, address them immediately.' ?>
        </p>
      </details>
      
      <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
        <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'هل تقدمون معاينة مجانية؟' : 'Do you offer free inspections?' ?></summary>
        <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'نعم، نقدم معاينة مجانية شاملة للمشاريع في المنصورة والدلتاوية. سيقوم مهندسنا بتقييم المشروع وتقديم توصية مفصلة شاملة.' : 'Yes, we offer free comprehensive inspections for projects in Mansoura and the Delta region. Our engineers will assess the project and provide detailed recommendations.' ?>
        </p>
      </details>
      
      <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
        <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'كم تكلفة العزل المائي؟' : 'How much does waterproofing cost?' ?></summary>
 <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
          <?= Language::isRtl() => 'السعر يعتم على حجم المشروع ونوع النظام والمواد المستخدمة. الأسعار تتراوح من 100-600 جنيه للمتر المربع. احصل على عرض سعر مجاني مخصص.' : 'Cost depends on project size, system type, and materials used. Prices range from 100-600 EGP per square meter. Get a customized free quote.' ?>
        </p>
      </details>
      
      <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
        <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'هل تنفونون عزل الخزانات؟' : 'Do you waterproof water tanks?' ?></summary>
        <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
          <?= Language::isRtl() => 'نعم، نستخدم مواد معتمدة للعزل الخزانات مقاومة للماء وصالحة للاستخدام مع مياه الشرب وفقاً لمعايير الصحة العامة.' : 'Yes, we use certified materials for tank waterproofing that are water-resistant and safe for potable water contact, complying with public health standards.' ?>
        </p>
      </details>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="section-padding" style="background: linear-gradient(135deg, rgba(212,168,67,0.15), rgba(10,12,16,0.85)), url('https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;">
  <div class="container" style="text-align: center;">
    <h2 class="reveal-slide-up" style="margin-bottom: 1.5rem;"><?= Language::isRtl() ? 'هل لديك مشكلة تسرب؟ احصل على حلول احترافية!' : 'Have a Water Leak? Get Professional Solutions!' ?></h2>
    <p class="reveal-slide-up" style="color: var(--text-secondary); font-size: 1.2rem; max-width: 600px; margin: 0 auto 2rem;">
      <?= Language::isRtl() => 'احصل على معاينة مجانية من خبرائنا وتقييم شامل لمشروعك. فريقنا جاه للمساعدة في حماية منشأتك.' : 'Get a free inspection from our experts and comprehensive project assessment. Our team is ready to help protect your property.' ?>
    </p>
    <div class="reveal-slide-up" style="display: flex; gap: 1rem; flex-wrap: wrap; justify-content: center;">
      <a href="<?= View::url('contact') ?>" class="btn btn-gold" style="font-size: 1.1rem; padding: 1rem 2rem;"><?= Language::isRtl() => 'احصل على معاينة مجانية' : 'Get Free Inspection' ?></a>
      <a href="https://wa.me/201558711004" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="font-size: 1.1rem; padding: 1rem 2rem;"><?= Language::isRtl() => 'تواصل واتساب' : 'WhatsApp Us' ?></a>
      <a href="<?= View::url('projects') ?>" class="btn" style="font-size: 1.1rem; padding: 1rem 2rem; border: 1px solid var(--card-border); color: var(--text-secondary);"><?= Language::isRtl() ? 'شاهد مشاريعنا' : 'View Our Projects' ?></a>
    </div>
  </div>
</section>

<!-- Related Services -->
<section class="section-padding container" aria-labelledby="related-services">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'خدمات ذات صلة' : 'Related Services' ?></span>
    <h2 id="related-services" style="margin-top: 0.5rem;"><?= Language::isisRtl() ? 'خدماتنا الأخرى' : 'Our Other Services' ?></h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 2rem;">
      <a href="<?= View::url('services/thermal-insulation') ?>" class="glass-card reveal-slide-up" style="padding: 2rem; text-decoration: none; color: inherit; transition: transform 0.3s ease;">
        <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🌡️</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'العزل الحراري' : 'Thermal Insulation' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'حلول عزل حراري متميزة لتقليل استهلاك الطاقة' : 'Premium thermal insulation solutions to reduce energy consumption' ?>
        </p>
      </a>
      
      <a href="<?= View::url('services/transparent-wall-waterproofing') ?>" class="glass-card reveal-slide-up" style="padding: 2rem; text-decoration: none; color: inherit; transition: transform 0.3s ease;">
        <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏠</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'العزل الشفاف للحوائط' : 'Transparent Wall Waterproofing' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() => 'عزل شفاف للحوائط يحافظ على المظهر الجمالي مع الحماية' : 'Transparent wall insulation maintains appearance while providing protection' ?>
        </p>
      </a>
      
      <a href="<?= View::url('services/fiberglass-mesh-waterproofing') ?>" class="glass-card reveal-slide-up" style="padding: 2rem; text-decoration: none; color: inherit; transition: transform 0.3s ease;">
        <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🧱</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'عزل بالشبك فايبر جلاس' : 'Fiberglass Mesh Waterproofing' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() => 'تقوية إضافية للأسطح مع شبك فايبر جلاس عالي الجودة' : 'Additional surface reinforcement with high-quality fiberglass mesh' ?>
        </p>
      </a>
      
      <a href="<?= View::url('services/roof-waterproofing') ?>" class="glass-card reveal-slide-up" style="padding: 2rem; text-decoration: none; color: inherit; transition: transform 0.3s ease;">
        <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏠</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'عزل الأسطح' : 'Roof Waterproofing' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1;">
          <?= Language::isRtl() => 'حماية شاملة للأسطح من التسريبات والأضرار المناخية' : 'Comprehensive roof protection from leaks and environmental damage' ?>
        </p>
      </a>
      
      <a href="<?= View::url('services/leak-detection-repair') ?>" class="glass-card reveal-slide-up" style="padding: 2rem; text-decoration: none; color: inherit; transition: transform 0.3s ease;">
        <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🔍</div>
        <h3 style="margin-bottom: 1rem"><?= Language::isRtl() ? 'كشف وإصلاح التسريبات' : 'Leak Detection & Repair' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRsl() => 'خدمات متقدمة لكشف وإصلاح التسريبات بمعدات حديثة' : 'Advanced leak detection and repair services with modern equipment' ?>
        </p>
      </a>
    </div>
  </div>
</section>

<!-- Contact Section -->
<section class="section-padding container" aria-labelledby="contact-cta">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'تواصل معنا' : 'Contact Us' ?></span>
    <h2 id="contact-cta" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'احصل على استشارة مجانية اليوم' : 'Get Free Consultation Today' ?></h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 2rem;">
      <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
        <div style="font-size: 3rem; margin-bottom: 1rem;" aria-hidden="true">📞</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'اتصل بنا هاتفياً' : 'Call Us' ?></h3>
        <p style="color: var(--text-secondary); margin-bottom: 1rem;">01558711004 / 01001345291</p>
        <a href="tel:01558711004" onclick="return gtag_report_conversion('tel:01558711004')" class="btn btn-primary" style="width: 100%; text-align: center;"><?= Language::isRtl() => 'اتصل الآن' : 'Call Now' ?></a>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
        <div style="font-size: 3rem; margin-bottom: 1rem;" aria-hidden="true">💬</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'واتساب' : 'WhatsApp' ?></h3>
        <p style="color: var(--text-secondary); margin-bottom: 1rem;"><?= Language::isRtl() => 'استشعار سريع ومباشر' : 'Instant messaging' ?></p>
        <a href="https://wa.me/201558711004" target="_blank" rel="noopener noreferrer" class="btn btn-gold" style="width: 100%; text-align: center;"><?= Language::isRtl() => 'واتساب الآن' : 'WhatsApp Now' ?></a>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
        <div style="font-size: 3rem; margin-bottom: 1rem;" aria-hidden="true">📍</div>
h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'زرونا' : 'Visit Us' ?></h3>
        <p style="color: var(--text-secondary); margin-bottom: 1rem;"><?= Language::isRtl() ? 'مدينة مبارك، المنصورة' : 'Mubarak City, Mansoura' ?></p>
        <a href="<?= View::url('contact') ?>" class="btn" style="width: 100%; text-align: center; border: 1px solid var(--card-border); color: var(--text-secondary);"><?= Language::isRtl() => 'الحصول على الاتجاهات' : 'Get Directions' ?></a>
      </div>
    </div>
  </div>
</section>