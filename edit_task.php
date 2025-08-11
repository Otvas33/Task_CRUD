<?php
require_once 'config/database.php';
// Vérifier si l'ID de la tâche est passé en paramètre
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Récupérer les détails de la tâche à modifier
    $query = "SELECT * FROM tasks WHERE id = :id";
    $stmt = $pdo->prepare($query);
    // Lier l'ID de la tâche et exécuter la requête
    $stmt->bindParam(':id', $id);
    // Exécuter la requête et récupérer les données
    $stmt->execute();
    // Vérifier si la tâche existe
    $task = $stmt->fetch(PDO::FETCH_ASSOC);
}