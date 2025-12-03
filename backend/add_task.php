<?php
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../frontend/add.php');
    exit;
}

$title = trim(filter_input(INPUT_POST, 'title', FILTER_SANITIZE_SPECIAL_CHARS));
$description = trim(filter_input(INPUT_POST, 'description', FILTER_SANITIZE_SPECIAL_CHARS));

if ($title === '' || $description === '') {
    header('Location: ../frontend/add.php?type=danger&message=' . urlencode('Title and description are required.'));
    exit;
}

try {
    $stmt = $pdo->prepare('INSERT INTO tasks (title, description, status) VALUES (:title, :description, :status)');
    $stmt->execute([
        'title' => $title,
        'description' => $description,
        'status' => 'pending',
    ]);
    header('Location: ../frontend/index.php?type=success&message=' . urlencode('Task created successfully.'));
} catch (PDOException $e) {
    header('Location: ../frontend/add.php?type=danger&message=' . urlencode('Failed to create task: ' . $e->getMessage()));
}
exit;

