<?php
header('Content-Type: application/json');
require_once '../config/db.php';

session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'You must be logged in to comment']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['post_id'], $data['comment'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

$post_id = (int)$data['post_id'];
$comment = trim($data['comment']);
$user_id = $_SESSION['user_id'];

if (empty($comment)) {
    echo json_encode(['success' => false, 'message' => 'Comment cannot be empty']);
    exit;
}

try {
    // Check if post exists
    $stmt = $pdo->prepare("SELECT id FROM posts WHERE id = ?");
    $stmt->execute([$post_id]);
    if (!$stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Post not found']);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO comments (post_id, user_id, comment) VALUES (?, ?, ?)");
    $stmt->execute([$post_id, $user_id, $comment]);

    echo json_encode(['success' => true, 'message' => 'Comment added successfully']);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Error adding comment: ' . $e->getMessage()]);
}
?>