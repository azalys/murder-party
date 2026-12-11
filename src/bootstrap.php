<?php
declare(strict_types=1);

/*
 * Configuration (.env + variables d'environnement), base PostgreSQL,
 * session, protection CSRF et petites fonctions utilitaires.
 */

const ROOT_DIR = __DIR__ . '/..';
const SESSION_NAME = 'mp_session';
const SESSION_IDLE_SECONDS = 8 * 3600;

function load_env(string $file): void
{
    if (!is_file($file)) {
        return;
    }
    foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#' || !str_contains($line, '=')) {
            continue;
        }
        [$key, $value] = array_map('trim', explode('=', $line, 2));
        $value = trim($value, "\"'");
        // Les vraies variables d'environnement restent prioritaires.
        if (getenv($key) === false) {
            putenv("$key=$value");
        }
    }
}

load_env(ROOT_DIR . '/.env');

function env(string $key, string $default = ''): string
{
    $value = getenv($key);
    return $value === false || $value === '' ? $default : $value;
}

function is_production(): bool
{
    return env('APP_ENV', 'development') === 'production';
}

function request_is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
}

// ---------------------------------------------------------------- Base

function db(): PDO
{
    static $pdo = null;
    if ($pdo) {
        return $pdo;
    }
    $url = env('DATABASE_URL');
    if ($url === '') {
        throw new RuntimeException('DATABASE_URL n\'est pas configurée (voir .env.example).');
    }
    $parts = parse_url($url);
    if (!$parts || !preg_match('#^postgres(ql)?$#', $parts['scheme'] ?? '') || empty($parts['host']) || ltrim($parts['path'] ?? '', '/') === '') {
        throw new RuntimeException('DATABASE_URL illisible. Forme attendue : postgres://utilisateur:motdepasse@hote:5432/base');
    }
    $dsn = sprintf('pgsql:host=%s;port=%d;dbname=%s', $parts['host'], $parts['port'] ?? 5432, ltrim($parts['path'], '/'));
    parse_str($parts['query'] ?? '', $query);
    if (!empty($query['sslmode'])) {
        $dsn .= ';sslmode=' . $query['sslmode'];
    }
    $pdo = new PDO($dsn, rawurldecode($parts['user'] ?? ''), rawurldecode($parts['pass'] ?? ''), [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    $pdo->exec("SET TIME ZONE 'UTC'");
    return $pdo;
}

function q(string $sql, array $params = []): PDOStatement
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

/** Exécute $fn dans une transaction ; annule tout en cas d'exception. */
function transaction(callable $fn): mixed
{
    $pdo = db();
    if ($pdo->inTransaction()) {
        return $fn($pdo); // déjà dans une transaction : elle englobe celle-ci
    }
    $pdo->beginTransaction();
    try {
        $result = $fn($pdo);
        $pdo->commit();
        return $result;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}

function is_unique_violation(Throwable $e): bool
{
    return $e instanceof PDOException && $e->getCode() === '23505';
}

// ---------------------------------------------------------------- HTTP

/** En-têtes de sécurité communs à toutes les pages. */
// La page est gardée en mémoire jusqu'à la fin : une session ouverte en cours de page (jeton CSRF d'un formulaire) peut encore poser son cookie.
if (PHP_SAPI !== 'cli') {
    ob_start();
}

function send_security_headers(bool $private = false, array $formTargets = []): void
{
    $formAction = trim("'self' " . implode(' ', $formTargets));
    header("Content-Security-Policy: default-src 'self'; img-src 'self' data: https://www.googletagmanager.com https://*.google-analytics.com; style-src 'self'; script-src 'self' https://www.googletagmanager.com; connect-src 'self' https://*.google-analytics.com https://*.analytics.google.com https://*.googletagmanager.com; form-action $formAction; frame-ancestors 'none'; base-uri 'none'");
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: same-origin');
    header('X-Frame-Options: DENY');
    // Pages publiques : toujours revalidées, mais compatibles avec le cache retour/avance du navigateur.
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_cache_limiter('');
    }
    header('Cache-Control: ' . ($private ? 'no-store' : 'private, no-cache'));
    if ($private) {
        header('X-Robots-Tag: noindex, nofollow');
    }
}

function h(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: ' . $path, true, 303);
    exit;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function post_string(string $key, int $max, bool $multiline = false): string
{
    $value = $_POST[$key] ?? '';
    if (!is_string($value)) {
        return '';
    }
    $value = str_replace("\r\n", "\n", $value);
    $value = $multiline ? trim($value) : trim(preg_replace('/\s+/u', ' ', $value));
    return mb_substr($value, 0, $max);
}

function post_int(string $key): ?int
{
    $value = $_POST[$key] ?? '';
    return is_string($value) && ctype_digit($value) ? (int) $value : null;
}

function client_ip(): string
{
    return $_SERVER['REMOTE_ADDR'] ?? 'inconnue';
}

// ---------------------------------------------------------------- Session et CSRF

function start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    session_name(SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => is_production() || request_is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_start();
}

/** Reprend la session du visiteur s'il en a une ; n'en crée jamais (pages publiques). */
function resume_session(): bool
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return true;
    }
    if (!isset($_COOKIE[SESSION_NAME])) {
        return false;
    }
    start_session();
    return true;
}

function csrf_token(): string
{
    start_session();
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . h(csrf_token()) . '">';
}

/** Refuse un POST sans jeton valide ou venant d'un autre site. */
function check_csrf(): void
{
    start_session();
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    if ($origin !== '' && $origin !== 'null') {
        $host = parse_url($origin, PHP_URL_HOST) . (parse_url($origin, PHP_URL_PORT) ? ':' . parse_url($origin, PHP_URL_PORT) : '');
        if ($host !== ($_SERVER['HTTP_HOST'] ?? '')) {
            http_response_code(403);
            exit('Requête refusée.');
        }
    }
    $sent = $_POST['csrf'] ?? '';
    if (!is_string($sent) || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $sent)) {
        http_response_code(403);
        send_security_headers(true);
        exit('Session expirée : recharge la page et réessaie.');
    }
}

function flash(string $type, string $message): void
{
    start_session();
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

/** @return list<array{type:string,message:string}> */
function take_flashes(): array
{
    if (!resume_session()) {
        return [];
    }
    $flashes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $flashes;
}

// ---------------------------------------------------------------- Limitation des tentatives

/** Vrai si $bucket a déjà atteint $max essais sur les $seconds dernières secondes. */
function throttled(string $bucket, int $max, int $seconds): bool
{
    q("DELETE FROM throttle WHERE at < now() - interval '1 day'");
    $count = (int) q(
        'SELECT count(*) FROM throttle WHERE bucket = ? AND at > now() - make_interval(secs => ?)',
        [$bucket, $seconds]
    )->fetchColumn();
    return $count >= $max;
}

function record_attempt(string $bucket): void
{
    q('INSERT INTO throttle (bucket) VALUES (?)', [$bucket]);
}

// ---------------------------------------------------------------- Dates en français

function format_event_date(?string $date): string
{
    if (!$date) {
        return 'Date à venir';
    }
    $formatter = new IntlDateFormatter('fr_FR', IntlDateFormatter::FULL, IntlDateFormatter::NONE, 'UTC');
    return ucfirst((string) $formatter->format(new DateTimeImmutable($date, new DateTimeZone('UTC'))));
}

function format_event_time(?string $time): string
{
    if (!$time) {
        return 'Heure à venir';
    }
    [$hours, $minutes] = explode(':', $time);
    return (int) $hours . 'h' . $minutes;
}

function format_datetime(?string $timestamp): string
{
    if (!$timestamp) {
        return '';
    }
    $tz = new DateTimeZone(env('APP_TIMEZONE', 'Europe/Paris'));
    $date = (new DateTimeImmutable($timestamp))->setTimezone($tz);
    $formatter = new IntlDateFormatter('fr_FR', IntlDateFormatter::LONG, IntlDateFormatter::SHORT, $tz);
    return (string) $formatter->format($date);
}

require __DIR__ . '/data.php';
require __DIR__ . '/auth.php';
require __DIR__ . '/mail.php';
require __DIR__ . '/billing.php';
require __DIR__ . '/layout.php';
