<?php
class ServicesController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();

        $services = [];
        try {
            $services = Database::fetchAll("SELECT * FROM services ORDER BY sort_order ASC, created_at DESC");
        } catch (\Exception $e) {}

        $this->render('admin/services/index', ['services' => $services], 'admin');
    }

    public function create(): void
    {
        $this->requireAdmin();
        $this->render('admin/services/create', [], 'admin');
    }

    public function store(): void
    {
        $this->requireAdmin();

        if (!Security::verifyCsrf()) {
            $_SESSION['error'] = Language::isRtl() ? 'رمز أمان غير صالح' : 'Invalid security token';
            Router::redirect('admin/services');
            return;
        }

        $title = $_POST['title'] ?? '';
        $title_ar = $_POST['title_ar'] ?? '';
        $slug = $_POST['slug'] ?? '';
        $icon = $_POST['icon'] ?? '';
        $short_description = $_POST['short_description'] ?? '';
        $short_description_ar = $_POST['short_description_ar'] ?? '';
        $description = $_POST['description'] ?? '';
        $specifications = $_POST['specifications'] ?? '';
        $is_featured = isset($_POST['is_featured']) ? 1 : 0;
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        $sort_order = (int)($_POST['sort_order'] ?? 0);

        try {
            $sql = "INSERT INTO services (title, title_ar, slug, icon, short_description, short_description_ar, description, specifications, is_featured, is_active, sort_order, created_at, updated_at) VALUES (:title, :title_ar, :slug, :icon, :short_description, :short_description_ar, :description, :specifications, :is_featured, :is_active, :sort_order, NOW(), NOW())";
            Database::execute($sql, [
                'title' => $title,
                'title_ar' => $title_ar,
                'slug' => $slug,
                'icon' => $icon,
                'short_description' => $short_description,
                'short_description_ar' => $short_description_ar,
                'description' => $description,
                'specifications' => $specifications,
                'is_featured' => $is_featured,
                'is_active' => $is_active,
                'sort_order' => $sort_order
            ]);
            $_SESSION['success'] = Language::isRtl() ? 'تم إضافة الخدمة بنجاح' : 'Service added successfully';
        } catch (\Exception $e) {
            $_SESSION['error'] = Language::isRtl() ? 'حدث خطأ أثناء الإضافة' : 'Error adding service';
        }

        Router::redirect('admin/services');
    }

    public function edit(): void
    {
        $this->requireAdmin();

        $id = (int)$this->param('id');
        $service = [];
        try {
            $service = Database::fetch("SELECT * FROM services WHERE id = :id", ['id' => $id]);
        } catch (\Exception $e) {}

        $this->render('admin/services/edit', ['service' => $service], 'admin');
    }

    public function update(): void
    {
        $this->requireAdmin();

        if (!Security::verifyCsrf()) {
            $_SESSION['error'] = Language::isRtl() ? 'رمز أمان غير صالح' : 'Invalid security token';
            Router::redirect('admin/services');
            return;
        }

        $id = (int)$this->param('id');
        $title = $_POST['title'] ?? '';
        $title_ar = $_POST['title_ar'] ?? '';
        $slug = $_POST['slug'] ?? '';
        $icon = $_POST['icon'] ?? '';
        $short_description = $_POST['short_description'] ?? '';
        $short_description_ar = $_POST['short_description_ar'] ?? '';
        $description = $_POST['description'] ?? '';
        $specifications = $_POST['specifications'] ?? '';
        $is_featured = isset($_POST['is_featured']) ? 1 : 0;
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        $sort_order = (int)($_POST['sort_order'] ?? 0);

        try {
            $sql = "UPDATE services SET title = :title, title_ar = :title_ar, slug = :slug, icon = :icon, short_description = :short_description, short_description_ar = :short_description_ar, description = :description, specifications = :specifications, is_featured = :is_featured, is_active = :is_active, sort_order = :sort_order, updated_at = NOW() WHERE id = :id";
            Database::execute($sql, [
                'title' => $title,
                'title_ar' => $title_ar,
                'slug' => $slug,
                'icon' => $icon,
                'short_description' => $short_description,
                'short_description_ar' => $short_description_ar,
                'description' => $description,
                'specifications' => $specifications,
                'is_featured' => $is_featured,
                'is_active' => $is_active,
                'sort_order' => $sort_order,
                'id' => $id
            ]);
            $_SESSION['success'] = Language::isRtl() ? 'تم تحديث الخدمة بنجاح' : 'Service updated successfully';
        } catch (\Exception $e) {
            $_SESSION['error'] = Language::isRtl() ? 'حدث خطأ أثناء التحديث' : 'Error updating service';
        }

        Router::redirect('admin/services');
    }

    public function delete(): void
    {
        $this->requireAdmin();

        $id = (int)$this->param('id');
        if ($id) {
            try {
                Database::execute("DELETE FROM services WHERE id = :id", ['id' => $id]);
                $_SESSION['success'] = Language::isRtl() ? 'تم حذف الخدمة بنجاح' : 'Service deleted successfully';
            } catch (\Exception $e) {
                $_SESSION['error'] = Language::isRtl() ? 'حدث خطأ أثناء الحذف' : 'Error deleting service';
            }
        }

        Router::redirect('admin/services');
    }
}
