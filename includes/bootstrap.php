<?php
declare(strict_types=1);

// Shared setup for every page: settings, database, session, security helpers.

date_default_timezone_set('Asia/Kolkata');
ini_set('display_errors', '0');
ini_set('log_errors', '1');

const MIN_PASSWORD = 8;
const SESSION_COOKIE = 'farm_session';

/* ---------- settings ---------- */

(function (): void {
    $file = dirname(__DIR__) . '/.env';
    if (!is_file($file)) {
        return;
    }
    foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line, " \t\r\n\xEF\xBB\xBF");
        if ($line === '' || $line[0] === '#' || !str_contains($line, '=')) {
            continue;
        }
        [$key, $value] = array_map('trim', explode('=', $line, 2));
        if ($key !== '' && getenv($key) === false) {
            putenv("$key=" . trim($value, "\"'"));
        }
    }
})();

/* ---------- output and links ---------- */

function h(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Site root as a URL path, so the site also works inside a sub-folder (XAMPP). */
function base_url(): string
{
    if (defined('SITE_BASE')) {
        return SITE_BASE;
    }
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $at = strrpos($script, '/pages/');
    return $at === false ? rtrim(dirname($script), '/') : substr($script, 0, $at);
}

function url(string $page): string
{
    return base_url() . '/pages/' . $page;
}

function asset(string $path): string
{
    $link = base_url() . '/' . $path;
    if (!preg_match('/\.(css|js)$/', $path)) {
        return $link;
    }
    // A new address after each change, so browsers don't keep using an old copy.
    $file = dirname(__DIR__) . '/' . $path;
    $version = getenv('VERCEL_GIT_COMMIT_SHA') ?: (is_file($file) ? md5_file($file) : '');
    return $version === '' ? $link : $link . '?v=' . substr($version, 0, 10);
}

function redirect(string $page): never
{
    header('Location: ' . url($page), true, 303);
    exit;
}

/** The file name of the page being viewed, such as "fertilizer.php". */
function this_page(): string
{
    $name = basename((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH));
    return preg_match('/^\w+\.php$/', $name) ? $name : 'homepage.php';
}

/** Rupees with Indian digit grouping: ₹1,25,000 */
function rupees(mixed $amount): string
{
    $digits = (string) (int) round((float) $amount);
    $rest = substr($digits, 0, -3);
    if ($rest !== '') {
        $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest) . ',';
    }
    return '₹' . $rest . substr($digits, -3);
}

/* ---------- database ---------- */

/**
 * The shop and accounts need a database. Without one the plant library is the whole site,
 * so it can go online with no setup at all.
 */
function shop_ready(): bool
{
    return (bool) (getenv('DATABASE_URL') ?: getenv('POSTGRES_URL') ?: getenv('PGDATABASE'));
}

/** First line of every shop and account page. */
function require_shop(): void
{
    if (shop_ready()) {
        return;
    }
    page_start('The shop isn’t open yet');
    echo '<main class="wrap narrow message-page"><h1>The shop isn’t open yet</h1><p>The plant library is, and it’s free for everyone.</p>'
        . '<p><a class="button" href="' . h(url('plants.php')) . '">Search the plants</a></p></main>';
    page_end();
    exit;
}


function db(): PgSql\Connection
{
    static $con = null;
    if ($con !== null) {
        return $con;
    }
    $dsn = getenv('DATABASE_URL') ?: (getenv('POSTGRES_URL') ?: '');
    if ($dsn === '') {
        $quote = fn(string $v): string => "'" . addcslashes($v, "'\\") . "'";
        $dsn = sprintf(
            'host=%s port=%s dbname=%s user=%s password=%s connect_timeout=5',
            $quote(getenv('PGHOST') ?: '127.0.0.1'),
            $quote(getenv('PGPORT') ?: '5432'),
            $quote(getenv('PGDATABASE') ?: 'online_farm_db'),
            $quote(getenv('PGUSER') ?: 'postgres'),
            $quote(getenv('PGPASSWORD') ?: '')
        );
        if (getenv('PGSSLMODE')) {
            $dsn .= ' sslmode=' . $quote(getenv('PGSSLMODE'));
        }
    }
    $link = @pg_connect($dsn);
    if ($link === false) {
        throw new RuntimeException('Could not connect to the database.');
    }
    return $con = $link;
}

/** Run a query. Values always travel separately from the SQL text. */
function q(string $sql, array $params = []): PgSql\Result
{
    $result = @pg_query_params(db(), $sql, $params);
    if ($result === false) {
        throw new RuntimeException('Query failed: ' . pg_last_error(db()));
    }
    return $result;
}

function rows(string $sql, array $params = []): array
{
    return pg_fetch_all(q($sql, $params));
}

function row(string $sql, array $params = []): ?array
{
    return pg_fetch_assoc(q($sql, $params)) ?: null;
}

/* ---------- friendly error page ---------- */

set_exception_handler(function (Throwable $e): void {
    error_log((string) $e);
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    if (!headers_sent()) {
        http_response_code(503);
        header('Content-Type: text/html; charset=utf-8');
    }
    $css = h(asset('css/site.css'));
    $home = h(url('homepage.php'));
    echo "<!doctype html><html lang='en'><head><meta charset='utf-8'><meta name='viewport' content='width=device-width,initial-scale=1'>"
        . "<title>Page unavailable</title><link rel='stylesheet' href='$css'></head><body><main class='wrap narrow message-page'>"
        . "<h1>This page can’t load right now</h1><p>The shop and accounts are temporarily unavailable. The growing guides still work.</p>"
        . "<p><a class='button' href='$home'>Open the growing guides</a></p></main></body></html>";
});

/* ---------- session ---------- */

/** Stores sessions in PostgreSQL, because Vercel does not keep files between requests. */
final class DbSessions implements SessionHandlerInterface
{
    public function open(string $path, string $name): bool { return true; }
    public function close(): bool { return true; }

    public function read(string $id): string|false
    {
        $found = row('SELECT data FROM sessions WHERE id = $1 AND expires_at > now()', [hash('sha256', $id)]);
        return $found ? (string) base64_decode($found['data']) : '';
    }

    public function write(string $id, string $data): bool
    {
        q("INSERT INTO sessions (id, data, expires_at) VALUES ($1, $2, now() + interval '7 days')
           ON CONFLICT (id) DO UPDATE SET data = EXCLUDED.data, expires_at = EXCLUDED.expires_at",
            [hash('sha256', $id), base64_encode($data)]);
        return true;
    }

    public function destroy(string $id): bool
    {
        q('DELETE FROM sessions WHERE id = $1', [hash('sha256', $id)]);
        return true;
    }

    public function gc(int $max_lifetime): int|false
    {
        return pg_affected_rows(q('DELETE FROM sessions WHERE expires_at < now()'));
    }
}

function is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
}

function start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    $in_database = getenv('VERCEL') || getenv('SESSION_STORE') === 'database';
    if ($in_database) {
        session_set_save_handler(new DbSessions(), true);
    }
    ini_set('session.use_strict_mode', $in_database ? '0' : '1');
    session_name(SESSION_COOKIE);
    session_set_cookie_params([
        'lifetime' => 0, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax', 'secure' => is_https(),
    ]);
    session_start();
}

/* ---------- accounts ---------- */

/** The signed-in user, or null. Growing guides must keep working when the database is down. */
function user(): ?array
{
    static $user = false;
    if ($user !== false) {
        return $user;
    }
    if (!shop_ready() || !isset($_COOKIE[SESSION_COOKIE])) {
        return $user = null;
    }
    try {
        start_session();
        $id = $_SESSION['user_id'] ?? null;
        return $user = $id ? row(
            'SELECT user_id, user_name, full_name, user_email, contact_no, user_add, user_farmarea, u_s_type, is_admin
             FROM users WHERE user_id = $1',
            [$id]
        ) : null;
    } catch (RuntimeException $e) {
        error_log((string) $e);
        return $user = null;
    }
}

function is_admin(): bool
{
    return (user()['is_admin'] ?? 'f') === 't';
}

function require_login(): array
{
    $user = user();
    if ($user === null) {
        start_session();
        $_SESSION['after_login'] = this_page();
        flash('Sign in to continue.');
        redirect('user_login.php');
    }
    return $user;
}

function require_admin(): array
{
    $user = require_login();
    if (!is_admin()) {
        http_response_code(403);
        page_start('Not allowed');
        echo '<main class="wrap narrow message-page"><h1>This page is for shop managers</h1><p>Your account can’t manage products or orders.</p>'
            . '<p><a class="button" href="' . h(url('fertilizer.php')) . '">Go to the shop</a></p></main>';
        page_end();
        exit;
    }
    return $user;
}

/* ---------- forms ---------- */

function csrf_field(): string
{
    start_session();
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . h($_SESSION['csrf']) . '">';
}

/** True for a form post that really came from this site. */
function posted(): bool
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        return false;
    }
    start_session();
    $sent = $_POST['csrf'] ?? '';
    if (empty($_SESSION['csrf']) || !is_string($sent) || !hash_equals($_SESSION['csrf'], $sent)) {
        flash('That form had expired. Please try again.');
        redirect(this_page());
    }
    return true;
}

function field(string $name, int $max = 200): string
{
    $value = $_POST[$name] ?? '';
    return is_string($value) ? mb_substr(trim(mb_scrub($value, 'UTF-8')), 0, $max) : '';
}

/** A whole number from a form, or 0. */
function int_field(string $name): int
{
    return (int) filter_var($_POST[$name] ?? '', FILTER_VALIDATE_INT, ['options' => ['default' => 0, 'min_range' => 0, 'max_range' => 2000000000]]);
}

function valid_phone(string $phone): bool
{
    return (bool) preg_match('/^(?:\+?91|0)?[6-9]\d{9}$/', (string) preg_replace('/[\s-]/', '', $phone));
}

/** Set a one-time message, or read and clear it. */
function flash(?string $message = null): ?string
{
    if ($message !== null) {
        start_session();
        $_SESSION['flash'] = $message;
        return null;
    }
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $message;
}

require __DIR__ . '/content.php';
require __DIR__ . '/library.php';
require __DIR__ . '/dials.php';
require __DIR__ . '/layout.php';
