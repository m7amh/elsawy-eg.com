<?php
class MessagesController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();

        $messages = [];
        try {
            $messages = Database::fetchAll("SELECT * FROM contacts ORDER BY created_at DESC");
        } catch (\Exception $e) {}

        $this->render('admin/messages/index', ['messages' => $messages], 'admin');
    }

    public function view(): void
    {
        $this->requireAdmin();

        $id = (int)$this->param('id');
        $message = [];
        try {
            $message = Database::fetch("SELECT * FROM contacts WHERE id = :id", ['id' => $id]);
            // Mark as read
            if ($message) {
                Database::execute("UPDATE contacts SET is_read = 1 WHERE id = :id", ['id' => $id]);
            }
        } catch (\Exception $e) {}

        $this->render('admin/messages/view', ['message' => $message], 'admin');
    }

    public function delete(): void
    {
        $this->requireAdmin();

        $id = (int)$this->param('id');
        if ($id) {
            try {
                Database::execute("DELETE FROM contacts WHERE id = :id", ['id' => $id]);
                $_SESSION['success'] = Language::isRtl() ? 'تم حذف الرسالة بنجاح' : 'Message deleted successfully';
            } catch (\Exception $e) {
                $_SESSION['error'] = Language::isRtl() ? 'حدث خطأ أثناء الحذف' : 'Error deleting message';
            }
        }

        Router::redirect('admin/messages');
    }
}
