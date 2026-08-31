-- ==========================================================
-- Update Services Table
-- Run this on your Hostinger database via phpMyAdmin
-- This will update ONLY the services table without affecting other data
-- ==========================================================

USE `u947864929_AlSawy`;

-- Disable foreign key checks temporarily
SET FOREIGN_KEY_CHECKS = 0;

-- Delete existing services data (DELETE instead of TRUNCATE to avoid FK issues)
DELETE FROM `service_benefits` WHERE 1=1;
DELETE FROM `services` WHERE 1=1;

-- Reset auto-increment
ALTER TABLE `services` AUTO_INCREMENT = 1;
ALTER TABLE `service_benefits` AUTO_INCREMENT = 1;

-- Add Arabic content columns if they don't exist
ALTER TABLE `services` 
ADD COLUMN IF NOT EXISTS `description_ar` LONGTEXT DEFAULT NULL AFTER `description`,
ADD COLUMN IF NOT EXISTS `specifications_ar` TEXT DEFAULT NULL AFTER `specifications`;

-- Insert updated services
INSERT INTO `services` (`title`, `title_ar`, `slug`, `icon`, `short_description`, `short_description_ar`, `description`, `description_ar`, `specifications`, `specifications_ar`, `is_featured`, `is_active`, `sort_order`) VALUES

('Waterproofing', 'العزل المائي', 'waterproofing', 'water-drop',
'Complete waterproofing solutions for roofs, basements, and foundations. Protect your property from water damage with our premium materials.',
'حلول عزل مائي متكاملة للأسطح والبدومات والقواعد. احمِ منشأتك من أضرار المياه بأجود المواد والتقنيات المعتمدة.',
'<h3>Professional Waterproofing Services</h3><p>At Al Sawy Waterproofing, we provide comprehensive waterproofing solutions using the latest technologies and premium materials. Our expert team ensures that your property is fully protected against water infiltration, leaks, and moisture damage.</p><h4>Our Process</h4><ul><li>Thorough inspection and assessment</li><li>Surface preparation and cleaning</li><li>Application of primer coat</li><li>Multi-layer waterproofing membrane</li><li>Protective topcoat application</li><li>Quality testing and certification</li></ul><p>We use internationally certified materials that provide long-lasting protection for 10+ years, even in the harshest weather conditions.</p>',
'<h3>خدمات العزل المائي الاحترافية</h3><p>في شركة الصاوي للعزل المائي، نقدم حلول عزل مائي شاملة باستخدام أحدث التقنيات والمواد المتميزة. يضمن فريقنا المتخصص حماية ممتلكاتك بالكامل من تغلغل المياه والتسريبات والرطوبة.</p><h4>عمليتنا</h4><ul><li>فحص وتقييم شامل</li><li>تحضير وتنظيف السطح</li><li>تطبيق طبقة التمهيد</li><li>غشاء عزل مائي متعدد الطبقات</li><li>تطبيق طبقة حماية نهائية</li><li>اختبار الجودة والاعتماد</li></ul><p>نستخدم مواد معتمدة دولياً توفر حماية طويلة الأمد لمدة 10+ سنوات، حتى في أقسى الظروف الجوية.</p>',
'Material: Modified Bitumen Membrane\nThickness: 3-4mm\nLifespan: 10-15 years\nTemperature Range: -20°C to 150°C\nCertification: ISO 9001',
'المادة: غشاء البيتومين المعدل\nالسمك: 3-4 مم\nالعمر الافتراضي: 10-15 سنة\nنطاق درجة الحرارة: -20°C إلى 150°C\nالاعتماد: ISO 9001',
1, 1, 1),

('Thermal Insulation', 'العزل الحراري', 'thermal-insulation', 'temperature',
'Advanced thermal insulation systems that reduce heat by up to 85%. Save energy and stay comfortable all year round.',
'أنظمة عزل حراري متطورة تخفض درجات الحرارة حتى 85%. وفر في فواتير الكهرباء واستمتع بالراحة طوال العام.',
'<h3>Expert Thermal Insulation Solutions</h3><p>Our thermal insulation services are designed to dramatically reduce heat transfer through your building envelope. Using state-of-the-art materials, we can reduce indoor temperatures by up to 85%, resulting in significant energy savings and improved comfort.</p><h4>Benefits</h4><ul><li>Up to 85% heat reduction</li><li>Lower electricity bills</li><li>Improved indoor air quality</li><li>Extended HVAC lifespan</li><li>Eco-friendly solutions</li></ul>',
'<h3>حلول العزل الحراري المتقدمة</h3><p>خدمات العزل الحراري لدينا مصممة لتقليل انتقال الحرارة بشكل كبير عبر غلاف المبنى. باستخدام مواد متطورة، يمكننا تقليل درجات الحرارة الداخلية بنسبة تصل إلى 85%، مما يؤدي إلى توفير كبير في الطاقة وتحسين الراحة.</p><h4>المميزات</h4><ul><li>تقليل الحرارة حتى 85%</li><li>خفض فواتير الكهرباء</li><li>تحسين جودة الهواء الداخلي</li><li>إطالة عمر أجهزة التكييف</li><li>حلول صديقة للبيئة</li></ul>',
'Material: High-Density Polyurethane Foam\nR-Value: R-6.5 per inch\nThickness: 25-75mm\nLifespan: 20+ years\nFire Rating: Class A',
'المادة: فوم البولي يوريثان عالي الكثافة\nقيمة العزل: R-6.5 لكل بوصة\nالسمك: 25-75 مم\nالعمر الافتراضي: 20+ سنة\nتصنيف الحريق: فئة A',
1, 1, 2),

('Transparent Wall Insulation', 'عزل شفاف للحوائط', 'transparent-wall-insulation', 'shield',
'Transparent waterproofing coating for textured walls without changing the appearance. Perfect for preserving wall aesthetics while providing protection.',
'عزل شفاف للحوائط المشطبة بدون تغير في الشكل. مثالي للحفاظ على جمال الحوائط مع توفير الحماية الكاملة من الرطوبة.',
'<h3>Transparent Wall Waterproofing</h3><p>Our transparent waterproofing solution is perfect for textured and decorative walls. It provides complete protection against water infiltration without altering the wall\'s appearance or color. The coating is invisible once dried, preserving the aesthetic appeal of your property.</p><h4>Features</h4><ul><li>Completely transparent when dry</li><li>No change to wall color or texture</li><li>Excellent water repellency</li><li>Breathable coating</li><li>UV resistant</li><li>Long-lasting protection</li></ul>',
'<h3>عزل شفاف للحوائط المشطبة</h3><p>حل العزل الشفاف لدينا مثالي للحوائط المشطبة والمزخرفة. يوفر حماية كاملة من تغلغل المياه دون تغيير مظهر الحائط أو لونه. الطلاء غير مرئي بعد الجفاف، مما يحافظ على الجمال الجمالي لممتلكاتك.</p><h4>المميزات</h4><ul><li>شفاف تماماً بعد الجفاف</li><li>لا يغير لون الحائط أو نسيجه</li><li>طارد ممتاز للمياه</li><li>طلاء مسامي</li><li>مقاوم للأشعة فوق البنفسجية</li><li>حماية طويلة الأمد</li></ul>',
'Type: Transparent Waterproof Coating\nApplication: Spray / Roller\nCoverage: 4-6 m² per liter\nDrying Time: 2-4 hours\nLifespan: 5-7 years\nFinish: Invisible / Matte',
'النوع: طلاء عزل مائي شفاف\nالتطبيق: رش / رول\nالتغطية: 4-6 م² لكل لتر\nوقت الجفاف: 2-4 ساعات\nالعمر الافتراضي: 5-7 سنوات\nالنهاية: غير مرئي / مات',
1, 1, 3),

('Fiber Glass Mesh Insulation', 'عزل بالشبك فايبر جلاس', 'fiber-glass-mesh', 'grid',
'Fiber glass mesh insulation for walls and surfaces. Provides excellent crack resistance and waterproofing protection.',
'عزل بالشبك فايبر جلاس للحوائط والأسطح. يوفر مقاومة ممتازة للشقوق وحماية عزل مائي متقدمة.',
'<h3>Fiber Glass Mesh Insulation</h3><p>Fiber glass mesh insulation is an excellent solution for reinforcing walls and preventing cracks. The mesh provides structural strength while working with waterproofing coatings to create a durable, long-lasting protective layer.</p><h4>Applications</h4><ul><li>Wall crack prevention</li><li>Surface reinforcement</li><li>Waterproofing base layer</li><li>Exterior wall protection</li><li>Tile installation support</li></ul>',
'<h3>عزل بالشبك فايبر جلاس</h3><p>عزل الشبك فايبر جلاس هو حل ممتاز لتقوية الحوائط ومنع الشقوق. توفر الشبك قوة هيكلية مع العمل مع طلاءات العزل لإنشاء طبقة حماية متينة وطويلة الأمد.</p><h4>التطبيقات</h4><ul><li>منع شقوق الحوائط</li><li>تقوية الأسطح</li><li>طبقة أساسية للعزل</li><li>حماية الحوائط الخارجية</li><li>دعم تركيب السيراميك</li></ul>',
'Material: Fiber Glass Mesh\nMesh Size: 5x5mm\nWeight: 160g/m²\nTensile Strength: High\nApplication: Embedded in coating\nLifespan: 10+ years',
'المادة: شبك فايبر جلاس\nحجم الشبكة: 5x5 مم\nالوزن: 160 جرام/م²\nقوة الشد: عالية\nالتطبيق: مدمج في الطلاء\nالعمر الافتراضي: 10+ سنوات',
1, 1, 4),

('Roof Insulation', 'عزل الأسطح', 'roof-insulation', 'roof',
'Specialized roof insulation for all building types. Protect against heat, rain, and weather damage.',
'عزل مترافق ومتخصص لجميع أنواع الأسطح. حماية شاملة ضد أمطار الشتاء وحرارة الصيف والعوامل الجوية.',
'<h3>Complete Roof Insulation Services</h3><p>Your roof is the most critical barrier against the elements. Our roof insulation services combine waterproofing and thermal insulation to create a complete protection system for your building.</p><h4>We Serve</h4><ul><li>Flat roofs</li><li>Sloped roofs</li><li>Metal roofs</li><li>Concrete roofs</li><li>Green roof systems</li></ul>',
'<h3>خدمات عزل الأسطح الشاملة</h3><p>سطح منشأتك هو الحاجز الأهم ضد العوامل الجوية. تجمع خدمات عزل الأسطح لدينا بين العزل المائي والعزل الحراري لإنشاء نظام حماية كامل لمبناك.</p><h4>نخدم</h4><ul><li>الأسطح المسطحة</li><li>الأسطح المائلة</li><li>الأسطح المعدنية</li><li>الأسطح الخرسانية</li><li>أنظمة الأسطح الخضراء</li></ul>',
'System: Dual-Layer Protection\nWaterproof Layer: SBS Modified Bitumen\nThermal Layer: XPS Foam Board\nTotal Thickness: 50-100mm\nWarranty: 10 years',
'النظام: حماية مزدوجة الطبقات\nطبقة العزل: البيتومين المعدل SBS\nطبقة العزل الحراري: ألواح فوم XPS\nالسمك الإجمالي: 50-100 مم\nالضمان: 10 سنوات',
0, 1, 5),

('Leak Repair', 'إصلاح التسريبات', 'leak-repair', 'wrench',
'Emergency leak detection and repair services. Fast response to protect your property.',
'خدمات كشف وإصلاح تسربات المياه الطارئة مع استجابة سريعة لحماية العقار من الأضرار الهيكلية.',
'<h3>Expert Leak Detection & Repair</h3><p>Water leaks can cause severe structural damage if not addressed promptly. Our leak repair team uses advanced detection equipment to locate the source of leaks and implement effective, long-lasting repairs.</p><h4>Our Services</h4><ul><li>Infrared leak detection</li><li>Moisture mapping</li><li>Injection grouting</li><li>Crack sealing</li><li>Joint waterproofing</li><li>Emergency repairs</li></ul>',
'<h3>كشف وإصلاح التسريبات المتقدم</h3><p>يمكن لتسريبات المياه أن تسبب أضراراً هيكلية خطيرة إذا لم تتم معالجتها بسرعة. يستخدم فريق إصلاح التسريبات لدينا معدات كشف متقدمة لتحديد مصدر التسريبات وتنفيذ إصلاحات فعالة وطويلة الأمد.</p><h4>خدماتنا</h4><ul><li>كشف التسريبات بالأشعة تحت الحمراء</li><li>رسم خرائط الرطوبة</li><li>حقن الجروت</li><li>سد الشقوق</li><li>عزل المفاصل</li><li>إصلاحات طارئة</li></ul>',
'Detection: Infrared Thermography\nRepair Method: Polyurethane Injection\nCuring Time: 24-48 hours\nWarranty: 5 years\nResponse Time: Same day',
'الكشف: التصوير الحراري بالأشعة تحت الحمراء\nطريقة الإصلاح: حقن البولي يوريثان\nوقت التصلب: 24-48 ساعة\nالضمان: 5 سنوات\nوقت الاستجابة: نفس اليوم',
0, 1, 6),

('Concrete Protection', 'حماية الخرسانة', 'concrete-protection', 'shield',
'Advanced concrete protection coatings to extend the life of your structures.',
'طلاءات وتغطيات معالجة وحماية الخرسانة المتقدمة لإطالة العمر الافتراضي للمنشآت والمباني.',
'<h3>Concrete Protection Systems</h3><p>Concrete structures are constantly exposed to environmental stressors. Our concrete protection systems create an invisible barrier that prevents water infiltration, chemical attack, and carbonation damage.</p>',
'<h3>أنظمة حماية الخرسانة</h3><p>هياكل الخرسانة معرضة باستمرار للإجهادات البيئية. أنظمة حماية الخرسانة لدينا تنشئ حاجزاً غير مرئي يمنع تغلغل المياه والهجمات الكيميائية وتلف الكربنة.</p>',
'Coating Type: Crystalline Waterproofing\nPenetration: Up to 300mm\nChemical Resistance: pH 3-11\nLifespan: Permanent\nCertification: ACI Compliant',
'نوع الطلاء: العزل البلوري بالكريستال\nالاختراق: حتى 300 مم\nمقاومة المواد الكيميائية: pH 3-11\nالعمر الافتراضي: دائم\nالاعتماد: متوافق مع ACI',
0, 1, 7),

('Maintenance', 'الصيانة', 'maintenance', 'tools',
'Regular maintenance programs to ensure your insulation systems perform optimally.',
'برامج صيانة وفحص دوري متكاملة لضمان عمل أنظمة العزل المائي والحراري بكفاءة عالية دائمًا.',
'<h3>Preventive Maintenance Programs</h3><p>Regular maintenance is key to ensuring the longevity and performance of your waterproofing and insulation systems. Our comprehensive maintenance programs include scheduled inspections, repairs, and performance assessments.</p>',
'<h3>برامج الصيانة الوقائية</h3><p>الصيانة الدورية هي مفتاح ضمان طول العمر وأداء أنظمة العزل المائي والحراري لديك. تشمل برامج الصيانة الشاملة لدينا فحوصات مجدولة وإصلاحات وتقييمات الأداء.</p>',
'Frequency: Quarterly / Bi-Annual\nInspection: Visual + Infrared\nReporting: Detailed condition report\nResponse: 24-hour emergency\nCoverage: Full system warranty',
'التكرار: ربع سنوي / نصف سنوي\nالفحص: بصري + بالأشعة تحت الحمراء\nالتقارير: تقرير حالة مفصل\nالاستجابة: طوارئ 24 ساعة\nالتغطية: ضمان النظام الكامل',
0, 1, 8);

-- Re-enable foreign key checks
SET FOREIGN_KEY_CHECKS = 1;
