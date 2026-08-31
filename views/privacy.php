<?= View::breadcrumbs($breadcrumbs ?? []) ?>

<section class="section-padding container" style="max-width: 850px;" aria-labelledby="privacy-heading">
  <h1 id="privacy-heading" class="reveal-slide-up" style="margin-top: 5rem;"><?= Language::isRtl() ? 'سياسة الخصوصية' : 'Privacy Policy' ?></h1>
  <div class="reveal-slide-up" style="color: var(--text-secondary); line-height: 2; margin-top: 2rem;">
    <p><?= Language::isRtl() ? 'نحن في شركة الصاوي للعزل المائي والحراري نلتزم بحماية خصوصية زوار موقعنا وعملائنا. هذه السياسة توضح كيف نجمع ونستخدم ونحمي معلوماتك الشخصية.' : 'At Al Sawy Waterproofing, we are committed to protecting the privacy of our website visitors and customers. This policy explains how we collect, use, and protect your personal information.' ?></p>
    
    <h2 style="margin-top: 2.5rem;"><?= Language::isRtl() ? 'المعلومات التي نجمعها' : 'Information We Collect' ?></h2>
    <p><?= Language::isRtl() ? 'نجمع المعلومات الشخصية التي تقدمها طواعية عبر نماذج الاتصال وطلبات العروض، مثل:' : 'We collect personal information you voluntarily provide through contact forms and quote requests, such as:' ?></p>
    <ul style="margin-left: 2rem; margin-top: 1rem;">
      <li><?= Language::isRtl() ? 'الاسم الكامل' : 'Full name' ?></li>
      <li><?= Language::isRtl() ? 'البريد الإلكتروني' : 'Email address' ?></li>
      <li><?= Language::isRtl() ? 'رقم الهاتف' : 'Phone number' ?></li>
      <li><?= Language::isRtl() ? 'العنوان (للمعاينات)' : 'Address (for inspections)' ?></li>
      <li><?= Language::isRtl() ? 'تفاصيل المشروع' : 'Project details' ?></li>
    </ul>
    
    <h2 style="margin-top: 2.5rem;"><?= Language::isRtl() ? 'كيف نستخدم معلوماتك' : 'How We Use Your Information' ?></h2>
    <p><?= Language::isRtl() ? 'نستخدم معلوماتك فقط لأغراض محددة:' : 'We use your information solely for specific purposes:' ?></p>
    <ul style="margin-left: 2rem; margin-top: 1rem;">
      <li><?= Language::isRtl() ? 'الرد على استفساراتك وطلباتك' : 'Responding to your inquiries and requests' ?></li>
      <li><?= Language::isRtl() ? 'تقديم عروض الأسعار والمقترحات' : 'Providing quotes and proposals' ?></li>
      <li><?= Language::isRtl() ? 'جدولة المعاينات المجانية' : 'Scheduling free inspections' ?></li>
      <li><?= Language::isRtl() ? 'تحسين خدماتنا ومنتجاتنا' : 'Improving our services and products' ?></li>
    </ul>
    
    <h2 style="margin-top: 2.5rem;"><?= Language::isRtl() ? 'حماية البيانات' : 'Data Protection' ?></h2>
    <p><?= Language::isRtl() ? 'نتخذ جميع الإجراءات الأمنية اللازمة لحماية بياناتك الشخصية من الوصول غير المصرح به، بما في ذلك:' : 'We implement appropriate security measures to protect your personal data from unauthorized access, including:' ?></p>
    <ul style="margin-left: 2rem; margin-top: 1rem;">
      <li><?= Language::isRtl() ? 'تشفير البيانات الحساسة' : 'Encryption of sensitive data' ?></li>
      <li><?= Language::isRtl() ? 'الوصول المحدود للمعلومات' : 'Restricted access to information' ?></li>
      <li><?= Language::isRtl() ? 'التحديثات الأمنية المنتظمة' : 'Regular security updates' ?></li>
      <li><?= Language::isRtl() ? 'الامتثال للقوانين المصرية' : 'Compliance with Egyptian laws' ?></li>
    </ul>
    
    <h2 style="margin-top: 2.5rem;"><?= Language::isRtl() ? 'حقوقك' : 'Your Rights' ?></h2>
    <p><?= Language::isRtl() ? 'لديك الحق في:' : 'You have the right to:' ?></p>
    <ul style="margin-left: 2rem; margin-top: 1rem;">
      <li><?= Language::isRtl() ? 'الوصول إلى معلوماتك الشخصية' : 'Access your personal information' ?></li>
      <li><?= Language::isRtl() ? 'تصحيح أو تحديث بياناتك' : 'Correct or update your data' ?></li>
      <li><?= Language::isRtl() ? 'طلب حذف معلوماتك' : 'Request deletion of your information' ?></li>
      <li><?= Language::isRtl() ? 'سحب موافقتك في أي وقت' : 'Withdraw your consent at any time' ?></li>
    </ul>
    
    <h2 style="margin-top: 2.5rem;"><?= Language::isRtl() ? 'التواصل معنا' : 'Contact Us' ?></h2>
    <p><?= Language::isRtl() ? 'لأي استفسارات حول سياسة الخصوصية، يمكنك التواصل معنا عبر:' : 'For any privacy policy inquiries, you can contact us at:' ?></p>
    <p><?= Language::isRtl() ? 'البريد الإلكتروني: info@elsaawy.com' : 'Email: info@elsaawy.com' ?></p>
    <p><?= Language::isRtl() ? 'الهاتف: 01558711004' : 'Phone: 01558711004' ?></p>
    
    <p style="margin-top: 2rem; font-size: 0.9rem;"><?= Language::isRtl() ? 'آخر تحديث: أغسطس 2026' : 'Last updated: August 2026' ?></p>
  </div>
</section>
