<?php
require_once 'db.php';

// Récupération des étudiants avec une jointure pour avoir le nom de la filière
$query = "SELECT e.*, f.nom as filiere_nom 
          FROM etudiants e 
          LEFT JOIN filieres f ON e.filiere_id = f.id 
          ORDER BY e.id DESC";
$stmt = $pdo->query($query);
$etudiants = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Étudiants - Accueil</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<div class="container fade-in">
    <div class="header">
        <h1><i class="fas fa-graduation-cap"></i> Liste des Étudiants</h1>
        <a href="ajouter.php" class="btn btn-add"><i class="fas fa-plus"></i> Ajouter un étudiant</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Filière</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($etudiants)): ?>
                <tr>
                    <td colspan="5" style="text-align: center;">Aucun étudiant trouvé.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($etudiants as $index => $row): ?>
                    <tr class="row-animate" style="animation-delay: <?= $index * 0.1 ?>s">
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= htmlspecialchars($row['nom']) ?></td>
                        <td><?= htmlspecialchars($row['prenom']) ?></td>
                        <td><span class="badge"><?= htmlspecialchars($row['filiere_nom']) ?></span></td>
                        <td>
                            <a href="update.php?id=<?= $row['id'] ?>" class="btn btn-edit"><i class="fas fa-edit"></i></a>
                            <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-delete" onclick="return confirm('Supprimer cet étudiant ?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script src="assets/js/script.js"></script>
</body>
</html>