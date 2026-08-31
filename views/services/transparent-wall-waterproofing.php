<?php 
$title = Language::isRtl() ? 'خدمات العزل الشفاف للحوائط | شركة الصاوي' : 'Transparent Wall Waterproofing Services | Al Sawy Waterproofing';
$description = Language::isRtl() ? 'شركة الصاوي للعزل الشفاف للحوائط في المنصورة، مصر. عزل شفاف يحافظ على المظهر الجمالي مع حماية من الرطوبة والتسريبات بضمان 10 سنوات.' : 'Al Sawy Waterproofing provides transparent wall waterproofing services in Mansoura, Egypt. Transparent insulation maintains aesthetic appearance while protecting from moisture and leaks with 10-year warranty.';
?>
<?= View::breadcrumbs($breadcrumbs ?? []) ?>

<!-- Hero Section -->
<section style="padding: 8rem 0 4rem; background: linear-gradient(135deg, rgba(10,12,16,0.92), rgba(18,22,31,0.85)), url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;" aria-labelledby="transparent-hero-title">
  <div class="container" style="text-align: center;">
    <span class="gold-text reveal-slide-up" style="font-weight: 700; text-transform: uppercase; letter-spacing: 2px;"><?= Language::isRtl() ? 'خدماتنا' : 'Our Services' ?></span>
    <h1 id="transparent-hero-title" class="reveal-slide-up" style="margin-top: 0.5rem; font-size: clamp(2.5rem, 5vw, 4rem);"><?= Language::isRtl() ? 'العزل الشفاف للحوائط' : 'Transparent Wall Waterproofing' ?></h1>
    <p class="reveal-slide-up" style="color: var(--text-secondary); font-size: 1.2rem; max-width: 700px; margin: 1.5rem auto 0;">
      <?= Language::isRtl() ? 'عزل شفاف احترافي يحافظ على المظهر الجمالي للحوائط مع حماية قصوى من الرطوبة والتسريبات. خبرة 10+ سنوات في مصر بضمان 10 سنوات.' : 'Professional transparent waterproofing maintaining wall aesthetic appearance while providing maximum protection from moisture and leaks. 10+ years of experience in Egypt with 10-year warranty.' ?>
    </p>
    <div class="reveal-slide-up" style="display: flex; gap: 1rem; flex-wrap: wrap; justify-content: center; margin-top: 2rem;">
      <a href="<?= View::url('contact') ?>" class="btn btn-gold" style="font-size: 1.1rem; padding: 1rem 2rem;"><?= Language::isRtl() ? 'احصل على معاينة مجانية' : 'Get Free Inspection' ?></a>
      <a href="https://wa.me/201558711004" onclick="return gtag_report_conversion('https://wa.me/201558711004')" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="font-size: 1.1rem; padding: 1rem 2rem;"><?= Language::isRtl() ? 'تواصل واتساب' : 'WhatsApp Us' ?></a>
    </div>
  </div>
</section>

<!-- Statistics Section -->
<section class="section-padding container" style="text-align: center;" aria-labelledby="transparent-stats-heading">
  <h2 id="transparent-stats-heading" class="sr-only"><?= Language::isRtl() ? 'إحصائياتنا' : 'Our Statistics' ?></h2>
  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem;">
    <div class="glass-card reveal-scale" style="padding: 2rem;">
      <span class="stat-number"><span class="counter-value" data-target="500">0</span>+</span>
      <p style="color: var(--text-secondary); margin-top: 0.5rem;"><?= Language::isRtl() ? 'مشروع عزل شفاف' : 'Transparent Projects' ?></p>
    </div>
    <div class="glass-card reveal-scale" style="padding: 2rem;">
      <span class="stat-number"><span class="counter-value" data-target="10">0</span>+</span>
      <p style="color: var(--text-secondary); margin-top: 0.5rem;"><?= Language::isRtl() ? 'سنوات ضمان' : 'Years Warranty' ?></p>
    </div>
    <div class="glass-card reveal-scale" style="padding: 2rem;">
      <span class="stat-number"><span class="counter-value" data-target="95">0</span>%</span>
      <p style="color: var(--text-secondary); margin-top: 0.5rem;"><?= Language::isRtl() ? 'شفافية محسوسة' : 'Visible Transparency' ?></p>
    </div>
    <div class="glass-card reveal-scale" style="padding: 2rem;">
      <span class="stat-number"><span class="counter-value" data-target="100">0</span>%</span>
      <p style="color: var(--text-secondary); margin-top: 0.5rem;"><?= Language::isRtl() ? 'مقاومة للرطوبة' : 'Moisture Resistant' ?></p>
    </div>
  </div>
</section>

<!-- What is Transparent Wall Waterproofing -->
<section class="section-padding container" aria-labelledby="what-is-transparent">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'ما هو العزل الشفاف' : 'What is Transparent' ?></span>
    <h2 id="what-is-transparent" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'ما هو العزل الشفاف للحوائط؟' : 'What is Transparent Wall Waterproofing?' ?></h2>
    <div style="color: var(--text-secondary); line-height: 1.9; margin-top: 1.5rem; font-size: 1.05rem;">
      <p style="margin-bottom: 1rem;">
        <?= Language::isRtl() ? 'العزل الشفاف للحوائط هو تقنية متقدمة توفر حماية من الرطوبة والتسريبات دون تغيير المظهر الجمالي للحوائط. يستخدم مواد شفافة عالية الجودة تسمح بمرور الضوء والرؤية مع منع الماء.' : 'Transparent wall waterproofing is an advanced technique providing moisture and leak protection without changing the wall aesthetic appearance. Uses high-quality transparent materials allowing light and vision passage while blocking water.' ?>
      </p>
      <p style="margin-bottom: 1rem;">
        <?= Language::isRtl() ? 'في المباني الحديثة، حيث التصميم الجمالي له أهمية قصوى، يصبح العزل الشفاف الحل المثالي. يسمح بحماية الحوائط من الرطوبة والتسريبات مع الحفاظ على اللون والملمس والتصميم الأصلي.' : 'In modern buildings where aesthetic design is paramount, transparent waterproofing becomes the ideal solution. It allows wall protection from moisture and leaks while preserving original color, texture, and design.' ?>
      </p>
      <p>
        <?= Language::isRtl() ? 'تقدم شركة الصاوي للعزل الشفاف حلولاً متطورة تشمل: عزل الحوائط الخارجية، عزل الحوائط الداخلية، عزل الواجهات الزجاجية، وحماية الأعمال الفنية. نستخدم مواد شفافة عالية الجودة من شركات عالمية مثل Wacker وMapei وSika.' : 'Al Sawy Waterproofing provides advanced transparent solutions including: exterior wall waterproofing, interior wall waterproofing, glass facade protection, and artwork protection. We use high-quality transparent materials from global companies like Wacker, Mapei, and Sika.' ?>
      </p>
    </div>
  </div>
</section>

<!-- Benefits of Transparent Waterproofing -->
<section class="section-padding" style="background: var(--bg-secondary);" aria-labelledby="transparent-benefits">
  <div class="container">
    <div class="reveal-slide-up">
      <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'المميزات' : 'Benefits' ?></span>
      <h2 id="transparent-benefits" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'مميزات العزل الشفاف' : 'Benefits of Transparent Waterproofing' ?></h2>
      
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 2rem;">
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">👁️</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'شفافية كاملة' : 'Complete Transparency' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'مواد شفافة تسمح بمرور الضوء والرؤية كاملة، مما يحافظ على المظهر الجمالي للحوائط.' : 'Transparent materials allowing complete light and vision passage, maintaining wall aesthetic appearance.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🎨</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'حفظ اللون والملمس' : 'Color & Texture Preservation' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'لا يغير لون الحائط أو ملمسها، مما يسمح بالحفاظ على التصميم الأصلي والشخصية.' : 'Does not change wall color or texture, allowing preservation of original design and character.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">💧</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'حماية من الرطوبة' : 'Moisture Protection' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'حماية قصوى من الرطوبة والتسريبات والرذاذ، مما يمنع تدهور المواد ونمو العفن.' : 'Maximum protection from moisture, leaks, and spray, preventing material deterioration and mold growth.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🛡️</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'مقاومة للعوامل الجوية' : 'Weather Resistance' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'مقاومة عالية للأشعة فوق البنفسجية والحرارة والرياح، مما يضمن الأداء الطويل الأمد.' : 'High resistance to UV rays, heat, and wind, ensuring long-term performance.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🔧</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'سهولة التطبيق' : 'Easy Application' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'سهولة في التطبيق بالرش أو الدهان، مما يقلل وقت التنفيذ ويزيد الكفاءة.' : 'Easy application by spraying or painting, reducing installation time and increasing efficiency.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">♻️</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'صديق للبيئة' : 'Eco-Friendly' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'مواد صديقة للبيئة وغير سامة، مناسبة للاستخدام في المناطق السكنية والتجارية.' : 'Eco-friendly and non-toxic materials, suitable for residential and commercial areas.' ?>
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Types of Transparent Waterproofing -->
<section class="section-padding container" aria-labelledby="transparent-types">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'أنواع العزل الشفاف' : 'Transparent Types' ?></span>
    <h2 id="transparent-types" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'أنواع العزل الشفاف' : 'Types of Transparent Waterproofing' ?></h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2rem; margin-top: 2rem;">
      <!-- Silicone-Based Sealers -->
      <article class="glass-card reveal-slide-up" style="padding: 2.5rem;">
        <div style="font-size: 3rem; margin-bottom: 1rem;" aria-hidden="true">💧</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'المطاطات السيليكونية' : 'Silicone-Based Sealers' ?></h3>
        <p style="color: var(--text-secondary); margin-bottom: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'مطاطات سيليكونية شفافة توفر مرونة عالية وشفافية ممتازة. مثالية للحوائط والواجهات.' : 'Transparent silicone sealers providing high flexibility and excellent transparency. Ideal for walls and facades.' ?>
        </p>
        <ul style="color: var(--text-secondary); margin-top: 1rem; padding-left: 1.5rem;">
          <li><?= Language::isRtl() ? 'الشفافية: 95-98%' : 'Transparency: 95-98%' ?></li>
          <li><?= Language::isRtl() ? 'المرونة: عالية جداً' : 'Flexibility: Very high' ?></li>
          <li><?= Language::isRtl() ? 'مناسب: الحوائط والواجهات' : 'Suitable: Walls and facades' ?></li>
        </ul>
      </article>
      
      <!-- Acrylic Sealers -->
      <article class="glass-card reveal-slide-up" style="padding: 2.5rem;">
        <div style="font-size: 3rem; margin-bottom: 1rem;" aria-hidden="true">🎨</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'المطاطات الأكريليكية' : 'Acrylic Sealers' ?></h3>
        <p style="color: var(--text-secondary); margin-bottom: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'مطاطات أكريليكية شفافة مع مقاومة جيدة للأشعة فوق البنفسجية. مناسبة للحوائط الداخلية والخارجية.' : 'Transparent acrylic sealers with good UV resistance. Suitable for interior and exterior walls.' ?>
        </p>
        <ul style="color: var(--text-secondary); margin-top: 1rem; padding-left: 1.5rem;">
          <li><?= Language::isRtl() ? 'الشفافية: 90-95%' : 'Transparency: 90-95%' ?></li>
          <li><?= Language::isRtl() ? 'المقاومة للأشعة: جيدة' : 'UV resistance: Good' ?></li>
          <li><?= Language::isRtl() ? 'مناسب: جميع الأسطح' : 'Suitable: All surfaces' ?></li>
        </ul>
      </article>
      
      <!-- Polyurethane Sealers -->
      <article class="glass-card reveal-slide-up" style="padding: 2.5rem;">
        <div style="font-size: 3rem; margin-bottom: 1rem;" aria-hidden="true">🧪</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'المطاطات البولي يوريثان' : 'Polyurethane Sealers' ?></h3>
        <p style="color: var(--text-secondary); margin-bottom: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'مطربات بولي يوريثان شفافة مع متانة عالية ومقاومة كيميائية. مثالية للمناطق الصناعية.' : 'Transparent polyurethane sealers with high durability and chemical resistance. Ideal for industrial areas.' ?>
        </p>
        <ul style="color: var(--text-secondary); margin-top: 1rem; padding-left: 1.5rem;">
          <li><?= Language::isRtl() ? 'الشفافية: 85-92%' : 'Transparency: 85-92%' ?></li>
          <li><?= Language::isRtl() ? 'المتانة: عالية جداً' : 'Durability: Very high' ?></li>
          <li><?= Language::isRtl() ? 'مناسب: المناطق الصناعية' : 'Suitable: Industrial areas' ?></li>
        </ul>
      </article>
      
      <!-- Nano-Coatings -->
      <article class="glass-card reveal-slide-up" style="padding: 2.5rem;">
        <div style="font-size: 3rem; margin-bottom: 1rem;" aria-hidden="true">🔬</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'طلاء النانو' : 'Nano-Coatings' ?></h3>
        <p style="color: var(--text-secondary); margin-bottom: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'طلاء نانو شفاف مع خاصية الذات التنظيف ومقاومة للاتساخ. مثالي للواجهات الزجاجية.' : 'Transparent nano-coatings with self-cleaning properties and dirt resistance. Ideal for glass facades.' ?>
        </p>
        <ul style="color: var(--text-secondary); margin-top: 1rem; padding-left: 1.5rem;">
          <li><?= Language::isRtl() ? 'الشفافية: 99%+' : 'Transparency: 99%+' ?></li>
          <li><?= Language::isRtl() ? 'الخاصية: ذات التنظيف' : 'Property: Self-cleaning' ?></li>
          <li><?= Language::isRtl() ? 'مناسب: الواجهات الزجاجية' : 'Suitable: Glass facades' ?></li>
        </ul>
      </article>
    </div>
  </div>
</section>

<!-- Applications -->
<section class="section-padding" style="background: var(--bg-secondary);" aria-labelledby="transparent-applications">
  <div class="container">
    <div class="reveal-slide-up">
      <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'التطبيقات' : 'Applications' ?></span>
      <h2 id="transparent-applications" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'تطبيقات العزل الشفاف' : 'Transparent Waterproofing Applications' ?></h2>
      
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 2rem;">
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏠</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'الحوائط الخارجية' : 'Exterior Walls' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'حماية الحوائط الخارجية من الرطوبة والأمطار مع الحفاظ على اللون والتصميم الأصلي.' : 'Protecting exterior walls from moisture and rain while preserving original color and design.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏢</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'الواجهات الزجاجية' : 'Glass Facades' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'حماية الواجهات الزجاجية من الرطوبة والأوساخ مع الحفاظ على الشفافية الكاملة.' : 'Protecting glass facades from moisture and dirt while maintaining complete transparency.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏠</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'الحوائط الداخلية' : 'Interior Walls' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'حماية الحوائط الداخلية من الرطوبة والرذاذ، مثالية للحمامات والمطابخ.' : 'Protecting interior walls from moisture and spray, ideal for bathrooms and kitchens.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🎨</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'الأعمال الفنية' : 'Artwork Protection' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'حماية اللوحات والزخارف والأعمال الفنية من الرطوبة دون تغيير مظهرها.' : 'Protecting paintings, decorations, and artwork from moisture without changing their appearance.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏢</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'الأسقف المزخرفة' : 'Decorative Ceilings' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'حماية الأسقف المزخرفة من الرطوبة مع الحفاظ على التصميم والتفاصيل الدقيقة.' : 'Protecting decorative ceilings from moisture while preserving design and fine details.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏰</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'المباني التاريخية' : 'Historic Buildings' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'حماية المباني التاريخية دون تغيير طابعها الأصلي، مثالي للمباني الأثرية.' : 'Protecting historic buildings without changing their original character, ideal for heritage buildings.' ?>
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Installation Process -->
<section class="section-padding container" aria-labelledby="transparent-process">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'عملية التنفيذ' : 'Installation Process' ?></span>
    <h2 id="transparent-process" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'عملية تنفيذ العزل الشفاف' : 'Transparent Waterproofing Installation Process' ?></h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-top: 2rem;">
      <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
        <div style="width: 60px; height: 60px; background: var(--gold-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">1</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'التفتيش والتقييم' : 'Inspection & Assessment' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'فحص شامل للسطح وتحديد نوع المادة المناسبة للحالة والمظهر المطلوب.' : 'Comprehensive surface inspection to determine appropriate material for condition and desired appearance.' ?>
        </p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
        <div style="width: 60px; height: 60px; background: var(--gold-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">2</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'تنظيف السطح' : 'Surface Cleaning' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'تنظيف عميق للسطح لإزالة الأوساخ والغبار والشوائب التي تؤثر على الالتصاق.' : 'Deep surface cleaning to remove dirt, dust, and impurities affecting adhesion.' ?>
        </p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
        <div style="width: 60px; height: 60px; background: var(--gold-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">3</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'إصلاح التلفيات' : 'Damage Repair' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'إصلاح أي تلفيات أو شقوق في السطح قبل تطبيق العزل الشفاف.' : 'Repairing any damage or cracks in the surface before applying transparent waterproofing.' ?>
        </p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
        <div style="width: 60px; height: 60px; background: var(--gold-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">4</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'تطبيق البرايمر' : 'Primer Application' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'تطبيق برايمر شفاف لتحسين الالتصاق والمتانة للمادة الشفافة.' : 'Applying transparent primer to improve adhesion and durability of transparent material.' ?>
        </p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
        <div style="width: 60px; height: 60px; background: var(--gold-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">5</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'تطبيق العزل الشفاف' : 'Transparent Coating' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'تطبيق المادة الشفافة بالرش أو الدهان في طبقات متعددة للحصول على حماية كاملة.' : 'Applying transparent material by spraying or painting in multiple layers for complete protection.' ?>
        </p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
        <div style="width: 60px; height: 60px; background: var(--gold-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">6</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'المعاينة النهائية' : 'Final Inspection' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'المعاينة النهائية للتأكد من الشفافية والالحاق والحماية المطلوبة.' : 'Final inspection to ensure transparency, adhesion, and required protection.' ?>
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Why Choose Al Sawy -->
<section class="section-padding" style="background: var(--bg-secondary);" aria-labelledby="why-al-sawy-transparent">
  <div class="container">
    <div class="reveal-slide-up">
      <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'لماذا الصاوي' : 'Why Choose Al Sawy' ?></span>
      <h2 id="why-al-sawy-transparent" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'لماذا تختار عزلنا الشفاف' : 'Why Choose Our Transparent Waterproofing' ?></h2>
      
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 2rem;">
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🛡️</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'ضمان 10 سنوات' : '10-Year Warranty' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'نقدم ضماناً شاملاً على جميع أعمال العزل الشفاف 10 سنوات، مما يضمن الأداء والشفافية.' : 'We provide comprehensive warranty on all transparent waterproofing work for 10 years, ensuring performance and transparency.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏆</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'مواد عالمية' : 'Global Materials' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'نستخدم مواد شفافة معتمدة من شركات عالمية مثل Wacker وMapei وSika.' : 'We use certified transparent materials from global companies like Wacker, Mapei, and Sika.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">👷</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'فريق متخصص' : 'Specialized Team' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'فريق عملنا مدرب على تقنيات العزل الشفاف المتقدمة ويتمتع بخبرة واسعة.' : 'Our team is trained on advanced transparent waterproofing techniques and has extensive experience.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🎨</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'اهتمام بالتفاصيل' : 'Attention to Detail' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'نهتم بكل التفاصيل للحفاظ على المظهر الجمالي مع حماية قصوى.' : 'We pay attention to every detail to maintain aesthetic appearance with maximum protection.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">💰</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'أسعار تنافسية' : 'Competitive Pricing' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'نقدم أسعاراً تنافسية لمواد عزل شفاف عالية الجودة مع ضمان الأداء.' : 'We offer competitive pricing for high-quality transparent waterproofing materials with performance guarantee.' ?>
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
<section class="section-padding container" aria-labelledby="transparent-faq">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'الأسئلة الشائعة' : 'FAQ' ?></span>
    <h2 id="transparent-faq" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'الأسئلة الشائعة عن العزل الشفاف' : 'Frequently Asked Questions About Transparent Waterproofing' ?></h2>
    
    <div style="max-width: 850px; margin-top: 2rem;">
      <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
        <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'هل العزل الشفاف يغير لون الحائط؟' : 'Does transparent waterproofing change wall color?' ?></summary>
        <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'لا، المواد الشفافة لا تغير لون الحائط. الشفافية تصل إلى 95-99%، مما يحافظ على اللون والملمس الأصلي.' : 'No, transparent materials do not change wall color. Transparency reaches 95-99%, preserving original color and texture.' ?>
        </p>
      </details>
      
      <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
        <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'كم تدوم مواد العزل الشفاف؟' : 'How long do transparent waterproofing materials last?' ?></summary>
        <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'مع التركيب الصحيح والصيانة المناسبة، تدوم مواد العزل الشفاف 10-15 سنة. نقدم ضمان 10 سنوات على جميع أعمالنا.' : 'With proper installation and maintenance, transparent waterproofing materials last 10-15 years. We offer 10-year warranty on all our work.' ?>
        </p>
      </details>
      
      <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
        <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'هل يمكن تطبيقه على جميع الأسطح؟' : 'Can it be applied to all surfaces?' ?></summary>
        <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'نعم، يمكن تطبيقه على معظم الأسطح بما في ذلك الخرسانة، الطوب، الجبس، الخشب، والزجاج. يتم تحديد المادة المناسبة حسب نوع السطح.' : 'Yes, it can be applied to most surfaces including concrete, brick, gypsum, wood, and glass. Appropriate material is determined based on surface type.' ?>
        </p>
      </details>
      
      <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
        <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'هل يتطلب صيانة خاصة؟' : 'Does it require special maintenance?' ?></summary>
        <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'الصيانة بسيطة: تنظيف دوري بالماء والصابون اللطيف. بعض المواد ذاتية التنظيف، مما يقلل الحاجة للصيانة.' : 'Maintenance is simple: periodic cleaning with water and mild soap. Some materials are self-cleaning, reducing maintenance needs.' ?>
        </p>
      </details>
      
      <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
        <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'هل مناسب للواجهات التاريخية؟' : 'Is it suitable for historic facades?' ?></summary>
        <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'نعم، مثالي للمباني التاريخية والأثرية لأنه يحمي دون تغيير الطابع الأصلي. نستخدم مواد متوافقة مع المعايير التراثية.' : 'Yes, ideal for historic and heritage buildings as it protects without changing original character. We use materials compliant with heritage standards.' ?>
        </p>
      </details>
      
      <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
        <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'كم تكلفة العزل الشفاف؟' : 'How much does transparent waterproofing cost?' ?></summary>
        <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'التكلفة تعتمد على نوع المادة والمساحة والسطح. الأسعار تتراوح من 150-400 جنيه للمتر المربع. احصل على عرض سعر مجاني.' : 'Cost depends on material type, area, and surface. Prices range from 150-400 EGP per square meter. Get a free quote.' ?>
        </p>
      </details>
      
      <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
        <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'هل يوفر عزلاً حرارياً أيضاً؟' : 'Does it also provide thermal insulation?' ?></summary>
        <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'بعض المواد الشفافة توفر عزلاً حرارياً محدوداً، لكن للعزل الحراري الفعال ننصح باستخدام أنظمة مخصصة للعزل الحراري.' : 'Some transparent materials provide limited thermal insulation, but for effective thermal insulation we recommend using dedicated thermal insulation systems.' ?>
        </p>
      </details>
      
      <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
        <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'هل تقدمون معاينة مجانية؟' : 'Do you offer free inspections?' ?></summary>
        <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'نعم، نقدم معاينة مجانية شاملة للمشاريع في المنصورة والدلتاوية. سيقوم مهندسنا بتقييم الحالة والمواد المناسبة.' : 'Yes, we offer free comprehensive inspections for projects in Mansoura and the Delta region. Our engineers will assess condition and appropriate materials.' ?>
        </p>
      </details>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="section-padding" style="background: linear-gradient(135deg, rgba(212,168,67,0.15), rgba(10,12,16,0.85)), url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;">
  <div class="container" style="text-align: center;">
    <h2 class="reveal-slide-up" style="margin-bottom: 1.5rem;"><?= Language::isRtl() ? 'هل تريد حماية جدرانك دون تغيير مظهرها؟ احصل على عزل شفاف!' : 'Want to Protect Your Walls Without Changing Their Look? Get Transparent Waterproofing!' ?></h2>
    <p class="reveal-slide-up" style="color: var(--text-secondary); font-size: 1.2rem; max-width: 600px; margin: 0 auto 2rem;">
      <?= Language::isRtl() ? 'احصل على معاينة مجانية من خبرائنا وتقييم شامل. فريقنا جاهز لحماية جدرانك مع الحفاظ على جمالها.' : 'Get a free inspection from our experts and comprehensive assessment. Our team is ready to protect your walls while preserving their beauty.' ?>
    </p>
    <div class="reveal-slide-up" style="display: flex; gap: 1rem; flex-wrap: wrap; justify-content: center;">
      <a href="<?= View::url('contact') ?>" class="btn btn-gold" style="font-size: 1.1rem; padding: 1rem 2rem;"><?= Language::isRtl() ? 'احصل على معاينة مجانية' : 'Get Free Inspection' ?></a>
      <a href="https://wa.me/201558711004" onclick="return gtag_report_conversion('https://wa.me/201558711004')" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="font-size: 1.1rem; padding: 1rem 2rem;"><?= Language::isRtl() ? 'تواصل واتساب' : 'WhatsApp Us' ?></a>
      <a href="<?= View::url('projects') ?>" class="btn" style="font-size: 1.1rem; padding: 1rem 2rem; border: 1px solid var(--card-border); color: var(--text-secondary);"><?= Language::isRtl() ? 'شاهد مشاريعنا' : 'View Our Projects' ?></a>
    </div>
  </div>
</section>

<!-- Related Services -->
<section class="section-padding container" aria-labelledby="transparent-related">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'خدمات ذات صلة' : 'Related Services' ?></span>
    <h2 id="transparent-related" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'خدماتنا الأخرى' : 'Our Other Services' ?></h2>
    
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
      
      <a href="<?= View::url('services/fiberglass-mesh-waterproofing') ?>" class="glass-card reveal-slide-up" style="padding: 2rem; text-decoration: none; color: inherit; transition: transform 0.3s ease;">
        <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🧱</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'عزل بالشبك فايبر جلاس' : 'Fiberglass Mesh Waterproofing' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'تقوية إضافية للأسطح بشبك فايبر جلاس' : 'Additional surface reinforcement with fiberglass mesh' ?>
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
<section class="section-padding container" aria-labelledby="transparent-contact">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'تواصل معنا' : 'Contact Us' ?></span>
    <h2 id="transparent-contact" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'احصل على استشارة مجانية اليوم' : 'Get Free Consultation Today' ?></h2>
    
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