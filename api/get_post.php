<?php
header('Content-Type: application/json');
require_once '../config/db.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    echo json_encode(['success' => false, 'message' => 'Post ID is required']);
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT p.id, p.title, p.content, p.image, p.created_at, c.name as category, u.username as author
        FROM posts p
        LEFT JOIN categories c ON p.category_id = c.id
        LEFT JOIN users u ON p.author_id = u.id
        WHERE p.id = ?
    ");
    $stmt->execute([$id]);
    $post = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($post) {
        echo json_encode(['success' => true, 'post' => $post]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Post not found']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Error fetching post: ' . $e->getMessage()]);
}
?>