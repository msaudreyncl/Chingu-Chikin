<?php
/**
 * middleware/Auth.php
 *
 * Session-based authentication and role-authorization guards.
 *
 * Usage:
 *   Auth::isLoggedIn()         → bool
 *   Auth::requireLogin()       → redirects to /auth/login if not logged in
 *   Auth::requireRole('admin') → redirects to /auth/login (or /) if role doesn't match
 *   Auth::user()               → returns current user array or null
 *   Auth::login($user)         → stores user in session (called after successful login)
 *   Auth::logout()             → destroys session and redirects to /auth/login
 */

class Auth
{
    private const SESSION_KEY = 'auth_user';

    // ── Read helpers ─────────────────────────────────────────

    /**
     * Apply account deactivations and role changes to existing sessions.
     */
    public static function refresh(): void
    {
        if (!self::isLoggedIn()) {
            return;
        }

        require_once __DIR__ . '/../models/User.php';
        $user = (new User())->findById((int) self::user()['user_id']);
        if (!$user || !$user['is_active']) {
            unset($_SESSION[self::SESSION_KEY]);
            return;
        }

        $_SESSION[self::SESSION_KEY]['role'] = $user['role'];
        $_SESSION[self::SESSION_KEY]['name'] = $user['name'];
        $_SESSION[self::SESSION_KEY]['email'] = $user['email'];
    }

    /**
     * Returns true when a user is currently signed in.
     */
    public static function isLoggedIn(): bool
    {
        return isset($_SESSION[self::SESSION_KEY]['user_id']);
    }

    /**
     * Returns the authenticated user's session array, or null.
     *
     * @return array{user_id:int,name:string,email:string,role:string}|null
     */
    public static function user(): ?array
    {
        return $_SESSION[self::SESSION_KEY] ?? null;
    }

    /**
     * Returns the authenticated user's role string, or null.
     */
    public static function role(): ?string
    {
        return $_SESSION[self::SESSION_KEY]['role'] ?? null;
    }

    // ── Guards ───────────────────────────────────────────────

    /**
     * Redirects to the login page unless the visitor is logged in.
     * Records the originally requested URL for post-login redirect.
     */
    public static function requireLogin(): void
    {
        if (!self::isLoggedIn()) {
            $_SESSION['redirect_after_login'] = ($_SERVER['REQUEST_METHOD'] ?? '') === 'GET' ? ($_SERVER['REQUEST_URI'] ?? '') : '';
            self::redirect(base_url('auth/login'));
        }
    }

    /**
     * Ensures the current user has the specified role.
     * Redirects unauthenticated visitors to login; authenticated users
     * with the wrong role are sent to their own dashboard (or home).
     *
     * @param string $role  One of: 'customer', 'staff', 'admin'
     */
    public static function requireRole(string $role): void
    {
        if (!self::isLoggedIn()) {
            $_SESSION['redirect_after_login'] = ($_SERVER['REQUEST_METHOD'] ?? '') === 'GET' ? ($_SERVER['REQUEST_URI'] ?? '') : '';
            self::redirect(base_url('auth/login'));
        }

        if (self::role() !== $role) {
            // Logged in but wrong role — send to their own landing page.
            self::redirect(base_url(self::defaultPageForRole(self::role() ?? '')));
        }
    }

    /**
     * Convenience wrapper — requires the visitor to be either staff or admin.
     */
    public static function requireStaffOrAdmin(): void
    {
        if (!self::isLoggedIn()) {
            $_SESSION['redirect_after_login'] = ($_SERVER['REQUEST_METHOD'] ?? '') === 'GET' ? ($_SERVER['REQUEST_URI'] ?? '') : '';
            self::redirect(base_url('auth/login'));
        }

        $role = self::role();
        if ($role !== 'staff' && $role !== 'admin') {
            self::redirect(base_url('menu'));
        }
    }

    // ── Session management ───────────────────────────────────

    /**
     * Stores the authenticated user record in the session.
     * Call this immediately after a successful password_verify().
     *
     * @param array $user  Associative row from the users table.
     */
    public static function login(array $user): void
    {
        // Regenerate session ID on privilege escalation.
        session_regenerate_id(true);

        $_SESSION[self::SESSION_KEY] = [
            'user_id' => (int) $user['user_id'],
            'name'    => $user['name'],
            'email'   => $user['email'],
            'role'    => $user['role'],
        ];
    }

    /**
     * Destroys the current session and redirects to the login page.
     */
    public static function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
        self::redirect(base_url('auth/login'));
    }

    // ── Internal helpers ─────────────────────────────────────

    /**
     * Returns the default landing page URL for a given role.
     */
    private static function defaultPageForRole(string $role): string
    {
        return match ($role) {
            'admin'  => '/admin',
            'staff'  => '/staff',
            default  => '/',
        };
    }

    /**
     * Issues an HTTP redirect and halts execution.
     */
    private static function redirect(string $url): never
    {
        header('Location: ' . $url);
        exit;
    }
}
