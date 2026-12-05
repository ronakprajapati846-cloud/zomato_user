<?php
require_once __DIR__ . '/../../php_firebase/firebase_order.php';

function listCollectionIds(): array {
    $url = 'https://firestore.googleapis.com/v1/projects/' . FS_PROJECT_ID . '/databases/(default)/documents:listCollectionIds';
    $res = fsCurl($url, 'POST', []);
    return json_decode($res['body'], true) ?? ['raw' => $res];
}

function rtdbGet(string $path): array {
    $url = RTDB_BASE_URL . '/' . $path . '.json?shallow=true';
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_TIMEOUT => 15,
    ]);
    $body = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ['code' => $code, 'body' => json_decode($body, true), 'raw' => substr((string)$body, 0, 2000)];
}

header('Content-Type: application/json');
echo json_encode([
    'collections' => listCollectionIds(),
    'fs_riders' => fsQuery('riders', [], [], 5),
    'fs_rider' => fsQuery('rider', [], [], 5),
    'fs_drivers' => fsQuery('drivers', [], [], 5),
    'rtdb_root_shallow' => rtdbGet(''),
    'rtdb_riders' => rtdbGet('riders'),
    'rtdb_rider' => rtdbGet('rider'),
    'rtdb_drivers' => rtdbGet('drivers'),
    'rtdb_users' => rtdbGet('users'),
], JSON_PRETTY_PRINT);
