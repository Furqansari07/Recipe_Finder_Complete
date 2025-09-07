<?php
header('Access-Control-Allow-Origin: *'); // ← allow access from React
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');


require '../config/db.php';

$data = json_decode(file_get_contents("php://input"), true);

$email = $data['email'] ?? '';
$password = $data['password'] ?? '';

if (!$email || !$password) {
    echo json_encode(['status' => 'error', 'message' => 'Missing email or password']);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM user WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['password'])) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Login successful',
        'user' => ['id' => $user['id'], 'name' => $user['name']]
    ]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid credentials']);
}
?>
