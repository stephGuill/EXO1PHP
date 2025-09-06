<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Color1.php</title>
</head>
<body>
     <h3><?php echo "Exercice 3" . "<br>";?><h3>
<hr>

    <?php
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $couleur = $_POST['drapeau'] ?? null;
        $style = checkColor($couleur);
        if ($style) {
            echo "<h2>Vous avez choisi la couleur<span style='{$style}'> {$_POST['drapeau']} </span></h2>";

        }
    }
    function checkColor($couleur){
        if(!empty(trim($couleur)) && isset($couleur)){
            $output = match($couleur){
                'blue' => 'color: blue;',
                'yellow' => 'color: yellow;',
                'red' => 'color: red;',
                default => '',

            };
            return $output;
        } else {
            echo "color invalide";
            return '';
        }
    }





    ?>
</body>
</html>