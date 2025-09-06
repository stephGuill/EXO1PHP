<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search.php</title>
</head>
<body>

    <h3><?php echo "Exercice 2" . "<br>";?><h3>
    <?php

    //  Création d'un formulaire (GET) qui demande un champ de recherche

    if(isset($_GET['search']) && !empty(trim($_GET['search']))) {
        $search = htmlspecialchars($_GET['search']);
         echo "$search"; 
               
        } 
     else {
       echo "Erreur : un champ de recherche est requis."; 

    }  
    ?>
</body>
</html>