<?php
class TestimonialsController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();
        $this->render('admin/testimonials/index', [], 'admin');
    }

    public function create(): void
    {
        $this->requireAdmin();
        $this->render('admin/testimonials/create', [], 'admin');
    }

    public function store(): void
    {
        $this->requireAdmin();
        Router::redirect('admin/testimonials');
    }

    public function edit(): void
    {
        $this->requireAdmin();
        $this->render('admin/testimonials/edit', [], 'admin');
    }

    public function update(): void
    {
        $this->requireAdmin();
        Router::redirect('admin/testimonials');
    }

    public function delete(): void
    {
        $this->requireAdmin();
        Router::redirect('admin/testimonials');
    }
}
