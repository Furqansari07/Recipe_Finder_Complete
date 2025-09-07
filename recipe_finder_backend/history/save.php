<?php
header('Access-Control-Allow-Origin: *'); // ← allow access from React
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

header('Content-Type: application/json');
require '../config/db.php';

$data = json_decode(file_get_contents("php://input"), true);

$user_id = $data['user_id'] ?? null;
$recipe_name = $data['recipe_name'] ?? '';

if (!$user_id || !$recipe_name) {
    echo json_encode(['status' => 'error', 'message' => 'Missing user or recipe']);
    exit;
}

$stmt = $pdo->prepare("INSERT INTO history (user_id, recipe_name) VALUES (?, ?)");
$stmt->execute([$user_id, $recipe_name]);

echo json_encode(['status' => 'success', 'message' => 'Search saved']);
?>
