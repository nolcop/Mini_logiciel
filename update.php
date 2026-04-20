<?php
require_once 'db.php';

// Récupération de l'ID passé dans l'URL
$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: index.php');
    exit;
}

// Récupération des infos de l'étudiant
$stmt = $pdo->prepare("SELECT * FROM etudiants WHERE id = ?");
$stmt->execute([$id]);
$etudiant = $stmt->fetch();

// Récupération des filières pour le menu déroulant
$filieres = $pdo->query("SELECT * FROM filieres")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Étudiant</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container fade-in">
    <h1>Modifier les informations</h1>
    
    <form action="traitement.php" method="POST">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id" value="<?= $etudiant['id'] ?>">
        
        <label>Nom :</label>
        <input type="text" name="nom" value="<?= htmlspecialchars($etudiant['nom']) ?>" required>
        
        <label>Prénom :</label>
        <input type="text" name="prenom" value="<?= htmlspecialchars($etudiant['prenom']) ?>" required>
        
        <label>Filière :</label>
        <select name="filiere_id">
            <?php foreach ($filieres as $f): ?>
                <option value="<?= $f['id'] ?>" <?= ($f['id'] == $etudiant['filiere_id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($f['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        
        <button type="submit" class="btn btn-add">Enregistrer les modifications</button>
    </form>
</div>

</body>
</html>