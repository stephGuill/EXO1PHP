<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>traitement.php</title>
</head>
<body>
    <!-- exercice 1 -->

     <h3><?php echo "Exercice 1" . "<br>";?><h3>
 <?php
    //  Création d'un formulaire (POST) qui demande le prénom d'un utilisateur
    
        $prenom = trim($_POST['prenom'] ?? '');
        
        if ($prenom === ''){
            echo "Erreur : le prénom est requis.";

        } else {
            echo "Bonjour" . htmlspecialchars($prenom) . "|";
          }
         
     ?>

</body>
</html>