<?php
session_start();
require_once '../config/db.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../api/login.php');
    exit;
}

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    header('Location: posts.php');
    exit;
}

try {
    // Fetch post to get image path
    $stmt = $pdo->prepare("SELECT image FROM posts WHERE id = ?");
    $stmt->execute([$id]);
    $post = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($post) {
        // Delete comments first (due to foreign key)
        $stmt = $pdo->prepare("DELETE FROM comments WHERE post_id = ?");
        $stmt->execute([$id]);

        // Delete post
        $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
        $stmt->execute([$id]);

        // Delete image file if exists
        if ($post['image'] && file_exists('../' . $post['image'])) {
            unlink('../' . $post['image']);
        }

        $message = 'Post deleted successfully.';
    } else {
        $message = 'Post not found.';
    }
} catch (PDOException $e) {
    $message = 'Error deleting post: ' . $e->getMessage();
}

header('Location: posts.php?message=' . urlencode($message));
exit;
?>