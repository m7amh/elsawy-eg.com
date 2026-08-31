<?php
class GalleryController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();

        $gallery = [];
        $categories = [];
        try {
            $gallery = Database::fetchAll("SELECT g.*, c.name as category_name, c.name_ar as category_name_ar FROM gallery g LEFT JOIN categories c ON g.category_id = c.id ORDER BY g.sort_order ASC, g.created_at DESC");
            $categories = Database::fetchAll("SELECT * FROM categories WHERE type = 'gallery' ORDER BY sort_order ASC");
        } catch (\Exception $e) {}

        $this->render('admin/gallery/index', [
            'gallery' => $gallery,
            'categories' => $categories
        ], 'admin');
    }

    public function upload(): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Security::verifyCsrf()) {
                $_SESSION['error'] = Language::isRtl() ? 'رمز أمان غير صالح' : 'Invalid security token';
                Router::redirect('admin/gallery');
                return;
            }

            $title = $_POST['title'] ?? '';
            $title_ar = $_POST['title_ar'] ?? '';
            $category_id = $_POST['category_id'] ?? null;
            $description = $_POST['description'] ?? '';
            $description_ar = $_POST['description_ar'] ?? '';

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

            if ($imagePath) {
                try {
                    $sql = "INSERT INTO gallery (title, title_ar, image, category_id, description, description_ar, is_active, sort_order, created_at, updated_at) VALUES (:title, :title_ar, :image, :category_id, :description, :description_ar, 1, 0, NOW(), NOW())";
                    Database::execute($sql, [
                        'title' => $title,
                        'title_ar' => $title_ar,
                        'image' => $imagePath,
                        'category_id' => $category_id,
                        'description' => $description,
                        'description_ar' => $description_ar
                    ]);
                    $_SESSION['success'] = Language::isRtl() ? 'تم رفع الصورة بنجاح' : 'Image uploaded successfully';
                } catch (\Exception $e) {
                    $_SESSION['error'] = Language::isRtl() ? 'حدث خطأ أثناء رفع الصورة' : 'Error uploading image';
                }
            } else {
                $_SESSION['error'] = Language::isRtl() ? 'يرجى اختيار صورة' : 'Please select an image';
            }

            Router::redirect('admin/gallery');
        }

        $categories = [];
        try {
            $categories = Database::fetchAll("SELECT * FROM categories WHERE type = 'gallery' ORDER BY sort_order ASC");
        } catch (\Exception $e) {}

        $this->render('admin/gallery/upload', ['categories' => $categories], 'admin');
    }

    public function delete(): void
    {
        $this->requireAdmin();

        $id = (int)$this->param('id');
        if ($id) {
            try {
                // Get image path to delete file
                $item = Database::fetch("SELECT image FROM gallery WHERE id = :id", ['id' => $id]);
                if ($item && $item['image']) {
                    $imagePath = ROOT_PATH . '/storage/uploads/' . $item['image'];
                    if (file_exists($imagePath)) {
                        unlink($imagePath);
                    }
                }

                Database::execute("DELETE FROM gallery WHERE id = :id", ['id' => $id]);
                $_SESSION['success'] = Language::isRtl() ? 'تم حذف الصورة بنجاح' : 'Image deleted successfully';
            } catch (\Exception $e) {
                $_SESSION['error'] = Language::isRtl() ? 'حدث خطأ أثناء الحذف' : 'Error deleting image';
            }
        }

        Router::redirect('admin/gallery');
    }
}
