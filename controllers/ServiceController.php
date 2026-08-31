<?php
class ServiceController extends Controller
{
    public function index(): void
    {
        $isRtl = Language::isRtl();
        $title = $isRtl ? 'خدمات العزل المائي والحراري | شركة الصاوي' : 'Waterproofing & Thermal Insulation Services | Al Sawy';
        $description = $isRtl ? 'خدمات عزل شاملة من شركة الصاوي: عزل مائي للأسطح، عزل حراري، عزل شفاف للحوائط، عزل بالشبك فايبر جلاس، عزل حمامات ومطابخ، عزل شينكو، بدرومات بمصر والمنصورة.' : 'Comprehensive insulation services by Al Sawy: roof waterproofing, thermal insulation, transparent wall insulation, fiber glass mesh, bathroom & kitchen insulation, shinko waterproofing, basements in Egypt and Mansoura.';
        
        $this->setTitle($title);
        $this->setMeta($description);
        $this->setKeywords($isRtl ? 'خدمات العزل, عزل مائي, عزل حراري, عزل أسطح, عزل حوائط, عزل فايبر جلاس, عزل حمامات, خدمات عزل مصر' : 'insulation services, waterproofing, thermal insulation, roof insulation, wall insulation, fiber glass mesh, bathroom waterproofing, Egypt insulation services');
        $this->setBreadcrumbs([
            ['label' => __('home'), 'url' => ''],
            ['label' => __('services')]
        ]);

        $services = [];
        try {
            $services = Database::fetchAll("SELECT * FROM services WHERE is_active = 1 ORDER BY sort_order ASC");
        } catch (\Exception $e) {}

        $this->render('services/index', ['services' => $services]);
    }

    public function show(string $slug): void
    {
        $service = false;
        $benefits = [];
        $faqs = [];

        try {
            $service = Database::fetch("SELECT * FROM services WHERE slug = :slug AND is_active = 1 LIMIT 1", ['slug' => $slug]);
            if ($service) {
                $benefits = Database::fetchAll("SELECT * FROM service_benefits WHERE service_id = :id ORDER BY sort_order ASC", ['id' => $service['id']]);
                $faqs = Database::fetchAll("SELECT * FROM faqs WHERE service_id = :id AND is_active = 1 ORDER BY sort_order ASC", ['id' => $service['id']]);
            }
        } catch (\Exception $e) {}

        if (!$service) {
            Router::redirect('services');
            return;
        }

        $isRtl = Language::isRtl();
        $title = $isRtl && !empty($service['title_ar']) ? $service['title_ar'] : $service['title'];
        $description = $isRtl && !empty($service['short_description_ar']) ? $service['short_description_ar'] : ($service['short_description'] ?? '');
        
        $this->setTitle($title);
        $this->setMeta($description);
        $this->setKeywords($isRtl ? ($service['meta_keywords_ar'] ?? $service['meta_keywords'] ?? '') : ($service['meta_keywords'] ?? ''));
        $this->setBreadcrumbs([
            ['label' => __('home'), 'url' => ''],
            ['label' => __('services'), 'url' => 'services'],
            ['label' => $title]
        ]);

        $this->render('services/show', [
            'service'  => $service,
            'benefits' => $benefits,
            'faqs'     => $faqs,
        ]);
    }

    public function waterproofing(): void
    {
        $isRtl = Language::isRtl();
        $title = $isRtl ? 'خدمات العزل المائي الاحترافية | شركة الصاوي' : 'Professional Waterproofing Services | Al Sawy Waterproofing';
        $description = $isRtl ? 'شركة الصاوي للعزل المائي في المنصورة، مصر. خبرة 10+ سنوات في عزل الأسطح، القواعد، الحمامات، والمباني بضمان 10 سنوات.' : 'Al Sawy Waterproofing provides professional waterproofing services in Mansoura, Egypt. 10+ years of expertise in roof, foundation, bathroom, and building waterproofing with 10-year warranty.';
        
        $this->setTitle($title);
        $this->setMeta($description);
        $this->setKeywords($isRtl ? 'عزل مائي, عزل أسطح, عزل قواعد, عزل حمامات, خدمات عزل مصر, شركة عزل' : 'waterproofing, roof waterproofing, foundation waterproofing, bathroom waterproofing, Egypt waterproofing services, waterproofing company');
        $this->setBreadcrumbs([
            ['label' => __('home'), 'url' => ''],
            ['label' => __('services'), 'url' => 'services'],
            ['label' => Language::isRtl() ? 'العزل المائي' : 'Waterproofing']
        ]);
        
        $this->render('services/waterproofing');
    }

    public function thermalInsulation(): void
    {
        $isRtl = Language::isRtl();
        $title = $isRtl ? 'خدمات العزل الحراري الاحترافية | شركة الصاوي' : 'Professional Thermal Insulation Services | Al Sawy Waterproofing';
        $description = $isRtl ? 'شركة الصاوي للعزل الحراري في المنصورة، مصر. عزل حراري للأسطح والجدران يقلل استهلاك الكهرباء بنسبة 40% مع ضمان 10 سنوات.' : 'Al Sawy Waterproofing provides professional thermal insulation services in Mansoura, Egypt. Roof and wall thermal insulation reduces electricity consumption by 40% with 10-year warranty.';
        
        $this->setTitle($title);
        $this->setMeta($description);
        $this->setKeywords($isRtl ? 'عزل حراري, عزل أسطح, عزل جدران, توفير كهرباء, مواد عزل حراري, عزل حراري مصر' : 'thermal insulation, roof insulation, wall insulation, electricity savings, thermal insulation materials, Egypt thermal insulation');
        $this->setBreadcrumbs([
            ['label' => __('home'), 'url' => ''],
            ['label' => __('services'), 'url' => 'services'],
            ['label' => Language::isRtl() ? 'العزل الحراري' : 'Thermal Insulation']
        ]);
        
        $this->render('services/thermal-insulation');
    }

    public function transparentWallWaterproofing(): void
    {
        $isRtl = Language::isRtl();
        $title = $isRtl ? 'خدمات العزل الشفاف للحوائط | شركة الصاوي' : 'Transparent Wall Waterproofing Services | Al Sawy Waterproofing';
        $description = $isRtl ? 'شركة الصاوي للعزل الشفاف للحوائط في المنصورة، مصر. عزل شفاف يحافظ على المظهر الجمالي مع حماية من الرطوبة والتسريبات بضمان 10 سنوات.' : 'Al Sawy Waterproofing provides transparent wall waterproofing services in Mansoura, Egypt. Transparent insulation maintains aesthetic appearance while protecting from moisture and leaks with 10-year warranty.';
        
        $this->setTitle($title);
        $this->setMeta($description);
        $this->setKeywords($isRtl ? 'عزل شفاف, عزل حوائط, عزل زجاجي, حماية جمالية, عزل واجهات, عزل شفاف مصر' : 'transparent waterproofing, wall insulation, glass insulation, aesthetic protection, facade insulation, Egypt transparent waterproofing');
        $this->setBreadcrumbs([
            ['label' => __('home'), 'url' => ''],
            ['label' => __('services'), 'url' => 'services'],
            ['label' => Language::isRtl() ? 'العزل الشفاف للحوائط' : 'Transparent Wall Waterproofing']
        ]);
        
        $this->render('services/transparent-wall-waterproofing');
    }

    public function fiberglassMeshWaterproofing(): void
    {
        $isRtl = Language::isRtl();
        $title = $isRtl ? 'خدمات عزل الشبك فايبر جلاس | شركة الصاوي' : 'Fiberglass Mesh Waterproofing Services | Al Sawy Waterproofing';
        $description = $isRtl ? 'شركة الصاوي لعزل الشبك فايبر جلاس في المنصورة، مصر. تقوية إضافية للأسطح بشبك فايبر جلاس عالي الجودة مع ضمان 10 سنوات.' : 'Al Sawy Waterproofing provides fiberglass mesh waterproofing services in Mansoura, Egypt. Additional surface reinforcement with high-quality fiberglass mesh with 10-year warranty.';
        
        $this->setTitle($title);
        $this->setMeta($description);
        $this->setKeywords($isRtl ? 'شبك فايبر جلاس, تقوية أسطح, منع شقوق, عزل مضاف, فايبر جلاس مصر, مواد تقوية' : 'fiberglass mesh, surface reinforcement, crack prevention, additional waterproofing, Egypt fiberglass mesh, reinforcement materials');
        $this->setBreadcrumbs([
            ['label' => __('home'), 'url' => ''],
            ['label' => __('services'), 'url' => 'services'],
            ['label' => Language::isRtl() ? 'عزل الشبك فايبر جلاس' : 'Fiberglass Mesh Waterproofing']
        ]);
        
        $this->render('services/fiberglass-mesh-waterproofing');
    }

    public function roofWaterproofing(): void
    {
        $isRtl = Language::isRtl();
        $title = $isRtl ? 'خدمات عزل الأسطح الاحترافية | شركة الصاوي' : 'Professional Roof Waterproofing Services | Al Sawy Waterproofing';
        $description = $isRtl ? 'شركة الصاوي لعزل الأسطح في المنصورة، مصر. عزل أسطح احترافي بضمان 10 سنوات. حلول عزل مائي وحراري للأسطح المسطحة والمائلة.' : 'Al Sawy Waterproofing provides professional roof waterproofing services in Mansoura, Egypt. Expert roof waterproofing with 10-year warranty. Waterproofing and thermal insulation solutions for flat and sloped roofs.';
        
        $this->setTitle($title);
        $this->setMeta($description);
        $this->setKeywords($isRtl ? 'عزل أسطح, عزل سطاح مسطحة, عزل سطاح مائلة, عزل أسقف, عزل مصاعد, عزل أسطح مصر' : 'roof waterproofing, flat roof waterproofing, sloped roof waterproofing, ceiling waterproofing, elevator waterproofing, Egypt roof waterproofing');
        $this->setBreadcrumbs([
            ['label' => __('home'), 'url' => ''],
            ['label' => __('services'), 'url' => 'services'],
            ['label' => Language::isRtl() ? 'عزل الأسطح' : 'Roof Waterproofing']
        ]);
        
        $this->render('services/roof-waterproofing');
    }

    public function leakDetectionRepair(): void
    {
        $isRtl = Language::isRtl();
        $title = $isRtl ? 'خدمات كشف وإصلاح التسريبات | شركة الصاوي' : 'Leak Detection & Repair Services | Al Sawy Waterproofing';
        $description = $isRtl ? 'شركة الصاوي لكشف وإصلاح التسريبات في المنصورة، مصر. خدمات متقدمة لكشف التسريبات بمعدات حديثة وإصلاح فوري بضمان 10 سنوات.' : 'Al Sawy Waterproofing provides leak detection and repair services in Mansoura, Egypt. Advanced leak detection with modern equipment and immediate repair with 10-year warranty.';
        
        $this->setTitle($title);
        $this->setMeta($description);
        $this->setKeywords($isRtl ? 'كشف تسريبات, إصلاح تسريبات, عيوب السباكة, كشف تسرب مياه, كشف تسرب أسطح, خدمات طوارئ' : 'leak detection, leak repair, plumbing defects, water leak detection, roof leak detection, emergency services');
        $this->setBreadcrumbs([
            ['label' => __('home'), 'url' => ''],
            ['label' => __('services'), 'url' => 'services'],
            ['label' => Language::isRtl() ? 'كشف وإصلاح التسريبات' : 'Leak Detection & Repair']
        ]);
        
        $this->render('services/leak-detection-repair');
    }
}
