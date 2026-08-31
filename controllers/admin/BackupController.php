<?php
class BackupController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();
        $this->render('admin/backup/index', [], 'admin');
    }

    public function create(): void
    {
        $this->requireAdmin();
        Router::redirect('admin/backup');
    }

    public function restore(): void
    {
        $this->requireAdmin();
        Router::redirect('admin/backup');
    }
}
