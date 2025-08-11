<?php
require_once 'config/database.php';
$pdo = dbConnexion();

$errors = [];
$allowedStatus = ['à faire', 'en cours', 'terminée'];
$allowedPriority = ['basse', 'moyenne', 'haute'];

// Charger la tâche
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = (int)$_GET['id'];

// Soumission du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $status = $_POST['status'] ?? '';
    $priority = $_POST['priority'] ?? '';

    if ($title === '') {
        $errors[] = "Le titre est obligatoire.";
    }
    if ($description === '') {
        $errors[] = "La description est obligatoire.";
    }
    if (!in_array($status, $allowedStatus, true)) {
        $errors[] = "Statut invalide.";
    }
    if (!in_array($priority, $allowedPriority, true)) {
        $errors[] = "Priorité invalide.";
    }

    if (empty($errors)) {
        $sql = 'UPDATE tasks SET title = :title, description = :description, status = :status, priority = :priority WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':title' => $title,
            ':description' => $description,
            ':status' => $status,
            ':priority' => $priority,
            ':id' => $id,
        ]);
        header('Location: index.php');
        exit;
    }
}

// Récupération pour affichage initial (ou réaffichage si erreurs)
$stmt = $pdo->prepare('SELECT * FROM tasks WHERE id = :id');
$stmt->execute([':id' => $id]);
$task = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$task) {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une tâche</title>
    <link rel="stylesheet" href="assets/style/style.css">
</head>

<body>
    <?php include 'header.php'; ?>
    <main>
        <h1>Modifier la tâche</h1>

        <?php if ($errors): ?>
            <div style="color:red;">
                <ul>
                    <?php foreach ($errors as $e) echo "<li>" . htmlspecialchars($e) . "</li>"; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="" method="post">
            <ul id="champs_tache_1">
                <li>
                    <label for="title">Titre de la tâche :</label>
                    <input type="text" name="title" id="title" value="<?= htmlspecialchars($_POST['title'] ?? $task['title']) ?>" required>
                </li>

                <li>
                    <label for="description">Description :</label>
                    <textarea name="description" id="description" required><?= htmlspecialchars($_POST['description'] ?? $task['description']) ?></textarea>
                </li>

                <li>
                    <label for="status">Statut :</label>
                    <select name="status" id="status">
                        <option value="à faire" <?= (($_POST['status'] ?? $task['status']) === 'à faire') ? 'selected' : '' ?>>À faire</option>
                        <option value="en cours" <?= (($_POST['status'] ?? $task['status']) === 'en cours') ? 'selected' : '' ?>>En cours</option>
                        <option value="terminée" <?= (($_POST['status'] ?? $task['status']) === 'terminée') ? 'selected' : '' ?>>Terminée</option>
                    </select>
                </li>

                <li>
                    <label for="priority">Priorité :</label>
                    <select name="priority" id="priority">
                        <option value="basse" <?= (($_POST['priority'] ?? $task['priority']) === 'basse') ? 'selected' : '' ?>>Basse</option>
                        <option value="moyenne" <?= (($_POST['priority'] ?? $task['priority']) === 'moyenne') ? 'selected' : '' ?>>Moyenne</option>
                        <option value="haute" <?= (($_POST['priority'] ?? $task['priority']) === 'haute') ? 'selected' : '' ?>>Haute</option>
                    </select>
                </li>

                <li>
                    <button type="submit">Enregistrer</button>
                </li>
            </ul>
        </form>
    </main>
</body>

</html>