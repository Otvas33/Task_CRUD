<?php
require_once 'config/database.php';
$errors = [];
$message = "";

// Vérifier si le formulaire est soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $status = $_POST['status'] ?? 'pending';
    $priority = $_POST['priority'] ?? 'medium';

    // Validation du titre
    if ($title === '') {
        $errors[] = "Le titre de la tâche est requis.";
    } elseif (strlen($title) < 3) {
        $errors[] = "Le titre de la tâche doit comporter au moins 3 caractères.";
    } elseif (strlen($title) > 255) {
        $errors[] = "Le titre de la tâche ne doit pas dépasser 255 caractères.";
    }

    // Validation de la description
    if ($description === '') {
        $errors[] = "La description de la tâche est requise.";
    } elseif (strlen($description) < 3) {
        $errors[] = "La description de la tâche doit comporter au moins 3 caractères.";
    } elseif (strlen($description) > 1000) {
        $errors[] = "La description de la tâche ne doit pas dépasser 1000 caractères.";
    }

    // Si pas d'erreurs → insertion
    if (empty($errors)) {
        $pdo = dbConnexion();
        $stmt = $pdo->prepare("INSERT INTO tasks (title, description, status, priority) 
                               VALUES (:title, :description, :status, :priority)");
        if ($stmt->execute([
            ':title' => $title,
            ':description' => $description,
            ':status' => $status,
            ':priority' => $priority
        ])) {
            header("Location: index.php");
            exit;
        } else {
            $errors[] = "Erreur lors de l'ajout de la tâche.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une tâche</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header>
    <nav>
        <ul>
            <li><a href="index.php">Page d'accueil</a></li>
        </ul>
    </nav>
</header>
<main>
    <h1>Ajouter une tâche</h1>

    <?php if ($errors): ?>
        <div style="color:red;">
            <ul>
                <?php foreach ($errors as $e) echo "<li>".htmlspecialchars($e)."</li>"; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="" method="post">
        <ul id="champs_tache_1">
            <li>
                <label for="title">Titre de la tâche :</label>
                <input type="text" name="title" id="title" value="<?= htmlspecialchars($_POST['title'] ?? '') ?>" required>
            </li>

            <li>
                <label for="description">Description :</label>
                <textarea name="description" id="description" required><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
            </li>

            <li>
                <label for="status">Statut :</label>
                <select name="status" id="status">
                    <option value="pending" <?= (($_POST['status'] ?? '') === 'pending') ? 'selected' : '' ?>>En attente</option>
                    <option value="in_progress" <?= (($_POST['status'] ?? '') === 'in_progress') ? 'selected' : '' ?>>En cours</option>
                    <option value="completed" <?= (($_POST['status'] ?? '') === 'completed') ? 'selected' : '' ?>>Terminée</option>
                </select>
            </li>

            <li>
                <label for="priority">Priorité :</label>
                <select name="priority" id="priority">
                    <option value="low" <?= (($_POST['priority'] ?? '') === 'low') ? 'selected' : '' ?>>Basse</option>
                    <option value="medium" <?= (($_POST['priority'] ?? '') === 'medium') ? 'selected' : '' ?>>Moyenne</option>
                    <option value="high" <?= (($_POST['priority'] ?? '') === 'high') ? 'selected' : '' ?>>Haute</option>
                </select>
            </li>

            <li>
                <button type="submit">Ajouter</button>
            </li>
        </ul>
    </form>
</main>
</body>
</html>
