<?php
declare(strict_types=1);
/**
 * Cravingo Bite Rush
 * Supabase Configuration
 * PHP 8+ | REST API
 */

/*
|--------------------------------------------------------------------------
| Load .env from project root
|--------------------------------------------------------------------------
| Expected location:
| project-root/.env
| project-root/php/supabase_config.php
*/

$envFile = dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env';

if (is_file($envFile) && is_readable($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        $line = trim($line);

        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        if (!str_contains($line, '=')) {
            continue;
        }

        [$key, $value] = explode('=', $line, 2);

        $key = trim($key);
        $value = trim(trim($value), "\"'");

        if ($key === '') {
            continue;
        }

        // Do not overwrite variables already configured by the server.
        if (getenv($key) === false) {
            putenv($key . '=' . $value);
            $_ENV[$key] = $value;
        }
    }
}

/*
|--------------------------------------------------------------------------
| Supabase Project URL
|--------------------------------------------------------------------------
*/

$supabaseUrl = getenv('SUPABASE_URL')
    ?: getenv('NEXT_PUBLIC_SUPABASE_URL')
    ?: 'https://vjdlktpozthgdxcxytqg.supabase.co';

$supabaseUrl = rtrim(trim($supabaseUrl), '/');

if ($supabaseUrl === '' ||
    !filter_var($supabaseUrl, FILTER_VALIDATE_URL) ||
    parse_url($supabaseUrl, PHP_URL_SCHEME) !== 'https' ||
    !str_ends_with(
        (string) parse_url($supabaseUrl, PHP_URL_HOST),
        '.supabase.co'
    )) {
    throw new RuntimeException(
        'Supabase URL is missing or invalid. Check your project .env file.'
    );
}

if (!defined('SUPABASE_URL')) {
    define('SUPABASE_URL', $supabaseUrl);
}

/*
|--------------------------------------------------------------------------
| Publishable / anon key
|--------------------------------------------------------------------------
| A publishable key is suitable for identifying the project.
| Database access still depends on grants and RLS policies.
*/

$publishableKey = getenv('SUPABASE_PUBLISHABLE_KEY')
    ?: getenv('NEXT_PUBLIC_SUPABASE_PUBLISHABLE_KEY')
    ?: getenv('SUPABASE_ANON_KEY')
    ?: 'sb_publishable_dC16UwcXBE0FsLYpMjZFRw_BPoXprbD';

if ($publishableKey === '') {
    throw new RuntimeException(
        'Supabase publishable key is missing from .env.'
    );
}

if (!defined('SUPABASE_ANON_KEY')) {
    define('SUPABASE_ANON_KEY', $publishableKey);
}

/*
|--------------------------------------------------------------------------
| Optional server-side secret key
|--------------------------------------------------------------------------
| Set SUPABASE_SERVICE_ROLE_KEY only in a private server environment
| if your backend specifically requires privileged access.
| Never put this key in frontend JavaScript or a public .env file.
*/

$serviceRoleKey = getenv('SUPABASE_SERVICE_ROLE_KEY') ?: '';

if (!defined('SUPABASE_SERVICE_ROLE_KEY')) {
    define('SUPABASE_SERVICE_ROLE_KEY', $serviceRoleKey);
}

/*
|--------------------------------------------------------------------------
| Active REST API key
|--------------------------------------------------------------------------
| Uses the publishable key by default. If a privileged server key is
| configured, it will be selected for server-side REST requests.
*/

$activeKey = $serviceRoleKey !== ''
    ? $serviceRoleKey
    : SUPABASE_ANON_KEY;

if (!defined('SUPABASE_API_KEY')) {
    define('SUPABASE_API_KEY', $activeKey);
}

/*
|--------------------------------------------------------------------------
| API endpoints
|--------------------------------------------------------------------------
*/

if (!defined('SUPABASE_REST_URL')) {
    define(
        'SUPABASE_REST_URL',
        SUPABASE_URL . '/rest/v1'
    );
}

if (!defined('SUPABASE_AUTH_URL')) {
    define(
        'SUPABASE_AUTH_URL',
        SUPABASE_URL . '/auth/v1'
    );
}
