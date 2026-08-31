<?php
class LogsController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();
        $this->render('admin/logs/index', [], 'admin');
    }
}
