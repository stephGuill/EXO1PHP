<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice_PHP8</title>
</head>
<body>
    <h1>Les fonctions sur les chaînes de caractère</h1>


 <hr>
    <!-- exercice 1 -->

     <h3><?php echo "Exercice 1" . "<br>";?><h3>

    
    <!-- $chaine = "12,5,abc,32,-7,42"; -->

 <?php
 
 
    //  la chaîne de caractères suivant
    $chaine = "12,5,abc,32,-7,42";
    //  Découpons la chaîne en un tableau
    $caracteres = explode(",", $chaine);  
    
    // echo implode(" - ", $caracteres); 
    // Tableau pour les valeurs

    $valeurs_valides = [];
    
    // On obtient chaque éléments ($elemnent)
    foreach ($caracteres as $elemnent) {
        // Vérification des élément est ce bien un nombre ?
        if ( is_numeric($elemnent)) {
    // Conversion en entier (int) et ajoutons dans le tableau $nombres
            $valeurs_valides[] = intval($elemnent);

        }
    }
    // Affichons le tableau pour voir ce qu'il contient
    echo "<pre>";
    var_dump($valeurs_valides);
    echo"</pre>";

    // Vérification du tableau pour éviter l'erreur
    if (!empty($valeurs_valides)) {
        echo "Le plus petit nombre est : " . min($valeurs_valides) . "<br>";

        echo "Le plus grand nombre est : " . max($valeurs_valides) . "<br>";

    } else {
        echo "Aucun nombre n'a été trouvé";
    }

?>
 
  <hr>
  <!-- exercice 2 -->

 <h3><?php echo "Exercice 2" . "<br>";?><h3>
<?php
// Tableau suivant
$form = [
  "nom" => "   ",
  "age" => "28",
  "email" => ""
];
$erreur = [];
// vérification du champ nom
if (!isset($form["nom"]) || trim($form["nom"]) === "") {
    $erreur["nom"] = "Le nom obligatoire";
    
} else {$erreur["nom"] = "Nom : OK";
}

// Vérifier le champ age
if (!isset($form["age"]) || trim($form["age"]) === "") {
 
    $erreur[" age"] = "L'âge obligatoire";

} elseif (!is_numeric($form["age"]) || $form["age"] <= 0) {
    $erreur["age"] = "L'âge doit etre positif.";

} else {
    $erreur["age"] = "Age : OK";
}
if (!isset($form["email"]) || trim($form["email"]) === "") {
    $erreur["email"] = "L'email doit etre obligatoire.";
} else { 
 
    $erreur["email"] = "Email : OK";
} echo "<pre>";
  print_r($erreur);
  echo "</pre>";
?>

<hr>
<!-- exercice 3 -->

<h3><?php echo "Exercice 3" . "<br>";?><h3>
<h3><?php echo "Panier d'achats" . "<br>";?><h3>

<?php

//  Les produits sous forme Nom : Prix :
$panier = "Stylo:2.5, Cahier:4.25, gomme:abc, Table:42.99, chaise:14.9";
//  Découpage de la chaîne et on obtient un tableau des produits
$fournitures = explode(",", $panier);
//  Préparation du tableau des stocks valides
$articlesValides = [];
$somme = 0;
//  Parcours des produits bruts du tableau
foreach ($fournitures as $descriptifProduit) {
    $detailsProduit = explode(":", $descriptifProduit);
    if (count($detailsProduit) !== 2) {
        continue;
    }
// On nettoie le nom
        $libelle = strtolower(trim($detailsProduit[0]));

// On extrait et nettoie le prix
        $valeur = trim($detailsProduit[1]);

// Vérifions que le prix est numérique (is_numeric)
    if (is_numeric($valeur)) {
                    // On convertit en float pour calcul
        $valeur = (float)$valeur;

// On ajoute dans le tableau associatif
        $articlesValides[$libelle] = $valeur;

// On ajoute au prix total
        $somme += $valeur;
    }
}
 // On affiche le tableau final
            echo "<pre>";
            var_dump($articlesValides);
            echo "</pre>";

// On affiche le nombre total de produits valides
            echo "Nombre de produits valides : " . count($articlesValides) . "<br>";
// On affiche le total arrondi à 2 décimales
            echo "Prix total du panier : " . number_format($somme, 2, ',', ' ') . "€";

?>
</body>
</html>