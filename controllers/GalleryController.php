<?php
class GalleryController extends Controller
{
    public function index(): void
    {
        $this->setTitle(Language::isRtl() ? 'معرض الصور' : 'Photo Gallery');
        $this->setMeta('Browse our gallery of waterproofing and insulation project photos in Mansoura, Egypt.');
        $this->setBreadcrumbs([
            ['label' => __('home'), 'url' => ''],
            ['label' => __('gallery')]
        ]);

        $category = $this->query('category');
        $gallery = [];
        $categories = [];
        try {
            $sql = "SELECT * FROM gallery WHERE is_active = 1";
            $params = [];
            if ($category) {
                $sql .= " AND category_id = :cat";
                $params['cat'] = (int)$category;
            }
            $sql .= " ORDER BY sort_order ASC, created_at DESC";
            $gallery = Database::fetchAll($sql, $params);
            $categories = Database::fetchAll("SELECT * FROM categories WHERE type = 'gallery' ORDER BY sort_order ASC");
        } catch (\Exception $e) {}

        // Generate ImageObject Schema for Google Images
        $imageSchema = $this->generateImageSchema($gallery);

        $this->render('gallery', [
            'gallery'    => $gallery,
            'categories' => $categories,
            'currentCategory' => $category,
            'imageSchema' => $imageSchema,
        ]);
    }

    private function generateImageSchema(array $gallery): string
    {
        if (empty($gallery)) return '';

        $images = [];

        foreach ($gallery as $item) {
            $imageUrl = BASE_URL . '/storage/uploads/' . $item['image'];
            $images[] = [
                '@type' => 'ImageObject',
                'contentUrl' => $imageUrl,
                'url' => $imageUrl,
                'description' => Language::isRtl() && !empty($item['title_ar']) ? $item['title_ar'] : ($item['title'] ?? ''),
                'name' => Language::isRtl() && !empty($item['title_ar']) ? $item['title_ar'] : ($item['title'] ?? ''),
                'author' => [
                    '@type' => 'Organization',
                    'name' => SITE_NAME,
                ],
                'publisher' => [
                    '@type' => 'Organization',
                    'name' => SITE_NAME,
                    'logo' => [
                        '@type' => 'ImageObject',
                        'url' => BASE_URL . '/assets/images/logo.png',
                    ],
                ],
                'license' => 'https://creativecommons.org/licenses/by/4.0/',
                'acquireLicensePage' => BASE_URL . '/contact',
                'creditText' => SITE_NAME,
                'creator' => [
                    '@type' => 'Organization',
                    'name' => SITE_NAME,
                ],
                'copyrightNotice' => '© ' . date('Y') . ' ' . SITE_NAME,
            ];
        }

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'ImageGallery',
            'name' => Language::isRtl() ? 'معرض الصور - شركة الصاوي للعزل' : 'Photo Gallery - Al Sawy Waterproofing',
            'description' => Language::isRtl() ? 'معرض صور مشاريع العزل المائي والحراري لشركة الصاوي في المنصورة، مصر' : 'Gallery of waterproofing and thermal insulation projects by Al Sawy in Mansoura, Egypt',
            'provider' => [
                '@type' => 'Organization',
                'name' => SITE_NAME,
                'url' => BASE_URL,
            ],
            'image' => $images,
        ];

        return '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>';
    }
}
