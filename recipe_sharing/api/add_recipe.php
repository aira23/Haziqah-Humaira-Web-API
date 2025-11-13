<?php
include 'common.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form inputs
    $recipe_title = $_POST['recipe_title'] ?? '';
    $author_name = $_POST['author_name'] ?? '';
    $ingredients = $_POST['ingredients'] ?? '';
    $instructions = $_POST['instructions'] ?? '';
    $category = $_POST['category'] ?? '';

    // Handle image upload (optional)
    $image = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $image = basename($_FILES["image"]["name"]);
        $targetFilePath = $targetDir . $image;
        move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath);
    }

    // Use prepared statement to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO recipes (recipe_title, author_name, ingredients, instructions, category, image) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $recipe_title, $author_name, $ingredients, $instructions, $category, $image);

    if ($stmt->execute()) {
        echo "✅ Recipe added successfully!";
    } else {
        echo "❌ Error adding recipe: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
