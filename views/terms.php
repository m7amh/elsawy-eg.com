<?= View::breadcrumbs($breadcrumbs ?? []) ?>

<section class="section-padding container" style="max-width: 850px;" aria-labelledby="terms-heading">
  <h1 id="terms-heading" class="reveal-slide-up" style="margin-top: 5rem;"><?= Language::isRtl() ? 'الشروط والأحكام' : 'Terms of Service' ?></h1>
  <div class="reveal-slide-up" style="color: var(--text-secondary); line-height: 2; margin-top: 2rem;">
    <p><?= Language::isRtl() ? 'باستخدام هذا الموقع، فإنك توافق على الشروط والأحكام التالية لشركة الصاوي للعزل المائي والحراري.' : 'By using this website, you agree to the following terms and conditions for Al Sawy Waterproofing & Thermal Insulation.' ?></p>
    
    <h2 style="margin-top: 2.5rem;"><?= Language::isRtl() ? 'الخدمات' : 'Services' ?></h2>
    <p><?= Language::isRtl() ? 'تقدم شركة الصاوي خدمات العزل المائي والحراري وفقاً للمواصفات المتفق عليها في عقد العمل:' : 'Al Sawy provides waterproofing and insulation services according to specifications agreed upon in the work contract:' ?></p>
    <ul style="margin-left: 2rem; margin-top: 1rem;">
      <li><?= Language::isRtl() ? 'عزل الأسطح المائي والحراري' : 'Roof waterproofing and thermal insulation' ?></li>
      <li><?= Language::isRtl() ? 'عزل الحوائط الشفاف' : 'Transparent wall insulation' ?></li>
      <li><?= Language::isRtl() ? 'عزل بالشبك فايبر جلاس' : 'Fiber glass mesh insulation' ?></li>
      <li><?= Language::isRtl() ? 'عزل حمامات ومطابخ' : 'Bathroom and kitchen waterproofing' ?></li>
      <li><?= Language::isRtl() ? 'عزل بدرومات وشينكو' : 'Basement and shinko waterproofing' ?></li>
    </ul>
    
    <h2 style="margin-top: 2.5rem;"><?= Language::isRtl() ? 'الضمان' : 'Warranty' ?></h2>
    <p><?= Language::isRtl() ? 'نقدم ضمانات على جميع أعمالنا تتراوح بين 5 إلى 15 سنة حسب نوع الخدمة والمواد المستخدمة:' : 'We offer warranties on all our work ranging from 5 to 15 years depending on the service and materials used:' ?></p>
    <ul style="margin-left: 2rem; margin-top: 1rem;">
      <li><?= Language::isRtl() ? 'ضمان 10 سنوات للعزل المائي' : '10-year warranty for waterproofing' ?></li>
      <li><?= Language::isRtl() ? 'ضمان 5 سنوات للعزل الحراري' : '5-year warranty for thermal insulation' ?></li>
      <li><?= Language::isRtl() ? 'ضمان 15 سنة للمواد المعتمدة' : '15-year warranty for certified materials' ?></li>
    </ul>
    
    <h2 style="margin-top: 2.5rem;"><?= Language::isRtl() ? 'المدفوعات' : 'Payments' ?></h2>
    <p><?= Language::isRtl() ? 'شروط الدفع:' : 'Payment terms:' ?></p>
    <ul style="margin-left: 2rem; margin-top: 1rem;">
      <li><?= Language::isRtl() ? 'دفعة مقدمة 30% عند بدء العمل' : '30% down payment upon work commencement' ?></li>
      <li><?= Language::isRtl() ? 'دفعة 40% خلال التنفيذ' : '40% payment during execution' ?></li>
      <li><?= Language::isRtl() ? 'دفعة نهائية 30% عند التسليم' : '30% final payment upon delivery' ?></li>
    </ul>
    
    <h2 style="margin-top: 2.5rem;"><?= Language::isRtl() ? 'المسؤولية' : 'Liability' ?></h2>
    <p><?= Language::isRtl() ? 'لا تتحمل الشركة المسؤولية عن:' : 'The company is not liable for:' ?></p>
    <ul style="margin-left: 2rem; margin-top: 1rem;">
      <li><?= Language::isRtl() ? 'أي أضرار ناتجة عن سوء استخدام' : 'Any damage resulting from misuse' ?></li>
      <li><?= Language::isRtl() ? 'عدم اتباع تعليمات الصيانة' : 'Failure to follow maintenance instructions' ?></li>
      <li><?= Language::isRtl() ? 'التأخير في الدفع من العميل' : 'Customer payment delays' ?></li>
      <li><?= Language::isRtl() ? 'القوة القاهرة' : 'Force majeure events' ?></li>
    </ul>
    
    <h2 style="margin-top: 2.5rem;"><?= Language::isRtl() ? 'الإلغاء والتعديل' : 'Cancellation and Modification' ?></h2>
    <p><?= Language::isRtl() ? 'يمكن إلغاء أو تعديل الخدمات بموافقة الطرفين مع مراعاة التكاليف المدفوعة.' : 'Services can be cancelled or modified with mutual consent, considering incurred costs.' ?></p>
    
    <h2 style="margin-top: 2.5rem;"><?= Language::isRtl() ? 'الموقع الجغرافي' : 'Geographic Scope' ?></h2>
    <p><?= Language::isRtl() ? 'تقدم خدماتنا في جميع محافظات جمهورية مصر العربية مع التركيز على المنصورة والدلتا.' : 'Our services are available across all governorates of the Arab Republic of Egypt, with focus on Mansoura and the Delta region.' ?></p>
    
    <h2 style="margin-top: 2.5rem;"><?= Language::isRtl() ? 'التواصل معنا' : 'Contact Us' ?></h2>
    <p><?= Language::isRtl() ? 'لأي استفسارات حول الشروط والأحكام، يمكنك التواصل معنا عبر:' : 'For any terms and conditions inquiries, you can contact us at:' ?></p>
    <p><?= Language::isRtl() ? 'البريد الإلكتروني: info@elsaawy.com' : 'Email: info@elsaawy.com' ?></p>
    <p><?= Language::isRtl() ? 'الهاتف: 01558711004' : 'Phone: 01558711004' ?></p>
    
    <p style="margin-top: 2rem; font-size: 0.9rem;"><?= Language::isRtl() ? 'آخر تحديث: أغسطس 2026' : 'Last updated: August 2026' ?></p>
  </div>
</section>
