<?php
require '../app/bootstrap.php'; // ajuste le chemin si nécessaire vers ton bootstrap

try {
    $pdo = $app->db(); // récupère le service de la base
    $stmt = $pdo->query("SELECT NOW() AS time"); // simple requête de test
    $result = $stmt->fetch();
    echo "Connexion OK, serveur SQL : " . $result['time'];
} catch (Exception $e) {
    echo "Erreur de connexion : " . $e->getMessage();
}
