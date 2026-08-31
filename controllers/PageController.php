<?php
/**
 * ==========================================================
 * Al Sawy Waterproofing — Page Controller (Generic pages)
 * ==========================================================
 */

class PageController extends Controller
{
    public function notFound(): void
    {
        http_response_code(404);
        $this->setTitle('404 Page Not Found');
        $this->render('404');
    }

    public function privacy(): void
    {
        $isRtl = Language::isRtl();
        $title = $isRtl ? 'سياسة الخصوصية | شركة الصاوي للعزل' : 'Privacy Policy | Al Sawy Waterproofing';
        $description = $isRtl ? 'سياسة الخصوصية لشركة الصاوي للعزل المائي والحراري. نحن نلتزم بحماية خصوصية زوار موقعنا وعملائنا في مصر.' : 'Privacy Policy for Al Sawy Waterproofing & Thermal Insulation. We are committed to protecting the privacy of our website visitors and customers in Egypt.';
        
        $this->setTitle($title);
        $this->setMeta($description);
        $this->setKeywords($isRtl ? 'سياسة الخصوصية, حماية البيانات, خصوصية المستخدم, شركة الصاوي' : 'privacy policy, data protection, user privacy, Al Sawy');
        $this->setBreadcrumbs([
            ['label' => __('home'), 'url' => ''],
            ['label' => Language::isRtl() ? 'سياسة الخصوصية' : 'Privacy Policy']
        ]);
        $this->render('privacy');
    }

    public function terms(): void
    {
        $isRtl = Language::isRtl();
        $title = $isRtl ? 'الشروط والأحكام | شركة الصاوي للعزل' : 'Terms of Service | Al Sawy Waterproofing';
        $description = $isRtl ? 'الشروط والأحكام لخدمات شركة الصاوي للعزل المائي والحراري. ضمانات الخدمات والمسؤوليات والاتفاقيات.' : 'Terms of Service for Al Sawy Waterproofing services. Service warranties, liabilities, and agreements.';
        
        $this->setTitle($title);
        $this->setMeta($description);
        $this->setKeywords($isRtl ? 'الشروط والأحكام, ضمان الخدمات, اتفاقيات العمل, شركة الصاوي' : 'terms of service, service warranties, work agreements, Al Sawy');
        $this->setBreadcrumbs([
            ['label' => __('home'), 'url' => ''],
            ['label' => Language::isRtl() ? 'الشروط والأحكام' : 'Terms of Service']
        ]);
        $this->render('terms');
    }
}
