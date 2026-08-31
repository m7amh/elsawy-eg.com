<?= View::breadcrumbs($breadcrumbs ?? []) ?>

<section style="padding: 8rem 0 4rem; background: linear-gradient(135deg, rgba(10,12,16,0.92), rgba(18,22,31,0.85)), url('https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;" aria-labelledby="services-hero-title">
  <div class="container" style="text-align: center;">
    <h1 id="services-hero-title" class="reveal-slide-up"><?= __('services') ?></h1>
    <p class="reveal-slide-up" style="color: var(--text-secondary); font-size: 1.15rem; max-width: 650px; margin: 1rem auto;">
      <?= Language::isRtl() ? 'حلول عزل مائي وحراري شاملة تناسب جميع أنواع المباني والمنشآت.' : 'Comprehensive waterproofing and thermal insulation solutions for all building types.' ?>
    </p>
  </div>
</section>

<section class="section-padding container" aria-labelledby="services-list-heading">
  <h2 id="services-list-heading" class="sr-only"><?= Language::isRtl() ? 'قائمة الخدمات' : 'Services list' ?></h2>
  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2.5rem;" role="list">
    <article class="glass-card reveal-slide-up" style="padding: 2.5rem; transition: transform 0.3s ease, box-shadow 0.3s ease; cursor: pointer;" 
         onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 20px 40px rgba(212,168,67,0.15)';" 
         onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';"
         role="listitem"
         itemscope itemtype="https://schema.org/Service">
      <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
        <div style="width: 60px; height: 60px; background: linear-gradient(135deg, var(--royal-blue), var(--royal-blue-hover)); border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center; font-size: 1.8rem;" aria-hidden="true" role="img" aria-label="<?= Language::isRtl() ? 'أيقونة الخدمة' : 'Service icon' ?>">💧</div>
        <h3 style="margin: 0;" itemprop="name"><?= Language::isRtl() ? 'العزل المائي' : 'Waterproofing' ?></h3>
      </div>
      <p style="color: var(--text-secondary); margin-bottom: 1.5rem; line-height: 1.7;" itemprop="description">
        <?= Language::isRtl() ? 'حلول عزل مائي شاملة للأسطح، القواعد، الحمامات، والمباني بضمان 10 سنوات.' : 'Comprehensive waterproofing solutions for roofs, foundations, bathrooms, and buildings with 10-year warranty.' ?>
      </p>
      <a href="<?= View::url('services/waterproofing') ?>" class="btn btn-primary" style="width: 100%; text-align: center;" aria-label="<?= __('learn_more') ?>: <?= Language::isRtl() ? 'العزل المائي' : 'Waterproofing' ?>" itemprop="url"><?= __('learn_more') ?></a>
    </article>
    
    <article class="glass-card reveal-slide-up" style="padding: 2.5rem; transition: transform 0.3s ease, box-shadow 0.3s ease; cursor: pointer;" 
         onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 20px 40px rgba(212,168,67,0.15)';" 
         onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';"
         role="listitem"
         itemscope itemtype="https://schema.org/Service">
      <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
        <div style="width: 60px; height: 60px; background: linear-gradient(135deg, var(--royal-blue), var(--royal-blue-hover)); border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center; font-size: 1.8rem;" aria-hidden="true" role="img" aria-label="<?= Language::isRtl() ? 'أيقونة الخدمة' : 'Service icon' ?>">🌡️</div>
        <h3 style="margin: 0;" itemprop="name"><?= Language::isRtl() ? 'العزل الحراري' : 'Thermal Insulation' ?></h3>
      </div>
      <p style="color: var(--text-secondary); margin-bottom: 1.5rem; line-height: 1.7;" itemprop="description">
        <?= Language::isRtl() ? 'عزل حراري للأسطح والجدران يقلل استهلاك الكهرباء بنسبة 40% مع ضمان 10 سنوات.' : 'Thermal insulation for roofs and walls reduces electricity consumption by 40% with 10-year warranty.' ?>
      </p>
      <a href="<?= View::url('services/thermal-insulation') ?>" class="btn btn-primary" style="width: 100%; text-align: center;" aria-label="<?= __('learn_more') ?>: <?= Language::isRtl() ? 'العزل الحراري' : 'Thermal Insulation' ?>" itemprop="url"><?= __('learn_more') ?></a>
    </article>
    
    <article class="glass-card reveal-slide-up" style="padding: 2.5rem; transition: transform 0.3s ease, box-shadow 0.3s ease; cursor: pointer;" 
         onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 20px 40px rgba(212,168,67,0.15)';" 
         onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';"
         role="listitem"
         itemscope itemtype="https://schema.org/Service">
      <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
        <div style="width: 60px; height: 60px; background: linear-gradient(135deg, var(--royal-blue), var(--royal-blue-hover)); border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center; font-size: 1.8rem;" aria-hidden="true" role="img" aria-label="<?= Language::isRtl() ? 'أيقونة الخدمة' : 'Service icon' ?>">🏠</div>
        <h3 style="margin: 0;" itemprop="name"><?= Language::isRtl() ? 'العزل الشفاف للحوائط' : 'Transparent Wall Waterproofing' ?></h3>
      </div>
      <p style="color: var(--text-secondary); margin-bottom: 1.5rem; line-height: 1.7;" itemprop="description">
        <?= Language::isRtl() ? 'عزل شفاف يحافظ على المظهر الجمالي مع حماية من الرطوبة والتسريبات.' : 'Transparent waterproofing maintains aesthetic appearance while protecting from moisture and leaks.' ?>
      </p>
      <a href="<?= View::url('services/transparent-wall-waterproofing') ?>" class="btn btn-primary" style="width: 100%; text-align: center;" aria-label="<?= __('learn_more') ?>: <?= Language::isRtl() ? 'العزل الشفاف للحوائط' : 'Transparent Wall Waterproofing' ?>" itemprop="url"><?= __('learn_more') ?></a>
    </article>
    
    <article class="glass-card reveal-slide-up" style="padding: 2.5rem; transition: transform 0.3s ease, box-shadow 0.3s ease; cursor: pointer;" 
         onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 20px 40px rgba(212,168,67,0.15)';" 
         onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';"
         role="listitem"
         itemscope itemtype="https://schema.org/Service">
      <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
        <div style="width: 60px; height: 60px; background: linear-gradient(135deg, var(--royal-blue), var(--royal-blue-hover)); border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center; font-size: 1.8rem;" aria-hidden="true" role="img" aria-label="<?= Language::isRtl() ? 'أيقونة الخدمة' : 'Service icon' ?>">🧱</div>
        <h3 style="margin: 0;" itemprop="name"><?= Language::isRtl() ? 'عزل بالشبك فايبر جلاس' : 'Fiberglass Mesh Waterproofing' ?></h3>
      </div>
      <p style="color: var(--text-secondary); margin-bottom: 1.5rem; line-height: 1.7;" itemprop="description">
        <?= Language::isRtl() ? 'تقوية إضافية للأسطح بشبك فايبر جلاس عالي الجودة تمنع الشقوق وتطيل العمر.' : 'Additional surface reinforcement with high-quality fiberglass mesh prevents cracks and extends life.' ?>
      </p>
      <a href="<?= View::url('services/fiberglass-mesh-waterproofing') ?>" class="btn btn-primary" style="width: 100%; text-align: center;" aria-label="<?= __('learn_more') ?>: <?= Language::isRtl() ? 'عزل بالشبك فايبر جلاس' : 'Fiberglass Mesh Waterproofing' ?>" itemprop="url"><?= __('learn_more') ?></a>
    </article>
    
    <article class="glass-card reveal-slide-up" style="padding: 2.5rem; transition: transform 0.3s ease, box-shadow 0.3s ease; cursor: pointer;" 
         onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 20px 40px rgba(212,168,67,0.15)';" 
         onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';"
         role="listitem"
         itemscope itemtype="https://schema.org/Service">
      <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
        <div style="width: 60px; height: 60px; background: linear-gradient(135deg, var(--royal-blue), var(--royal-blue-hover)); border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center; font-size: 1.8rem;" aria-hidden="true" role="img" aria-label="<?= Language::isRtl() ? 'أيقونة الخدمة' : 'Service icon' ?>">🏠</div>
        <h3 style="margin: 0;" itemprop="name"><?= Language::isRtl() ? 'عزل الأسطح' : 'Roof Waterproofing' ?></h3>
      </div>
      <p style="color: var(--text-secondary); margin-bottom: 1.5rem; line-height: 1.7;" itemprop="description">
        <?= Language::isRtl() ? 'حماية شاملة للأسطح من التسريبات والأضرار المناخية بضمان 10 سنوات.' : 'Comprehensive roof protection from leaks and climate damage with 10-year warranty.' ?>
      </p>
      <a href="<?= View::url('services/roof-waterproofing') ?>" class="btn btn-primary" style="width: 100%; text-align: center;" aria-label="<?= __('learn_more') ?>: <?= Language::isRtl() ? 'عزل الأسطح' : 'Roof Waterproofing' ?>" itemprop="url"><?= __('learn_more') ?></a>
    </article>
    
    <article class="glass-card reveal-slide-up" style="padding: 2.5rem; transition: transform 0.3s ease, box-shadow 0.3s ease; cursor: pointer;" 
         onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 20px 40px rgba(212,168,67,0.15)';" 
         onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';"
         role="listitem"
         itemscope itemtype="https://schema.org/Service">
      <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
        <div style="width: 60px; height: 60px; background: linear-gradient(135deg, var(--royal-blue), var(--royal-blue-hover)); border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center; font-size: 1.8rem;" aria-hidden="true" role="img" aria-label="<?= Language::isRtl() ? 'أيقونة الخدمة' : 'Service icon' ?>">🔍</div>
        <h3 style="margin: 0;" itemprop="name"><?= Language::isRtl() ? 'كشف وإصلاح التسريبات' : 'Leak Detection & Repair' ?></h3>
      </div>
      <p style="color: var(--text-secondary); margin-bottom: 1.5rem; line-height: 1.7;" itemprop="description">
        <?= Language::isRtl() ? 'خدمات متقدمة لكشف التسريبات بمعدات حديثة وإصلاح فوري بضمان 10 سنوات.' : 'Advanced leak detection services with modern equipment and immediate repair with 10-year warranty.' ?>
      </p>
      <a href="<?= View::url('services/leak-detection-repair') ?>" class="btn btn-primary" style="width: 100%; text-align: center;" aria-label="<?= __('learn_more') ?>: <?= Language::isRtl() ? 'كشف وإصلاح التسريبات' : 'Leak Detection & Repair' ?>" itemprop="url"><?= __('learn_more') ?></a>
    </article>
    
    <?php if (!empty($services)): ?>
      <?php foreach ($services as $i => $service): ?>
        <article class="glass-card reveal-slide-up" style="padding: 2.5rem; transition: transform 0.3s ease, box-shadow 0.3s ease; cursor: pointer;" 
             onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 20px 40px rgba(212,168,67,0.15)';" 
             onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';"
             role="listitem"
             itemscope itemtype="https://schema.org/Service">
          <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
            <div style="width: 60px; height: 60px; background: linear-gradient(135deg, var(--royal-blue), var(--royal-blue-hover)); border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center; font-size: 1.8rem;" aria-hidden="true" role="img" aria-label="<?= Language::isRtl() ? 'أيقونة الخدمة' : 'Service icon' ?>">💧</div>
            <h3 style="margin: 0;" itemprop="name"><?= View::e(Language::isRtl() && !empty($service['title_ar']) ? $service['title_ar'] : $service['title']) ?></h3>
          </div>
          <p style="color: var(--text-secondary); margin-bottom: 1.5rem; line-height: 1.7;" itemprop="description">
            <?= View::e(Language::isRtl() && !empty($service['short_description_ar']) ? $service['short_description_ar'] : $service['short_description']) ?>
          </p>
          <a href="<?= View::url('services/' . $service['slug']) ?>" class="btn btn-primary" style="width: 100%; text-align: center;" aria-label="<?= __('learn_more') ?>: <?= View::e(Language::isRtl() && !empty($service['title_ar']) ? $service['title_ar'] : $service['title']) ?>" itemprop="url"><?= __('learn_more') ?></a>
        </article>
      <?php endforeach; ?>
    <?php else: ?>
      <p style="grid-column: 1/-1; text-align: center; color: var(--text-muted);"><?= Language::isRtl() ? 'لا توجد خدمات متاحة حالياً.' : 'No services available yet.' ?></p>
    <?php endif; ?>
  </div>
</section>
