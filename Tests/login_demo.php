<?php
// Toujours appeler session_start() tout en haut avant tout affichage
session_start();

// Simulation d'une connexion réussie
$_SESSION['utilisateur'] = [
    'id'    => 104,
    'nom'   => 'Abou',
    'role'  => 'apprenti_devops',
];
$_SESSION['connecte'] = true;

echo "Session initialisée pour " . htmlspecialchars($_SESSION['utilisateur']['nom'], ENT_QUOTES, 'UTF-8');
echo "<a href='home_demo.php'> Visitez notre site </a>";