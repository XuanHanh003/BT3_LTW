<?php
require_once __DIR__ . '/../backend/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);


$stmt = $pdo->prepare('SELECT id, title, description, status FROM tasks WHERE id = :id');
$stmt->execute(['id' => $id]);
$task = $stmt->fetch(PDO::FETCH_ASSOC);


?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Task</title>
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

<main class="container">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h1 class="h4 mb-0">
                        <i class="bi bi-pencil-square"></i> Edit Task
                    </h1>
                </div>
                <div class="card-body">
                    <?php if (isset($_GET['message'])): ?>
                        <div class="alert alert-<?= htmlspecialchars($_GET['type'] ?? 'info', ENT_QUOTES, 'UTF-8'); ?> alert-dismissible fade show" role="alert">
                            <i class="bi bi-<?= ($_GET['type'] ?? 'info') === 'danger' ? 'exclamation-triangle' : 'info-circle'; ?>"></i>
                            <?= htmlspecialchars($_GET['message'], ENT_QUOTES, 'UTF-8'); ?>
                            <a href="edit.php?id=<?= htmlspecialchars($task['id'], ENT_QUOTES, 'UTF-8'); ?>" class="btn-close" aria-label="Close"></a>
                        </div>
                    <?php endif; ?>
                    <form action="../backend/edit_task.php" method="post">
                        <input type="hidden" name="id" value="<?= $task['id']; ?>">
                        <div class="mb-4">
                            <label for="title" class="form-label">
                                <i class="bi bi-card-heading"></i> Title
                            </label>
                            <input type="text" class="form-control" id="title" name="title"
                                   value="<?= htmlspecialchars($task['title'], ENT_QUOTES, 'UTF-8'); ?>"
                                   required maxlength="255" placeholder="Enter task title...">
                        </div>
                        <div class="mb-4">
                            <label for="description" class="form-label">
                                <i class="bi bi-file-text"></i> Description
                            </label>
                            <textarea class="form-control" id="description" name="description" rows="4"
                                      required placeholder="Enter task description..."><?= htmlspecialchars($task['description'], ENT_QUOTES, 'UTF-8'); ?></textarea>
                        </div>
                        <div class="mb-4">
                            <label for="status" class="form-label">
                                <i class="bi bi-flag"></i> Status
                            </label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="pending" <?= $task['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="completed" <?= $task['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                            </select>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Save Changes
                            </button>
                        </div>
                    </form>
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

