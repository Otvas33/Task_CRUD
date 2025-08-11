<?php
require_once 'config/database.php';
$pdo = dbConnexion();

// Récupérer la liste des tâches
$stmt = $pdo->query("SELECT id, title, description, status, priority FROM tasks ORDER BY id DESC");
$tasks = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des tâches</title>
    <link rel="stylesheet" href="assets/style/style.css">
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #e6e6e6; padding: 10px; text-align: left; }
        th { background: #fafafa; }
        .actions a { margin-right: 8px; }
    </style>
    </head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="add_task.php">Ajouter une tâche</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h1>Liste des tâches</h1>

        <?php if (empty($tasks)): ?>
            <p>Aucune tâche pour le moment. <a href="add_task.php">Ajoutez-en une</a>.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Titre</th>
                        <th>Description</th>
                        <th>Statut</th>
                        <th>Priorité</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tasks as $task): ?>
                        <tr>
                            <td><?= (int)$task['id'] ?></td>
                            <td><?= htmlspecialchars($task['title']) ?></td>
                            <td><?= nl2br(htmlspecialchars($task['description'])) ?></td>
                            <td><?= htmlspecialchars($task['status']) ?></td>
                            <td><?= htmlspecialchars($task['priority']) ?></td>
                            <td class="actions">
                                <a href="edit_task.php?id=<?= (int)$task['id'] ?>">Modifier</a>
                                <a href="delete_task.php?id=<?= (int)$task['id'] ?>" onclick="return confirm('Supprimer cette tâche ?');">Supprimer</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>
</body>
</html>

