<?php
// Configuration des paramètres de connexion
$host = 'localhost';
$dbname = 'gestion_etudiants';
$user = 'root'; // Par défaut sur XAMPP/WAMP
$pass = '';     // Par défaut vide sur XAMPP, 'root' sur MAMP

try {
    // Création de la connexion avec l'encodage UTF-8 pour gérer les accents
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    
    // Configuration pour afficher les erreurs SQL si elles surviennent
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Mode de récupération par défaut : Tableau associatif
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // En cas d'erreur, on arrête tout et on affiche le message
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
?>