<?php
header('Access-Control-Allow-Origin: *'); // ← allow access from React
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

$host = 'localhost';
$db = 'recipe_finder';
$user = 'root';
$pass = ''; // default for XAMPP





try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die(json_encode(['status' => 'error', 'message' => 'DB Connection failed']));
}
?>