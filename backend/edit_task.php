<?php
require_once __DIR__ . '/db.php';



$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$title = trim(filter_input(INPUT_POST, 'title', FILTER_SANITIZE_SPECIAL_CHARS));
$description = trim(filter_input(INPUT_POST, 'description', FILTER_SANITIZE_SPECIAL_CHARS));
$status = filter_input(INPUT_POST, 'status', FILTER_SANITIZE_SPECIAL_CHARS);

$allowedStatuses = ['pending', 'completed'];
if (!$id || $title === '' || $description === '' || !in_array($status, $allowedStatuses, true)) {
    header('Location: ../frontend/index.php?type=danger&message=' . urlencode('Invalid task data.'));
    exit;
}

try {
    $stmt = $pdo->prepare('UPDATE tasks SET title = :title, description = :description, status = :status WHERE id = :id');
    $stmt->execute([
        'title' => $title,
        'description' => $description,
        'status' => $status,
        'id' => $id,
    ]);
    header('Location: ../frontend/index.php?type=success&message=' . urlencode('Task updated successfully.'));
} catch (PDOException $e) {
    header('Location: ../frontend/edit.php?id=' . $id . '&type=danger&message=' . urlencode('Failed to update task: ' . $e->getMessage()));
}
exit;

