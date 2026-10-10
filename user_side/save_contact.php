<?php
/**
 * save_contact.php
 * Saves user contact form submissions into Cloud Firestore ('contact_messages' collection).
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../php_firebase/firebase_order.php';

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

try {
    $doc = firestoreSetDoc('contact_messages', $msgId, [
        'id'         => $msgId,
        'name'       => $name,
        'email'      => $email,
        'phone'      => $phone,
        'subject'    => $subject,
        'message'    => $message,
        'status'     => 'unread',
        'created_at' => date('c'),
    ]);

    echo json_encode([
        'success'         => true,
        'message'         => 'Thank you! Your message has been received and saved.',
        'id'              => $msgId,
        'firestore_saved' => true
    ]);
} catch (Throwable $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to save message: ' . $e->getMessage()
    ]);
}
