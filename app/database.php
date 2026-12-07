<?php
declare(strict_types=1);

/**
 * Konfigurasi koneksi PostgreSQL/Supabase.
 * Prioritas: DATABASE_URL (format postgresql://...) lalu variabel DB_*.
 *
 * @return array{0:string,1:string,2:string} [dsn, user, password]
 */
function db_config(): array
{
    $databaseUrl = env('DATABASE_URL');

    if ($databaseUrl !== null) {
        $parts = parse_url($databaseUrl);

        if ($parts === false || empty($parts['host'])) {
            abort(500, 'Konfigurasi database tidak valid', 'Format DATABASE_URL tidak dapat dibaca.');
        }

        parse_str($parts['query'] ?? '', $query);

        $sslmode = $query['sslmode'] ?? env('DB_SSLMODE', 'prefer');
        $port = $parts['port'] ?? 5432;
        $database = isset($parts['path']) ? ltrim($parts['path'], '/') : 'postgres';

        return [
            sprintf(
                'pgsql:host=%s;port=%d;dbname=%s;sslmode=%s',
                $parts['host'],
                (int) $port,
                $database,
                $sslmode
            ),
            urldecode($parts['user'] ?? 'postgres'),
            urldecode($parts['pass'] ?? ''),
        ];
    }

    $host = env('DB_HOST', '127.0.0.1');
    $port = (int) env('DB_PORT', '5432');
    $database = env('DB_DATABASE', 'postgres');
    $sslmode = env('DB_SSLMODE', 'prefer');

    return [
        sprintf(
            'pgsql:host=%s;port=%d;dbname=%s;sslmode=%s',
            $host,
            $port,
            $database,
            $sslmode
        ),
        env('DB_USER', 'postgres'),
        env('DB_PASSWORD', ''),
    ];
}

/**
 * Koneksi PDO PostgreSQL tunggal per request.
 */
function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    [$dsn, $user, $password] = db_config();

    try {
        $pdo = new PDO($dsn, $user, $password, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (PDOException $exception) {
        $pdo = null;
        abort(
            500,
            'Koneksi database gagal',
            APP_DEBUG
                ? $exception->getMessage()
                : 'Periksa konfigurasi DATABASE_URL / DB_* pada Environment Variables.'
        );
    }

    return $pdo;
}

/**
 * Apakah error PDO merupakan pelanggaran UNIQUE (SQLSTATE 23505)?
 */
function is_unique_violation(PDOException $exception): bool
{
    return $exception->getCode() === '23505';
}
