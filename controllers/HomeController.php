<?php
/**
 * ==========================================================
 * Al Sawy Waterproofing — Public Home Controller
 * ==========================================================
 */

class HomeController extends Controller
{
    public function index(): void
    {
        $isRtl = Language::isRtl();
        $title = $isRtl ? 'شركة الصاوي للعزل المائي والحراري | أفضل شركة عزل في مصر' : 'Al Sawy Waterproofing & Thermal Insulation | Best Insulation Company in Egypt';
        $description = $isRtl ? 'شركة الصاوي للعزل المائي والحراري في المنصورة، مصر. خبرة 10+ سنوات في عزل الأسطح، العزل الشفاف للحوائط، عزل بالشبك فايبر جلاس، عزل حمامات ومباني بضمان 10 سنوات. إدارة المهندس سامح الصاوي.' : 'Al Sawy Waterproofing & Thermal Insulation in Mansoura, Egypt. 10+ years expertise in roof waterproofing, transparent wall insulation, fiber glass mesh, bathroom & building insulation with 10-year warranty. Under Eng. Sameh Al Sawy supervision.';
        
        $this->setTitle($title);
        $this->setMeta($description);
        $this->setKeywords($isRtl ? 'شركة عزل بمصر, عزل مائي, عزل حراري, عزل أسطح, عزل شفاف, عزل فايبر جلاس, عزل حمامات, شركة الصاوي, المنصورة, مصر' : 'waterproofing company Egypt, thermal insulation, roof waterproofing, transparent wall insulation, fiber glass mesh, bathroom insulation, Al Sawy, Mansoura, Egypt');

        // Load featured services directly via DB model or raw query
        $services = [];
        try {
            $services = Database::fetchAll("SELECT * FROM services WHERE is_active = 1 ORDER BY sort_order ASC LIMIT 6");
        } catch (\Exception $e) {
            // DB fallback
        }

        $this->render('home', [
            'featuredServices' => $services
        ]);
    }
}
