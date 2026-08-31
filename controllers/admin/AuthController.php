<?php
/**
 * ==========================================================
 * Admin Authentication Controller
 * ==========================================================
 */

class AuthController extends Controller
{
    public function login(): void
    {
        if (Session::isLoggedIn()) {
            Router::redirect('admin/analytics');
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Debug logging
            error_log("Login attempt - Email: " . ($_POST['email'] ?? ''));
            error_log("CSRF check: " . (Security::verifyCsrf() ? 'PASS' : 'FAIL'));

            if (!Security::verifyCsrf()) {
                $error = 'Invalid security token.';
                error_log("Login failed: Invalid CSRF token");
            } else {
                $email = Security::sanitizeEmail($_POST['email'] ?? '');
                $password = $_POST['password'] ?? '';

                error_log("Sanitized email: " . $email);

                $userModel = new User();
                $user = $userModel->findByEmail($email);

                error_log("User found: " . ($user ? 'YES' : 'NO'));
                if ($user) {
                    error_log("User ID: " . $user['id']);
                    error_log("User Active: " . $user['is_active']);
                }

                if ($user && Security::verifyPassword($password, $user['password'])) {
                    error_log("Password verification: SUCCESS");
                    Session::set('user_id', $user['id']);
                    Session::set('user_name', $user['name']);
                    Session::set('user_role', $user['role']);
                    $userModel->updateLastLogin($user['id']);

                    error_log("Session set, redirecting to analytics");
                    Router::redirect('admin/analytics');
                } else {
                    $error = 'Invalid email or password.';
                    error_log("Login failed: Invalid email or password");
                }
            }
        }

        $this->renderPartial('admin/login', ['error' => $error]);
    }

    public function logout(): void
    {
        Session::destroy();
        Router::redirect('admin/login');
    }
}
