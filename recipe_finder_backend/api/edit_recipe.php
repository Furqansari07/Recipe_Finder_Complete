<?php
require_once '../config/db.php';
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

if (
    isset($data['name']) && 
    isset($data['ingredients']) && 
    isset($data['instruction']) &&
    isset($data['image'])
) {
    $name = $conn->real_escape_string($data['name']);
    $ingredients = $conn->real_escape_string($data['ingredients']);
    $instruction = $conn->real_escape_string($data['instruction']);
    $image = $conn->real_escape_string($data['image']);

    $sql = "UPDATE recipes 
            SET ingredients = '$ingredients', instruction = '$instruction', image = '$image' 
            WHERE name = '$name'";

    if ($conn->query($sql)) {
        echo json_encode(["success" => true, "message" => "Recipe updated successfully."]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to update recipe."]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Missing fields."]);
}
?>
