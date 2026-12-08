<?php
session_start();
if (isset($_SESSION['login'])){
    $login = $_SESSION['login'];
    switch ($login){
        case "admin":
            echo "<p>Bienvenue sur le site Admin</p>";
            echo "<p>Toi t'est le boss</p>";
            break;

        case "user":
            echo "<p>Bienvenue sur le site User</p>";
            echo "<p>Toi t'est un user lambda</p>";
            break;

        case "toto" :
            echo "<p>Bienvenue sur le site Toto</p>";
            echo "<p>Toi t'est juste Toto...</p>";
            break;

        default: echo "<p>Bienvenue sur le site</p>".$login;
    }
} else{
    header("location:accueil.php?error=1001");
}



echo "<a href='logout.php' style='color: #eb5757 ; font-weight: bold'>Déconnexion</a>";
