<?php
require_once '../common.php';

// Allow both POST (form) and PUT (API)
if (!in_array($_SERVER['REQUEST_METHOD'], ['PUT', 'POST'])) {
    send_json(['success' => false, 'message' => 'Invalid request method'], 405);
}

// Read input data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = $_POST;
    $isForm = true;
} else {
    $isForm = false;
    $input = file_get_contents("php://input");
    $data = json_decode($input, true);
    if (!$data) {
        parse_str($input, $data);
    }
}

// Extract fields
// Extract fields from the form data
$id = intval($data['recipe_id'] ?? 0);
$title = $data['recipe_title'] ?? '';
$author = $data['author_name'] ?? '';
$ingredients = $data['ingredients'] ?? '';
$instructions = $data['instructions'] ?? '';
$category = $data['category'] ?? '';
$youtube_url = $data['youtube_url'] ?? '';  // Add this line to capture the YouTube URL


if (!$id || !$title || !$author || !$ingredients || !$instructions) {
    if ($isForm) {
        echo "<script>alert('Please fill in all required fields.'); window.history.back();</script>";
        exit;
    } else {
        send_json(['success' => false, 'message' => 'Missing required fields'], 400);
    }
}

// Update record
$sql = "UPDATE recipes 
        SET recipe_title=?, author_name=?, ingredients=?, instructions=?, category=?, youtube_url=? 
        WHERE recipe_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('ssssssi', $title, $author, $ingredients, $instructions, $category, $youtube_url, $id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        if ($isForm) {
            echo "<script>alert('Recipe updated successfully!'); window.location.href='../index.php';</script>";
        } else {
            send_json(['success' => true, 'message' => 'Recipe updated successfully']);
        }
    } else {
        if ($isForm) {
            echo "<script>alert('No changes made.'); window.location.href='../index.php';</script>";
        } else {
            send_json(['success' => true, 'message' => 'No changes made']);
        }
    }
} else {
    if ($isForm) {
        echo "<script>alert('Database error: {$conn->error}'); window.history.back();</script>";
    } else {
        send_json(['success' => false, 'message' => $conn->error], 500);
    }
}

$stmt->close();
$conn->close();
?>
