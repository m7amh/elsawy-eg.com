-- ==========================================================
-- Al Sawy Waterproofing — Seed Data
-- ==========================================================

USE `elsawy_eg`;

-- ==========================================================
-- Admin User (password: Admin@2024)
-- ==========================================================
INSERT INTO `users` (`name`, `email`, `password`, `role`, `is_active`) VALUES
('Sameh Al Sawy', 'admin@elsawy-eg.com', '$argon2id$v=19$m=65536,t=4,p=3$dGVzdHNhbHQxMjM0NQ$K3kCYqdPmMiPLGYRVGodBvaKk8RQIV6k/JGpHEaHnSk', 'super_admin', 1);

-- ==========================================================
-- Categories
-- ==========================================================
INSERT INTO `categories` (`name`, `name_ar`, `slug`, `type`, `sort_order`) VALUES
('Waterproofing', 'العزل المائي', 'waterproofing', 'project', 1),
('Thermal Insulation', 'العزل الحراري', 'thermal-insulation', 'project', 2),
('Roof Insulation', 'عزل الأسطح', 'roof-insulation', 'project', 3),
('Transparent Wall Insulation', 'عزل شفاف للحوائط', 'transparent-wall-insulation', 'project', 4),
('Fiber Glass Mesh', 'عزل بالشبك فايبر جلاس', 'fiber-glass-mesh', 'project', 5),
('Leak Repair', 'إصلاح التسربات', 'leak-repair', 'project', 6),
('Residential', 'سكني', 'residential', 'gallery', 1),
('Commercial', 'تجاري', 'commercial', 'gallery', 2),
('Industrial', 'صناعي', 'industrial', 'gallery', 3);

-- ==========================================================
-- Services
-- ==========================================================
INSERT INTO `services` (`title`, `title_ar`, `slug`, `icon`, `short_description`, `short_description_ar`, `description`, `specifications`, `is_featured`, `is_active`, `sort_order`) VALUES

('Waterproofing', 'العزل المائي', 'waterproofing', 'water-drop',
'Complete waterproofing solutions for roofs, basements, and foundations. Protect your property from water damage with our premium materials.',
'حلول عزل مائي متكاملة للأسطح والبدومات والقواعد. احمِ منشأتك من أضرار المياه بأجود المواد والتقنيات المعتمدة.',
'<h3>Professional Waterproofing Services</h3><p>At Al Sawy Waterproofing, we provide comprehensive waterproofing solutions using the latest technologies and premium materials. Our expert team ensures that your property is fully protected against water infiltration, leaks, and moisture damage.</p><h4>Our Process</h4><ul><li>Thorough inspection and assessment</li><li>Surface preparation and cleaning</li><li>Application of primer coat</li><li>Multi-layer waterproofing membrane</li><li>Protective topcoat application</li><li>Quality testing and certification</li></ul><p>We use internationally certified materials that provide long-lasting protection for 10+ years, even in the harshest weather conditions.</p>',
'Material: Modified Bitumen Membrane\nThickness: 3-4mm\nLifespan: 10-15 years\nTemperature Range: -20°C to 150°C\nCertification: ISO 9001',
1, 1, 1),

('Thermal Insulation', 'العزل الحراري', 'thermal-insulation', 'temperature',
'Advanced thermal insulation systems that reduce heat by up to 85%. Save energy and stay comfortable all year round.',
'أنظمة عزل حراري متطورة تخفض درجات الحرارة حتى 85%. وفر في فواتير الكهرباء واستمتع بالراحة طوال العام.',
'<h3>Expert Thermal Insulation Solutions</h3><p>Our thermal insulation services are designed to dramatically reduce heat transfer through your building envelope. Using state-of-the-art materials, we can reduce indoor temperatures by up to 85%, resulting in significant energy savings and improved comfort.</p><h4>Benefits</h4><ul><li>Up to 85% heat reduction</li><li>Lower electricity bills</li><li>Improved indoor air quality</li><li>Extended HVAC lifespan</li><li>Eco-friendly solutions</li></ul>',
'Material: High-Density Polyurethane Foam\nR-Value: R-6.5 per inch\nThickness: 25-75mm\nLifespan: 20+ years\nFire Rating: Class A',
1, 1, 2),

('Transparent Wall Insulation', 'عزل شفاف للحوائط', 'transparent-wall-insulation', 'shield',
'Transparent waterproofing coating for textured walls without changing the appearance. Perfect for preserving wall aesthetics while providing protection.',
'عزل شفاف للحوائط المشطبة بدون تغير في الشكل. مثالي للحفاظ على جمال الحوائط مع توفير الحماية الكاملة من الرطوبة.',
'<h3>Transparent Wall Waterproofing</h3><p>Our transparent waterproofing solution is perfect for textured and decorative walls. It provides complete protection against water infiltration without altering the wall\'s appearance or color. The coating is invisible once dried, preserving the aesthetic appeal of your property.</p><h4>Features</h4><ul><li>Completely transparent when dry</li><li>No change to wall color or texture</li><li>Excellent water repellency</li><li>Breathable coating</li><li>UV resistant</li><li>Long-lasting protection</li></ul>',
'Type: Transparent Waterproof Coating\nApplication: Spray / Roller\nCoverage: 4-6 m² per liter\nDrying Time: 2-4 hours\nLifespan: 5-7 years\nFinish: Invisible / Matte',
1, 1, 3),

('Fiber Glass Mesh Insulation', 'عزل بالشبك فايبر جلاس', 'fiber-glass-mesh', 'grid',
'Fiber glass mesh insulation for walls and surfaces. Provides excellent crack resistance and waterproofing protection.',
'عزل بالشبك فايبر جلاس للحوائط والأسطح. يوفر مقاومة ممتازة للشقوق وحماية عزل مائي متقدمة.',
'<h3>Fiber Glass Mesh Insulation</h3><p>Fiber glass mesh insulation is an excellent solution for reinforcing walls and preventing cracks. The mesh provides structural strength while working with waterproofing coatings to create a durable, long-lasting protective layer.</p><h4>Applications</h4><ul><li>Wall crack prevention</li><li>Surface reinforcement</li><li>Waterproofing base layer</li><li>Exterior wall protection</li><li>Tile installation support</li></ul>',
'Material: Fiber Glass Mesh\nMesh Size: 5x5mm\nWeight: 160g/m²\nTensile Strength: High\nApplication: Embedded in coating\nLifespan: 10+ years',
1, 1, 4),

('Roof Insulation', 'عزل الأسطح', 'roof-insulation', 'roof',
'Specialized roof insulation for all building types. Protect against heat, rain, and weather damage.',
'عزل مترافق ومتخصص لجميع أنواع الأسطح. حماية شاملة ضد أمطار الشتاء وحرارة الصيف والعوامل الجوية.',
'<h3>Complete Roof Insulation Services</h3><p>Your roof is the most critical barrier against the elements. Our roof insulation services combine waterproofing and thermal insulation to create a complete protection system for your building.</p><h4>We Serve</h4><ul><li>Flat roofs</li><li>Sloped roofs</li><li>Metal roofs</li><li>Concrete roofs</li><li>Green roof systems</li></ul>',
'System: Dual-Layer Protection\nWaterproof Layer: SBS Modified Bitumen\nThermal Layer: XPS Foam Board\nTotal Thickness: 50-100mm\nWarranty: 10 years',
0, 1, 5),

('Leak Repair', 'إصلاح التسريبات', 'leak-repair', 'wrench',
'Emergency leak detection and repair services. Fast response to protect your property.',
'خدمات كشف وإصلاح تسربات المياه الطارئة مع استجابة سريعة لحماية العقار من الأضرار الهيكلية.',
'<h3>Expert Leak Detection & Repair</h3><p>Water leaks can cause severe structural damage if not addressed promptly. Our leak repair team uses advanced detection equipment to locate the source of leaks and implement effective, long-lasting repairs.</p><h4>Our Services</h4><ul><li>Infrared leak detection</li><li>Moisture mapping</li><li>Injection grouting</li><li>Crack sealing</li><li>Joint waterproofing</li><li>Emergency repairs</li></ul>',
'Detection: Infrared Thermography\nRepair Method: Polyurethane Injection\nCuring Time: 24-48 hours\nWarranty: 5 years\nResponse Time: Same day',
0, 1, 6),

('Concrete Protection', 'حماية الخرسانة', 'concrete-protection', 'shield',
'Advanced concrete protection coatings to extend the life of your structures.',
'طلاءات وتغطيات معالجة وحماية الخرسانة المتقدمة لإطالة العمر الافتراضي للمنشآت والمباني.',
'<h3>Concrete Protection Systems</h3><p>Concrete structures are constantly exposed to environmental stressors. Our concrete protection systems create an invisible barrier that prevents water infiltration, chemical attack, and carbonation damage.</p>',
'Coating Type: Crystalline Waterproofing\nPenetration: Up to 300mm\nChemical Resistance: pH 3-11\nLifespan: Permanent\nCertification: ACI Compliant',
0, 1, 7),

('Maintenance', 'الصيانة', 'maintenance', 'tools',
'Regular maintenance programs to ensure your insulation systems perform optimally.',
'برامج صيانة وفحص دوري متكاملة لضمان عمل أنظمة العزل المائي والحراري بكفاءة عالية دائمًا.',
'<h3>Preventive Maintenance Programs</h3><p>Regular maintenance is key to ensuring the longevity and performance of your waterproofing and insulation systems. Our comprehensive maintenance programs include scheduled inspections, repairs, and performance assessments.</p>',
'Frequency: Quarterly / Bi-Annual\nInspection: Visual + Infrared\nReporting: Detailed condition report\nResponse: 24-hour emergency\nCoverage: Full system warranty',
0, 1, 8);

-- ==========================================================
-- Service Benefits
-- ==========================================================
INSERT INTO `service_benefits` (`service_id`, `benefit`, `benefit_ar`, `icon`, `sort_order`) VALUES
(1, '100% Waterproof Protection', 'حماية كاملة من المياه', 'check', 1),
(1, '10+ Year Warranty', 'ضمان 10+ سنوات', 'shield', 2),
(1, 'ISO Certified Materials', 'مواد معتمدة دولياً', 'certificate', 3),
(1, 'Expert Installation Team', 'فريق تركيب متخصص', 'team', 4),
(2, 'Up to 85% Heat Reduction', 'تقليل الحرارة حتى 85%', 'temperature', 1),
(2, 'Lower Energy Bills', 'خفض فواتير الكهرباء', 'savings', 2),
(2, 'Eco-Friendly Materials', 'مواد صديقة للبيئة', 'leaf', 3),
(2, '20+ Year Lifespan', 'عمر افتراضي 20+ سنة', 'clock', 4),
(3, 'Complete Roof Protection', 'حماية كاملة للسطح', 'roof', 1),
(3, 'All Roof Types', 'جميع أنواع الأسطح', 'building', 2),
(3, 'Weather Resistant', 'مقاوم للعوامل الجوية', 'cloud', 3),
(4, 'Seamless Application', 'تطبيق بدون فواصل', 'spray', 1),
(4, 'Highest R-Value', 'أعلى قيمة عزل', 'chart', 2),
(4, 'Quick Installation', 'تركيب سريع', 'clock', 3);

-- ==========================================================
-- Sample Projects
-- ==========================================================
INSERT INTO `projects` (`title`, `title_ar`, `slug`, `description`, `client`, `location`, `area`, `duration`, `completion_date`, `category_id`, `service_id`, `is_featured`, `is_active`, `sort_order`) VALUES

('Villa Waterproofing — New Mansoura', 'عزل فيلا — المنصورة الجديدة', 'villa-waterproofing-new-mansoura',
'Complete waterproofing system installed for a luxury villa in New Mansoura. The project included roof waterproofing, basement protection, and bathroom waterproofing using premium SBS modified bitumen membranes.',
'Private Residence', 'New Mansoura', '450 sqm', '2 weeks', '2024-06-15', 1, 1, 1, 1, 1),

('Commercial Building Thermal Insulation', 'عزل حراري لمبنى تجاري', 'commercial-thermal-insulation',
'Large-scale thermal insulation project for a 5-story commercial building. Advanced thermal insulation materials were applied to the entire roof area, reducing indoor temperature by 82%.',
'Al Nour Trading Co.', 'Mansoura City Center', '2,000 sqm', '3 weeks', '2024-05-20', 2, 2, 1, 1, 2),

('Factory Roof Insulation', 'عزل سقف مصنع', 'factory-roof-insulation',
'Industrial-grade roof insulation for a food processing factory. The project required specialized materials to meet food safety standards while providing maximum thermal protection.',
'Delta Foods Factory', 'Industrial Zone, Mansoura', '5,000 sqm', '4 weeks', '2024-04-10', 3, 3, 1, 1, 3),

('Residential Complex Wall Insulation', 'عزل حوائط مجمع سكني', 'residential-wall-insulation',
'Transparent wall insulation and fiber glass mesh applied to a 20-unit residential complex. Each unit received customized insulation to address specific thermal bridging issues while preserving wall aesthetics.',
'Al Eman Housing', 'Talkha', '3,500 sqm', '5 weeks', '2024-03-25', 4, 4, 1, 1, 4),

('Hospital Waterproofing & Insulation', 'عزل مستشفى', 'hospital-waterproofing',
'Comprehensive waterproofing and thermal insulation for a healthcare facility. The project required minimal disruption to ongoing hospital operations.',
'Al Salam Hospital', 'Mansoura', '8,000 sqm', '6 weeks', '2024-02-15', 1, 1, 1, 1, 5),

('School Building Renovation', 'تجديد مبنى مدرسة', 'school-building-renovation',
'Complete roof renovation including waterproofing and thermal insulation for a public school. The project was completed during summer break to avoid disruption.',
'Ministry of Education', 'Mit Ghamr', '1,800 sqm', '3 weeks', '2024-01-20', 3, 3, 0, 1, 6);

-- ==========================================================
-- Testimonials
-- ==========================================================
INSERT INTO `testimonials` (`client_name`, `client_name_ar`, `client_title`, `content`, `content_ar`, `rating`, `is_approved`, `is_featured`) VALUES

('Ahmed Hassan', 'أحمد حسن', 'Villa Owner, New Mansoura',
'Al Sawy Waterproofing did an incredible job on my villa. After years of dealing with leaks every winter, their team completely solved the problem. The quality of work is outstanding, and the team was professional and respectful. Highly recommended!',
'قامت شركة الصاوي بعمل رائع في فيلتي. بعد سنوات من التعامل مع التسربات كل شتاء، حل فريقهم المشكلة تماماً. جودة العمل ممتازة والفريق محترف.',
5, 1, 1),

('Dr. Mohamed Ali', 'د. محمد علي', 'Hospital Director',
'We chose Al Sawy for our hospital insulation project because of their reputation for quality. They exceeded our expectations. The thermal insulation reduced our cooling costs by 60%, and the waterproofing has been flawless. Exceptional service from start to finish.',
'اخترنا الصاوي لمشروع عزل المستشفى بسبب سمعتهم في الجودة. تجاوزوا توقعاتنا تماماً.',
5, 1, 1),

('Eng. Fatma El-Sayed', 'م. فاطمة السيد', 'Property Developer',
'As a developer, I need reliable insulation contractors. Al Sawy has been my go-to for the past 5 years. Their work quality, professionalism, and competitive pricing make them the best in the Delta region.',
'كمطورة عقارية، أحتاج مقاولين عزل موثوقين. شركة الصاوي هي خياري الأول منذ 5 سنوات.',
5, 1, 1),

('Omar Khaled', 'عمر خالد', 'Factory Owner',
'The foam insulation Al Sawy installed in our factory has made a tremendous difference. Our energy bills dropped significantly, and our workers are much more comfortable. Professional work at a fair price.',
'العزل بالفوم الذي ركبته شركة الصاوي في مصنعنا أحدث فرقاً كبيراً. انخفضت فواتير الكهرباء بشكل ملحوظ.',
5, 1, 1),

('Mariam Nasser', 'مريم ناصر', 'Homeowner',
'I had a serious leak problem in my apartment. Al Sawy responded quickly, identified the issue, and fixed it within a day. Their prices are fair, and the work quality is excellent. I would not hesitate to recommend them.',
'كان لدي مشكلة تسريب خطيرة في شقتي. استجابت شركة الصاوي بسرعة وحلت المشكلة في يوم واحد.',
4, 1, 0);

-- ==========================================================
-- Blog Categories
-- ==========================================================
INSERT INTO `blog_categories` (`name`, `name_ar`, `slug`) VALUES
('Waterproofing Tips', 'نصائح العزل المائي', 'waterproofing-tips'),
('Thermal Insulation', 'العزل الحراري', 'thermal-insulation'),
('Maintenance', 'الصيانة', 'maintenance'),
('Industry News', 'أخبار الصناعة', 'industry-news');

-- ==========================================================
-- Blog Posts
-- ==========================================================
INSERT INTO `blog_posts` (`title`, `title_ar`, `slug`, `excerpt`, `content`, `category_id`, `author_id`, `status`, `published_at`) VALUES

('Top 5 Signs Your Roof Needs Waterproofing', 'أهم 5 علامات تدل على حاجة سطحك للعزل', 'top-5-signs-roof-needs-waterproofing',
'Learn to identify the early warning signs that your roof needs professional waterproofing before costly damage occurs.',
'<h2>Don''t Wait for a Flood — Spot the Signs Early</h2><p>Water damage is one of the most expensive problems a property owner can face. The good news is that most waterproofing issues give early warning signs. Here are the top 5 signs that your roof needs professional attention:</p><h3>1. Water Stains on Ceilings</h3><p>Brown or yellowish stains on your ceiling are a clear indicator of water infiltration. These stains mean water has already penetrated your roof membrane and is seeping through the concrete.</p><h3>2. Peeling Paint or Wallpaper</h3><p>When moisture gets behind walls, it causes paint to bubble, peel, or flake. This is especially common in upper floors and near roof connections.</p><h3>3. Mold or Mildew Growth</h3><p>Persistent mold growth, especially in corners and near the ceiling, indicates excessive moisture — often from a compromised roof.</p><h3>4. Cracked or Blistered Roof Surface</h3><p>Visible cracks, blisters, or deterioration on your roof surface mean the waterproofing layer has failed and needs replacement.</p><h3>5. Higher Than Normal Energy Bills</h3><p>When waterproofing fails, insulation effectiveness drops. This leads to increased heating/cooling costs as your HVAC works harder.</p><h3>Take Action Now</h3><p>If you notice any of these signs, contact Al Sawy Waterproofing for a free inspection. Early detection can save you thousands in repair costs.</p>',
1, 1, 'published', '2024-06-01 10:00:00'),

('How Thermal Insulation Saves You Money', 'كيف يوفر العزل الحراري أموالك', 'thermal-insulation-saves-money',
'Discover how investing in thermal insulation can reduce your energy bills by up to 60% and provide year-round comfort.',
'<h2>The Smart Investment in Your Property</h2><p>Thermal insulation is not just about comfort — it''s a smart financial decision that pays for itself within 2-3 years through energy savings.</p><h3>How It Works</h3><p>Heat naturally flows from warm areas to cool areas. In summer, heat enters your building through the roof and walls. In winter, heat escapes. Thermal insulation creates a barrier that dramatically slows this heat transfer.</p><h3>Real Numbers</h3><p>A typical uninsulated building in Egypt loses up to 70% of its cooling efficiency through the roof. With proper thermal insulation, you can:</p><ul><li>Reduce cooling costs by 40-60%</li><li>Maintain comfortable indoor temperatures</li><li>Extend the lifespan of your AC units</li><li>Reduce your carbon footprint</li></ul><h3>ROI Calculation</h3><p>For a 200 sqm roof, thermal insulation costs approximately EGP 50,000-80,000. With monthly savings of EGP 2,000-3,000 on electricity, the investment pays for itself in under 3 years.</p>',
2, 1, 'published', '2024-05-15 10:00:00'),

('Complete Guide to Foam Insulation', 'الدليل الشامل للعزل بالفوم', 'complete-guide-foam-insulation',
'Everything you need to know about spray foam insulation: types, benefits, installation process, and costs.',
'<h2>Understanding Spray Foam Insulation</h2><p>Spray foam insulation has revolutionized the insulation industry. This comprehensive guide covers everything you need to know about this advanced insulation technology.</p><h3>Types of Spray Foam</h3><h4>Open-Cell Foam</h4><p>Lighter and less expensive, open-cell foam is ideal for interior applications and sound dampening.</p><h4>Closed-Cell Foam</h4><p>Denser and more effective, closed-cell foam provides superior thermal resistance, moisture protection, and structural reinforcement.</p><h3>The Installation Process</h3><ol><li>Surface preparation and cleaning</li><li>Masking and protection of surrounding areas</li><li>Application of foam using specialized equipment</li><li>Foam expansion and curing (24 hours)</li><li>Trimming and finishing</li><li>Quality inspection</li></ol>',
2, 1, 'published', '2024-04-20 10:00:00');

-- ==========================================================
-- FAQs
-- ==========================================================
INSERT INTO `faqs` (`question`, `question_ar`, `answer`, `answer_ar`, `service_id`, `is_active`, `sort_order`) VALUES

('How long does waterproofing last?', 'كم يدوم العزل المائي؟',
'Professional waterproofing using premium materials typically lasts 10-15 years. With proper maintenance, some systems can last 20+ years. We provide a comprehensive warranty with all our waterproofing installations.',
'العزل المائي المحترف باستخدام مواد عالية الجودة يدوم عادة 10-15 سنة. مع الصيانة المناسبة، يمكن لبعض الأنظمة أن تستمر أكثر من 20 سنة.',
1, 1, 1),

('How much does waterproofing cost per square meter?', 'كم تكلفة العزل المائي للمتر المربع؟',
'The cost varies depending on the type of waterproofing system, the condition of the surface, and the scope of work. On average, waterproofing costs between EGP 150-350 per square meter. Contact us for a free detailed quote for your specific project.',
'تختلف التكلفة حسب نوع نظام العزل وحالة السطح ونطاق العمل. في المتوسط تتراوح تكلفة العزل بين 150-350 جنيه للمتر المربع.',
1, 1, 2),

('What is the best insulation for Egyptian climate?', 'ما هو أفضل عزل لمناخ مصر؟',
'For Egypt''s hot climate, we recommend spray foam insulation (polyurethane) for thermal protection and SBS modified bitumen for waterproofing. The combination provides maximum protection against both heat and moisture. Our experts can assess your specific needs and recommend the optimal solution.',
'لمناخ مصر الحار، نوصي بعزل الرش الرغوي (بولي يوريثان) للحماية الحرارية وبيتومين SBS المعدل للعزل المائي.',
2, 1, 3),

('Do you provide free inspections?', 'هل تقدمون معاينات مجانية؟',
'Yes! We provide free on-site inspections for all potential projects. Our expert team will assess your property, identify any issues, and provide a detailed quote — all at no cost to you. Simply call us or submit a request through our website.',
'نعم! نقدم معاينات مجانية في الموقع لجميع المشاريع المحتملة. سيقوم فريقنا المتخصص بتقييم عقارك وتحديد أي مشاكل وتقديم عرض سعر مفصل.',
NULL, 1, 4),

('Can waterproofing be applied during rain?', 'هل يمكن تطبيق العزل أثناء المطر؟',
'No, waterproofing materials require dry conditions for proper application and curing. The surface must be completely dry, and we need at least 24-48 hours of dry weather after application. We always check the weather forecast before scheduling work.',
'لا، تتطلب مواد العزل ظروفاً جافة للتطبيق والمعالجة الصحيحة. يجب أن يكون السطح جافاً تماماً.',
1, 1, 5),

('What is spray foam insulation?', 'ما هو العزل بالرش الرغوي؟',
'Spray foam insulation is a type of insulation that is sprayed as a liquid and expands into a solid foam. It creates an airtight seal that provides excellent thermal insulation, moisture protection, and structural reinforcement. It has the highest R-value (thermal resistance) per inch of any commercial insulation material.',
'العزل بالرش الرغوي هو نوع من العزل يتم رشه كسائل ويتمدد إلى رغوة صلبة. يخلق حاجزاً محكماً يوفر عزلاً حرارياً ممتازاً.',
4, 1, 6),

('How long does the installation process take?', 'كم تستغرق عملية التركيب؟',
'Installation time depends on the project scope. A typical residential roof (200-400 sqm) takes 3-5 days. Larger commercial projects may take 2-4 weeks. We provide a detailed timeline during the quotation phase and always strive to complete projects on schedule.',
'يعتمد وقت التركيب على نطاق المشروع. سقف سكني نموذجي (200-400 متر مربع) يستغرق 3-5 أيام.',
NULL, 1, 7),

('Do you offer warranties?', 'هل تقدمون ضمانات؟',
'Yes, we offer comprehensive warranties on all our work. Waterproofing systems come with a 5-10 year warranty, thermal insulation has a 10-year warranty, and spray foam insulation carries a 15-year warranty. Our warranties cover both materials and workmanship.',
'نعم، نقدم ضمانات شاملة على جميع أعمالنا. أنظمة العزل المائي تأتي بضمان 5-10 سنوات.',
NULL, 1, 8);

-- ==========================================================
-- Settings
-- ==========================================================
INSERT INTO `settings` (`setting_key`, `setting_value`, `setting_group`) VALUES
('site_name', 'Al Sawy Waterproofing', 'general'),
('site_name_ar', 'شركة الصاوي للعزل المائي والحراري', 'general'),
('tagline', 'Premium Waterproofing & Thermal Insulation Solutions', 'general'),
('phone_primary', '01558711004', 'contact'),
('phone_secondary', '01001345291', 'contact'),
('phone_landline', '0502052256', 'contact'),
('whatsapp', '201558711004', 'contact'),
('email', 'info@elsawy-eg.com', 'contact'),
('address', 'Mubarak City, Mansoura, Egypt', 'contact'),
('facebook', 'https://www.facebook.com/profile.php?id=61567787082800', 'social'),
('working_hours', 'Saturday - Thursday: 9:00 AM - 6:00 PM', 'contact'),
('meta_description', 'Al Sawy Waterproofing & Thermal Insulation — Premium waterproofing, foam insulation, bitumen, and roof protection services in Mansoura, Egypt.', 'seo'),
('meta_keywords', 'waterproofing, thermal insulation, roof insulation, foam insulation, bitumen, leak repair, Mansoura, Egypt', 'seo'),
('projects_count', '1000', 'stats'),
('years_experience', '10', 'stats'),
('happy_clients', '850', 'stats'),
('waterproof_guarantee', '100', 'stats'),
('heat_reduction', '85', 'stats');
