<?php
/**
 * helpers/session.php
 *
 * Flash message system and thin session helpers.
 * These wrap $_SESSION directly and are used by controllers
 * to pass one-time messages across redirects.
 *
 * Usage:
 *   flash('success', 'Order placed!');       // set
 *   $msg = flash('success');                 // get + clear (returns null if none)
 *   current_user()                           // returns session user array or null
 */

/**
 * Set or retrieve a flash message for a given key.
 *
 * - flash('key', 'value')  → stores the message, returns void
 * - flash('key')           → returns the stored message and clears it, or null
 */
function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['_flash'][$key] = $message;
        return null;
    }

    if (isset($_SESSION['_flash'][$key])) {
        $value = $_SESSION['_flash'][$key];
        unset($_SESSION['_flash'][$key]);
        return $value;
    }

    return null;
}

/**
 * Returns true if a flash message exists for the given key
 * without consuming it.
 */
function has_flash(string $key): bool
{
    return isset($_SESSION['_flash'][$key]);
}

/**
 * Returns the authenticated user's session array, or null.
 *
 * @return array{user_id:int,name:string,email:string,role:string}|null
 */
function current_user(): ?array
{
    return Auth::user();
}

/**
 * Returns true if a user is currently logged in.
 */
function is_logged_in(): bool
{
    return Auth::isLoggedIn();
}

/**
 * Redirect helper — issues Location header and exits.
 */
function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

/**
 * Returns the base URL path prefix (e.g. "/Chingu-Chikin") 
 * for use in href attributes when running in a sub-directory.
 * Returns '' when at the document root.
 */
function base_url(string $path = ''): string
{
    // Derive from SCRIPT_NAME: /Chingu-Chikin/index.php → /Chingu-Chikin
    $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
    return $base . '/' . ltrim($path, '/');
}

/**
 * Resolve locally bundled product photos and Cloudinary image URLs.
 */
function image_url(string $path): string
{
    if (str_starts_with($path, 'https://res.cloudinary.com/')) {
        return $path;
    }
    return base_url($path);
}

/**
 * Escape a string for safe HTML output.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Returns a CSRF token for the current session, generating one if needed.
 * Embeds a hidden <input> element for use in forms.
 */
function csrf_token(): string
{
    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf_token'];
}

/**
 * Verifies that the POST _csrf field matches the session token.
 * Terminates with 403 if validation fails.
 */
function csrf_verify(): void
{
    $token    = $_SESSION['_csrf_token'] ?? '';
    $posted   = $_POST['_csrf'] ?? '';
    if (!$token || !is_string($posted) || !hash_equals($token, $posted)) {
        http_response_code(403);
        echo '<!DOCTYPE html><html><head><title>403 Forbidden</title></head>'
           . '<body><h1>403 — CSRF verification failed.</h1>'
           . '<p><a href="/">← Go Back</a></p></body></html>';
        exit;
    }
}

/**
 * Outputs a hidden CSRF input field.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}
