<?php
require_once 'config/database.php';
$pdo = dbConnexion();

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Supprimer la tâche de la base de données
    $query = "DELETE FROM tasks WHERE id = :id";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':id', $id);
    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    }
}
