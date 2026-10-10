<?php
/**
 * php_firebase/firebase_order.php
 *
 * Firebase Admin SDK helper — pure PHP, no Composer.
 * Uses PHP built-in openssl_sign() for RS256 JWT and cURL for REST calls.
 * All cURL calls use CURLOPT_SSL_VERIFYPEER => false (local XAMPP dev —
 * matches the existing cashfree/ and paypal/ patterns in this project).
 *
 * Functions exported:
 *   _fb_getAccessToken()
 *   _fb_getProjectId()
 *   _fb_phpToFirestore($value)
 *   _fb_firestoreToPhp($fields)
 *   firestoreSetDoc($collection, $docId, $data)
 *   firestoreGetDoc($collection, $docId)
 *   saveOrderToFirebase($orderData)
 *   updateOrderStatusInFirebase($orderCode, $status, $extra)
 *   saveBookingToFirestore($collection, $docId, $data)
 *   saveUserToFirestore($docId, $data)
 *   saveEarningsToFirestore($collection, $docId, $data)
 */

// ─────────────────────────────────────────────────────────────────────────────
// Internal helpers
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Load and return the decoded service account JSON as an array.
 * The JSON file is one directory above php_firebase/.
 */
function _fb_loadServiceAccount(): array {
    static $sa = null;
    if ($sa !== null) return $sa;

    $path = __DIR__ . '/../firebase-service-account.json';
    if (!file_exists($path)) {
        throw new RuntimeException('firebase-service-account.json not found at ' . $path);
    }
    $sa = json_decode(file_get_contents($path), true);
    if (!$sa || empty($sa['private_key']) || empty($sa['client_email'])) {
        throw new RuntimeException('firebase-service-account.json is invalid or missing required fields');
    }
    return $sa;
}

/**
 * Base64Url-encode (RFC 4648 §5, no padding).
 */
function _fb_base64url(string $data): string {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

// ─────────────────────────────────────────────────────────────────────────────
// Public: _fb_getProjectId
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Returns the Firebase project ID from the service account file.
 */
function _fb_getProjectId(): string {
    $sa = _fb_loadServiceAccount();
    return $sa['project_id'] ?? 'food-delivery-tracking-bbcd3';
}

// ─────────────────────────────────────────────────────────────────────────────
// Public: _fb_getAccessToken
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Obtains (or returns a cached) OAuth2 bearer token for Firebase/Firestore.
 *
 * Caches the token in sys_get_temp_dir()/cravingo_fb_token.json.
 * Refreshes automatically when the token has less than 60 s left.
 */
function _fb_getAccessToken(): string {
    $cacheFile = sys_get_temp_dir() . '/cravingo_fb_token.json';

    // ── Return cached token if still valid ────────────────────────────────
    if (file_exists($cacheFile)) {
        $cached = json_decode(file_get_contents($cacheFile), true);
        if (!empty($cached['access_token']) && !empty($cached['expires_at'])) {
            if (time() < (int)$cached['expires_at'] - 60) {
                return $cached['access_token'];
            }
        }
    }

    // ── Build JWT ─────────────────────────────────────────────────────────
    $sa  = _fb_loadServiceAccount();
    $now = time();

    $header  = _fb_base64url(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
    $payload = _fb_base64url(json_encode([
        'iss'   => $sa['client_email'],
        'scope' => 'https://www.googleapis.com/auth/firebase https://www.googleapis.com/auth/datastore',
        'aud'   => 'https://oauth2.googleapis.com/token',
        'iat'   => $now,
        'exp'   => $now + 3600,
    ]));

    $sigInput = $header . '.' . $payload;

    // Load the RSA private key
    $privateKey = openssl_pkey_get_private($sa['private_key']);
    if ($privateKey === false) {
        throw new RuntimeException('Failed to load Firebase private key: ' . openssl_error_string());
    }

    $signature = '';
    if (!openssl_sign($sigInput, $signature, $privateKey, OPENSSL_ALGO_SHA256)) {
        throw new RuntimeException('openssl_sign failed: ' . openssl_error_string());
    }

    $jwt = $sigInput . '.' . _fb_base64url($signature);

    // ── Exchange JWT for access token ─────────────────────────────────────
    $tokenUrl = $sa['token_uri'] ?? 'https://oauth2.googleapis.com/token';

    $postFields = http_build_query([
        'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
        'assertion'  => $jwt,
    ]);

    $ch = curl_init($tokenUrl);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $postFields,
        CURLOPT_HTTPHEADER     => ['Content-Type: application/x-www-form-urlencoded'],
        CURLOPT_SSL_VERIFYPEER => false,   // local XAMPP dev — matches cashfree/paypal pattern
        CURLOPT_TIMEOUT        => 20,
    ]);

    $raw  = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err  = curl_error($ch);
    curl_close($ch);

    if ($err) {
        throw new RuntimeException('cURL error obtaining Firebase token: ' . $err);
    }
    if ($code !== 200) {
        throw new RuntimeException("Firebase token endpoint returned HTTP $code: " . $raw);
    }

    $resp = json_decode($raw, true);
    if (empty($resp['access_token'])) {
        throw new RuntimeException('No access_token in Firebase token response: ' . $raw);
    }

    // ── Cache the token ───────────────────────────────────────────────────
    $expiresIn = (int)($resp['expires_in'] ?? 3600);
    file_put_contents($cacheFile, json_encode([
        'access_token' => $resp['access_token'],
        'expires_at'   => time() + $expiresIn,
    ]));

    return $resp['access_token'];
}

// ─────────────────────────────────────────────────────────────────────────────
// Public: _fb_phpToFirestore
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Converts a PHP value to its Firestore REST API field representation.
 *
 * Firestore field value types used:
 *   null       → nullValue
 *   bool       → booleanValue
 *   int        → integerValue  (stored as string per Firestore spec)
 *   float      → doubleValue
 *   string     → stringValue
 *   list array → arrayValue
 *   assoc array→ mapValue
 */
function _fb_phpToFirestore($value): array {
    if ($value === null) {
        return ['nullValue' => null];
    }
    if (is_bool($value)) {
        return ['booleanValue' => $value];
    }
    if (is_int($value)) {
        return ['integerValue' => (string)$value];
    }
    if (is_float($value)) {
        return ['doubleValue' => $value];
    }
    if (is_string($value)) {
        return ['stringValue' => $value];
    }
    if (is_array($value)) {
        // Distinguish list (sequential integer keys) from map (associative)
        $keys = array_keys($value);
        $isList = ($keys === array_keys(array_keys($value)));  // true if 0,1,2,...
        // More reliable check: all keys are integers starting from 0
        $isList = !empty($value) && array_keys($value) === range(0, count($value) - 1);
        if (empty($value)) {
            // Empty array — treat as array (list)
            return ['arrayValue' => ['values' => []]];
        }
        if ($isList) {
            return [
                'arrayValue' => [
                    'values' => array_values(array_map('_fb_phpToFirestore', $value)),
                ],
            ];
        } else {
            $fields = [];
            foreach ($value as $k => $v) {
                $fields[(string)$k] = _fb_phpToFirestore($v);
            }
            return ['mapValue' => ['fields' => $fields]];
        }
    }
    // Fallback: cast to string
    return ['stringValue' => (string)$value];
}

// ─────────────────────────────────────────────────────────────────────────────
// Public: _fb_firestoreToPhp
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Converts a Firestore REST API fields map to a plain PHP associative array.
 *
 * @param array $fields  The 'fields' object from a Firestore document response.
 * @return array         Plain PHP key → value array.
 */
function _fb_firestoreToPhp(array $fields): array {
    $result = [];
    foreach ($fields as $key => $typedValue) {
        $result[$key] = _fb_firestoreValueToPhp($typedValue);
    }
    return $result;
}

/**
 * Recursively converts a single Firestore typed value to a PHP value.
 * @internal
 */
function _fb_firestoreValueToPhp(array $typedValue) {
    if (array_key_exists('nullValue', $typedValue))    return null;
    if (array_key_exists('booleanValue', $typedValue)) return (bool)$typedValue['booleanValue'];
    if (array_key_exists('integerValue', $typedValue)) return (int)$typedValue['integerValue'];
    if (array_key_exists('doubleValue', $typedValue))  return (float)$typedValue['doubleValue'];
    if (array_key_exists('stringValue', $typedValue))  return (string)$typedValue['stringValue'];
    if (array_key_exists('timestampValue', $typedValue)) return (string)$typedValue['timestampValue'];
    if (array_key_exists('arrayValue', $typedValue)) {
        $values = $typedValue['arrayValue']['values'] ?? [];
        return array_map('_fb_firestoreValueToPhp', $values);
    }
    if (array_key_exists('mapValue', $typedValue)) {
        $subFields = $typedValue['mapValue']['fields'] ?? [];
        return _fb_firestoreToPhp($subFields);
    }
    // Unknown type — return raw
    return $typedValue;
}

// ─────────────────────────────────────────────────────────────────────────────
// Public: firestoreSetDoc
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Creates or fully overwrites a Firestore document (HTTP PATCH with no updateMask).
 *
 * @param string $collection  Firestore collection name.
 * @param string $docId       Document ID.
 * @param array  $data        PHP associative array of field values.
 * @return array  ['success' => bool, 'error' => string|null]
 */
function firestoreSetDoc(string $collection, string $docId, array $data): array {
    try {
        $token = _fb_getAccessToken();
        $proj  = _fb_getProjectId();

        $url = "https://firestore.googleapis.com/v1/projects/{$proj}/databases/(default)/documents/{$collection}/" . rawurlencode($docId);

        // Convert PHP data to Firestore field format
        $fields = [];
        foreach ($data as $k => $v) {
            $fields[(string)$k] = _fb_phpToFirestore($v);
        }

        $body = json_encode(['fields' => $fields]);

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST  => 'PATCH',
            CURLOPT_POSTFIELDS     => $body,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $token,
            ],
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_TIMEOUT        => 20,
        ]);

        $raw  = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err  = curl_error($ch);
        curl_close($ch);

        if ($err) {
            throw new RuntimeException('cURL error in firestoreSetDoc: ' . $err);
        }
        if ($code < 200 || $code >= 300) {
            throw new RuntimeException("Firestore PATCH {$collection}/{$docId} returned HTTP {$code}: " . $raw);
        }

        return ['success' => true, 'error' => null];

    } catch (Throwable $e) {
        error_log('[firebase_order] firestoreSetDoc error: ' . $e->getMessage());
        return ['success' => false, 'error' => $e->getMessage()];
    }
}

// ─────────────────────────────────────────────────────────────────────────────
// Public: firestoreGetDoc
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Retrieves a single Firestore document and converts it to a PHP array.
 *
 * @param string $collection
 * @param string $docId
 * @return array|null  PHP array or null if the document does not exist.
 */
function firestoreGetDoc(string $collection, string $docId): ?array {
    try {
        $token = _fb_getAccessToken();
        $proj  = _fb_getProjectId();

        $url = "https://firestore.googleapis.com/v1/projects/{$proj}/databases/(default)/documents/{$collection}/" . rawurlencode($docId);

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPGET        => true,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $token,
            ],
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_TIMEOUT        => 20,
        ]);

        $raw  = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err  = curl_error($ch);
        curl_close($ch);

        if ($err) {
            throw new RuntimeException('cURL error in firestoreGetDoc: ' . $err);
        }
        if ($code === 404) {
            return null;
        }
        if ($code < 200 || $code >= 300) {
            throw new RuntimeException("Firestore GET {$collection}/{$docId} returned HTTP {$code}: " . $raw);
        }

        $resp = json_decode($raw, true);
        if (empty($resp['fields'])) {
            return null;
        }

        return _fb_firestoreToPhp($resp['fields']);

    } catch (Throwable $e) {
        error_log('[firebase_order] firestoreGetDoc error: ' . $e->getMessage());
        return null;
    }
}

// ─────────────────────────────────────────────────────────────────────────────
// Public: saveOrderToFirebase
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Saves an order to BOTH Firestore (orders collection) AND Firebase RTDB
 * (foodDelivery/orders/{order_code} node) so the RiderGo Flutter app sees it.
 *
 * @param array $orderData  Full order data array.
 * @return array  ['success' => bool, 'orderId' => string, 'firestore_saved' => bool]
 */
function saveOrderToFirebase(array $orderData): array {
    $orderCode = $orderData['order_code'] ?? ('ZOM' . strtoupper(substr(md5(uniqid()), 0, 7)));

    $firestoreSaved = false;
    $rtdbSaved      = false;
    $errors         = [];

    // ── 1. Save to Firestore ──────────────────────────────────────────────
    try {
        $fsResult = firestoreSetDoc('orders', $orderCode, $orderData);
        $firestoreSaved = $fsResult['success'];
        if (!$firestoreSaved && !empty($fsResult['error'])) {
            $errors[] = 'Firestore: ' . $fsResult['error'];
        }
    } catch (Throwable $e) {
        $errors[] = 'Firestore exception: ' . $e->getMessage();
        error_log('[firebase_order] saveOrderToFirebase Firestore error: ' . $e->getMessage());
    }

    // ── 2. Save to Firebase Realtime Database ─────────────────────────────
    try {
        $token   = _fb_getAccessToken();
        $rtdbUrl = 'https://food-delivery-tracking-bbcd3-default-rtdb.asia-southeast1.firebasedatabase.app';
        $url     = $rtdbUrl . '/foodDelivery/orders/' . rawurlencode($orderCode) . '.json?access_token=' . urlencode($token);

        $body = json_encode($orderData);

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST  => 'PUT',
            CURLOPT_POSTFIELDS     => $body,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_TIMEOUT        => 20,
        ]);

        $raw  = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err  = curl_error($ch);
        curl_close($ch);

        if ($err) {
            $errors[] = 'RTDB cURL error: ' . $err;
            error_log('[firebase_order] saveOrderToFirebase RTDB cURL error: ' . $err);
        } elseif ($code < 200 || $code >= 300) {
            $errors[] = "RTDB HTTP {$code}: " . $raw;
            error_log("[firebase_order] saveOrderToFirebase RTDB HTTP {$code}: " . $raw);
        } else {
            $rtdbSaved = true;
        }
    } catch (Throwable $e) {
        $errors[] = 'RTDB exception: ' . $e->getMessage();
        error_log('[firebase_order] saveOrderToFirebase RTDB error: ' . $e->getMessage());
    }

    $success = $firestoreSaved || $rtdbSaved;

    return [
        'success'         => $success,
        'orderId'         => $orderCode,
        'firestore_saved' => $firestoreSaved,
        'rtdb_saved'      => $rtdbSaved,
        'errors'          => $errors,
    ];
}

// ─────────────────────────────────────────────────────────────────────────────
// Public: updateOrderStatusInFirebase
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Partially updates an order's status fields in Firestore (updateMask PATCH)
 * and also updates the corresponding RTDB node.
 *
 * @param string $orderCode  The order document ID (e.g. ZOMAB1C2D).
 * @param string $status     New status value (e.g. 'accepted', 'delivered').
 * @param array  $extra      Additional fields to update alongside status.
 * @return array  ['success' => bool, 'error' => string|null]
 */
function updateOrderStatusInFirebase(string $orderCode, string $status, array $extra = []): array {
    try {
        $token = _fb_getAccessToken();
        $proj  = _fb_getProjectId();

        // Build the update payload — always sync both field names
        $updateData = array_merge([
            'orderStatus' => $status,
            'status'      => $status,
        ], $extra);

        // Firestore PATCH with updateMask — only the fields listed are touched
        $updateMaskParams = implode('&', array_map(
            fn($k) => 'updateMask.fieldPaths=' . urlencode($k),
            array_keys($updateData)
        ));

        $url = "https://firestore.googleapis.com/v1/projects/{$proj}/databases/(default)/documents/orders/" . rawurlencode($orderCode) . '?' . $updateMaskParams;

        $fields = [];
        foreach ($updateData as $k => $v) {
            $fields[(string)$k] = _fb_phpToFirestore($v);
        }
        $body = json_encode(['fields' => $fields]);

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST  => 'PATCH',
            CURLOPT_POSTFIELDS     => $body,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $token,
            ],
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_TIMEOUT        => 20,
        ]);

        $raw  = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err  = curl_error($ch);
        curl_close($ch);

        if ($err) {
            throw new RuntimeException('cURL error in updateOrderStatusInFirebase: ' . $err);
        }
        if ($code < 200 || $code >= 300) {
            throw new RuntimeException("Firestore status update for {$orderCode} returned HTTP {$code}: " . $raw);
        }

        // ── Also PATCH RTDB node ──────────────────────────────────────────
        try {
            $rtdbUrl = 'https://food-delivery-tracking-bbcd3-default-rtdb.asia-southeast1.firebasedatabase.app';
            $rtdbNodeUrl = $rtdbUrl . '/foodDelivery/orders/' . rawurlencode($orderCode) . '.json?access_token=' . urlencode($token);

            $ch2 = curl_init($rtdbNodeUrl);
            curl_setopt_array($ch2, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CUSTOMREQUEST  => 'PATCH',
                CURLOPT_POSTFIELDS     => json_encode($updateData),
                CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_TIMEOUT        => 10,
            ]);
            curl_exec($ch2);
            curl_close($ch2);
        } catch (Throwable $e2) {
            // RTDB update is best-effort; log but don't fail the whole call
            error_log('[firebase_order] updateOrderStatusInFirebase RTDB error: ' . $e2->getMessage());
        }

        return ['success' => true, 'error' => null];

    } catch (Throwable $e) {
        error_log('[firebase_order] updateOrderStatusInFirebase error: ' . $e->getMessage());
        return ['success' => false, 'error' => $e->getMessage()];
    }
}

// ─────────────────────────────────────────────────────────────────────────────
// Public: saveBookingToFirestore
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Saves a table or hotel booking document to a given Firestore collection.
 *
 * @param string $collection  e.g. 'table_bookings' or 'hotel_bookings'
 * @param string $docId
 * @param array  $data
 * @return array  ['success' => bool, 'error' => string|null]
 */
function saveBookingToFirestore(string $collection, string $docId, array $data): array {
    return firestoreSetDoc($collection, $docId, $data);
}

// ─────────────────────────────────────────────────────────────────────────────
// Public: saveUserToFirestore
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Saves a user document to Firestore's 'users' collection.
 *
 * @param string $docId  Firebase Auth UID or local user ID string.
 * @param array  $data   User profile fields.
 * @return array  ['success' => bool, 'error' => string|null]
 */
function saveUserToFirestore(string $docId, array $data): array {
    return firestoreSetDoc('users', $docId, $data);
}

// ─────────────────────────────────────────────────────────────────────────────
// Public: saveEarningsToFirestore
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Saves an earnings record to a given Firestore collection.
 * Used by the restaurant earnings panel to sync earnings to Firestore.
 *
 * @param string $collection  e.g. 'restaurant_earnings'
 * @param string $docId
 * @param array  $data
 * @return array  ['success' => bool, 'error' => string|null]
 */
function saveEarningsToFirestore(string $collection, string $docId, array $data): array {
    return firestoreSetDoc($collection, $docId, $data);
}
