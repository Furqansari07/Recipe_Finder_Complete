<?php
require_once '../config/db.php';

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

if (isset($data['name'])) {
    $name = $conn->real_escape_string($data['name']);
    $sql = "DELETE FROM recipes WHERE name = '$name'";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(["success" => true, "message" => "Recipe deleted successfully."]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to delete recipe."]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Missing recipe name."]);
}
?>
