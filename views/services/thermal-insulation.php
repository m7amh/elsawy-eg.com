<?php 
$title = Language::isRtl() ? 'خدمات العزل الحراري الاحترافية | شركة الصاوي' : 'Professional Thermal Insulation Services | Al Sawy Waterproofing';
$description = Language::isRtl() ? 'شركة الصاوي للعزل الحراري في المنصورة، مصر. عزل حراري للأسطح والجدران يقلل استهلاك الكهرباء بنسبة 40% مع ضمان 10 سنوات. حلول عزل حراري لجميع أنواع المباني.' : 'Al Sawy Waterproofing provides professional thermal insulation services in Mansoura, Egypt. Roof and wall thermal insulation reduces electricity consumption by 40% with 10-year warranty. Comprehensive thermal insulation solutions for all building types.';
?>
<?= View::breadcrumbs($breadcrumbs ?? []) ?>

<!-- Hero Section -->
<section style="padding: 8rem 0 4rem; background: linear-gradient(135deg, rgba(10,12,16,0.92), rgba(18,22,31,0.85)), url('https://images.unsplash.com/photo-1568632962195-489f65a16c25?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;" aria-labelledby="thermal-hero-title">
  <div class="container" style="text-align: center;">
    <span class="gold-text reveal-slide-up" style="font-weight: 700; text-transform: uppercase; letter-spacing: 2px;"><?= Language::isRtl() ? 'خدماتنا' : 'Our Services' ?></span>
    <h1 id="thermal-hero-title" class="reveal-slide-up" style="margin-top: 0.5rem; font-size: clamp(2.5rem, 5vw, 4rem);"><?= Language::isRtl() ? 'العزل الحراري الاحترافي' : 'Professional Thermal Insulation' ?></h1>
    <p class="reveal-slide-up" style="color: var(--text-secondary); font-size: 1.2rem; max-width: 700px; margin: 1.5rem auto 0;">
      <?= Language::isRtl() ? 'حلول عزل حراري متقدمة تقلل استهلاك الكهرباء بنسبة 40% وتوفر بيئة مريحة في الصيف والشتاء. خبرة 10+ سنوات في مصر بضمان 10 سنوات.' : 'Advanced thermal insulation solutions reducing electricity consumption by 40% and providing comfortable environments in summer and winter. 10+ years of experience in Egypt with 10-year warranty.' ?>
    </p>
    <div class="reveal-slide-up" style="display: flex; gap: 1rem; flex-wrap: wrap; justify-content: center; margin-top: 2rem;">
      <a href="<?= View::url('contact') ?>" class="btn btn-gold" style="font-size: 1.1rem; padding: 1rem 2rem;"><?= Language::isRtl() ? 'احصل على معاينة مجانية' : 'Get Free Inspection' ?></a>
      <a href="https://wa.me/201558711004" onclick="return gtag_report_conversion('https://wa.me/201558711004')" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="font-size: 1.1rem; padding: 1rem 2rem;"><?= Language::isRtl() ? 'تواصل واتساب' : 'WhatsApp Us' ?></a>
    </div>
  </div>
</section>

<!-- Statistics Section -->
<section class="section-padding container" style="text-align: center;" aria-labelledby="thermal-stats-heading">
  <h2 id="thermal-stats-heading" class="sr-only"><?= Language::isRtl() ? 'إحصائياتنا' : 'Our Statistics' ?></h2>
  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem;">
    <div class="glass-card reveal-scale" style="padding: 2rem;">
      <span class="stat-number"><span class="counter-value" data-target="40">0</span>%</span>
      <p style="color: var(--text-secondary); margin-top: 0.5rem;"><?= Language::isRtl() ? 'توفير الكهرباء' : 'Electricity Savings' ?></p>
    </div>
    <div class="glass-card reveal-scale" style="padding: 2rem;">
      <span class="stat-number"><span class="counter-value" data-target="800">0</span>+</span>
      <p style="color: var(--text-secondary); margin-top: 0.5rem;"><?= Language::isRtl() ? 'مشروع عزل حراري' : 'Thermal Projects' ?></p>
    </div>
    <div class="glass-card reveal-scale" style="padding: 2rem;">
      <span class="stat-number"><span class="counter-value" data-target="10">0</span>+</span>
      <p style="color: var(--text-secondary); margin-top: 0.5rem;"><?= Language::isRtl() ? 'سنوات ضمان' : 'Years Warranty' ?></p>
    </div>
    <div class="glass-card reveal-scale" style="padding: 2rem;">
      <span class="stat-number"><span class="counter-value" data-target="100">0</span>%</span>
      <p style="color: var(--text-secondary); margin-top: 0.5rem;"><?= Language::isRtl() ? 'مواد معتمدة' : 'Certified Materials' ?></p>
    </div>
  </div>
</section>

<!-- What is Thermal Insulation -->
<section class="section-padding container" aria-labelledby="what-is-thermal">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'ما هو العزل الحراري' : 'What is Thermal Insulation' ?></span>
    <h2 id="what-is-thermal" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'ما هو العزل الحراري؟' : 'What is Thermal Insulation?' ?></h2>
    <div style="color: var(--text-secondary); line-height: 1.9; margin-top: 1.5rem; font-size: 1.05rem;">
      <p style="margin-bottom: 1rem;">
        <?= Language::isRtl() ? 'العزل الحراري هو عملية تقليل انتقال الحرارة بين داخل وخارج المبنى باستخدام مواد ذات مقاومة حرارية عالية. يقلل العزل الحراري من احتياجات التبريد في الصيف والتدفئة في الشتاء، مما يوفر التكاليف ويحسن الراحة.' : 'Thermal insulation is the process of reducing heat transfer between building interior and exterior using materials with high thermal resistance. Thermal insulation reduces cooling needs in summer and heating needs in winter, saving costs and improving comfort.' ?>
      </p>
      <p style="margin-bottom: 1rem;">
        <?= Language::isRtl() ? 'في المناخ المصرية، حيث تصل درجات الحرارة إلى 40°C في الصيف، يصبح العزل الحراري ضرورة اقتصادية وبيئية. العزل الحراري الفعال يمكن أن يقلل استهلاك الكهرباء بنسبة 30-50%، مما يوفر آلاف الجنيهات شهرياً على فواتير التكييف.' : 'In the Egyptian climate, where temperatures reach 40°C in summer, thermal insulation becomes an economic and environmental necessity. Effective thermal insulation can reduce electricity consumption by 30-50%, saving thousands of EGP monthly on air conditioning bills.' ?>
      </p>
      <p>
        <?= Language::isRtl() ? 'تقدم شركة الصاوي للعزل الحراري حلولاً شاملة تشمل: عزل الأسطح، عزل الجدران، عزل المصاعد، عزل الخزانات، والعزل الحراري للأسقف. نستخدم أحدث المواد والتقنيات المعتمدة دولياً لضمان أعلى كفاءة حرارية.' : 'Al Sawy Waterproofing provides comprehensive thermal insulation solutions including: roof insulation, wall insulation, elevator insulation, tank insulation, and ceiling thermal insulation. We use the latest internationally certified materials and techniques to ensure maximum thermal efficiency.' ?>
      </p>
    </div>
  </div>
</section>

<!-- Benefits of Thermal Insulation -->
<section class="section-padding" style="background: var(--bg-secondary);" aria-labelledby="thermal-benefits">
  <div class="container">
    <div class="reveal-slide-up">
      <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'المميزات' : 'Benefits' ?></span>
      <h2 id="thermal-benefits" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'مميزات العزل الحراري' : 'Benefits of Thermal Insulation' ?></h2>
      
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 2rem;">
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">💰</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'توفير التكاليف' : 'Cost Savings' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'تقليل استهلاك الكهرباء بنسبة 30-50%، مما يوفر آلاف الجنيهات شهرياً على فواتير التكييف.' : 'Reduce electricity consumption by 30-50%, saving thousands of EGP monthly on air conditioning bills.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🌡️</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'راحة حرارية' : 'Thermal Comfort' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'الحفاظ على درجة حرارة مريحة داخل المبنى في جميع الفصول دون الحاجة إلى تشغيل التكييف بكثرة.' : 'Maintain comfortable indoor temperatures in all seasons without excessive air conditioning use.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🌍</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'حماية بيئية' : 'Environmental Protection' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'تقليل انبعاثات الكربون والاستهلاك الكهربائي يساهم في حماية البيئة والحد من التغير المناخي.' : 'Reducing carbon emissions and electricity consumption contributes to environmental protection and climate change mitigation.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏠</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'زيادة عمر المبنى' : 'Extended Building Life' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'حماية المبنى من التقلبات الحرارية والرطوبة التي تسبب تدهور المواد وتآكل التسليح.' : 'Protecting the building from thermal fluctuations and humidity that cause material deterioration and reinforcement corrosion.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🔇</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'عزل صوتي' : 'Sound Insulation' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'معظم مواد العزل الحراري توفر عزلاً صوتياً أيضاً، مما يقلل الضوضاء ويحسن جودة الحياة.' : 'Most thermal insulation materials also provide sound insulation, reducing noise and improving quality of life.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">📈</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'زيادة قيمة العقار' : 'Increased Property Value' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'المباني المعزولة حرارياً لها قيمة أعلى في السوق وتعتبر ميزة تسويقية قوية.' : 'Thermally insulated buildings have higher market value and are considered a strong marketing advantage.' ?>
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Types of Thermal Insulation -->
<section class="section-padding container" aria-labelledby="thermal-types">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'أنواع العزل' : 'Insulation Types' ?></span>
    <h2 id="thermal-types" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'أنواع العزل الحراري' : 'Types of Thermal Insulation' ?></h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2rem; margin-top: 2rem;">
      <!-- Polystyrene Boards -->
      <article class="glass-card reveal-slide-up" style="padding: 2.5rem;">
        <div style="font-size: 3rem; margin-bottom: 1rem;" aria-hidden="true">🧊</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'ألواح البوليسترين' : 'Polystyrene Boards' ?></h3>
        <p style="color: var(--text-secondary); margin-bottom: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'ألواح البوليسترين الموسع (EPS) والمبثوق (XPS) توفر عزلاً حرارياً ممتازاً وسهولة في التركيب. الأكثر شيوعاً في مصر.' : 'Expanded (EPS) and extruded (XPS) polystyrene boards provide excellent thermal insulation and easy installation. Most common in Egypt.' ?>
        </p>
        <ul style="color: var(--text-secondary); margin-top: 1rem; padding-left: 1.5rem;">
          <li><?= Language::isRtl() ? 'القيمة R: 3.5-4.5 per inch' : 'R-value: 3.5-4.5 per inch' ?></li>
          <li><?= Language::isRtl() ? 'خفيف الوزن وسهل التركيب' : 'Lightweight and easy to install' ?></li>
          <li><?= Language::isRtl() ? 'مناسب للأسطح والجدران' : 'Suitable for roofs and walls' ?></li>
        </ul>
      </article>
      
      <!-- Polyurethane Foam -->
      <article class="glass-card reveal-slide-up" style="padding: 2.5rem;">
        <div style="font-size: 3rem; margin-bottom: 1rem;" aria-hidden="true">☁️</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'رغوة البولي يوريثان' : 'Polyurethane Foam' ?></h3>
        <p style="color: var(--text-secondary); margin-bottom: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'رغوة البولي يوريثان المرمشة توفر عزلاً حرارياً عالياً دون فواصل. مثالية للأسطح والأسقف المعقدة.' : 'Spray polyurethane foam provides high thermal insulation without seams. Ideal for roofs and complex ceilings.' ?>
        </p>
        <ul style="color: var(--text-secondary); margin-top: 1rem; padding-left: 1.5rem;">
          <li><?= Language::isRtl() ? 'القيمة R: 5.5-6.5 per inch' : 'R-value: 5.5-6.5 per inch' ?></li>
          <li><?= Language::isRtl() ? 'بدون فواصل ومعزول مائياً' : 'Seamless and waterproof' ?></li>
          <li><?= Language::isRtl() ? 'يرش على الأشكال المعقدة' : 'Sprays onto complex shapes' ?></li>
        </ul>
      </article>
      
      <!-- Mineral Wool -->
      <article class="glass-card reveal-slide-up" style="padding: 2.5rem;">
        <div style="font-size: 3rem; margin-bottom: 1rem;" aria-hidden="true">🧱</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'الصوف المعدني' : 'Mineral Wool' ?></h3>
        <p style="color: var(--text-secondary); margin-bottom: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'الصوف المعدني (الصوف الزجاجي والصوف الصخري) مقاوم للحريق والعزل الحراري والصوتي. مناسب للجدران والأسقف.' : 'Mineral wool (glass wool and rock wool) is fire-resistant and provides thermal and sound insulation. Suitable for walls and ceilings.' ?>
        </p>
        <ul style="color: var(--text-secondary); margin-top: 1rem; padding-left: 1.5rem;">
          <li><?= Language::isRtl() ? 'القيمة R: 3.0-4.0 per inch' : 'R-value: 3.0-4.0 per inch' ?></li>
          <li><?= Language::isRtl() ? 'مقاوم للحريق' : 'Fire resistant' ?></li>
          <li><?= Language::isRtl() ? 'عزل صوتي ممتاز' : 'Excellent sound insulation' ?></li>
        </ul>
      </article>
      
      <!-- Reflective Insulation -->
      <article class="glass-card reveal-slide-up" style="padding: 2.5rem;">
        <div style="font-size: 3rem; margin-bottom: 1rem;" aria-hidden="true">🪞</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'العزل العاكس' : 'Reflective Insulation' ?></h3>
        <p style="color: var(--text-secondary); margin-bottom: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'أغشية عاكسة للأشعة تمنع انتقال الحرارة الإشعاعية. مثالية للأسطح في المناخ الحار.' : 'Radiant reflective foils prevent radiant heat transfer. Ideal for roofs in hot climates.' ?>
        </p>
        <ul style="color: var(--text-secondary); margin-top: 1rem; padding-left: 1.5rem;">
          <li><?= Language::isRtl() ? 'يعكس 95% من الأشعة الشمسية' : 'Reflects 95% of solar radiation' ?></li>
          <li><?= Language::isRtl() ? 'رقيق وخفيف الوزن' : 'Thin and lightweight' ?></li>
          <li><?= Language::isRtl() ? 'مثالي للأسطح المعرضة للشمس' : 'Ideal for sun-exposed roofs' ?></li>
        </ul>
      </article>
    </div>
  </div>
</section>

<!-- Applications -->
<section class="section-padding" style="background: var(--bg-secondary);" aria-labelledby="thermal-applications">
  <div class="container">
    <div class="reveal-slide-up">
      <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'التطبيقات' : 'Applications' ?></span>
      <h2 id="thermal-applications" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'تطبيقات العزل الحراري' : 'Thermal Insulation Applications' ?></h2>
      
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 2rem;">
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏠</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'عزل الأسطح' : 'Roof Insulation' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'أهم مناطق العزل الحراري لأن الأسطح تمتص معظم حرارة الشمس. نستخدم ألواح EPS/XPS أو رغوة البولي يوريثان.' : 'Most important thermal insulation area as roofs absorb most solar heat. We use EPS/XPS boards or polyurethane foam.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏢</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'عزل الجدران' : 'Wall Insulation' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'عزل الجدران الخارجية يقلل انتقال الحرارة بشكل كبير. يمكن تركيبه داخلياً أو خارجياً حسب الموقف.' : 'Exterior wall insulation significantly reduces heat transfer. Can be installed internally or externally depending on situation.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🚀</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'عزل المصاعد' : 'Elevator Insulation' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'عزل بئر المصعد يمنع انتقال الحرارة والضوضاء بين الطوابق. ضروري للبنايات متعددة الطوابق.' : 'Elevator shaft insulation prevents heat and noise transfer between floors. Essential for multi-story buildings.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">💧</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'عزل الخزانات' : 'Water Tank Insulation' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'عزل خزانات المياه يقلل الحرارة في الصيف ويمنع التجميد في الشتاء، مما يحافظ على جودة المياه.' : 'Water tank insulation reduces heat in summer and prevents freezing in winter, maintaining water quality.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏗️</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'عزل الأسقف' : 'Ceiling Insulation' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'عزل الأسقف الداخلية يقلل انتقال الحرارة بين الطوابق ويحسن كفاءة التكييف في كل طابق.' : 'Internal ceiling insulation reduces heat transfer between floors and improves air conditioning efficiency on each floor.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏢</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'عزل البدرومات' : 'Basement Insulation' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'عزل الجدران والأسقف في البدرومات يمنع تسرب الرطوبة ويحسن كفاءة الطاقة.' : 'Basement wall and ceiling insulation prevents moisture penetration and improves energy efficiency.' ?>
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Installation Process -->
<section class="section-padding container" aria-labelledby="thermal-process">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'عملية التنفيذ' : 'Installation Process' ?></span>
    <h2 id="thermal-process" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'عملية تنفيذ العزل الحراري' : 'Thermal Insulation Installation Process' ?></h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-top: 2rem;">
      <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
        <div style="width: 60px; height: 60px; background: var(--gold-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">1</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'التفتيش والتقييم' : 'Inspection & Assessment' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'فحص شامل للموقع وتحديد احتياجات العزل الحراري والحالة الحالية.' : 'Comprehensive site inspection to determine thermal insulation needs and current condition.' ?>
        </p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
        <div style="width: 60px; height: 60px; background: var(--gold-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">2</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'إعداد السطح' : 'Surface Preparation' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'تنظيف السطح وإصلاح التلفيات وإزالة العوائق عن التركيب.' : 'Surface cleaning, damage repair, and removal of installation obstacles.' ?>
        </p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
        <div style="width: 60px; height: 60px; background: var(--gold-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">3</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'تطبيق مادة الربط' : 'Adhesive Application' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'تطبيق مادة الربط المناسبة للسطح ونوع العزل الحراري.' : 'Application of appropriate adhesive for the surface and thermal insulation type.' ?>
        </p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
        <div style="width: 60px; height: 60px; background: var(--gold-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">4</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'تركيب ألواح العزل' : 'Insulation Board Installation' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'تركيب ألواح العزل الحراري بنظام محكم للحصول على كفاءة عالية.' : 'Installation of thermal insulation boards with tight system for high efficiency.' ?>
        </p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
        <div style="width: 60px; height: 60px; background: var(--gold-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">5</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'التشطيب النهائي' : 'Final Finishing' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'إضافة طبقة الحماية والتشطيب النهائي لضمان المتانة والجمالية.' : 'Adding protective layer and final finishing to ensure durability and aesthetics.' ?>
        </p>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem; text-align: center;">
        <div style="width: 60px; height: 60px; background: var(--gold-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">6</div>
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'المعاينة النهائية' : 'Final Inspection' ?></h3>
        <p style="color: var(--text-secondary); line-height: 1.7;">
          <?= Language::isRtl() ? 'المعاينة النهائية والاختبار للتأكد من الكفاءة الحرارية المطلوبة.' : 'Final inspection and testing to ensure required thermal efficiency.' ?>
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Why Choose Al Sawy -->
<section class="section-padding" style="background: var(--bg-secondary);" aria-labelledby="why-al-sawy-thermal">
  <div class="container">
    <div class="reveal-slide-up">
      <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'لماذا الصاوي' : 'Why Choose Al Sawy' ?></span>
      <h2 id="why-al-sawy-thermal" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'لماذا تختار عزلنا الحراري' : 'Why Choose Our Thermal Insulation' ?></h2>
      
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 2rem;">
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🛡️</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'ضمان 10 سنوات' : '10-Year Warranty' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'نقدم ضماناً شاملاً على جميع أعمال العزل الحراري 10 سنوات، مما يضمن كفاءة أداء طويلة الأمد.' : 'We provide comprehensive warranty on all thermal insulation work for 10 years, ensuring long-term performance efficiency.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🏆</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'مواد معتمدة' : 'Certified Materials' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'نستخدم مواد عزل حراري معتمدة من شركات عالمية مثل Knauf وSaint-Gobain وArab Foam.' : 'We use certified thermal insulation materials from global companies like Knauf, Saint-Gobain, and Arab Foam.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">👷</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'فريق خبراء' : 'Expert Team' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'فريق عملنا مدرب على أحدث تقنيات العزل الحراري ويتمتع بخبرة واسعة في المشاريع المصرية.' : 'Our team is trained on the latest thermal insulation techniques and has extensive experience in Egyptian projects.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">📊</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'قياس الأداء' : 'Performance Measurement' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'نقيس كفاءة العزل الحراري قبل وبعد التنفيذ لتأكيد الأداء المطلوب وتوفير التكاليف.' : 'We measure thermal insulation efficiency before and after installation to confirm required performance and cost savings.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">💰</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'عائد سريع' : 'Quick ROI' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'الاستثمار في العزل الحراري يعود على نفسه خلال 2-3 سنوات من توفير فواتير الكهرباء.' : 'Investment in thermal insulation pays for itself within 2-3 years from electricity bill savings.' ?>
          </p>
        </div>
        
        <div class="glass-card reveal-slide-up" style="padding: 2rem;">
          <div style="font-size: 2rem; margin-bottom: 1rem;" aria-hidden="true">🇪🇬</div>
          <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'متخصصون في مصر' : 'Egypt Specialists' ?></h3>
          <p style="color: var(--text-secondary); line-height: 1.7;">
            <?= Language::isRtl() ? 'فهمنا المناخ المصرية والعقارات المحلية يجعلنا الأنسب لتقديم حلول مخصصة.' : 'Our understanding of Egyptian climate and local properties makes us ideal for providing customized solutions.' ?>
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Cost Analysis -->
<section class="section-padding container" aria-labelledby="thermal-cost">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'تحليل التكلفة' : 'Cost Analysis' ?></span>
    <h2 id="thermal-cost" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'تحليل تكلفة العزل الحراري' : 'Thermal Insulation Cost Analysis' ?></h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 2rem; margin-top: 2rem;">
      <div class="glass-card reveal-slide-up" style="padding: 2rem;">
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'التكلفة الأولية' : 'Initial Cost' ?></h3>
        <p style="color: var(--text-secondary); margin-bottom: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'تكلفة العزل الحراري تتراوح من 50-200 جنيه للمتر المربع حسب نوع المادة والطريقة.' : 'Thermal insulation cost ranges from 50-200 EGP per square meter depending on material type and method.' ?>
        </p>
        <ul style="color: var(--text-secondary); margin-top: 1rem; padding-left: 1.5rem;">
          <li><?= Language::isRtl() ? 'EPS Boards: 50-80 ج.م/م²' : 'EPS Boards: 50-80 EGP/m²' ?></li>
          <li><?= Language::isRtl() ? 'XPS Boards: 80-120 ج.م/م²' : 'XPS Boards: 80-120 EGP/m²' ?></li>
          <li><?= Language::isRtl() ? 'Polyurethane Foam: 120-200 ج.م/م²' : 'Polyurethane Foam: 120-200 EGP/m²' ?></li>
          <li><?= Language::isRtl() ? 'Mineral Wool: 60-100 ج.م/م²' : 'Mineral Wool: 60-100 EGP/m²' ?></li>
        </ul>
      </div>
      
      <div class="glass-card reveal-slide-up" style="padding: 2rem;">
        <h3 style="margin-bottom: 1rem;"><?= Language::isRtl() ? 'الاستثمار على المدى الطويل' : 'Long-term Investment' ?></h3>
        <p style="color: var(--text-secondary); margin-bottom: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'العزل الحراري يعود على نفسه خلال 2-3 سنوات من توفير فواتير الكهرباء، مع استمرار التوفير لأكثر من 15 سنة.' : 'Thermal insulation pays for itself within 2-3 years from electricity bill savings, with savings continuing for over 15 years.' ?>
        </p>
        <ul style="color: var(--text-secondary); margin-top: 1rem; padding-left: 1.5rem;">
          <li><?= Language::isRtl() ? 'توفير شهري: 30-50% من فاتورة التكييف' : 'Monthly savings: 30-50% of AC bill' ?></li>
          <li><?= Language::isRtl() ? 'فترة الاسترداد: 2-3 سنوات' : 'Payback period: 2-3 years' ?></li>
          <li><?= Language::isRtl() ? 'إجمالي التوفير على 15 سنة: 50,000-100,000 ج.م' : 'Total 15-year savings: 50,000-100,000 EGP' ?></li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- Egypt-Specific Recommendations -->
<section class="section-padding" style="background: var(--bg-secondary);" aria-labelledby="thermal-egypt">
  <div class="container">
    <div class="reveal-slide-up">
      <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'توصيات مصرية' : 'Egypt-Specific' ?></span>
      <h2 id="thermal-egypt" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'توصيات العزل الحراري للمناخ المصرية' : 'Thermal Insulation Recommendations for Egyptian Climate' ?></h2>
      
      <div style="color: var(--text-secondary); line-height: 1.9; margin-top: 1.5rem; font-size: 1.05rem;">
        <p style="margin-bottom: 1rem;">
          <?= Language::isRtl() ? 'بناءً على خبرتنا في السوق المصري، نوصي بالحلول التالية للمناخ المصرية الحار:' : 'Based on our experience in the Egyptian market, we recommend the following solutions for the hot Egyptian climate:' ?>
        </p>
        
        <h3 style="margin-top: 2rem;"><?= Language::isRtl() ? 'للأسطح المسطحة:' : 'For Flat Roofs:' ?></h3>
        <p style="margin-bottom: 1rem;">
          <?= Language::isRtl() ? 'ألواح XPS مع غشاء عاكس للأشعة يوفر حماية قصوى ضد حرارة الشمس. السماكة الموصى بها: 5-8 سم.' : 'XPS boards with radiant reflective foil provides maximum protection against solar heat. Recommended thickness: 5-8 cm.' ?>
        </p>
        
        <h3 style="margin-top: 2rem;"><?= Language::isRtl() ? 'للجدران الخارجية:' : 'For Exterior Walls:' ?></h3>
        <p style="margin-bottom: 1rem;">
          <?= Language::isRtl() ? 'ألواح EPS 3-5 سم مع تشطيب مناسب توازن بين التكلفة والأداء. يمكن تركيبها خارجياً أو داخلياً.' : 'EPS boards 3-5 cm with appropriate finishing balance cost and performance. Can be installed externally or internally.' ?>
        </p>
        
        <h3 style="margin-top: 2rem;"><?= Language::isRtl() ? 'للمناطق الساحلية:' : 'For Coastal Areas:' ?></h3>
        <p style="margin-bottom: 1rem;">
          <?= Language::isRtl() ? 'استخدام مواد مقاومة للرطوبة والملح. ألواح XPS والصوف المعدني خيارات ممتازة للمناطق الساحلية.' : 'Use moisture and salt-resistant materials. XPS boards and mineral wool are excellent choices for coastal areas.' ?>
        </p>
        
        <h3 style="margin-top: 2rem;"><?= Language::isRtl() ? 'للمباني التجارية:' : 'For Commercial Buildings:' ?></h3>
        <p>
          <?= Language::isRtl() ? 'استثمار في عزل حراري عالي الأداء لأن التوفير يكون أكبر مع الاستخدام المكثف للتكييف.' : 'Invest in high-performance thermal insulation as savings are greater with intensive air conditioning use.' ?>
        </p>
      </div>
    </div>
  </div>
</section>

<!-- FAQ Section -->
<section class="section-padding container" aria-labelledby="thermal-faq">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'الأسئلة الشائعة' : 'FAQ' ?></span>
    <h2 id="thermal-faq" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'الأسئلة الشائعة عن العزل الحراري' : 'Frequently Asked Questions About Thermal Insulation' ?></h2>
    
    <div style="max-width: 850px; margin-top: 2rem;">
      <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
        <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'كم يوفر العزل الحراري من فاتورة الكهرباء؟' : 'How much does thermal insulation save on electricity bills?' ?></summary>
        <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'العزل الحراري الفعال يوفر 30-50% من فاتورة التكييف. التوفير يعتمد على نوع العزل وجودة التركيب ونوع المبنى.' : 'Effective thermal insulation saves 30-50% of air conditioning bills. Savings depend on insulation type, installation quality, and building type.' ?>
        </p>
      </details>
      
      <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
        <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'ما هو أفضل نوع عزل حراري للأسطح؟' : 'What is the best thermal insulation type for roofs?' ?></summary>
        <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'للأسطح في المناخ المصرية، نوصي بألواح XPS 5-8 سم مع غشاء عاكس للأشعة. هذا المزيج يوفر أفضل أداء ضد حرارة الشمس.' : 'For roofs in Egyptian climate, we recommend XPS boards 5-8 cm with radiant reflective foil. This combination provides best performance against solar heat.' ?>
        </p>
      </details>
      
      <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
        <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'كم يستغرق تركيب العزل الحراري؟' : 'How long does thermal insulation installation take?' ?></summary>
        <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'يعتمد على حجم المشروع. عزل السطح مساحة 100 متر يستغرق 2-3 أيام. المشاريع الكبيرة قد تستغرق أسبوعين.' : 'Depends on project size. Roof insulation for 100 square meters takes 2-3 days. Large projects may take weeks.' ?>
        </p>
      </details>
      
      <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
        <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'هل يمكن عزل المباني القديمة؟' : 'Can older buildings be insulated?' ?></summary>
        <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'نعم، يمكن عزل المباني القديمة من خلال تركيب العزل على الأسطح أو الجدران الخارجية. يمكن أيضاً تركيب عزل داخلي.' : 'Yes, older buildings can be insulated by installing insulation on roofs or exterior walls. Internal insulation is also possible.' ?>
        </p>
      </details>
      
      <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
        <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'ما هو الفرق بين EPS وXPS؟' : 'What is the difference between EPS and XPS?' ?></summary>
        <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'EPS هو البوليسترين الموسع: أرخص وسهل التركيب لكن أقل مقاومة للرطوبة. XPS هو البوليسترين المبثوق: أغلى لكن أكثر مقاومة للرطوبة وعزل حراري أعلى.' : 'EPS is expanded polystyrene: cheaper and easier to install but less moisture resistant. XPS is extruded polystyrene: more expensive but more moisture resistant with higher thermal insulation.' ?>
        </p>
      </details>
      
      <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
        <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'هل العزل الحراري يوفر التدفئة أيضاً؟' : 'Does thermal insulation also provide heating?' ?></summary>
        <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'نعم، العزل الحراري يعمل في كلا الاتجاهين. يقلل فقدان الحرارة في الشتاء ويمنع دخول الحرارة في الصيف.' : 'Yes, thermal insulation works in both directions. It reduces heat loss in winter and prevents heat entry in summer.' ?>
        </p>
      </details>
      
      <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
        <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'ما الضمان الذي تقدمونه؟' : 'What warranty do you offer?' ?></summary>
        <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'نقدم ضماناً شاملاً 10 سنوات على جميع أعمال العزل الحراري، يغطي أي عيوب ناتجة عن عيوب التركيب.' : 'We offer comprehensive 10-year warranty on all thermal insulation work, covering any defects resulting from installation workmanship.' ?>
        </p>
      </details>
      
      <details class="glass-card reveal-slide-up" style="padding: 1.75rem; margin-bottom: 1rem; cursor: pointer;">
        <summary style="font-weight: 600; color: var(--white);"><?= Language::isRtl() ? 'هل تقدمون معاينة مجانية؟' : 'Do you offer free inspections?' ?></summary>
        <p style="color: var(--text-secondary); margin-top: 1rem; line-height: 1.7;">
          <?= Language::isRtl() ? 'نعم، نقدم معاينة مجانية شاملة للمشاريع في المنصورة والدلتاوية. سيقوم مهندسنا بتقييم احتياجات العزل الحراري.' : 'Yes, we offer free comprehensive inspections for projects in Mansoura and the Delta region. Our engineers will assess thermal insulation needs.' ?>
        </p>
      </details>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="section-padding" style="background: linear-gradient(135deg, rgba(212,168,67,0.15), rgba(10,12,16,0.85)), url('https://images.unsplash.com/photo-1568632962195-489f65a16c25?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;">
  <div class="container" style="text-align: center;">
    <h2 class="reveal-slide-up" style="margin-bottom: 1.5rem;"><?= Language::isRtl() ? 'هل تريد تقليل فاتورة الكهرباء؟ احصل على عزل حراري!' : 'Want to Reduce Electricity Bills? Get Thermal Insulation!' ?></h2>
    <p class="reveal-slide-up" style="color: var(--text-secondary); font-size: 1.2rem; max-width: 600px; margin: 0 auto 2rem;">
      <?= Language::isRtl() ? 'احصل على معاينة مجانية من خبرائنا وتقييم شامل لتوفير الكهرباء. فريقنا جاهز للمساعدة في تقليل تكاليفك.' : 'Get a free inspection from our experts and comprehensive assessment for electricity savings. Our team is ready to help reduce your costs.' ?>
    </p>
    <div class="reveal-slide-up" style="display: flex; gap: 1rem; flex-wrap: wrap; justify-content: center;">
      <a href="<?= View::url('contact') ?>" class="btn btn-gold" style="font-size: 1.1rem; padding: 1rem 2rem;"><?= Language::isRtl() ? 'احصل على معاينة مجانية' : 'Get Free Inspection' ?></a>
      <a href="https://wa.me/201558711004" onclick="return gtag_report_conversion('https://wa.me/201558711004')" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="font-size: 1.1rem; padding: 1rem 2rem;"><?= Language::isRtl() ? 'تواصل واتساب' : 'WhatsApp Us' ?></a>
      <a href="<?= View::url('projects') ?>" class="btn" style="font-size: 1.1rem; padding: 1rem 2rem; border: 1px solid var(--card-border); color: var(--text-secondary);"><?= Language::isRtl() ? 'شاهد مشاريعنا' : 'View Our Projects' ?></a>
    </div>
  </div>
</section>

<!-- Related Services -->
<section class="section-padding container" aria-labelledby="thermal-related">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'خدمات ذات صلة' : 'Related Services' ?></span>
    <h2 id="thermal-related" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'خدماتنا الأخرى' : 'Our Other Services' ?></h2>
    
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
<section class="section-padding container" aria-labelledby="thermal-contact">
  <div class="reveal-slide-up">
    <span class="gold-text" style="font-weight: 700; text-transform: uppercase;"><?= Language::isRtl() ? 'تواصل معنا' : 'Contact Us' ?></span>
    <h2 id="thermal-contact" style="margin-top: 0.5rem;"><?= Language::isRtl() ? 'احصل على استشارة مجانية اليوم' : 'Get Free Consultation Today' ?></h2>
    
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