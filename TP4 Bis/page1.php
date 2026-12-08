<?php
session_start();
if (isset($_SESSION['login'])){
    $login = $_SESSION['login'];
    if ($login == "admin"){
        echo "<p>Bienvenue sur le site Admin</p>";
        echo "<p>Toi t'est le boss</p>";
    }
    elseif ($login == "user"){
        echo "<p>Bienvenue sur le site User</p>";
        echo "<p>Toi t'est un user lambda</p>";
    }
    elseif ($login == "toto"){
        echo "<p>Bienvenue sur le site Toto</p>";
        echo "<p>Toi t'est juste Toto...</p>";
    }
} else{
    header("location:accueil.php?error=2");
}



echo "<a href='logout.php' style='color: #eb5757 ; font-weight: bold'>Déconnexion</a>";
