<?php
class BlogController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();
        $this->render('admin/blog/index', [], 'admin');
    }

    public function create(): void
    {
        $this->requireAdmin();
        $this->render('admin/blog/create', [], 'admin');
    }

    public function store(): void
    {
        $this->requireAdmin();
        Router::redirect('admin/blog');
    }

    public function edit(): void
    {
        $this->requireAdmin();
        $this->render('admin/blog/edit', [], 'admin');
    }

    public function update(): void
    {
        $this->requireAdmin();
        Router::redirect('admin/blog');
    }

    public function delete(): void
    {
        $this->requireAdmin();
        Router::redirect('admin/blog');
    }
}
