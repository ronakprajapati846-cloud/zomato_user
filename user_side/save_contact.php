<?php
/**
 * save_contact.php
 * Saves user contact form submissions into Supabase table 'contact_messages'.
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../php/supabase.php';

$raw  = file_get_contents('php://input');
$data = json_decode($raw, true) ?: ($_POST ?: []);

$name    = trim((string)($data['name'] ?? ''));
$email   = trim((string)($data['email'] ?? ''));
$phone   = trim((string)($data['phone'] ?? ''));
$subject = trim((string)($data['subject'] ?? ''));
$message = trim((string)($data['message'] ?? ''));

if (!$name || !$email || !$message) {
    echo json_encode(['success' => false, 'message' => 'Please fill in Name, Email and Message']);
    exit;
}

$msgId = 'MSG_' . time() . '_' . rand(100, 999);

$res = supabaseSaveContactMessage([
    'id'         => $msgId,
    'name'       => $name,
    'email'      => $email,
    'phone'      => $phone,
    'subject'    => $subject,
    'message'    => $message,
    'status'     => 'unread',
    'created_at' => date('c'),
]);

if ($res['success']) {
    echo json_encode([
        'success'        => true,
        'message'        => 'Thank you! Your message has been received and saved in Supabase.',
        'id'             => $msgId,
        'supabase_saved' => true,
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to save message: ' . ($res['error'] ?? 'Unknown error'),
    ]);
}
