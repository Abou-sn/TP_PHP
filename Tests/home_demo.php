<?php
session_start();

// Vérifier si l'utilisateur est connecté
if (empty($_SESSION['connecte']) || $_SESSION['connecte'] !== true) {
    echo "Accès refusé : tu n'es pas connecté.";
    exit;
}

// Incrémenter un compteur de visites dans la session
$_SESSION['nb_vues'] = ($_SESSION['nb_vues'] ?? 0) + 1;

echo "Salut " . htmlspecialchars($_SESSION['utilisateur']['nom'], ENT_QUOTES, 'UTF-8') . " ! ";
echo "Tu as consulté cette page " . (int) $_SESSION['nb_vues'] . " fois pendant cette session.";