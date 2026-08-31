<?php
class ProjectController extends Controller
{
    public function index(): void
    {
        $isRtl = Language::isRtl();
        $title = $isRtl ? 'معرض مشاريع العزل | شركة الصاوي' : 'Waterproofing Projects Portfolio | Al Sawy';
        $description = $isRtl ? 'استعرض معرض مشاريع شركة الصاوي للعزل المائي والحراري المنفذة في المنصورة ومحافظات مصر. أكثر من 1000 مشروع ناجح في عزل الأسطح والمباني.' : 'Browse Al Sawy Waterproofing portfolio of completed insulation projects in Mansoura and across Egypt. Over 1000 successful waterproofing and building insulation projects.';
        
        $this->setTitle($title);
        $this->setMeta($description);
        $this->setKeywords($isRtl ? 'مشاريع عزل, معرض المشاريع, عزل أسطح, عزل مباني, مشاريع المنصورة, شركة الصاوي' : 'waterproofing projects, insulation portfolio, roof insulation projects, building waterproofing, Mansoura projects, Al Sawy');
        $this->setBreadcrumbs([
            ['label' => __('home'), 'url' => ''],
            ['label' => __('projects')]
        ]);

        $page = $this->getPage();
        $category = $this->query('category');
        $search = $this->query('search');

        $where = ['is_active' => 1];
        if ($category) {
            $where['category_id'] = (int)$category;
        }

        $projects = [];
        $categories = [];
        try {
            $projectModel = new Project();
            if ($search) {
                $projects = $projectModel->search($search, ['title', 'title_ar', 'description', 'client', 'location'], $page);
            } else {
                $projects = $projectModel->paginate($page, 12, 'sort_order', 'ASC', $where);
            }
            $categories = Database::fetchAll("SELECT * FROM categories WHERE type = 'project' ORDER BY sort_order ASC");
        } catch (\Exception $e) {}

        $this->render('projects/index', [
            'projects'   => $projects,
            'categories' => $categories,
            'currentCategory' => $category,
            'searchQuery' => $search,
        ]);
    }

    public function show(string $slug): void
    {
        $project = false;
        $images = [];
        try {
            $project = Database::fetch("SELECT p.*, c.name as category_name, c.name_ar as category_name_ar FROM projects p LEFT JOIN categories c ON p.category_id = c.id WHERE p.slug = :slug AND p.is_active = 1 LIMIT 1", ['slug' => $slug]);
            if ($project) {
                $images = Database::fetchAll("SELECT * FROM project_images WHERE project_id = :id ORDER BY sort_order ASC", ['id' => $project['id']]);
            }
        } catch (\Exception $e) {}

        if (!$project) {
            Router::redirect('projects');
            return;
        }

        $isRtl = Language::isRtl();
        $title = $isRtl && !empty($project['title_ar']) ? $project['title_ar'] : $project['title'];
        $description = $isRtl ? 'مشروع عزل منفذ بواسطة شركة الصاوي في ' . ($project['location'] ?? 'مصر') . '. ' . ($project['description_ar'] ?? substr($project['description'] ?? '', 0, 150)) : 'Waterproofing project completed by Al Sawy in ' . ($project['location'] ?? 'Egypt') . '. ' . substr($project['description'] ?? '', 0, 150);
        
        $this->setTitle($title);
        $this->setMeta($description);
        $this->setKeywords($isRtl ? 'مشروع عزل, ' . ($project['location'] ?? 'مصر') . ', شركة الصاوي, عزل مائي' : 'waterproofing project, ' . ($project['location'] ?? 'Egypt') . ', Al Sawy, insulation');
        $this->setBreadcrumbs([
            ['label' => __('home'), 'url' => ''],
            ['label' => __('projects'), 'url' => 'projects'],
            ['label' => $title]
        ]);

        $this->render('projects/show', [
            'project' => $project,
            'images'  => $images,
        ]);
    }
}
