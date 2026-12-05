
<?php
header('Content-Type: text/plain; charset=utf-8');

try {
    require_once __DIR__ . '/supabase.php';

    $result = supabaseSelect(
        'restaurants',
        [],
        'id,name',
        null,
        1
    );

    if ($result['success']) {
        echo "Supabase REST connection successful.\n";
        echo "Restaurants table is accessible.\n";
    } else {
        http_response_code(502);
        echo "Supabase request failed.\n";
        echo "HTTP code: " . ($result['code'] ?? 0) . "\n";
        echo "Error: " . ($result['error'] ?? 'Unknown error') . "\n";
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo "Configuration or PHP error.\n";
    echo $e->getMessage();
}
