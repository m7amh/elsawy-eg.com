<?php
class ContactController extends Controller
{
    public function index(): void
    {
        $isRtl = Language::isRtl();
        $title = $isRtl ? 'اتصل بنا | شركة الصاوي للعزل' : 'Contact Us | Al Sawy Waterproofing';
        $description = $isRtl ? 'تواصل مع شركة الصاوي للعزل المائي والحراري للحصول على معاينة مجانية. اتصل بنا على 01558711004 أو زورنا في مدينة مبارك، المنصورة، مصر.' : 'Contact Al Sawy Waterproofing & Thermal Insulation for a free inspection. Call us at 01558711004 or visit us in Mubarak City, Mansoura, Egypt.';
        
        $this->setTitle($title);
        $this->setMeta($description);
        $this->setKeywords($isRtl ? 'اتصل بنا, تواصل معنا, شركة الصاوي, معاينة مجانية, عزل, المنصورة, مصر, هاتف, واتساب' : 'contact us, get in touch, Al Sawy, free inspection, waterproofing, Mansoura, Egypt, phone, WhatsApp');
        $this->setBreadcrumbs([
            ['label' => __('home'), 'url' => ''],
            ['label' => __('contact')]
        ]);
        $this->data['contactSchema'] = SEO::contactPageSchema();
        $this->render('contact');
    }
}
