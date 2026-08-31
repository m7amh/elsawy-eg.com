<?php
/**
 * ==========================================================
 * Admin Dashboard Controller
 * ==========================================================
 */

class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();

        $stats = [
            'messages' => 0,
            'quotes'   => 0,
            'projects' => 0,
            'services' => 0,
        ];

        try {
            $stats['messages'] = Database::fetchColumn("SELECT COUNT(*) FROM contacts WHERE is_read = 0");
            $stats['quotes']   = Database::fetchColumn("SELECT COUNT(*) FROM quote_requests WHERE status = 'new'");
            $stats['projects'] = Database::fetchColumn("SELECT COUNT(*) FROM projects WHERE is_active = 1");
            $stats['services'] = Database::fetchColumn("SELECT COUNT(*) FROM services WHERE is_active = 1");
        } catch (\Exception $e) {}

        $this->render('admin/dashboard', ['stats' => $stats], 'admin');
    }
}
