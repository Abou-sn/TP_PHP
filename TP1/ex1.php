<!doctype html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title> Index </title>
</head>

<body>



<h1> Première page Web PHP </h1>

<?php
echo "<p> Bonjour tout le monde </p>"
?>


<h2> Un autre Script </h2>
<?php
$a=5;
$b=14;
$c=$a%$b;
echo  "<p> La Valeur de $c est : $c</p>";

?>

<form action="" method="GET">
<label for="message"> Message : </label>
<input type="text" id="message" name="message">
<input type="submit" value="OK" name="OK">

</form>

<?php
if (isset($_GET['message'],$_GET['OK'])){
    echo "<pre>";
    print_r($_GET);
    echo "</pre>";
}

?>


<h2>Nouveau formulaire</h2>

<form action="" method="POST">
<label for="message"> Message : </label>
<input type="text" id="message" name="message">
<input type="submit" value="OK" name="OK">

</form>

<?php
if (isset($_POST['message'],$_POST['OK'])){
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
}

?>

<h2>Tableau en PHP </h2>


<?php

// Création d'un tableau vide et ajout de deux éléments
// PHP attribue automatiquement les indices numériques (0, 1...)
$tab[] = 'bonjour';
$tab[] = 'bye';

// Affichage du tableau dans un format lisible
// La balise <pre> conserve les espaces et les retours à la ligne
echo "<pre>";
print_r($tab);
echo "</pre>";


// Création d'un tableau avec des indices et des valeurs définis manuellement
// La syntaxe est : indice => valeur
$tab2 = array(
        0 => "toto",       // Indice numérique 0
        1 => "titi",       // Indice numérique 1
        "tata" => "tata"   // Clé textuelle "tata"
);

// Affichage du deuxième tableau
echo "<pre>";
print_r($tab2);
echo "</pre>";

$tab3 = array(); //Tableau vide
echo "<pre>";
print_r($tab3);

$tab4 = array("Messi","Neymar","1",2,3,4,5,6,7,8,9); // j'aurais aussi pu faire $tab4 = ["Messi","Neymar" ... ,8,9]
echo "<pre>";
print_r($tab4);
?>

</body>
</html> 
