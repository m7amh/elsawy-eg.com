<?php
/**
 * ==========================================================
 * Application Configuration
 * ==========================================================
 */

return [
    // ---------- Site ----------
    'site_name'    => 'Al Sawy Waterproofing',
    'site_name_ar' => 'شركة الصاوي للعزل المائي والحراري',
    'tagline'      => 'Premium Waterproofing & Thermal Insulation Solutions',
    'tagline_ar'   => 'حلول العزل المائي والحراري المتميزة',
    'base_url'     => 'https://elsaawy.com',
    'timezone'     => 'Africa/Cairo',

    // ---------- Company ----------
    'company' => [
        'owner'      => 'Engineer Al Sawy',
        'owner_ar'   => 'المهندس الصاوي',
        'address'    => 'Mubarak City, Mansoura, Egypt',
        'address_ar' => 'مدينة مبارك، المنصورة، مصر',
        'phones'     => [
            'primary'  => '01558711004',
            'secondary'=> '01001345291',
            'landline' => '0502052256',
        ],
        'whatsapp'   => '201558711004',
        'email'      => 'info@elsaawy.com',
        'facebook'   => 'https://www.facebook.com/profile.php?id=61567787082800',
    ],

    // ---------- SEO & GEO-Targeting Defaults ----------
    'seo' => [
        'title_suffix'    => ' | شركة الصاوي للعزل المائي والحراري بمصر',
        'meta_description'=> 'شركة الصاوي للعزل المائي والحراري — أفضل شركة عزل أسطح، عزل شفاف للحوائط، عزل بالشبك فايبر جلاس، وعزل حمامات ومباني بضمان 10 سنوات. نخدم المنصورة وجميع محافظات جمهورية مصر العربية بـإدارة المهندس سامح الصاوي.',
        'meta_keywords'   => 'شركة عزل بمصر, شركة عزل بالمنصورة, عزل مائي بمصر, عزل حراري بمصر, عزل شفاف للحوائط, عزل بالشبك فايبر جلاس, اسعار العزل المائي بمصر, عزل اسطح بمصر, شركة الصاوي للعزل, مهندس سامح الصاوي, عزل بدرومات, عزل شينكو, عزل حمامات ومطابخ',
        'og_image'        => '/storage/uploads/projectsgallery/al-sawy-waterproofing-egypt-1.jpg',
    ],

    // ---------- Security ----------
    'security' => [
        'csrf_token_name'    => '_csrf_token',
        'session_lifetime'   => 3600,      // 1 hour
        'rate_limit_login'   => 5,         // per minute
        'rate_limit_forms'   => 10,        // per minute
        'max_upload_size'    => 10485760,  // 10MB
        'allowed_extensions' => ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'pdf'],
        'allowed_mime_types' => [
            'image/jpeg', 'image/png', 'image/gif',
            'image/webp', 'image/svg+xml', 'application/pdf',
        ],
    ],

    // ---------- Pagination ----------
    'per_page' => 12,

    // ---------- Cache ----------
    'cache_enabled'  => true,
    'cache_lifetime' => 3600,
];
