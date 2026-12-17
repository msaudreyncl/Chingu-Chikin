<?php
/**
 * controllers/AuthController.php
 *
 * Handles login, registration, and logout flows.
 * Routes:
 *   GET  /auth/login     → showLogin()
 *   POST /auth/login     → login()
 *   GET  /auth/register  → showRegister()
 *   POST /auth/register  → register()
 *   POST /auth/logout    → logout()
 */

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../helpers/session.php';

class AuthController
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    // ── Display login form ────────────────────────────────────

    public function showLogin(): void
    {
        // Already logged in — send to appropriate dashboard
        if (Auth::isLoggedIn()) {
            $this->redirectToDashboard();
        }

        $error  = flash('error');
        $old    = $_SESSION['_old'] ?? [];
        $formErrors = $_SESSION['_auth_errors'] ?? [];
        unset($_SESSION['_old'], $_SESSION['_auth_errors']);

        require __DIR__ . '/../views/auth/login.php';
    }

    // ── Process login form ────────────────────────────────────

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(base_url('auth/login'));
        }

        $email    = trim($_POST['email']    ?? '');
        $password = ($_POST['password'] ?? '');

        $errors = [];
        if (strlen($email) > 180 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Enter a valid email address.';
        }
        if ($password === '') {
            $errors['password'] = 'Enter your password.';
        }
        if ($errors) {
            $_SESSION['_auth_errors'] = $errors;
            $_SESSION['_old'] = ['email' => $email];
            redirect(base_url('auth/login'));
        }

        $user = $this->userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            flash('error', 'Invalid email or password.');
            $_SESSION['_old'] = ['email' => $email];
            redirect(base_url('auth/login'));
        }

        if (!(bool) $user['is_active']) {
            flash('error', 'Your account has been suspended. Please contact support.');
            redirect(base_url('auth/login'));
        }

        // Store in session
        Auth::login($user);

        // Redirect to originally requested page, or role dashboard
        $intended = $_SESSION['redirect_after_login'] ?? null;
        unset($_SESSION['redirect_after_login']);

        if (is_string($intended) && str_starts_with($intended, base_url())
            && !str_starts_with($intended, '//') && !str_contains($intended, '\\')) {
            redirect($intended);
        }

        $this->redirectToDashboard();
    }

    // ── Display registration form ─────────────────────────────

    public function showRegister(): void
    {
        if (Auth::isLoggedIn()) {
            $this->redirectToDashboard();
        }

        $error  = flash('error');
        $old    = $_SESSION['_old'] ?? [];
        $formErrors = $_SESSION['_auth_errors'] ?? [];
        unset($_SESSION['_old'], $_SESSION['_auth_errors']);

        require __DIR__ . '/../views/auth/register.php';
    }

    // ── Process registration form ─────────────────────────────

    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(base_url('auth/register'));
        }

        $name     = trim($_POST['name']     ?? '');
        $email    = trim($_POST['email']    ?? '');
        $password = $_POST['password']      ?? '';
        $confirm  = $_POST['password_confirm'] ?? '';
        $phone    = trim($_POST['phone']    ?? '');

        $errors = $this->validateRegistration($name, $email, $password, $confirm, $phone);

        if ($errors) {
            $_SESSION['_auth_errors'] = $errors;
            $_SESSION['_old'] = ['name' => $name, 'email' => $email, 'phone' => $phone];
            redirect(base_url('auth/register'));
        }

        $userId = $this->userModel->create($name, $email, $password, $phone);
        $user   = $this->userModel->findById($userId);

        Auth::login($user);
        flash('success', 'Welcome to Chingu Chikin, ' . $name . '!');
        redirect(base_url('menu'));
    }

    // ── Logout ────────────────────────────────────────────────

    public function profile(): void
    {
        Auth::requireRole('customer');
        $userId = (int) Auth::user()['user_id'];
        $customer = $this->userModel->findById($userId);
        if (!$customer || !$customer['is_active'] || $customer['role'] !== 'customer') {
            Auth::refresh();
            Auth::requireRole('customer');
        }

        $name = $customer['name'];
        $phone = $customer['phone'] ?? '';
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nameInput = $_POST['name'] ?? '';
            $phoneInput = $_POST['phone'] ?? '';
            $name = is_string($nameInput) ? trim($nameInput) : '';
            $phone = is_string($phoneInput) ? trim($phoneInput) : '';

            if ($name === '' || mb_strlen($name) > 120) {
                $errors['name'] = 'Enter a name of up to 120 characters.';
            }
            if (!is_string($phoneInput) || mb_strlen($phone) > 20) {
                $errors['phone'] = 'Enter a phone number of up to 20 characters.';
            }
            if (!$errors) {
                $this->userModel->updateCustomerProfile($userId, $name, $phone);
                Auth::refresh();
                Auth::requireRole('customer');
                flash('success', 'Profile updated.');
                redirect(base_url('menu'));
            }
            http_response_code(422);
        }

        require __DIR__ . '/../views/auth/profile.php';
    }

    public function logout(): void
    {
        Auth::logout(); // destroys session and redirects to /auth/login
    }

    // ── Internal helpers ──────────────────────────────────────

    /**
     * Validate registration fields.
     * Returns an array of error strings (empty = valid).
     */
    private function validateRegistration(
        string $name,
        string $email,
        string $password,
        string $confirm,
        string $phone
    ): array {
        $errors = [];

        if ($name === '') {
            $errors['name'] = 'Name is required.';
        } elseif (mb_strlen($name) > 120) {
            $errors['name'] = 'Name must be 120 characters or fewer.';
        }

        if ($email === '') {
            $errors['email'] = 'Email address is required.';
        } elseif ((strlen($email) > 180 || !filter_var($email, FILTER_VALIDATE_EMAIL))) {
            $errors['email'] = 'Please enter a valid email address.';
        } elseif ($this->userModel->emailExists($email)) {
            $errors['email'] = 'That email address is already registered.';
        }

        if ($password === '') {
            $errors['password'] = 'Password is required.';
        } elseif (strlen($password) < 8) {
            $errors['password'] = 'Password must be at least 8 characters.';
        }

        if (strlen($password) > 72 || str_contains($password, "\0")) {
            $errors['password'] = 'Use a password of at most 72 bytes without null characters.';
        }
        if (mb_strlen($phone) > 20) {
            $errors['phone'] = 'Phone number must be 20 characters or fewer.';
        }

        if ($password !== $confirm) {
            $errors['password_confirm'] = 'Passwords do not match.';
        }

        return $errors;
    }

    /**
     * Redirect the current user to their role's default page.
     */
    private function redirectToDashboard(): never
    {
        $role = Auth::role() ?? 'customer';
        redirect(match ($role) {
            'admin'  => base_url('admin'),
            'staff'  => base_url('staff'),
            default  => base_url('menu'),
        });
    }
}
