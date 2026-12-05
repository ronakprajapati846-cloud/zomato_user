<?php
/**
 * Dump every known public table from Supabase into backups/supabase/*.json
 *
 * CLI:  C:\xampp\php\php.exe php/dump_supabase.php
 */

declare(strict_types=1);

require_once __DIR__ . '/supabase.php';

$tables = [
    'users',
    'restaurants',
    'riders',
    'orders',
    'order_items',
    'table_bookings',
    'dining_bookings',
    'contact_messages',
    'rider_earnings',
    'restaurant_earnings',
    'menu_items',
];

$outDir = __DIR__ . '/../backups/supabase';
if (!is_dir($outDir) && !mkdir($outDir, 0775, true) && !is_dir($outDir)) {
    fwrite(STDERR, "Could not create {$outDir}\n");
    exit(1);
}

$secretKeys = ['password', 'password_hash', 'passwordHash'];
$manifest = [
    'dumped_at' => date('c'),
    'project'   => SUPABASE_URL,
    'tables'    => [],
];

foreach ($tables as $table) {
    $res = supabaseSelect($table, [], '*', null, 5000);
    $ok = !empty($res['success']);
    $rows = ($ok && is_array($res['data'])) ? $res['data'] : [];

    if ($ok) {
        foreach ($rows as &$row) {
            if (!is_array($row)) {
                continue;
            }
            foreach ($secretKeys as $key) {
                if (array_key_exists($key, $row) && $row[$key] !== null && $row[$key] !== '') {
                    $row[$key] = '[REDACTED]';
                }
            }
        }
        unset($row);

        $path = $outDir . '/' . $table . '.json';
        file_put_contents(
            $path,
            json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        );
    }

    $entry = [
        'table'   => $table,
        'ok'      => $ok,
        'count'   => is_array($rows) ? count($rows) : 0,
        'code'    => $res['code'] ?? null,
        'error'   => $ok ? null : ($res['error'] ?? 'unknown'),
    ];
    $manifest['tables'][] = $entry;

    $status = $ok ? ('OK ' . $entry['count'] . ' rows') : ('FAIL ' . ($entry['error'] ?? ''));
    echo $table . ' — ' . $status . PHP_EOL;
}

file_put_contents(
    $outDir . '/manifest.json',
    json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
);

echo 'Saved to ' . $outDir . PHP_EOL;
