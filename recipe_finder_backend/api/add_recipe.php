<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

// Check if the required fields are available
if (
    !isset($_POST['name'], $_POST['ingredients'], $_POST['instruction'], $_POST['description']) ||
    !isset($_FILES['image'])
) {
    echo json_encode(["success" => false, "message" => "Missing fields"]);
    exit;
}

$name = $_POST['name'] ?? '';
$ingredients = $_POST['ingredients'] ?? '';
$instruction = $_POST['instruction'] ?? '';
$description = $_POST['description'] ?? '';
$user_id = $_POST['user_id'] ?? ''; // Optional user_id

// Handle image upload
$uploadDir = "../uploads/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$uniqueImageName = time() . "_" . basename($_FILES['image']['name']);
$targetFilePath = $uploadDir . $uniqueImageName;

// ✅ Save full image URL path for frontend
$imagePathInDB = "http://localhost/recipe_finder_backend/uploads/" . $uniqueImageName;

if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFilePath)) {
    // DB Connection
    $conn = new mysqli("localhost", "root", "", "recipe_finder");

    if ($conn->connect_error) {
        echo json_encode(["success" => false, "message" => "Database connection failed"]);
        exit;
    }

    // Prevent duplicates
    $check = $conn->prepare("SELECT * FROM recipes WHERE name = ?");
    $check->bind_param("s", $name);
    $check->execute();
    $result = $check->get_result();
    if ($result->num_rows > 0) {
        echo json_encode(["success" => false, "message" => "Recipe already exists"]);
        exit;
    }

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO recipes (name, image, ingredients, instruction, description, user_id) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssi", $name, $imagePathInDB, $ingredients, $instruction, $description, $user_id);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Recipe added successfully"]);
    } else {
        echo json_encode(["success" => false, "message" => "Insert failed"]);
    }

    $conn->close();
} else {
    echo json_encode(["success" => false, "message" => "Image upload failed"]);
}
?>