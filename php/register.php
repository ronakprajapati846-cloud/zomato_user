<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once __DIR__.'/db.php';

$data = json_decode(file_get_contents('php://input'), true) ?: $_POST;

$name     = trim($data['name']     ?? '');
$email    = trim($data['email']    ?? '');
$phone    = trim($data['phone']    ?? '');
$password = $data['password'] ?? '';

if (!$name || !$email || !$phone || !$password) {
    echo json_encode(['success'=>false,'message'=>'Saare fields bharo']); exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success'=>false,'message'=>'Valid email daalo']); exit;
}
if (strlen($password) < 6) {
    echo json_encode(['success'=>false,'message'=>'Password minimum 6 characters ka hona chahiye']); exit;
}

// Email duplicate check — prepared statement
$stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email=? LIMIT 1");
mysqli_stmt_bind_param($stmt, 's', $email);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);
if (mysqli_stmt_num_rows($stmt) > 0) {
    echo json_encode(['success'=>false,'message'=>'Yeh email already registered hai']); exit;
}
mysqli_stmt_close($stmt);

// Phone duplicate check — Fix: pehle phone bhi check karo
$stmt2 = mysqli_prepare($conn, "SELECT id FROM users WHERE phone=? LIMIT 1");
mysqli_stmt_bind_param($stmt2, 's', $phone);
mysqli_stmt_execute($stmt2);
mysqli_stmt_store_result($stmt2);
if (mysqli_stmt_num_rows($stmt2) > 0) {
    echo json_encode(['success'=>false,'message'=>'Yeh phone number already registered hai']); exit;
}
mysqli_stmt_close($stmt2);

// Split name into first + last
$parts      = explode(' ', $name, 2);
$first_name = $parts[0];
$last_name  = $parts[1] ?? '';
$hash       = password_hash($password, PASSWORD_BCRYPT);

// Insert — prepared statement
$stmt3 = mysqli_prepare($conn, "INSERT INTO users (first_name, last_name, email, phone, password_hash) VALUES (?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt3, 'sssss', $first_name, $last_name, $email, $phone, $hash);

if (mysqli_stmt_execute($stmt3)) {
    $id = mysqli_insert_id($conn);
    
    // ── Save user in Cloud Firestore ─────────────────────────
    $firestoreSaved = false;
    $fsPath = __DIR__ . '/../php_firebase/firebase_order.php';
    if (file_exists($fsPath)) {
        require_once $fsPath;
        try {
            $userDocData = [
                'id'         => (int)$id,
                'user_id'    => (int)$id,
                'uid'        => (string)$id,
                'first_name' => $first_name,
                'last_name'  => $last_name,
                'name'       => $name,
                'email'      => $email,
                'phone'      => $phone,
                'is_active'  => true,
            ];
            // Save under both numeric id and email key for easy lookup
            saveUserToFirestore((string)$id, $userDocData);
            $cleanEmail = preg_replace('/[^a-zA-Z0-9_-]/', '_', $email);
            if ($cleanEmail) {
                saveUserToFirestore('email_' . $cleanEmail, $userDocData);
            }
            $firestoreSaved = true;
        } catch (Throwable $e) {
            error_log("Firestore user register warning: " . $e->getMessage());
        }
    }

    echo json_encode([
        'success'         => true,
        'message'         => 'Registration successful!',
        'user'            => ['id'=>$id,'name'=>$name,'email'=>$email,'phone'=>$phone],
        'firestore_saved' => $firestoreSaved
    ]);
} else {
    echo json_encode(['success'=>false,'message'=>'Error: '.mysqli_stmt_error($stmt3)]);
}
mysqli_stmt_close($stmt3);
mysqli_close($conn);
?>
