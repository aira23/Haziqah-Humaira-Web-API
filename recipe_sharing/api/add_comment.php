<?php
require_once 'common.php';

$body = json_decode(file_get_contents('php://input'), true);
if (!$body) send_json(['success'=>false,'message'=>'Invalid JSON'], 400);

$recipe_title = $body['recipe_title'] ?? '';
$guest_name = $body['guest_name'] ?? '';
$guest_email = $body['guest_email'] ?? '';
$comment_text = $body['comment_text'] ?? '';

if (!$recipe_title || !$guest_name || !$comment_text) {
    send_json(['success'=>false,'message'=>'Required fields missing'], 400);
}

$sql = "INSERT INTO comments (recipe_title, guest_name, guest_email, comment_text) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param('ssss', $recipe_title, $guest_name, $guest_email, $comment_text);

if ($stmt->execute()) {
    send_json(['success'=>true, 'comment_id' => $stmt->insert_id], 201);
} else {
    send_json(['success'=>false,'message'=>$conn->error], 500);
}
