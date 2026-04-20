<?php
require_once 'db.php';

// --- PARTIE LOGIQUE (TRAITEMENT DES DONNÉES) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Action : Ajouter un étudiant
    if ($action === 'add') {
        $sql = "INSERT INTO etudiants (nom, prenom, filiere_id) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$_POST['nom'], $_POST['prenom'], $_POST['filiere_id']]);
        header('Location: index.php');
        exit;
    }
    
    // Action : Modifier un étudiant
    if ($action === 'update') {
        $sql = "UPDATE etudiants SET nom = ?, prenom = ?, filiere_id = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$_POST['nom'], $_POST['prenom'], $_POST['filiere_id'], $_POST['id']]);
        header('Location: index.php');
        exit;
    }
}

// --- PARTIE AFFICHAGE (FORMULAIRE D'AJOUT) ---
// On récupère les filières pour le menu déroulant
$filieres = $pdo->query("SELECT * FROM filieres")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un étudiant</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<div class="container fade-in">
    <div class="header">
        <h1><i class="fas fa-user-plus"></i> Inscrire un nouvel étudiant</h1>
        <a href="index.php" class="btn btn-edit"><i class="fas fa-arrow-left"></i> Retour</a>
    </div>

    <form action="traitement.php" method="POST">
        <input type="hidden" name="action" value="add">
        
        <div class="form-group">
            <label>Nom de l'étudiant</label>
            <input type="text" name="nom" placeholder="Ex: Mahusse" required>
        </div>
        
        <div class="form-group">
            <label>Prénom de l'étudiant</label>
            <input type="text" name="prenom" placeholder="Ex: Kiki" required>
        </div>
        
        <div class="form-group">
            <label>Filière d'étude</label>
            <select name="filiere_id" required>
                <option value="">-- Choisir une filière --</option>
                <?php foreach ($filieres as $f): ?>
                    <option value="<?= $f['id'] ?>"><?= htmlspecialchars($f['nom']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <button type="submit" class="btn btn-add">
            <i class="fas fa-save"></i> Enregistrer l'étudiant
        </button>
    </form>
</div>

<script src="assets/js/script.js"></script>
</body>
</html>