<?php
header('Access-Control-Allow-Origin: *'); // ← allow access from React
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

header('Content-Type: application/json');
require '../config/db.php';

$user_id = $_GET['user_id'] ?? null;

if (!$user_id) {
    echo json_encode(['status' => 'error', 'message' => 'Missing user ID']);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM history WHERE user_id = ? ORDER BY searched_at DESC");
$stmt->execute([$user_id]);
$history = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode(['status' => 'success', 'data' => $history]);
?>
