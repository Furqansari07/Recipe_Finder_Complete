<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

if (!isset($_GET['name'])) {
    echo json_encode(["success" => false, "message" => "Recipe name is required"]);
    exit;
}

$recipeName = $_GET['name'];

$conn = new mysqli("localhost", "root", "", "recipe_finder");
if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Database connection failed"]);
    exit;
}

// Use prepared statement to avoid SQL injection
$stmt = $conn->prepare("SELECT name, image, ingredients, instruction FROM recipes WHERE name = ?");
$stmt->bind_param("s", $recipeName);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $recipe = $result->fetch_assoc();
    echo json_encode(["success" => true, "recipe" => $recipe]);
} else {
    echo json_encode(["success" => false, "message" => "Recipe not found"]);
}

$conn->close();
?>
