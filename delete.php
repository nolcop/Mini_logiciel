<?php
require_once 'db.php';

// Récupération de l'ID depuis l'URL
$id = $_GET['id'] ?? null;

if ($id) {
    // Préparation de la requête de suppression
    $stmt = $pdo->prepare("DELETE FROM etudiants WHERE id = ?");
    $stmt->execute([$id]);
}

// Redirection vers la page principale
header('Location: index.php');
exit;
?>