<?php
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../frontend/index.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: ../frontend/index.php?type=danger&message=' . urlencode('Invalid task ID.'));
    exit;
}

try {
    $stmt = $pdo->prepare('DELETE FROM tasks WHERE id = :id');
    $stmt->execute(['id' => $id]);
    header('Location: ../frontend/index.php?type=success&message=' . urlencode('Task deleted successfully.'));
} catch (PDOException $e) {
    header('Location: ../frontend/index.php?type=danger&message=' . urlencode('Failed to delete task: ' . $e->getMessage()));
}
exit;

