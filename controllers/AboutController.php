<?php
class AboutController extends Controller
{
    public function index(): void
    {
        $isRtl = Language::isRtl();
        $title = $isRtl ? 'من نحن | شركة الصاوي للعزل المائي والحراري' : 'About Us | Al Sawy Waterproofing & Thermal Insulation';
        $description = $isRtl ? 'تعرف على شركة الصاوي للعزل المائي والحراري في المنصورة، مصر. أكثر من 10 سنوات من الخبرة تحت إشراف المهندس سامح الصاوي. أكثر من 1000 مشروع ناجح في جميع محافظات مصر.' : 'Discover Al Sawy Waterproofing & Thermal Insulation in Mansoura, Egypt. Over 10 years of expertise under Eng. Sameh Al Sawy supervision. Over 1000 successful projects across Egypt.';
        
        $this->setTitle($title);
        $this->setMeta($description);
        $this->setKeywords($isRtl ? 'من نحن, شركة الصاوي, المهندس سامح الصاوي, عزل مائي, عزل حراري, المنصورة, مصر, خبرة عزل' : 'about us, Al Sawy, Eng. Sameh Al Sawy, waterproofing, thermal insulation, Mansoura, Egypt, insulation expertise');
        $this->setBreadcrumbs([
            ['label' => __('home'), 'url' => ''],
            ['label' => __('about')]
        ]);
        $this->data['aboutSchema'] = SEO::aboutPageSchema();
        $this->render('about');
    }
}
