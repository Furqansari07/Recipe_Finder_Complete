
<?php
header('Access-Control-Allow-Origin: *'); // ← allow access from React
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');
require '../config/db.php';

$data = json_decode(file_get_contents("php://input"), true);

$name = $data['name'] ?? '';
$email = $data['email'] ?? '';
$password = password_hash($data['password'], PASSWORD_BCRYPT);

if (!$name || !$email || !$password) {
    echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO user (name, email, password) VALUES (?, ?, ?)");
    $stmt->execute([$name, $email, $password]);
    $userId = $pdo->lastInsertId();

    echo json_encode(['status' => 'success', 'message' => 'User registered successfully', 'user' => ['id' => $userId, 'name' => $name, 'email' => $email]]);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Email already exists']);
}
?>
