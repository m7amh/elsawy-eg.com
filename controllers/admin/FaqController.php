<?php
class FaqController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();
        $this->render('admin/faq/index', [], 'admin');
    }

    public function create(): void
    {
        $this->requireAdmin();
        $this->render('admin/faq/create', [], 'admin');
    }

    public function store(): void
    {
        $this->requireAdmin();
        Router::redirect('admin/faq');
    }

    public function edit(): void
    {
        $this->requireAdmin();
        $this->render('admin/faq/edit', [], 'admin');
    }

    public function update(): void
    {
        $this->requireAdmin();
        Router::redirect('admin/faq');
    }

    public function delete(): void
    {
        $this->requireAdmin();
        Router::redirect('admin/faq');
    }
}
