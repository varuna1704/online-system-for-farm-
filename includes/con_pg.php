<?php
/*error_reporting(E_ALL);
ini_set('display error',1);*/

// Load root .env file when present.
$envFile = dirname(__DIR__) . '/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }

        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);
        if ($key === '') {
            continue;
        }

        putenv("$key=$value");
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }
}

// Support cloud database connection strings (DATABASE_URL / POSTGRES_URL) for Vercel, Supabase, Neon
$databaseUrl = getenv('DATABASE_URL') ?: (getenv('POSTGRES_URL') ?: '');
if ($databaseUrl !== '') {
    $parsedUrl = parse_url($databaseUrl);
    if ($parsedUrl !== false && isset($parsedUrl['host'])) {
        if (!empty($parsedUrl['host'])) {
            putenv('PGHOST=' . $parsedUrl['host']);
            $_ENV['PGHOST'] = $parsedUrl['host'];
        }
        if (!empty($parsedUrl['port'])) {
            putenv('PGPORT=' . $parsedUrl['port']);
            $_ENV['PGPORT'] = $parsedUrl['port'];
        }
        if (!empty($parsedUrl['user'])) {
            putenv('PGUSER=' . $parsedUrl['user']);
            $_ENV['PGUSER'] = $parsedUrl['user'];
        }
        if (isset($parsedUrl['pass'])) {
            putenv('PGPASSWORD=' . $parsedUrl['pass']);
            $_ENV['PGPASSWORD'] = $parsedUrl['pass'];
        }
        if (!empty($parsedUrl['path'])) {
            $dbNameFromUrl = ltrim($parsedUrl['path'], '/');
            if ($dbNameFromUrl !== '') {
                putenv('PGDATABASE=' . $dbNameFromUrl);
                $_ENV['PGDATABASE'] = $dbNameFromUrl;
            }
        }
        if (isset($parsedUrl['query'])) {
            parse_str($parsedUrl['query'], $queryParams);
            if (!empty($queryParams['sslmode'])) {
                putenv('PGSSLMODE=' . $queryParams['sslmode']);
                $_ENV['PGSSLMODE'] = $queryParams['sslmode'];
            }
        }
    }
}

// Prefer environment-driven settings, then try project defaults.
// Use IPv4 loopback by default so local Windows PostgreSQL rules that trust
// 127.0.0.1 do not get bypassed by an IPv6 localhost resolution.
$dbHost = getenv('PGHOST') ?: '127.0.0.1';
$dbPort = getenv('PGPORT') ?: '5432';
$sslMode = getenv('PGSSLMODE') ?: '';
$envDbName = getenv('PGDATABASE') ?: '';
$dbCandidates = $envDbName !== ''
    ? array($envDbName)
    : array('online_farm_db', 'online_farm', 'postgres');

$credentialCandidates = array(
    array(
        'user' => getenv('PGUSER') ?: '',
        'pass' => getenv('PGPASSWORD') ?: ''
    ),
    array('user' => 'tybcs', 'pass' => ''),
    array('user' => 'tybcs', 'pass' => 'msgcs'),
    array('user' => 'postgres', 'pass' => ''),
    array('user' => 'postgres', 'pass' => 'postgres123'),
    array('user' => 'postgres', 'pass' => 'postgres'),
    array('user' => 'postgres', 'pass' => 'root')
);

$con = false;
$lastError = '';
foreach ($dbCandidates as $dbName) {
    foreach ($credentialCandidates as $candidate) {
        if ($candidate['user'] === '') {
            continue;
        }

        $connStr = sprintf(
            'host=%s port=%s dbname=%s user=%s password=%s connect_timeout=5%s',
            $dbHost,
            $dbPort,
            $dbName,
            $candidate['user'],
            $candidate['pass'],
            $sslMode !== '' ? " sslmode=$sslMode" : ''
        );

        $con = @pg_connect($connStr);
        if ($con) {
            break 2;
        }

        $lastErrorState = error_get_last();
        $lastError = is_array($lastErrorState) && isset($lastErrorState['message'])
            ? (string) $lastErrorState['message']
            : 'Connection attempt failed.';
    }
}

if (!$con) {
    die(
        'Database connection failed. ' .
        'Start PostgreSQL and verify host/port/credentials. ' .
        "Current target: {$dbHost}:{$dbPort}. " .
        'Tried databases: ' . implode(', ', $dbCandidates) . '. ' .
        ($lastError !== '' ? 'Last error: ' . $lastError : '')
    );
}

// Backward-compatible alias for older pages.
$conn = $con;
?>
