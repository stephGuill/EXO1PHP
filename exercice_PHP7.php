<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice_PHP7</title>
</head>
<body>
    <h1>Les fonctions</h1>
    <hr>
    <!-- exercice 1 -->
     <h3><?php echo "Exercice 1" . "<br>";?><h3>
    
    <main>
       <?php
        //  fonction direBonjour avec function.
        function HelloWorld() {
            echo "Hello Mehdi t'as compris!";
        }
        //  ensuite avec direBonjour();.
        HelloWorld();
        ?>


<hr>


    <!-- exercice 2 -->
     <?php echo "Exercice 2" . "<br>";?>

    <?php
        function AfficherEtoile($nbr){
           
            for($i = 0; $i <= 5; $i++){
                 echo str_repeat("*", $i) . "<br>";

            }
        }
        AfficherEtoile(5);
        
        
        
        ?>
    <!-- exercice 4 -->
 <hr>     
        <h2>Tableau d'une classe d'élèves</h2>
 <hr>        
       
       <?php echo "Exercice 4 J'ai mis 3h pour le faire Merci Méhdi" . "<br>";?>
           
        
<hr> 

        <?php 
        // Déclaration d'une classe de 3 élèves et leurs notes

           $classe = [
            [
                "prenom" => "Lucie",
                "maths" => 12,
                "francais" => 14,
                "histoire" => 9
            ],
            [
                "prenom" => "Yann",
                "maths" => 8,
                "francais" => 10,
                "histoire" => 7
            ],
            [
                "prenom" => "Sophie",
                "maths" => 16,
                "francais" => 13,
                "histoire" => 15
            ],
             [
                "prenom" => "Mehdi",
                "maths" => 1,
                "francais" => 3,
                "histoire" => 10
             ],
              [
                "prenom" => "Stephane",
                "maths" => 20,
                "francais" => 20,
                "histoire" => 20
             ]   
        ];
        
        $math = 0;
        $francais = 0;
        $histoire = 0;
        $nbr_note = 0;
        function estAdmis($moyenne) {
            return $moyenne >= 10;
        }

        // fonction pour calculer la moyenne d'un élève
        
        foreach ($classe as $data) {
            $nbr_note++;
            $math += $data["maths"];
            $francais += $data["francais"];
            $histoire += $data["histoire"];

            $matieres = $data["maths"]+$data["francais"]+$data["histoire"];
            $moyenne = round(($matieres / 3) , 2);
            $admission = estAdmis( $moyenne) ? "admis" : "non admis";
            
          
            
            echo $data["prenom"] . " a obtenu la moyenne de $moyenne.<br>";
            echo "résultat : $admission<br><br>";
        }

        echo "la moyenne de math de la classe : " . ($math/$nbr_note);
        echo "<br>";
        echo "la moyenne de francais de la classe : " . round(($francais/$nbr_note), 2);
        echo "<br>";
        echo "la moyenne de histoire de la classe : " . round(($histoire/$nbr_note), 2);
        ?>
        <br>




        <!-- exercice 5 -->
         <div>

        <hr>
       <?php
        //  Affiche le nombre de départ et le nombre de fin en formant une boucle
         function afficheNombre($debut, $fin, $type) {
            for ($i = $debut; $i <= $fin; $i++ ) {
                // fonction affiche tous les nombres pairs de 7 à 99.
                if ($type === "pair" && $i % 2 == 0) {
                    echo $i . " ";
                }
                
        // fonction affiche tous les nombres impairs de 59 à 169.
                elseif ($type === "impair" && $i % 2 != 0) {
                    echo $i . " ";
                }
            }
        
         }
        echo "Nombres pairs de 7 à 99 :";
        afficheNombre(7, 99, 'pair');
        echo "<br>";

        echo "Nombres impairs de 59 à 169 :";
        afficheNombre(59, 169, 'impair');
         
         
         ?>
         </div>

    <!-- exercice 6 -->

<hr>
         <h2>Table de multiplication<h2>
            
            <h3><?php echo "Exercice 6" . "<br>";?><h3>

        <?php

        // fonction qui permet d’afficher la table de multiplication
                function tableMultiplication($chiffre) {
        // multiplier ce chiffre de 1 à 10 par une boucle for
                 for ($i = 1; $i <= 10; $i++) {
        // le résultat à chaque tour
                $resultat = $chiffre * $i;
        // affiche le résultat
                 echo "$chiffre x $i = $resultat<br>";
                
                 
            }
            
            }
            tableMultiplication(2);
                ?>

<hr>
        <h2>Les Impots<h2>

            <h3><?php echo "Exercice 3" . "<br>";?><h3>
    <!-- exercice 3 -->

        <?php
        function calculImpots($revenu){
        // Une variable $impot qui va accumuler les montants taxés pour chaque tranche.
            $impot = 0;
        // Le revenu dépasse 50 000 €, on taxe uniquement la partie au-dessus de 50 000 à 35%
            if ($revenu > 50000) {
                $impot += ($revenu - 50000) * 0.35;
        // on "ramène" le revenu à 50 000, car on a déjà traité la partie au-dessus.
                $revenu = 50000;
            }
            if ($revenu > 35000) {
                $impot += ($revenu - 35000) * 0.25;
                $revenu = 35000;
            }
            if ($revenu > 20000) {
                $impot += ($revenu - 20000) * 0.18;
                $revenu = 20000;
            }
            if ($revenu > 10000) {
                $impot += ($revenu - 10000) * 0.10;
                $revenu = 10000;
            }

            return $impot;
        }

        // Affichage : 
        // 10 001 à 16 000 → 6 000 × 10% = 600 €
        // Résultat : 600 €
        echo "Impôt pour 16 000€ : " . calculImpots(16000) . " €<br>"; 
        
        echo "Impôt pour 38 000€ : " . calculImpots(38000) . " €<br>";
       
        echo "Impôt pour 64 000€ : " . calculImpots(64000) . " €<br>"; 
        ?>

    </main>
</body>
</html>