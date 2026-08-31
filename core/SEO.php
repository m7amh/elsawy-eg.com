<?php
/**
 * ==========================================================
 * SEO — Meta Tags, Schema.org, JSON-LD
 * ==========================================================
 */

class SEO
{
    /**
     * Generate full SEO head tags
     */
    public static function head(array $data): string
    {
        $config = require CONFIG_PATH . '/app.php';
        $title = $data['pageTitle'] ?? SITE_NAME;
        $description = $data['metaDescription'] ?? SEO_META_DESCRIPTION;
        $keywords = $data['metaKeywords'] ?? SEO_META_KEYWORDS;
        $url = BASE_URL . ($_SERVER['REQUEST_URI'] ?? '');
        $image = $data['ogImage'] ?? BASE_URL . SEO_OG_IMAGE;

        $html = '';

        // Basic Meta
        $html .= '<meta name="description" content="' . Security::escape($description) . '">' . "\n";
        $html .= '<meta name="keywords" content="' . Security::escape($keywords) . '">' . "\n";
        
        // Additional SEO Meta Tags
        $html .= '<meta name="author" content="' . Security::escape(COMPANY_OWNER) . '">' . "\n";
        $html .= '<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">' . "\n";
        $html .= '<meta name="language" content="' . (Language::isRtl() ? 'ar' : 'en') . '">' . "\n";
        $html .= '<meta name="distribution" content="global">' . "\n";
        $html .= '<meta name="rating" content="general">' . "\n";
        $html .= '<meta name="revisit-after" content="7 days">' . "\n";

        // Open Graph
        $html .= '<meta property="og:type" content="website">' . "\n";
        $html .= '<meta property="og:title" content="' . Security::escape($title) . '">' . "\n";
        $html .= '<meta property="og:description" content="' . Security::escape($description) . '">' . "\n";
        $html .= '<meta property="og:url" content="' . Security::escape($url) . '">' . "\n";
        $html .= '<meta property="og:image" content="' . Security::escape($image) . '">' . "\n";
        $html .= '<meta property="og:image:width" content="1200">' . "\n";
        $html .= '<meta property="og:image:height" content="630">' . "\n";
        $html .= '<meta property="og:site_name" content="' . Security::escape(SITE_NAME_AR ?? SITE_NAME) . '">' . "\n";
        $html .= '<meta property="og:locale" content="' . (Language::isRtl() ? 'ar_EG' : 'en_US') . '">' . "\n";
        $html .= '<meta property="og:locale:alternate" content="' . (Language::isRtl() ? 'en_US' : 'ar_EG') . '">' . "\n";

        // GEO Targeting Meta Tags
        $html .= '<meta name="geo.region" content="EG-DK">' . "\n"; // Egypt / Dakahlia
        $html .= '<meta name="geo.placename" content="Mansoura, Mubarak City, Egypt">' . "\n";
        $html .= '<meta name="geo.position" content="31.0409;31.3785">' . "\n";
        $html .= '<meta name="ICBM" content="31.0409, 31.3785">' . "\n";
        $html .= '<meta name="geo.country" content="EG">' . "\n";
        $html .= '<meta name="geo.city" content="Mansoura">' . "\n";

        // Twitter Cards
        $html .= '<meta name="twitter:card" content="summary_large_image">' . "\n";
        $html .= '<meta name="twitter:title" content="' . Security::escape($title) . '">' . "\n";
        $html .= '<meta name="twitter:description" content="' . Security::escape($description) . '">' . "\n";
        $html .= '<meta name="twitter:image" content="' . Security::escape($image) . '">' . "\n";

        // LocalBusiness Schema JSON-LD
        $html .= self::localBusinessSchema() . "\n";

        return $html;
    }

    /**
     * Generate WebSite Schema JSON-LD (AI-Optimized)
     */
    public static function webSiteSchema(): string
    {
        $config = require CONFIG_PATH . '/app.php';
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => SITE_NAME,
            'alternateName' => SITE_NAME_AR,
            'url' => BASE_URL,
            'description' => SEO_META_DESCRIPTION,
            'inLanguage' => ['ar', 'en'],
            'about' => [
                '@type' => 'Thing',
                'name' => 'Waterproofing and Thermal Insulation Services',
                'description' => 'Professional waterproofing, thermal insulation, and construction services in Egypt'
            ],
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => [
                    '@type' => 'EntryPoint',
                    'urlTemplate' => BASE_URL . '/projects?search={search_term_string}',
                    'actionPlatform' => ['http://schema.org/DesktopWebPlatform', 'http://schema.org/MobileWebPlatform']
                ],
                'query-input' => 'required name=search_term_string',
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => SITE_NAME,
                'url' => BASE_URL
            ],
            'mainEntity' => [
                '@type' => 'LocalBusiness',
                'name' => SITE_NAME,
                'address' => [
                    '@type' => 'PostalAddress',
                    'addressLocality' => 'Mansoura',
                    'addressRegion' => 'Dakahlia',
                    'addressCountry' => 'EG'
                ]
            ]
        ];

        return '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>';
    }

    /**
     * Generate Organization Schema JSON-LD (AI-Optimized)
     */
    public static function organizationSchema(): string
    {
        $config = require CONFIG_PATH . '/app.php';
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => SITE_NAME,
            'alternateName' => SITE_NAME_AR,
            'url' => BASE_URL,
            'logo' => BASE_URL . '/storage/uploads/logo.png',
            'description' => SEO_META_DESCRIPTION,
            'foundingDate' => '2020',
            'founder' => [
                '@type' => 'Person',
                'name' => 'Eng. Sameh Al Sawy',
                'jobTitle' => 'Founder & CEO'
            ],
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Mansoura',
                'addressRegion' => 'Dakahlia',
                'addressCountry' => 'EG',
                'streetAddress' => COMPANY_ADDRESS,
            ],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'telephone' => '+2' . COMPANY_PRIMARY_PHONE,
                'contactType' => 'customer service',
                'availableLanguage' => ['Arabic', 'English'],
                'areaServed' => 'EG',
                'email' => COMPANY_EMAIL
            ],
            'sameAs' => [
                COMPANY_FACEBOOK,
            ],
            'areaServed' => [
                '@type' => 'Country',
                'name' => 'Egypt',
                'alternateName' => 'جمهورية مصر العربية'
            ],
            'knowsAbout' => [
                'Waterproofing',
                'Thermal Insulation',
                'Roof Waterproofing',
                'Basement Waterproofing',
                'Wall Waterproofing',
                'Fiberglass Mesh',
                'Construction Services',
                'Building Maintenance'
            ],
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => 'Waterproofing and Insulation Services',
                'itemListElement' => [
                    [
                        '@type' => 'Offer',
                        'itemOffered' => [
                            '@type' => 'Service',
                            'name' => 'Waterproofing Services',
                            'description' => 'Comprehensive waterproofing solutions for roofs, basements, and walls'
                        ]
                    ],
                    [
                        '@type' => 'Offer',
                        'itemOffered' => [
                            '@type' => 'Service',
                            'name' => 'Thermal Insulation',
                            'description' => 'Professional thermal insulation to reduce energy consumption'
                        ]
                    ],
                    [
                        '@type' => 'Offer',
                        'itemOffered' => [
                            '@type' => 'Service',
                            'name' => 'Leak Detection and Repair',
                            'description' => 'Advanced leak detection and repair services'
                        ]
                    ]
                ]
            ]
        ];

        return '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>';
    }

    /**
     * Generate LocalBusiness JSON-LD
     */
    public static function localBusinessSchema(): string
    {
        $config = require CONFIG_PATH . '/app.php';
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            'name' => SITE_NAME,
            'alternateName' => SITE_NAME_AR,
            'description' => SEO_META_DESCRIPTION,
            'url' => BASE_URL,
            'telephone' => '+2' . COMPANY_PRIMARY_PHONE,
            'email' => COMPANY_EMAIL,
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Mansoura',
                'addressRegion' => 'Dakahlia',
                'addressCountry' => 'EG',
                'streetAddress' => COMPANY_ADDRESS,
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => '31.0409',
                'longitude' => '31.3785',
            ],
            'areaServed' => [
                '@type' => 'Country',
                'name' => 'Egypt',
                'alternateName' => 'جمهورية مصر العربية'
            ],
            'priceRange' => '$$',
            'openingHoursSpecification' => [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday'],
                'opens' => '09:00',
                'closes' => '18:00',
            ],
            'sameAs' => [
                COMPANY_FACEBOOK,
            ],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'telephone' => '+2' . COMPANY_PRIMARY_PHONE,
                'contactType' => 'customer service',
                'availableLanguage' => ['Arabic', 'English'],
            ],
            'makesOffer' => [
                [
                    '@type' => 'Offer',
                    'name' => 'Waterproofing Services',
                    'description' => 'Professional waterproofing for roofs, basements, and walls',
                    'areaServed' => 'Egypt'
                ],
                [
                    '@type' => 'Offer',
                    'name' => 'Thermal Insulation',
                    'description' => 'Energy-efficient thermal insulation solutions',
                    'areaServed' => 'Egypt'
                ],
                [
                    '@type' => 'Offer',
                    'name' => 'Leak Detection and Repair',
                    'description' => 'Advanced leak detection and repair services',
                    'areaServed' => 'Egypt'
                ]
            ],
            'aggregateRating' => [
                '@type' => 'AggregateRating',
                'ratingValue' => '4.8',
                'reviewCount' => '150',
                'bestRating' => '5',
                'worstRating' => '1'
            ]
        ];

        return '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>';
    }

    /**
     * Generate Service JSON-LD (AI-Optimized)
     */
    public static function serviceSchema(array $service): string
    {
        $config = require CONFIG_PATH . '/app.php';
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $service['title'],
            'description' => $service['description'] ?? '',
            'provider' => [
                '@type' => 'LocalBusiness',
                'name' => SITE_NAME,
                'url' => BASE_URL
            ],
            'areaServed' => [
                [
                    '@type' => 'Country',
                    'name' => 'Egypt',
                    'alternateName' => 'جمهورية مصر العربية'
                ],
                [
                    '@type' => 'City',
                    'name' => 'Mansoura'
                ]
            ],
            'url' => BASE_URL . '/services/' . ($service['slug'] ?? ''),
            'offers' => [
                '@type' => 'Offer',
                'availability' => 'https://schema.org/InStock',
                'priceRange' => '$$',
                'areaServed' => 'Egypt'
            ],
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => $service['title'] . ' Services',
                'itemListElement' => [
                    [
                        '@type' => 'Offer',
                        'itemOffered' => [
                            '@type' => 'Service',
                            'name' => $service['title'],
                            'description' => $service['description'] ?? ''
                        ]
                    ]
                ]
            ]
        ];

        return '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>';
    }

    /**
     * Generate FAQPage JSON-LD (AI-Optimized)
     */
    public static function faqSchema(array $faqs): string
    {
        $questions = [];
        foreach ($faqs as $faq) {
            $questions[] = [
                '@type' => 'Question',
                'name' => $faq['question'],
                'text' => $faq['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['answer'],
                ],
            ];
        }

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $questions,
            'about' => [
                '@type' => 'Thing',
                'name' => 'Waterproofing and Insulation Services',
                'description' => 'FAQ about waterproofing, thermal insulation, and construction services'
            ]
        ];

        return '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>';
    }

    /**
     * Generate Article JSON-LD
     */
    public static function articleSchema(array $article): string
    {
        $config = require CONFIG_PATH . '/app.php';
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $article['title'],
            'description' => $article['excerpt'] ?? '',
            'datePublished' => $article['created_at'] ?? '',
            'dateModified' => $article['updated_at'] ?? '',
            'author' => [
                '@type' => 'Organization',
                'name' => SITE_NAME,
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => SITE_NAME,
            ],
        ];

        if (!empty($article['image'])) {
            $schema['image'] = BASE_URL . '/storage/uploads/' . $article['image'];
        }

        return '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>';
    }

    /**
     * Generate WebPage Schema JSON-LD
     */
    public static function webPageSchema(string $type = 'WebPage', string $name = '', string $description = ''): string
    {
        $config = require CONFIG_PATH . '/app.php';
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => $type,
            'name' => $name ?: SITE_NAME,
            'description' => $description ?: SEO_META_DESCRIPTION,
            'url' => BASE_URL . ($_SERVER['REQUEST_URI'] ?? ''),
            'inLanguage' => Language::isRtl() ? 'ar-EG' : 'en-US',
            'isPartOf' => [
                '@type' => 'WebSite',
                'name' => SITE_NAME,
                'url' => BASE_URL,
            ],
        ];

        return '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>';
    }

    /**
     * Generate Project Schema JSON-LD
     */
    public static function projectSchema(array $project): string
    {
        $config = require CONFIG_PATH . '/app.php';
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'CreativeWork',
            'name' => $project['title'],
            'description' => $project['description'] ?? '',
            'creator' => [
                '@type' => 'Organization',
                'name' => SITE_NAME,
            ],
            'locationCreated' => [
                '@type' => 'Place',
                'address' => [
                    '@type' => 'PostalAddress',
                    'addressCountry' => 'EG',
                    'addressLocality' => $project['location'] ?? 'Mansoura',
                ],
            ],
            'dateCreated' => $project['created_at'] ?? '',
            'image' => !empty($project['image']) ? BASE_URL . '/storage/uploads/' . $project['image'] : null,
            'keywords' => 'waterproofing, insulation, ' . ($project['location'] ?? 'Egypt'),
        ];

        return '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>';
    }

    /**
     * Generate ContactPage Schema JSON-LD
     */
    public static function contactPageSchema(): string
    {
        $config = require CONFIG_PATH . '/app.php';
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'ContactPage',
            'name' => Language::isRtl() ? 'اتصل بنا' : 'Contact Us',
            'description' => Language::isRtl() ? 'تواصل مع شركة الصاوي للعزل المائي والحراري' : 'Contact Al Sawy Waterproofing & Thermal Insulation',
            'url' => BASE_URL . '/contact',
            'mainEntity' => [
                '@type' => 'LocalBusiness',
                'name' => SITE_NAME,
                'telephone' => '+2' . COMPANY_PRIMARY_PHONE,
                'email' => COMPANY_EMAIL,
                'address' => [
                    '@type' => 'PostalAddress',
                    'addressLocality' => 'Mansoura',
                    'addressRegion' => 'Dakahlia',
                    'addressCountry' => 'EG',
                    'streetAddress' => COMPANY_ADDRESS,
                ],
            ],
        ];

        return '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>';
    }

    /**
     * Generate AboutPage Schema JSON-LD
     */
    public static function aboutPageSchema(): string
    {
        $config = require CONFIG_PATH . '/app.php';
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'AboutPage',
            'name' => Language::isRtl() ? 'من نحن' : 'About Us',
            'description' => Language::isRtl() ? 'تعرف على شركة الصاوي للعزل المائي والحراري' : 'Learn about Al Sawy Waterproofing & Thermal Insulation',
            'url' => BASE_URL . '/about',
            'mainEntity' => [
                '@type' => 'Organization',
                'name' => SITE_NAME,
                'foundingDate' => '2020',
                'founder' => [
                    '@type' => 'Person',
                    'name' => 'Eng. Sameh Al Sawy',
                    'jobTitle' => 'Waterproofing Engineer',
                    'description' => Language::isRtl() ? 'مهندس استشاري متخصص في العزل المائي والحراري' : 'Consulting Engineer specializing in waterproofing and thermal insulation',
                ],
                'description' => SEO_META_DESCRIPTION,
                'knowsAbout' => [
                    'Waterproofing',
                    'Thermal Insulation',
                    'Roof Insulation',
                    'Wall Insulation',
                    'Building Protection',
                    'Egypt Construction Standards',
                ],
            ],
        ];

        return '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>';
    }

    /**
     * Generate Speakable Schema for Voice Search
     */
    public static function speakableSchema(array $sections): string
    {
        $config = require CONFIG_PATH . '/app.php';
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'SpeakableSpecification',
            'xpath' => [
                '/html/head/title',
                '/html/body/h1',
                '/html/body/h2',
            ],
        ];

        return '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>';
    }

    /**
     * Generate AI-Optimized Content Schema
     */
    public static function aiContentSchema(): string
    {
        $config = require CONFIG_PATH . '/app.php';
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Dataset',
            'name' => SITE_NAME . ' - Services and Projects',
            'description' => 'Comprehensive dataset of waterproofing and thermal insulation services, projects, and expertise',
            'provider' => [
                '@type' => 'Organization',
                'name' => SITE_NAME,
            ],
            'temporalCoverage' => '2020/2026',
            'spatialCoverage' => [
                '@type' => 'Place',
                'name' => 'Egypt',
                'address' => [
                    '@type' => 'PostalAddress',
                    'addressCountry' => 'EG',
                ],
            ],
        ];

        return '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>';
    }

    /**
     * Generate BreadcrumbList JSON-LD
     */
    public static function breadcrumbSchema(array $items): string
    {
        $config = require CONFIG_PATH . '/app.php';
        $list = [];
        foreach ($items as $i => $item) {
            $list[] = [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $item['label'],
                'item' => isset($item['url']) ? BASE_URL . '/' . $item['url'] : null,
            ];
        }

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $list,
        ];

        return '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>';
    }
}
