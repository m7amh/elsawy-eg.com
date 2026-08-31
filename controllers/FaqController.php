<?php
class FaqController extends Controller
{
    public function index(): void
    {
        $isRtl = Language::isRtl();
        $title = $isRtl ? 'الأسئلة الشائعة | شركة الصاوي للعزل' : 'FAQ | Al Sawy Waterproofing';
        $description = $isRtl ? 'إجابات على الأسئلة الشائعة حول خدمات العزل المائي والحراري، الأسعار، الضمان، والتقنيات المستخدمة من قبل شركة الصاوي.' : 'Find answers to common questions about waterproofing, thermal insulation, pricing, warranty, and techniques used by Al Sawy company.';
        
        $this->setTitle($title);
        $this->setMeta($description);
        $this->setKeywords($isRtl ? 'أسئلة شائعة, عزل مائي, عزل حراري, أسعار العزل, ضمان العزل, شركة الصاوي' : 'FAQ, waterproofing questions, thermal insulation, insulation pricing, warranty, Al Sawy');
        $this->setBreadcrumbs([
            ['label' => __('home'), 'url' => ''],
            ['label' => Language::isRtl() ? 'الأسئلة الشائعة' : 'FAQ']
        ]);

        $faqs = [];
        try {
            $faqs = Database::fetchAll("SELECT f.*, s.title as service_title, s.title_ar as service_title_ar FROM faqs f LEFT JOIN services s ON f.service_id = s.id WHERE f.is_active = 1 ORDER BY f.sort_order ASC");
        } catch (\Exception $e) {}

        $this->data['schemaFaq'] = SEO::faqSchema($faqs);
        $this->render('faq', ['faqs' => $faqs]);
    }
}
