<?php
class SettingsController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();

        $config = require CONFIG_PATH . '/app.php';

        $this->render('admin/settings/index', ['config' => $config], 'admin');
    }

    public function update(): void
    {
        $this->requireAdmin();

        if (!Security::verifyCsrf()) {
            $_SESSION['error'] = Language::isRtl() ? 'رمز أمان غير صالح' : 'Invalid security token';
            Router::redirect('admin/settings');
            return;
        }

        $configFile = CONFIG_PATH . '/app.php';
        $config = require $configFile;

        // Update config values
        $config['site_name'] = $_POST['site_name'] ?? $config['site_name'];
        $config['site_name_ar'] = $_POST['site_name_ar'] ?? $config['site_name_ar'];
        $config['site_description'] = $_POST['site_description'] ?? $config['site_description'];
        $config['site_description_ar'] = $_POST['site_description_ar'] ?? $config['site_description_ar'];
        $config['meta_description'] = $_POST['meta_description'] ?? $config['meta_description'];
        $config['meta_keywords'] = $_POST['meta_keywords'] ?? $config['meta_keywords'];
        $config['contact_email'] = $_POST['contact_email'] ?? $config['contact_email'];
        $config['contact_phone'] = $_POST['contact_phone'] ?? $config['contact_phone'];
        $config['contact_phone_ar'] = $_POST['contact_phone_ar'] ?? $config['contact_phone_ar'];
        $config['whatsapp_number'] = $_POST['whatsapp_number'] ?? $config['whatsapp_number'];
        $config['address'] = $_POST['address'] ?? $config['address'];
        $config['address_ar'] = $_POST['address_ar'] ?? $config['address_ar'];
        $config['google_maps_lat'] = $_POST['google_maps_lat'] ?? $config['google_maps_lat'];
        $config['google_maps_lng'] = $_POST['google_maps_lng'] ?? $config['google_maps_lng'];

        // Write config file
        $configContent = "<?php\nreturn " . var_export($config, true) . ";\n";

        try {
            file_put_contents($configFile, $configContent);
            $_SESSION['success'] = Language::isRtl() ? 'تم تحديث الإعدادات بنجاح' : 'Settings updated successfully';
        } catch (\Exception $e) {
            $_SESSION['error'] = Language::isRtl() ? 'حدث خطأ أثناء التحديث' : 'Error updating settings';
        }

        Router::redirect('admin/settings');
    }
}
