<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>fichier php_check_syntax</title>
</head>
<body>
    <!-- PHP4_exercice 1 -->
   <?php $role = "editeur";
   if($role ==="admin"){
    echo "Accès complet autorisé ";
   }
   elseif($role === "editeur"){
    echo "Accès limités aux modifications";
   }
   elseif($role === "visiteur"){
    echo "Accès lecture seule";
}
   else{ 
    echo "rôle inconnu";
   }
   ?>
   <!-- exercice 2 -->
    <?php
    $jour ="dimanche";
    switch($jour) {
        case "lundi";
        case "mardi";
        case "mercredi";
        case "jeudi";
        case "vendredi";
            echo " c'est unjour ouvré";
            break;
        case "samedi";
        case "dimanche";
            echo " c'est  le week-end";
            break;
        default:
            echo " jour non reconnu";
            }
    ?>
    <!-- exercice 3 -->
     <?php
     $status ="expédié";
     $message = match ($status) {
        "en cours" => "votre commande est en cours de traitement",
         "expédiée" => "votre commande a été expédiée",
         "livrée" => "votre commande a été livrée",
         "annulée" => "votre commande à été annulée",
        default => "status inconnu",  
     };
      echo $message;
     ?>
     <!-- exercice 4 -->
      <?php
      $temperature = 16;
      echo($temperature < 10)? "froid":((
        $temperature <= 20)
      ? "doux": "chaud");
      ?>
      <!-- ecercice 5 -->
      <?php
        const TAUX_TVA = 0.2;
        $prixHT =  20;
        $TTC = TAUX_TVA *  $prixHT;
        echo $TTC;
     ?>
     <?php
     $sise ="S";
     define ("TVA", 0.20);
     switch($sise) {
        case "S":
            $prixht = 10;
            break;
        case "M":
            $prixht = 12;
            break;
        case "L":
            $prixht = 14;
            break;
        case "XL":
            $prixht = 16;
            break;
           default:
           echo "taille inconnu";
           exit();}
           $prixttc = $prixht * (1 + TVA);
           $prixttc = number_format($prixttc, 2 ,',','');
           echo "le prix du teashirt taille $sise est de $prixttc € ttc($prixht € ht + 20% TVA).";
    ?>
</body>
</html>