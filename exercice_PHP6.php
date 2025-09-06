<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice PHP6</title>
</head>
<body>
    <!-- exercice 1 -->  
 <h1>les tableaux</h1> 
 <h2>les tableaux indexés et associatif</h2>      
<div> 

<?php 
    // Déclaration d'un tableau indexé
$villes =["Monaco", "Nantes", "Bordeaux", "Lille",
  "Marseille", "Lyon", "Paris", "Lens", "Montpellier", "Dieppe"]; 
    // Affichage Marseille
    echo $villes[4] . "<br>";
    //   modification de Monaco par Nice
    $villes[0] = "Nice"; echo $villes[0] . "<br>";
    $villes[] = "Reims"; // Ajout de Reims
    echo $villes[10] . "<br>";
    // Affichage du nombre de villes
    echo "Nombres de villes : " . count($villes) . "<br>";
    // Affichage de toutes les villes
    foreach ($villes as $ville) {
        echo $ville . "<br>";
    }
    ?> 
</div>

    <!-- exercice 2 -->
    <h2>les tableaux des élèves</h2> 

<div>
<?php
    // Déclaration d'un tableau d'élèves notés sur 20
$eleves = [
    "Alice" => 15,
    "Benoit" => 9,
    "Claire" => 18,
    "David" => 11,];
$moyenneCount = 0;
    // Affichage des élèves et de leurs moyennes
     foreach ($eleves as $nom => $note) {
        echo "$nom   a eu   $note/20 <br>";
        if ($note >= 10) {
$moyenneCount++;} }
    echo "Nombre d'élèves ayant la moyenne : " . $moyenneCount . "<br>";
    ?> 
</div>



    <!-- exercice 3 -->
    <h2>les tableaux des produits</h2><br>
    <div>
<?php
    // Déclaration d'un tableau associatif de produits avec prix

$produits = [
    ["nom" => "T-shirt", "prix" => 15, "stock" => 10],
    ["nom" => "Casquette", "prix" => 12, "stock" => 5],
    ["nom" => "Pull", "prix" => 25, "stock" => 8],
];
    foreach($produits as $produit ) {
    if ($produit["nom"] === "Casquette") {
        echo "Le stock des casquettes est : " . $produit["stock"] . "<br>";
    
    }
}
    // Ajout de 25 vestes
$produits[] = ["nom" => "Veste", "prix" => 40, "stock" => 25];
    echo "<h3>Liste des produits :</h3>";
    echo "<table border='1'>";
    echo "<tr>
<th>Nom</th>
<th>Prix</th>
<th>Stock</th>
<th>Chiffre d'affaires</th>
</tr>";

    foreach ($produits as $p) {
$ca = $p["prix"] * $p["stock"];
    echo "<tr>
              <td>{$p['nom']}</td>
              <td>{$p['prix']}</td>
              <td>{$p['stock']}</td>
              <td>$ca</td>
            </tr>";
}

    echo "</table>";
    ?> 
</div>


    <!-- exercice 4 -->
<h2>les tableaux des températures</h2>
<div>
<?php

    // Déclaration d'un tableau de températures
$temperatures = [30, 32, 34, 30, 35, 34, 31];
    // Une variable $somme à 0
$somme = 0;
    foreach ($temperatures as $temp) {
    // Addition des températures
$somme += $temp;
    // Ajout les températures au total


    // $moyenne = array_sum($temperatures) / count($temperatures);
    // echo "La température moyenne est de : " . $moyenne . "°";
}
    // Division par le nombre total des températures
$moyenne = $somme / count($temperatures);

    // Affiche un arrondi après la virgule
        echo "température moyenne sur 7 jours : ". round($moyenne, 2) . "°". "<br>";

?>
</div>




 <h2>Commandes :</h2>
    <!-- exercice 5 -->
<div>
  <?php
    // Plusieurs commandes, les prix HT, les ventes ou pas
$commandes = [
    ["client" => "Alice", "montant_ht" => 120, "statut" => "payee"],
    ["client" => "Bob", "montant_ht" => 75, "statut" => "en attente"],
    ["client" => "Claire", "montant_ht" => 200, "statut" => "payee"],
    ["client" => "David", "montant_ht" => 50, "statut" => "en attente"]
];

    // Déclaration des variables, TVA 20%, CA HT, CA TTC, Total des commandes non payées
$tva = 0.20;
$ca_ht = 0;
$ca_ttc = 0;
$non_regle = 0;

    //  parcourt des cmmandes par la boucle foreach :
        foreach ($commandes as $cmd) {
$ttc = $cmd["montant_ht"] * (1 + $tva);
    //  calcule du prix TTC avec : montant HT * 1.2
        echo "Commande de {$cmd['client']} : {$cmd['montant_ht']} € HT, " . round($ttc, 2) . " € TTC – " . strtoupper($cmd["statut"]) . "<br>";

    //  affichage du détail : client, prix HT, prix TTC, statut
$ca_ht += $cmd["montant_ht"];
$ca_ttc += $ttc;

    // On ajoute ce montant aux totaux HT et TTC
            if ($cmd["statut"] == "en attente") {
    // si la commande n’est pas payée, on ajoute son TTC à $non_regle
$non_regle += $ttc;
            }
        }
    // Pour chaque commande, on calcule le TTC, affiche les infos, et on additionne au chiffre d'affaires
    // On divise le montant non réglé par le total TTC, puis on multiplie par 100.
$pourcentage_non_regle = ($non_regle / $ca_ttc) * 100;
    // affichage de tout çà :
        echo "<br>Chiffre d'affaires total HT : $ca_ht €<br>";
        echo "Chiffre d'affaires total TTC : " . round($ca_ttc, 2) . " €<br>";
        echo "Montant non réglé : " . round($non_regle, 2) . " €<br>";
        echo "Pourcentage non réglé : " . round($pourcentage_non_regle, 2) . " %<br>";
        ?>
</div>



<h2>Tableau des  élèves et leurs notes</h2>
<!-- exercice 6 -->
<div>
<?php
    // Tableau des élèves et leurs notes
$eleves = [
    "Alice" => [
        "maths" => 15,
        "francais" => 14,
        "anglais" => 13
    ],
    "Bob" => [
        "maths" => 8,
        "francais" => 10,
        "anglais" => 11
    ],
    "Claire" => [
        "maths" => 18,
        "francais" => 17,
        "anglais" => 19
    ]
];
// Affichage des élèves et de leurs notes
    foreach ($eleves as $nom => $notes) {
$somme = 0; 
$nb_matieres = count($notes);
    foreach ($notes as $note); {
$somme += $note;
    }
$moyenne = $somme / $nb_matieres;
    if ($moyenne < 10) {
$appreciation = "Echec";
    } elseif ($moyenne < 12) {
$appreciation = "Peut mieux faire";
    } elseif ($moyenne < 15) { 
$appreciation = "Bon travail";
    } else {
$appreciation = "Excellent travail";
    }
    echo "$nom : Moyenne = " . round($moyenne, 2) . " - $appreciation<br>";
}
        echo "<br>";
// Affichage des élèves ayant la moyenne
$matieres = ["maths", "francais", "anglais"];
    foreach ($matieres as $matiere) {
    $total = 0; 
    
    $nb_eleves = count($eleves);
    foreach ($eleves as $notes) {
         $total += $notes[$matiere];
        }
    $moyenne_matiere = $total / $nb_eleves;
    echo ucfirst($matiere) . " : Moyenne = " . round($moyenne_matiere, 2) . "/20<br>";
}
?>

</div>
</body>
</html>