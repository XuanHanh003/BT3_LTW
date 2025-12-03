<?php
require_once __DIR__ . '/../backend/db.php';

$query = 'SELECT id, title, description, status, created_at FROM tasks ORDER BY created_at DESC';
$stmt = $pdo->query($query);
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Task Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="bi bi-check2-square"></i> To-Do List
        </a>
    </div>
</nav>

<main class="container mb-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="bi bi-list-task text-primary"></i> All Tasks
                </h1>
                <a class="btn btn-success" href="add.php">
                    <i class="bi bi-plus-circle"></i> New Task
                </a>
            </div>
            <?php if (isset($_GET['message'])): ?>
                <div class="alert alert-<?= htmlspecialchars($_GET['type'] ?? 'info', ENT_QUOTES, 'UTF-8'); ?> alert-dismissible fade show" role="alert">
                    <i class="bi bi-<?= ($_GET['type'] ?? 'info') === 'success' ? 'check-circle' : (($_GET['type'] ?? 'info') === 'danger' ? 'exclamation-triangle' : 'info-circle'); ?>"></i>
                    <?= htmlspecialchars($_GET['message'], ENT_QUOTES, 'UTF-8'); ?>
                    <a href="index.php" class="btn-close" aria-label="Close"></a>
                </div>
            <?php endif; ?>
            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                            <tr>
                                <th scope="col"><i class="bi bi-hash"></i> ID</th>
                                <th scope="col"><i class="bi bi-card-heading"></i> Title</th>
                                <th scope="col"><i class="bi bi-file-text"></i> Description</th>
                                <th scope="col"><i class="bi bi-flag"></i> Status</th>
                                <th scope="col"><i class="bi bi-clock"></i> Created At</th>
                                <th scope="col" class="text-end"><i class="bi bi-gear"></i> Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php if (empty($tasks)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="bi bi-inbox display-1 text-muted d-block mb-3"></i>
                                        <p class="text-muted mb-2">No tasks found.</p>
                                        <a href="add.php" class="btn btn-primary">
                                            <i class="bi bi-plus-circle"></i> Create one now
                                        </a>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($tasks as $index => $task): ?>
                                    <tr>
                                        <td><?= $index + 1; ?></td>
                                        <td><?= htmlspecialchars($task['title'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?= nl2br(htmlspecialchars($task['description'], ENT_QUOTES, 'UTF-8')); ?></td>
                                        <td>
                                            <span class="badge bg-<?= $task['status'] === 'completed' ? 'success' : 'secondary'; ?>">
                                                <i class="bi bi-<?= $task['status'] === 'completed' ? 'check-circle' : 'clock'; ?>"></i>
                                                <?= htmlspecialchars(ucfirst($task['status']), ENT_QUOTES, 'UTF-8'); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <i class="bi bi-calendar3"></i>
                                            <?= htmlspecialchars(date('Y-m-d H:i', strtotime($task['created_at'])), ENT_QUOTES, 'UTF-8'); ?>
                                        </td>
                                        <td class="text-end">
                                            <a class="btn btn-sm btn-outline-primary me-2" href="edit.php?id=<?= $task['id']; ?>">
                                                <i class="bi bi-pencil"></i> Edit                                            </a>
                                            <form action="../backend/delete_task.php" method="post" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this task?');">
                                                <input type="hidden" name="id" value="<?= $task['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-trash"></i> Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-fbbO+98qVDF8QJPqv6iCq3Z+FRTTuzxM5soNqd7qV3lLLcCStFZQef+PBBOU8Zec"
        crossorigin="anonymous"></script>
<script src="assets/js/app.js"></script>
</body>
</html>

