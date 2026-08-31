<?php
class TestimonialController extends Controller
{
    public function index(): void
    {
        $this->setTitle(Language::isRtl() ? 'آراء العملاء' : 'Client Testimonials');
        $this->setMeta('Read what our clients say about Al Sawy Waterproofing services.');
        $this->setBreadcrumbs([
            ['label' => __('home'), 'url' => ''],
            ['label' => Language::isRtl() ? 'آراء العملاء' : 'Testimonials']
        ]);

        $testimonials = [];
        try {
            $testimonials = Database::fetchAll("SELECT * FROM testimonials WHERE is_approved = 1 ORDER BY is_featured DESC, created_at DESC");
        } catch (\Exception $e) {}

        $this->render('testimonials', ['testimonials' => $testimonials]);
    }
}
