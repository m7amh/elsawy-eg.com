<?php
class ApiController extends Controller
{
    public function contact(): void
    {
        $this->requirePost();
        $this->requireCsrf();

        if (!Security::rateLimit('contact_form', 10, 60)) {
            $this->json(['success' => false, 'error' => 'Too many requests. Please wait.'], 429);
        }

        $validator = new Validator($_POST);
        $validator->required('name')->minLength('name', 2)->maxLength('name', 150);
        $validator->required('email')->email('email');
        $validator->required('message')->minLength('message', 10);
        if (!empty($_POST['phone'])) $validator->phone('phone');

        if ($validator->fails()) {
            $this->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        try {
            Database::insert(
                "INSERT INTO contacts (name, email, phone, subject, message, ip_address, created_at) VALUES (:name, :email, :phone, :subject, :message, :ip, :created_at)",
                [
                    'name'       => Security::sanitize($_POST['name']),
                    'email'      => Security::sanitizeEmail($_POST['email']),
                    'phone'      => Security::sanitize($_POST['phone'] ?? ''),
                    'subject'    => Security::sanitize($_POST['subject'] ?? ''),
                    'message'    => Security::sanitize($_POST['message']),
                    'ip'         => Security::getClientIp(),
                    'created_at' => date('Y-m-d H:i:s'),
                ]
            );
            $this->json(['success' => true, 'message' => Language::isRtl() ? 'تم إرسال رسالتك بنجاح!' : 'Message sent successfully!']);
        } catch (\Exception $e) {
            Logger::error('Contact form error: ' . $e->getMessage());
            $this->json(['success' => false, 'error' => 'Server error. Please try again.'], 500);
        }
    }

    public function quote(): void
    {
        $this->requirePost();
        $this->requireCsrf();

        if (!Security::rateLimit('quote_form', 10, 60)) {
            $this->json(['success' => false, 'error' => 'Too many requests.'], 429);
        }

        $validator = new Validator($_POST);
        $validator->required('name')->required('phone')->phone('phone');

        if ($validator->fails()) {
            $this->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        try {
            Database::insert(
                "INSERT INTO quote_requests (name, email, phone, service_id, area, insulation_type, location, message, ip_address, created_at) VALUES (:name, :email, :phone, :service_id, :area, :type, :location, :message, :ip, :created_at)",
                [
                    'name'       => Security::sanitize($_POST['name']),
                    'email'      => Security::sanitizeEmail($_POST['email'] ?? ''),
                    'phone'      => Security::sanitize($_POST['phone']),
                    'service_id' => Security::sanitizeInt($_POST['service_id'] ?? 0) ?: null,
                    'area'       => Security::sanitizeFloat($_POST['area'] ?? 0),
                    'type'       => Security::sanitize($_POST['insulation_type'] ?? ''),
                    'location'   => Security::sanitize($_POST['location'] ?? ''),
                    'message'    => Security::sanitize($_POST['message'] ?? ''),
                    'ip'         => Security::getClientIp(),
                    'created_at' => date('Y-m-d H:i:s'),
                ]
            );
            $this->json(['success' => true, 'message' => Language::isRtl() ? 'تم إرسال طلب العرض بنجاح!' : 'Quote request sent!']);
        } catch (\Exception $e) {
            Logger::error('Quote form error: ' . $e->getMessage());
            $this->json(['success' => false, 'error' => 'Server error.'], 500);
        }
    }

    public function inspection(): void
    {
        $this->requirePost();
        $this->requireCsrf();

        if (!Security::rateLimit('inspection_form', 5, 60)) {
            $this->json(['success' => false, 'error' => 'Too many requests.'], 429);
        }

        $validator = new Validator($_POST);
        $validator->required('name')->required('phone')->phone('phone')->required('address');

        if ($validator->fails()) {
            $this->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        try {
            Database::insert(
                "INSERT INTO inspection_requests (name, phone, email, address, preferred_date, preferred_time, problem_description, ip_address, created_at) VALUES (:name, :phone, :email, :address, :date, :time, :desc, :ip, :created_at)",
                [
                    'name'       => Security::sanitize($_POST['name']),
                    'phone'      => Security::sanitize($_POST['phone']),
                    'email'      => Security::sanitizeEmail($_POST['email'] ?? ''),
                    'address'    => Security::sanitize($_POST['address']),
                    'date'       => Security::sanitize($_POST['preferred_date'] ?? ''),
                    'time'       => Security::sanitize($_POST['preferred_time'] ?? ''),
                    'desc'       => Security::sanitize($_POST['problem_description'] ?? ''),
                    'ip'         => Security::getClientIp(),
                    'created_at' => date('Y-m-d H:i:s'),
                ]
            );
            $this->json(['success' => true, 'message' => Language::isRtl() ? 'تم حجز المعاينة المجانية بنجاح!' : 'Inspection booked!']);
        } catch (\Exception $e) {
            Logger::error('Inspection form error: ' . $e->getMessage());
            $this->json(['success' => false, 'error' => 'Server error.'], 500);
        }
    }

    public function calculator(): void
    {
        $this->requirePost();

        $length = Security::sanitizeFloat($_POST['length'] ?? 0);
        $width  = Security::sanitizeFloat($_POST['width'] ?? 0);
        $floors = Security::sanitizeInt($_POST['floors'] ?? 1);
        $type   = Security::sanitize($_POST['insulation_type'] ?? 'waterproofing');

        if ($length <= 0 || $width <= 0 || $floors <= 0) {
            $this->json(['success' => false, 'error' => 'Invalid dimensions.'], 422);
        }

        $area = $length * $width * max(1, $floors);

        // Price ranges per sqm by type
        $prices = [
            'waterproofing'             => ['min' => 150, 'max' => 350],
            'thermal'                   => ['min' => 200, 'max' => 400],
            'transparent_wall'          => ['min' => 180, 'max' => 380],
            'fiber_glass_mesh'          => ['min' => 160, 'max' => 360],
            'roof_insulation'           => ['min' => 180, 'max' => 420],
        ];

        $priceRange = $prices[$type] ?? $prices['waterproofing'];
        $minCost = $area * $priceRange['min'];
        $maxCost = $area * $priceRange['max'];

        $this->json([
            'success'  => true,
            'area'     => round($area, 2),
            'min_cost' => number_format($minCost),
            'max_cost' => number_format($maxCost),
            'currency' => 'EGP',
            'type'     => $type,
        ]);
    }

    public function projects(): void
    {
        $page = max(1, Security::sanitizeInt($_GET['page'] ?? 1));
        $category = Security::sanitizeInt($_GET['category'] ?? 0);

        try {
            $where = ['is_active' => 1];
            if ($category > 0) $where['category_id'] = $category;

            $projectModel = new Project();
            $projects = $projectModel->paginate($page, 12, 'sort_order', 'ASC', $where);
            $this->json(['success' => true, 'data' => $projects]);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'error' => 'Server error.'], 500);
        }
    }

    public function search(): void
    {
        $q = Security::sanitize($_GET['q'] ?? '');
        if (strlen($q) < 2) {
            $this->json(['success' => false, 'error' => 'Query too short.'], 422);
        }

        $results = [];
        try {
            $services = Database::fetchAll("SELECT id, title, title_ar, slug, 'service' as type FROM services WHERE is_active = 1 AND (title LIKE :q OR title_ar LIKE :q)", ['q' => "%{$q}%"]);
            $projects = Database::fetchAll("SELECT id, title, title_ar, slug, 'project' as type FROM projects WHERE is_active = 1 AND (title LIKE :q OR title_ar LIKE :q OR description LIKE :q)", ['q' => "%{$q}%"]);
            $posts = Database::fetchAll("SELECT id, title, title_ar, slug, 'blog' as type FROM blog_posts WHERE status = 'published' AND (title LIKE :q OR title_ar LIKE :q)", ['q' => "%{$q}%"]);
            $results = array_merge($services, $projects, $posts);
        } catch (\Exception $e) {}

        $this->json(['success' => true, 'results' => $results, 'count' => count($results)]);
    }
}
