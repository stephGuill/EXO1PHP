<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Color.php</title>
</head>
<body>

    <!-- exercice 3 -->

     <h3><?php echo "Exercice 3" . "<br>";?><h3>

    <?php
    if (isset($_POST['drapeau'])) {
        $couleur = $_POST['drapeau'];

        // Liste des couleurs autorisées
        $trioCouleurs = ["bleu", "blanc", "rouge"];

        if (in_array($couleur, $trioCouleurs)) {
            // On affiche la couleur choisie avec le texte coloré
            echo "<h1>Vous avez choisi la couleur " . ucfirst($couleur) . "</h1>";
        } else {
            echo "Couleur non valide.";
        }
    } else {
        echo "Aucune couleur sélectionnée.";
    }
    
    
    ?>



</body>
</html>