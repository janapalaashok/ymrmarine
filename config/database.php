<?php

/**
 * YMR Marine - Unified Website Database Configuration
 * Supports Local XAMPP and Google Cloud SQL.
 */

define('DB_HOST', getenv('YMR_DB_HOST') ?: '/cloudsql/ymr-sms:asia-south1:ymrmarine');
define('DB_USER', getenv('YMR_DB_USER') ?: 'ymrmarine');
define('DB_PASS', getenv('YMR_DB_PASS') ?: '');
define('DB_NAME', getenv('YMR_DB_NAME') ?: 'ymrmarine');
define('DB_CHARSET', 'utf8mb4');
define('LOCAL_DEV', getenv('YMR_LOCAL_DEV') === '1');

define('CMS_DATABASE_NAME', DB_NAME);

/**
 * Primary website database connection.
 */
function getDB(): PDO
{
    static $pdo = null;

    if ($pdo !== null) {
        return $pdo;
    }

    if (empty(DB_HOST) || empty(DB_USER) || empty(DB_NAME)) {
        throw new RuntimeException(
            'Database configuration is incomplete.'
        );
    }

    if (!LOCAL_DEV && empty(DB_PASS)) {
        throw new RuntimeException(
            'Database credentials are not configured.'
        );
    }

    if (LOCAL_DEV) {

        // Local XAMPP connection
        $dsn = 'mysql:host=' . DB_HOST .
            ';port=3306' .
            ';dbname=' . DB_NAME .
            ';charset=' . DB_CHARSET;

    } else {

        // Google Cloud SQL connection
        $dsn = 'mysql:unix_socket=' . DB_HOST .
            ';dbname=' . DB_NAME .
            ';charset=' . DB_CHARSET;
    }

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_PERSISTENT => false,
    ];

    try {
        $pdo = new PDO(
            $dsn,
            DB_USER,
            DB_PASS,
            $options
        );

        return $pdo;

    } catch (PDOException $e) {
        error_log('YMR database connection failed: ' . $e->getMessage());

        throw new RuntimeException(
            'The database connection could not be established.'
        );
    }
}

/**
 * CMS compatibility function.
 */
function cms_db(): PDO
{
    static $connection = null;

    if ($connection !== null) {
        return $connection;
    }

    $pdo = getDB();
    $pdo->exec("SET time_zone = '+05:30'");

    $connection = $pdo;

    return $connection;
}
}
