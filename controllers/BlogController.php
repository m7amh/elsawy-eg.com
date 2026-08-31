<?php
class BlogController extends Controller
{
    public function index(): void
    {
        $this->setTitle(Language::isRtl() ? 'المدونة' : 'Blog');
        $this->setMeta('Expert articles on waterproofing, insulation, and building protection.');
        $this->setBreadcrumbs([
            ['label' => __('home'), 'url' => ''],
            ['label' => Language::isRtl() ? 'المدونة' : 'Blog']
        ]);

        $page = $this->getPage();
        $posts = [];
        $categories = [];
        try {
            $postModel = new BlogPost();
            $posts = $postModel->paginate($page, 9, 'published_at', 'DESC', ['status' => 'published']);
            $categories = Database::fetchAll("SELECT * FROM blog_categories ORDER BY name ASC");
        } catch (\Exception $e) {}

        $this->render('blog/index', [
            'posts'      => $posts,
            'categories' => $categories,
        ]);
    }

    public function show(string $slug): void
    {
        $post = false;
        try {
            $post = Database::fetch("SELECT bp.*, bc.name as category_name, bc.name_ar as category_name_ar, u.name as author_name FROM blog_posts bp LEFT JOIN blog_categories bc ON bp.category_id = bc.id LEFT JOIN users u ON bp.author_id = u.id WHERE bp.slug = :slug AND bp.status = 'published' LIMIT 1", ['slug' => $slug]);
            if ($post) {
                Database::execute("UPDATE blog_posts SET views = views + 1 WHERE id = :id", ['id' => $post['id']]);
            }
        } catch (\Exception $e) {}

        if (!$post) {
            Router::redirect('blog');
            return;
        }

        $title = Language::isRtl() && !empty($post['title_ar']) ? $post['title_ar'] : $post['title'];
        $this->setTitle($title);
        $this->setBreadcrumbs([
            ['label' => __('home'), 'url' => ''],
            ['label' => Language::isRtl() ? 'المدونة' : 'Blog', 'url' => 'blog'],
            ['label' => $title]
        ]);

        $related = [];
        try {
            $related = Database::fetchAll("SELECT * FROM blog_posts WHERE status = 'published' AND id != :id AND category_id = :cat ORDER BY published_at DESC LIMIT 3", ['id' => $post['id'], 'cat' => $post['category_id']]);
        } catch (\Exception $e) {}

        $this->render('blog/show', [
            'post'    => $post,
            'related' => $related,
        ]);
    }
}
