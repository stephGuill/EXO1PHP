<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Exercice PHP5</title>
</head>
<body>
    <!-- exercice 1 -->

    <div>
     <?php
     $i = 1;
while ($i <= 20) {
    echo $i;
    if ($i < 20)  {
        echo " / " ;
    }
    $i++;     
}
echo "<br>";
?>

</div>



<!-- exercice 2 -->
<div>
<?php
$i = 20;
do {
    echo $i;
    if ($i > 1) {
        echo " - "; 
    }
    $i--;
} while ($i >= 1) ;
echo "<br>";
?>
</div>




<!-- exercice 3 --> 
<div>
 <?php

 for ($i = 1; $i <= 10; $i++) {
    echo $i . " x 7 = " . ($i * 7) . "<br>";
}
?>
</div>




<!-- exercice 4 -->
<?php
$somme = 0;
for ($i = 1; $i <= 100; $i++)  { $somme += $i;

}
echo "La somme des 100 premiers entiers est : " . $somme . "<br>";
?>




<!-- exercice 5 -->
<?php 
for ($row =1; $row <= 5; $row++) {
    for ($i = 1; $i <= $row; $i++) {
        echo "*";
    }
    echo "<br>";
}
?>




</body>
</html> 