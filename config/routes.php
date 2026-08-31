<?php
/**
 * ==========================================================
 * Route Definitions
 * ==========================================================
 * Format: 'pattern' => ['controller' => 'Class', 'action' => 'method']
 * Use {param} for dynamic segments.
 */

return [
    // ---------- Public Pages ----------
    ''                      => ['controller' => 'HomeController',        'action' => 'index'],
    'about'                 => ['controller' => 'AboutController',       'action' => 'index'],
    'services'              => ['controller' => 'ServiceController',     'action' => 'index'],
    'services/{slug}'       => ['controller' => 'ServiceController',     'action' => 'show'],
    'projects'              => ['controller' => 'ProjectController',     'action' => 'index'],
    'projects/{slug}'       => ['controller' => 'ProjectController',     'action' => 'show'],
    'gallery'               => ['controller' => 'GalleryController',     'action' => 'index'],
    'certificates'          => ['controller' => 'CertificateController', 'action' => 'index'],
    'testimonials'          => ['controller' => 'TestimonialController', 'action' => 'index'],
    'blog'                  => ['controller' => 'BlogController',        'action' => 'index'],
    'blog/{slug}'           => ['controller' => 'BlogController',        'action' => 'show'],
    'faq'                   => ['controller' => 'FaqController',         'action' => 'index'],
    'contact'               => ['controller' => 'ContactController',     'action' => 'index'],
    'privacy-policy'        => ['controller' => 'PageController',        'action' => 'privacy'],
    'terms'                 => ['controller' => 'PageController',        'action' => 'terms'],

    // ---------- API ----------
    'api/v1/contact'        => ['controller' => 'ApiController',         'action' => 'contact'],
    'api/v1/quote'          => ['controller' => 'ApiController',         'action' => 'quote'],
    'api/v1/inspection'     => ['controller' => 'ApiController',         'action' => 'inspection'],
    'api/v1/calculator'     => ['controller' => 'ApiController',         'action' => 'calculator'],
    'api/v1/projects'       => ['controller' => 'ApiController',         'action' => 'projects'],
    'api/v1/search'         => ['controller' => 'ApiController',         'action' => 'search'],

    // ---------- Admin ----------
    'admin'                 => ['controller' => 'admin/AuthController',      'action' => 'login'],
    'admin/login'           => ['controller' => 'admin/AuthController',      'action' => 'login'],
    'admin/logout'          => ['controller' => 'admin/AuthController',      'action' => 'logout'],
    'admin/dashboard'       => ['controller' => 'admin/DashboardController', 'action' => 'index'],

    // Admin CRUD routes
    'admin/projects'            => ['controller' => 'admin/ProjectsController',     'action' => 'index'],
    'admin/projects/create'     => ['controller' => 'admin/ProjectsController',     'action' => 'create'],
    'admin/projects/store'      => ['controller' => 'admin/ProjectsController',     'action' => 'store'],
    'admin/projects/edit/{id}'  => ['controller' => 'admin/ProjectsController',     'action' => 'edit'],
    'admin/projects/update/{id}'=> ['controller' => 'admin/ProjectsController',     'action' => 'update'],
    'admin/projects/delete/{id}'=> ['controller' => 'admin/ProjectsController',     'action' => 'delete'],

    'admin/services'            => ['controller' => 'admin/ServicesController',     'action' => 'index'],
    'admin/services/create'     => ['controller' => 'admin/ServicesController',     'action' => 'create'],
    'admin/services/store'      => ['controller' => 'admin/ServicesController',     'action' => 'store'],
    'admin/services/edit/{id}'  => ['controller' => 'admin/ServicesController',     'action' => 'edit'],
    'admin/services/update/{id}'=> ['controller' => 'admin/ServicesController',     'action' => 'update'],
    'admin/services/delete/{id}'=> ['controller' => 'admin/ServicesController',     'action' => 'delete'],

    'admin/gallery'             => ['controller' => 'admin/GalleryController',      'action' => 'index'],
    'admin/gallery/upload'      => ['controller' => 'admin/GalleryController',      'action' => 'upload'],
    'admin/gallery/delete/{id}' => ['controller' => 'admin/GalleryController',      'action' => 'delete'],

    'admin/testimonials'            => ['controller' => 'admin/TestimonialsController', 'action' => 'index'],
    'admin/testimonials/create'     => ['controller' => 'admin/TestimonialsController', 'action' => 'create'],
    'admin/testimonials/store'      => ['controller' => 'admin/TestimonialsController', 'action' => 'store'],
    'admin/testimonials/edit/{id}'  => ['controller' => 'admin/TestimonialsController', 'action' => 'edit'],
    'admin/testimonials/update/{id}'=> ['controller' => 'admin/TestimonialsController', 'action' => 'update'],
    'admin/testimonials/delete/{id}'=> ['controller' => 'admin/TestimonialsController', 'action' => 'delete'],

    'admin/blog'                => ['controller' => 'admin/BlogController',         'action' => 'index'],
    'admin/blog/create'         => ['controller' => 'admin/BlogController',         'action' => 'create'],
    'admin/blog/store'          => ['controller' => 'admin/BlogController',         'action' => 'store'],
    'admin/blog/edit/{id}'      => ['controller' => 'admin/BlogController',         'action' => 'edit'],
    'admin/blog/update/{id}'    => ['controller' => 'admin/BlogController',         'action' => 'update'],
    'admin/blog/delete/{id}'    => ['controller' => 'admin/BlogController',         'action' => 'delete'],

    'admin/faq'                 => ['controller' => 'admin/FaqController',          'action' => 'index'],
    'admin/faq/create'          => ['controller' => 'admin/FaqController',          'action' => 'create'],
    'admin/faq/store'           => ['controller' => 'admin/FaqController',          'action' => 'store'],
    'admin/faq/edit/{id}'       => ['controller' => 'admin/FaqController',          'action' => 'edit'],
    'admin/faq/update/{id}'     => ['controller' => 'admin/FaqController',          'action' => 'update'],
    'admin/faq/delete/{id}'     => ['controller' => 'admin/FaqController',          'action' => 'delete'],

    'admin/messages'            => ['controller' => 'admin/MessagesController',     'action' => 'index'],
    'admin/messages/view/{id}'  => ['controller' => 'admin/MessagesController',     'action' => 'view'],
    'admin/messages/delete/{id}'=> ['controller' => 'admin/MessagesController',     'action' => 'delete'],

    'admin/settings'            => ['controller' => 'admin/SettingsController',     'action' => 'index'],
    'admin/settings/update'     => ['controller' => 'admin/SettingsController',     'action' => 'update'],

    'admin/users'               => ['controller' => 'admin/UsersController',        'action' => 'index'],
    'admin/users/create'        => ['controller' => 'admin/UsersController',        'action' => 'create'],
    'admin/users/store'         => ['controller' => 'admin/UsersController',        'action' => 'store'],
    'admin/users/edit/{id}'     => ['controller' => 'admin/UsersController',        'action' => 'edit'],
    'admin/users/update/{id}'   => ['controller' => 'admin/UsersController',        'action' => 'update'],
    'admin/users/delete/{id}'   => ['controller' => 'admin/UsersController',        'action' => 'delete'],

    'admin/media'               => ['controller' => 'admin/MediaController',        'action' => 'index'],
    'admin/media/upload'        => ['controller' => 'admin/MediaController',        'action' => 'upload'],
    'admin/media/delete/{id}'   => ['controller' => 'admin/MediaController',        'action' => 'delete'],

    'admin/backup'              => ['controller' => 'admin/BackupController',       'action' => 'index'],
    'admin/backup/create'       => ['controller' => 'admin/BackupController',       'action' => 'create'],
    'admin/backup/restore'      => ['controller' => 'admin/BackupController',       'action' => 'restore'],

    'admin/logs'                => ['controller' => 'admin/LogsController',         'action' => 'index'],

    'admin/analytics'           => ['controller' => 'admin/AnalyticsController',     'action' => 'index'],
    'admin/analytics/charts'    => ['controller' => 'admin/AnalyticsController',     'action' => 'charts'],

    // ---------- 404 Catch-All ----------
    '404'                   => ['controller' => 'PageController',        'action' => 'notFound'],
];
