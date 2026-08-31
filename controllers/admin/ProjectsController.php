<?php
class ProjectsController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();

        $projects = [];
        $categories = [];
        try {
            $projects = Database::fetchAll("SELECT p.*, c.name as category_name, c.name_ar as category_name_ar FROM projects p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.sort_order ASC, p.created_at DESC");
            $categories = Database::fetchAll("SELECT * FROM categories WHERE type = 'project' ORDER BY sort_order ASC");
        } catch (\Exception $e) {}

        $this->render('admin/projects/index', [
            'projects' => $projects,
            'categories' => $categories
        ], 'admin');
    }

    public function create(): void
    {
        $this->requireAdmin();

        $categories = [];
        try {
            $categories = Database::fetchAll("SELECT * FROM categories WHERE type = 'project' ORDER BY sort_order ASC");
        } catch (\Exception $e) {}

        $this->render('admin/projects/create', ['categories' => $categories], 'admin');
    }

    public function store(): void
    {
        $this->requireAdmin();

        if (!Security::verifyCsrf()) {
            $_SESSION['error'] = Language::isRtl() ? 'رمز أمان غير صالح' : 'Invalid security token';
            Router::redirect('admin/projects');
            return;
        }

        $title = $_POST['title'] ?? '';
        $title_ar = $_POST['title_ar'] ?? '';
        $slug = $_POST['slug'] ?? '';
        $description = $_POST['description'] ?? '';
        $description_ar = $_POST['description_ar'] ?? '';
        $client = $_POST['client'] ?? '';
        $location = $_POST['location'] ?? '';
        $area = $_POST['area'] ?? '';
        $duration = $_POST['duration'] ?? '';
        $completion_date = $_POST['completion_date'] ?? '';
        $category_id = $_POST['category_id'] ?? null;
        $service_id = $_POST['service_id'] ?? null;
        $is_featured = isset($_POST['is_featured']) ? 1 : 0;
        $is_active = isset($_POST['is_active']) ? 1 : 0;

        // Handle image upload
        $imagePath = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = ROOT_PATH . '/storage/uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '.' . $ext;
            $targetPath = $uploadDir . $filename;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                $imagePath = $filename;
            }
        }

        try {
            $sql = "INSERT INTO projects (title, title_ar, slug, description, description_ar, client, location, area, duration, completion_date, category_id, service_id, image, is_featured, is_active, sort_order, created_at, updated_at) VALUES (:title, :title_ar, :slug, :description, :description_ar, :client, :location, :area, :duration, :completion_date, :category_id, :service_id, :image, :is_featured, :is_active, 0, NOW(), NOW())";
            Database::execute($sql, [
                'title' => $title,
                'title_ar' => $title_ar,
                'slug' => $slug,
                'description' => $description,
                'description_ar' => $description_ar,
                'client' => $client,
                'location' => $location,
                'area' => $area,
                'duration' => $duration,
                'completion_date' => $completion_date,
                'category_id' => $category_id,
                'service_id' => $service_id,
                'image' => $imagePath,
                'is_featured' => $is_featured,
                'is_active' => $is_active
            ]);
            $_SESSION['success'] = Language::isRtl() ? 'تم إضافة المشروع بنجاح' : 'Project added successfully';
        } catch (\Exception $e) {
            $_SESSION['error'] = Language::isRtl() ? 'حدث خطأ أثناء الإضافة' : 'Error adding project';
        }

        Router::redirect('admin/projects');
    }

    public function edit(): void
    {
        $this->requireAdmin();

        $id = (int)$this->param('id');
        $project = [];
        $categories = [];
        try {
            $project = Database::fetch("SELECT * FROM projects WHERE id = :id", ['id' => $id]);
            $categories = Database::fetchAll("SELECT * FROM categories WHERE type = 'project' ORDER BY sort_order ASC");
        } catch (\Exception $e) {}

        $this->render('admin/projects/edit', [
            'project' => $project,
            'categories' => $categories
        ], 'admin');
    }

    public function update(): void
    {
        $this->requireAdmin();

        if (!Security::verifyCsrf()) {
            $_SESSION['error'] = Language::isRtl() ? 'رمز أمان غير صالح' : 'Invalid security token';
            Router::redirect('admin/projects');
            return;
        }

        $id = (int)$this->param('id');
        $title = $_POST['title'] ?? '';
        $title_ar = $_POST['title_ar'] ?? '';
        $slug = $_POST['slug'] ?? '';
        $description = $_POST['description'] ?? '';
        $description_ar = $_POST['description_ar'] ?? '';
        $client = $_POST['client'] ?? '';
        $location = $_POST['location'] ?? '';
        $area = $_POST['area'] ?? '';
        $duration = $_POST['duration'] ?? '';
        $completion_date = $_POST['completion_date'] ?? '';
        $category_id = $_POST['category_id'] ?? null;
        $service_id = $_POST['service_id'] ?? null;
        $is_featured = isset($_POST['is_featured']) ? 1 : 0;
        $is_active = isset($_POST['is_active']) ? 1 : 0;

        // Handle image upload
        $imagePath = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = ROOT_PATH . '/storage/uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '.' . $ext;
            $targetPath = $uploadDir . $filename;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                $imagePath = $filename;
            }
        }

        try {
            if ($imagePath) {
                $sql = "UPDATE projects SET title = :title, title_ar = :title_ar, slug = :slug, description = :description, description_ar = :description_ar, client = :client, location = :location, area = :area, duration = :duration, completion_date = :completion_date, category_id = :category_id, service_id = :service_id, image = :image, is_featured = :is_featured, is_active = :is_active, updated_at = NOW() WHERE id = :id";
                Database::execute($sql, [
                    'title' => $title,
                    'title_ar' => $title_ar,
                    'slug' => $slug,
                    'description' => $description,
                    'description_ar' => $description_ar,
                    'client' => $client,
                    'location' => $location,
                    'area' => $area,
                    'duration' => $duration,
                    'completion_date' => $completion_date,
                    'category_id' => $category_id,
                    'service_id' => $service_id,
                    'image' => $imagePath,
                    'is_featured' => $is_featured,
                    'is_active' => $is_active,
                    'id' => $id
                ]);
            } else {
                $sql = "UPDATE projects SET title = :title, title_ar = :title_ar, slug = :slug, description = :description, description_ar = :description_ar, client = :client, location = :location, area = :area, duration = :duration, completion_date = :completion_date, category_id = :category_id, service_id = :service_id, is_featured = :is_featured, is_active = :is_active, updated_at = NOW() WHERE id = :id";
                Database::execute($sql, [
                    'title' => $title,
                    'title_ar' => $title_ar,
                    'slug' => $slug,
                    'description' => $description,
                    'description_ar' => $description_ar,
                    'client' => $client,
                    'location' => $location,
                    'area' => $area,
                    'duration' => $duration,
                    'completion_date' => $completion_date,
                    'category_id' => $category_id,
                    'service_id' => $service_id,
                    'is_featured' => $is_featured,
                    'is_active' => $is_active,
                    'id' => $id
                ]);
            }
            $_SESSION['success'] = Language::isRtl() ? 'تم تحديث المشروع بنجاح' : 'Project updated successfully';
        } catch (\Exception $e) {
            $_SESSION['error'] = Language::isRtl() ? 'حدث خطأ أثناء التحديث' : 'Error updating project';
        }

        Router::redirect('admin/projects');
    }

    public function delete(): void
    {
        $this->requireAdmin();

        $id = (int)$this->param('id');
        if ($id) {
            try {
                // Get image path to delete file
                $project = Database::fetch("SELECT image FROM projects WHERE id = :id", ['id' => $id]);
                if ($project && $project['image']) {
                    $imagePath = ROOT_PATH . '/storage/uploads/' . $project['image'];
                    if (file_exists($imagePath)) {
                        unlink($imagePath);
                    }
                }

                Database::execute("DELETE FROM projects WHERE id = :id", ['id' => $id]);
                $_SESSION['success'] = Language::isRtl() ? 'تم حذف المشروع بنجاح' : 'Project deleted successfully';
            } catch (\Exception $e) {
                $_SESSION['error'] = Language::isRtl() ? 'حدث خطأ أثناء الحذف' : 'Error deleting project';
            }
        }

        Router::redirect('admin/projects');
    }
}
