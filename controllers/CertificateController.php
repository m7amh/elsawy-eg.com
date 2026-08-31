<?php
class CertificateController extends Controller
{
    public function index(): void
    {
        $this->setTitle(Language::isRtl() ? 'الشهادات والاعتمادات' : 'Certificates');
        $this->setMeta('Our professional certifications and quality assurance credentials.');
        $this->setBreadcrumbs([
            ['label' => __('home'), 'url' => ''],
            ['label' => Language::isRtl() ? 'الشهادات' : 'Certificates']
        ]);

        $certificates = [];
        try {
            $certificates = Database::fetchAll("SELECT * FROM certificates WHERE is_active = 1 ORDER BY sort_order ASC");
        } catch (\Exception $e) {}

        $this->render('certificates', ['certificates' => $certificates]);
    }
}
