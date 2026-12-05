<?php
/**
 * local_store.php — Local JSON file-based store for Users, Restaurants, Riders
 * Primary fallback when Supabase is unavailable.
 * All data saved to /php/data/ directory.
 */

define('DATA_DIR', __DIR__ . '/data/');

// Ensure data directory exists
if (!is_dir(DATA_DIR)) {
    mkdir(DATA_DIR, 0777, true);
}

$DATA_FILES = [
    'users'       => DATA_DIR . 'users_data.json',
    'restaurants' => DATA_DIR . 'restaurants_data.json',
    'riders'      => DATA_DIR . 'riders_data.json',
];

/* ─── Generic read/write helpers ─────────────────────────── */

function localReadAll(string $type): array {
    global $DATA_FILES;
    $file = $DATA_FILES[$type] ?? null;
    if (!$file) return [];
    if (!file_exists($file)) return [];
    $raw = file_get_contents($file);
    $arr = json_decode($raw, true);
    return is_array($arr) ? $arr : [];
}

function localWriteAll(string $type, array $data): bool {
    global $DATA_FILES;
    $file = $DATA_FILES[$type] ?? null;
    if (!$file) return false;
    return file_put_contents($file, json_encode(array_values($data), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX) !== false;
}

function localFindById(string $type, string $id): ?array {
    foreach (localReadAll($type) as $item) {
        if (($item['id'] ?? '') === $id) return $item;
    }
    return null;
}

function localFindByField(string $type, string $field, string $value): ?array {
    foreach (localReadAll($type) as $item) {
        if (strtolower((string)($item[$field] ?? '')) === strtolower($value)) return $item;
    }
    return null;
}

function localUpsert(string $type, array $record): bool {
    $all = localReadAll($type);
    $id  = $record['id'] ?? '';
    $found = false;
    foreach ($all as &$item) {
        if (($item['id'] ?? '') === $id) {
            $item  = array_merge($item, $record);
            $item['updated_at'] = date('Y-m-d H:i:s');
            $found = true;
            break;
        }
    }
    unset($item);
    if (!$found) {
        $record['created_at'] = $record['created_at'] ?? date('Y-m-d H:i:s');
        $record['updated_at'] = date('Y-m-d H:i:s');
        $all[] = $record;
    }
    return localWriteAll($type, $all);
}

function localDelete(string $type, string $id): bool {
    $all = array_values(array_filter(localReadAll($type), fn($r) => ($r['id'] ?? '') !== $id));
    return localWriteAll($type, $all);
}

/* ─── USER helpers ─────────────────────────────────────────── */

function localSaveUser(array $user): bool {
    if (empty($user['id'])) $user['id'] = 'usr_' . uniqid();
    unset($user['password'], $user['password_hash']); // never store plaintext
    return localUpsert('users', $user);
}

function localGetUsers(string $search = ''): array {
    $all = localReadAll('users');
    if (!$search) return $all;
    $s = strtolower($search);
    return array_values(array_filter($all, function($u) use ($s) {
        $hay = strtolower(implode(' ', [
            $u['first_name'] ?? '', $u['last_name'] ?? '',
            $u['name'] ?? '', $u['email'] ?? '', $u['phone'] ?? '',
        ]));
        return str_contains($hay, $s);
    }));
}

/* ─── RESTAURANT helpers ───────────────────────────────────── */

function localSaveRestaurant(array $rest): bool {
    if (empty($rest['id'])) $rest['id'] = 'rest_' . uniqid();
    unset($rest['password'], $rest['password_hash']);
    return localUpsert('restaurants', $rest);
}

function localGetRestaurants(string $search = ''): array {
    $all = localReadAll('restaurants');
    if (!$search) return $all;
    $s = strtolower($search);
    return array_values(array_filter($all, function($r) use ($s) {
        $hay = strtolower(implode(' ', [
            $r['name'] ?? '', $r['city'] ?? '',
            $r['cuisine_type'] ?? '', $r['email'] ?? '',
        ]));
        return str_contains($hay, $s);
    }));
}

/* ─── RIDER helpers ────────────────────────────────────────── */

function localSaveRider(array $rider): bool {
    if (empty($rider['id'])) $rider['id'] = 'rider_' . uniqid();
    unset($rider['password'], $rider['password_hash']);
    return localUpsert('riders', $rider);
}

function localGetRiders(string $search = '', string $status = ''): array {
    $all = localReadAll('riders');
    if ($search) {
        $s   = strtolower($search);
        $all = array_filter($all, function($r) use ($s) {
            $hay = strtolower(implode(' ', [
                $r['first_name'] ?? '', $r['last_name'] ?? '',
                $r['name'] ?? '',
                $r['phone'] ?? '', $r['vehicle_number'] ?? '',
            ]));
            return str_contains($hay, $s);
        });
    }
    if ($status === 'online') {
        $all = array_filter($all, function($r) {
            return (!empty($r['is_online']) && $r['is_online'] !== 'false' && (int)$r['is_online'] !== 0)
                || (!empty($r['is_available']) && $r['is_available'] !== 'false')
                || in_array(strtolower($r['status'] ?? ''), ['online', 'available', 'busy', 'on_delivery'], true);
        });
    }
    if ($status === 'offline') {
        $all = array_filter($all, function($r) {
            $isOnline = (!empty($r['is_online']) && $r['is_online'] !== 'false' && (int)$r['is_online'] !== 0)
                || (!empty($r['is_available']) && $r['is_available'] !== 'false')
                || in_array(strtolower($r['status'] ?? ''), ['online', 'available', 'busy', 'on_delivery'], true);
            return !$isOnline;
        });
    }
    if ($status === 'busy') {
        $all = array_filter($all, fn($r) => (int)($r['active_orders']??0) > 0);
    }
    return array_values($all);
}

