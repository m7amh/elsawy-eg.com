<?php
class MediaController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();
        $this->render('admin/media/index', [], 'admin');
    }

    public function upload(): void
    {
        $this->requireAdmin();
        Router::redirect('admin/media');
    }

    public function delete(): void
    {
        $this->requireAdmin();
        Router::redirect('admin/media');
    }
}
