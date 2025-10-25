<?php
header('Content-Type: application/json');
require_once '../config/db.php';

$category_id = (int)($_GET['category'] ?? 0);

try {
    $sql = "
        SELECT p.id, p.title, p.content, p.image, p.created_at, c.name as category, u.username as author
        FROM posts p
        LEFT JOIN categories c ON p.category_id = c.id
        LEFT JOIN users u ON p.author_id = u.id
    ";
    $params = [];
    if ($category_id) {
        $sql .= " WHERE p.category_id = ?";
        $params[] = $category_id;
    }
    $sql .= " ORDER BY p.created_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['success' => true, 'posts' => $posts]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Error fetching posts: ' . $e->getMessage()]);
}
?>