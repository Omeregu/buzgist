<?php
header('Content-Type: application/json');
require_once '../config/db.php';

$post_id = (int)($_GET['post_id'] ?? 0);
if (!$post_id) {
    echo json_encode(['success' => false, 'message' => 'Post ID is required']);
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT c.id, c.comment, c.created_at, u.username as author
        FROM comments c
        LEFT JOIN users u ON c.user_id = u.id
        WHERE c.post_id = ?
        ORDER BY c.created_at ASC
    ");
    $stmt->execute([$post_id]);
    $comments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['success' => true, 'comments' => $comments]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Error fetching comments: ' . $e->getMessage()]);
}
?>