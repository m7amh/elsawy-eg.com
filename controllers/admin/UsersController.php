<?php
class UsersController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();
        $this->render('admin/users/index', [], 'admin');
    }

    public function create(): void
    {
        $this->requireAdmin();
        $this->render('admin/users/create', [], 'admin');
    }

    public function store(): void
    {
        $this->requireAdmin();
        Router::redirect('admin/users');
    }

    public function edit(): void
    {
        $this->requireAdmin();
        $this->render('admin/users/edit', [], 'admin');
    }

    public function update(): void
    {
        $this->requireAdmin();
        Router::redirect('admin/users');
    }

    public function delete(): void
    {
        $this->requireAdmin();
        Router::redirect('admin/users');
    }
}
