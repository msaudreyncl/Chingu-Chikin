<?php
/**
 * Configure persistent Redis sessions on the hosted application.
 * Local XAMPP continues to use the standard PHP file session handler.
 */
function configureHostedSessions(): void
{
    $url = getenv('REDIS_URL');
    if ($url === false && getenv('APP_ENV') !== 'production') {
        return;
    }

    $parts = parse_url($url ?: '');
    if (!extension_loaded('redis') || !$parts || ($parts['scheme'] ?? '') !== 'rediss'
        || empty($parts['host']) || empty($parts['pass'])) {
        throw new RuntimeException('Hosted Redis session configuration is missing or invalid.');
    }

    $query = http_build_query([
        'auth' => ['user' => rawurldecode($parts['user'] ?? 'default'), 'pass' => rawurldecode($parts['pass'])],
        'prefix' => 'chingu-chikin:' . (getenv('VERCEL_ENV') ?: 'production') . ':',
        'timeout' => 5,
        'read_timeout' => 5,
        'stream' => ['verify_peer' => true, 'verify_peer_name' => true],
    ]);
    if (ini_set('session.save_handler', 'redis') === false
        || ini_set('session.save_path', 'tls://' . $parts['host'] . ':' . ($parts['port'] ?? 6379) . '?' . $query) === false) {
        throw new RuntimeException('Could not configure hosted Redis sessions.');
    }
    ini_set('redis.session.locking_enabled', '1');
    ini_set('redis.session.lock_expire', '120');
    ini_set('redis.session.lock_retries', '100');
    ini_set('redis.session.lock_wait_time', '20000');
}
