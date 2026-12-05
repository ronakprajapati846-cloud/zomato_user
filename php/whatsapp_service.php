<?php
/**
 * php/whatsapp_service.php
 * Meta WhatsApp Cloud API Service for Cravingo Table Bookings
 * Sends transactional WhatsApp notifications for Approved and Rejected table reservations.
 */

declare(strict_types=1);

if (!defined('WHATSAPP_API_TOKEN')) {
    // Read from environment or config, or fallback
    define('WHATSAPP_API_TOKEN', getenv('WHATSAPP_API_TOKEN') ?: 'EAA...YOUR_META_TOKEN_HERE');
}

if (!defined('WHATSAPP_PHONE_NUMBER_ID')) {
    define('WHATSAPP_PHONE_NUMBER_ID', getenv('WHATSAPP_PHONE_NUMBER_ID') ?: 'YOUR_PHONE_NUMBER_ID');
}

if (!defined('WHATSAPP_API_VERSION')) {
    define('WHATSAPP_API_VERSION', 'v18.0');
}

/**
 * Send WhatsApp booking confirmation notification.
 */
function sendWhatsAppBookingConfirmation(array $booking): array {
    return _sendWhatsAppTemplate($booking, 'booking_confirmed');
}

/**
 * Send WhatsApp booking rejection notification.
 */
function sendWhatsAppBookingRejection(array $booking): array {
    return _sendWhatsAppTemplate($booking, 'booking_rejected');
}

/**
 * Internal template sender and logger.
 */
function _sendWhatsAppTemplate(array $booking, string $eventType): array {
    $optIn = !empty($booking['whatsapp_opt_in']);
    $rawPhone = trim((string)($booking['customer_phone'] ?? $booking['phone'] ?? ''));
    $phone = preg_replace('/\D/', '', $rawPhone);
    $bookingId = trim((string)($booking['booking_id'] ?? $booking['id'] ?? ''));

    // Check customer opt-in
    if (!$optIn) {
        _logWhatsAppNotification($bookingId, $eventType, $phone, 'skipped', 'Customer did not opt-in to WhatsApp alerts.');
        return ['success' => false, 'skipped' => true, 'message' => 'WhatsApp opt-in was false'];
    }

    // Validate phone number format (standard 10-12 digits)
    if (strlen($phone) < 10) {
        _logWhatsAppNotification($bookingId, $eventType, $phone, 'failed', 'Invalid phone number: ' . $rawPhone);
        return ['success' => false, 'message' => 'Invalid phone number'];
    }

    // Prepend country code if missing (default 91 for India)
    if (strlen($phone) === 10) {
        $phone = '91' . $phone;
    }

    $customerName   = $booking['customer_name'] ?? $booking['name'] ?? 'Customer';
    $restaurantName = $booking['restaurant_name'] ?? $booking['restaurant'] ?? 'Cravingo Partner';
    $bookingDate    = $booking['booking_date'] ?? $booking['date'] ?? date('Y-m-d');
    $bookingTime    = $booking['booking_time'] ?? $booking['time'] ?? '7:00 PM';
    $rejectionReason= $booking['rejection_reason'] ?? 'Restaurant unavailable for selected slot';

    // Build Meta Cloud API template payload
    // Note: Template names match Meta approved Utility templates
    if ($eventType === 'booking_confirmed') {
        $templateName = 'cravingo_booking_confirmed';
        $components = [
            [
                'type' => 'body',
                'parameters' => [
                    ['type' => 'text', 'text' => $customerName],
                    ['type' => 'text', 'text' => $bookingId],
                    ['type' => 'text', 'text' => $restaurantName],
                    ['type' => 'text', 'text' => $bookingDate . ' at ' . $bookingTime],
                ]
            ]
        ];
    } else {
        $templateName = 'cravingo_booking_rejected';
        $components = [
            [
                'type' => 'body',
                'parameters' => [
                    ['type' => 'text', 'text' => $customerName],
                    ['type' => 'text', 'text' => $bookingId],
                    ['type' => 'text', 'text' => $restaurantName],
                    ['type' => 'text', 'text' => $bookingDate . ' at ' . $bookingTime],
                    ['type' => 'text', 'text' => $rejectionReason],
                ]
            ]
        ];
    }

    $payload = [
        'messaging_product' => 'whatsapp',
        'recipient_type'    => 'individual',
        'to'                => $phone,
        'type'              => 'template',
        'template'          => [
            'name'       => $templateName,
            'language'   => ['code' => 'en'],
            'components' => $components,
        ]
    ];

    $token        = WHATSAPP_API_TOKEN;
    $phoneId      = WHATSAPP_PHONE_NUMBER_ID;
    $url          = "https://graph.facebook.com/" . WHATSAPP_API_VERSION . "/{$phoneId}/messages";
    $metaMsgId    = null;
    $responseBody = '';
    $status       = 'failed';

    // If test token is placeholder, simulate successful mock delivery for development
    if (strpos($token, 'YOUR_META_TOKEN') !== false || empty($phoneId) || $phoneId === 'YOUR_PHONE_NUMBER_ID') {
        $metaMsgId    = 'wamid.MOCK_' . time() . '_' . rand(1000, 9999);
        $status       = 'sent';
        $responseBody = json_encode([
            'messages' => [['id' => $metaMsgId]],
            'note'     => 'Mock WhatsApp Cloud API delivery logged (Meta credentials pending in environment)',
            'payload'  => $payload,
        ]);
        _logWhatsAppNotification($bookingId, $eventType, $phone, $status, $responseBody, $metaMsgId);
        return ['success' => true, 'simulated' => true, 'message_id' => $metaMsgId];
    }

    // Real API Call
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode($payload),
        CURLOPT_HTTPHEADER     => [
            'Authorization: Bearer ' . $token,
            'Content-Type: application/json',
        ],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 10,
        CURLOPT_SSL_VERIFYPEER => false,
    ]);

    $response = curl_exec($ch);
    $curlErr  = curl_error($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $responseBody = $response ?: $curlErr;
    if ($httpCode >= 200 && $httpCode < 300) {
        $resJson = json_decode($response, true) ?: [];
        $metaMsgId = $resJson['messages'][0]['id'] ?? null;
        $status = 'sent';
    } else {
        $status = 'failed';
    }

    _logWhatsAppNotification($bookingId, $eventType, $phone, $status, $responseBody, $metaMsgId);

    return [
        'success'    => ($status === 'sent'),
        'status'     => $status,
        'message_id' => $metaMsgId,
        'http_code'  => $httpCode,
    ];
}

/**
 * Persist WhatsApp delivery log to Supabase & local file.
 */
function _logWhatsAppNotification(string $bookingId, string $eventType, string $phone, string $status, string $body, ?string $metaMsgId = null): void {
    $now = date('c');

    // 1. Log to Supabase
    try {
        require_once __DIR__ . '/supabase.php';
        if (function_exists('supabaseInsert')) {
            supabaseInsert('whatsapp_notification_logs', [
                'booking_id'      => $bookingId,
                'event_type'      => $eventType,
                'recipient_phone' => $phone,
                'status'          => $status,
                'meta_message_id' => $metaMsgId,
                'response_body'   => substr($body, 0, 2000),
                'attempts'        => 1,
                'created_at'      => $now,
                'updated_at'      => $now,
            ]);
        }
    } catch (Throwable $t) {
        // Fallback to file below
    }

    // 2. Fallback File Log
    $logDir = __DIR__ . '/logs';
    if (!is_dir($logDir)) {
        @mkdir($logDir, 0777, true);
    }
    $logEntry = sprintf(
        "[%s] Booking: %s | Event: %s | Phone: %s | Status: %s | MsgID: %s | Body: %s\n",
        $now, $bookingId, $eventType, $phone, $status, $metaMsgId ?: 'N/A', substr($body, 0, 250)
    );
    @file_put_contents($logDir . '/whatsapp_notifications.log', $logEntry, FILE_APPEND);
}

