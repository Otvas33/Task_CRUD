<?php
require_once 'config/database.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo = dbConnexion();

    // Récupérer et nettoyer les valeurs
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $status = $_POST['status'] ?? '';
    $priority = $_POST['priority'] ?? '';

    // Valeurs autorisées
    $allowedStatus = ['à faire', 'en cours', 'terminée'];
    $allowedPriority = ['basse', 'moyenne', 'haute'];

    // Validation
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

    // Insertion si tout est valide
    if (empty($errors)) {
        try {
            $sql = "INSERT INTO tasks (title, description, status, priority) VALUES (:title, :description, :status, :priority)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':title' => $title,
                ':description' => $description,
                ':status' => $status,
                ':priority' => $priority
            ]);

            // Redirection vers la page d'accueil après ajout
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $errors[] = "Erreur lors de l'ajout : " . $e->getMessage();
        }
    }
}
?>

//



<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une tâche</title>
    <link rel="stylesheet" href="assets/style/style.css">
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
                <?php foreach ($errors as $e) echo "<li>" . htmlspecialchars($e) . "</li>"; ?>
            </ul>
        </div>
        <?php endif; ?>

        <form action="" method="post">
            <ul id="champs_tache_1">
                <li>
                    <label for="title">Titre de la tâche :</label>
                    <input type="text" name="title" id="title" value="<?= htmlspecialchars($_POST['title'] ?? '') ?>"
                        required>
                </li>

                <li>
                    <label for="description">Description :</label>
                    <textarea name="description" id="description"
                        required><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                </li>

                <li>
                    <label for="status">Statut :</label>
                    <select name="status" id="status">
                        <option value="à faire" <?= (($_POST['status'] ?? '') === 'à faire') ? 'selected' : '' ?>>À
                            faire</option>
                        <option value="en cours" <?= (($_POST['status'] ?? '') === 'en cours') ? 'selected' : '' ?>>En
                            cours</option>
                        <option value="terminée" <?= (($_POST['status'] ?? '') === 'terminée') ? 'selected' : '' ?>>
                            Terminée</option>
                    </select>
                </li>

                <li>
                    <label for="priority">Priorité :</label>
                    <select name="priority" id="priority">
                        <option value="basse" <?= (($_POST['priority'] ?? '') === 'basse') ? 'selected' : '' ?>>Basse
                        </option>
                        <option value="moyenne" <?= (($_POST['priority'] ?? '') === 'moyenne') ? 'selected' : '' ?>>
                            Moyenne</option>
                        <option value="haute" <?= (($_POST['priority'] ?? '') === 'haute') ? 'selected' : '' ?>>Haute
                        </option>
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