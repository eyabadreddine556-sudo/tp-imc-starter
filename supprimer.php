<?php
require_once 'connexion.php';

// 1. Vérifier que l'id existe et que c'est un entier valide
if (isset($_GET['id']) && filter_var($_GET['id'], FILTER_VALIDATE_INT) !== false) {
    $id = (int)$_GET['id'];

    // 2. Supprimer la mesure avec une requête préparée
    $stmt = $pdo->prepare("DELETE FROM mesures WHERE id = :id");
    $stmt->execute([':id' => $id]);
}

// 3. Rediriger vers index.php
header('Location: index.php');
exit;