<?php
session_start();
require_once '../config/db.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../api/login.php');
    exit;
}

$message = $_GET['message'] ?? '';

$action = $_GET['action'] ?? 'list';
$id = (int)($_GET['id'] ?? 0);

if ($action === 'delete' && $id) {
    try {
        // Prevent deleting self
        if ($id == $_SESSION['user_id']) {
            $message = 'You cannot delete your own account.';
        } else {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$id]);
            $message = 'User deleted successfully.';
        }
    } catch (PDOException $e) {
        $message = 'Error deleting user: ' . $e->getMessage();
    }
    header('Location: users.php?message=' . urlencode($message));
    exit;
}

if ($action === 'promote' && $id) {
    try {
        $stmt = $pdo->prepare("UPDATE users SET role = 'admin' WHERE id = ?");
        $stmt->execute([$id]);
        $message = 'User promoted to admin successfully.';
    } catch (PDOException $e) {
        $message = 'Error promoting user: ' . $e->getMessage();
    }
    header('Location: users.php?message=' . urlencode($message));
    exit;
}

if ($action === 'demote' && $id) {
    try {
        // Prevent demoting self
        if ($id == $_SESSION['user_id']) {
            $message = 'You cannot demote yourself.';
        } else {
            $stmt = $pdo->prepare("UPDATE users SET role = 'user' WHERE id = ?");
            $stmt->execute([$id]);
            $message = 'User demoted to regular user successfully.';
        }
    } catch (PDOException $e) {
        $message = 'Error demoting user: ' . $e->getMessage();
    }
    header('Location: users.php?message=' . urlencode($message));
    exit;
}

// Fetch all users
try {
    $stmt = $pdo->query("SELECT id, username, email, role FROM users ORDER BY username");
    $users = $stmt->fetchAll();
} catch (PDOException $e) {
    die('Error fetching users: ' . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - BizNews Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">BizNews Admin</a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <a class="nav-link" href="../api/logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h1>Manage Users</h1>

        <?php if ($message): ?>
            <div class="alert alert-info"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <?php if (empty($users)): ?>
            <div class="alert alert-info">No users found.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td><?php echo htmlspecialchars($user['username']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $user['role'] === 'admin' ? 'danger' : 'secondary'; ?>">
                                        <?php echo ucfirst($user['role']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($user['role'] === 'user'): ?>
                                        <a href="users.php?action=promote&id=<?php echo $user['id']; ?>" class="btn btn-sm btn-success">Promote to Admin</a>
                                    <?php elseif ($user['role'] === 'admin' && $user['id'] != $_SESSION['user_id']): ?>
                                        <a href="users.php?action=demote&id=<?php echo $user['id']; ?>" class="btn btn-sm btn-warning">Demote to User</a>
                                    <?php endif; ?>
                                    <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                        <a href="users.php?action=delete&id=<?php echo $user['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>