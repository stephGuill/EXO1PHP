<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice_PHP9</title>
</head>
<body>
    <h1>Les superglobale en PHP</h1>

    <hr>
    <!-- exercice 1 -->

     <h3><?php echo "Exercice 1" . "<br>";?><h3>

    <form action="formulaire.php" method="post">
    <label for="prenom">Prénom : </label>
    <input type="text" id="prénom" name="prenom">
    <button type="submit">Envoyer</button>
</form>
     <?php
    //  Création d'un formulaire (POST) qui demande le prénom d'un utilisateur
    
       $prenom = trim($_POST['prenom'] ?? '');
        
        if ($prenom === ''){
            echo "Erreur : le prénom est requis.";

        } else {
            echo "Bonjour" . htmlspecialchars($prenom) . "|";
          }
     ?>

      <hr>
    <!-- exercice 2 -->
     <h3><?php echo "Exercice 2" . "<br>";?><h3>

    <form action="search.php" method="get">
    <label for="search">recherchez : </label>
    <input type="search" name="search" placeholder="recherchez">
    <button type="submit">Envoyer</button>
    </form>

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

    <hr>

    <!-- exercice 3 -->

     <h3><?php echo "Exercice 3" . "<br>";?><h3>

     <form action="color1.php" method="post">
    <label>
        <input type = "radio" name="drapeau" value="blue" required> Couleur bleu
    </label>

    <label>
        <input type = "radio" name="drapeau" value="yellow" required> Couleur yellow
    </label>

    <label>
        <input type = "radio" name="drapeau" value="red" required> Couleur rouge
    </label>

    <button type="submit">valider</button>

    </form>

    <!-- PHP9 exercice 3 -->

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

     <hr>

     <h3><?php echo "Exercice 4" . "<br>";?><h3>

<!-- Créer un formulaire (POST) qui permet de cocher (checkbox)
ses centres d’intérêt parmi une liste
(musique, gastronomie, sport, lecture,  manga, litterature, code…). 
Avec PHP, vérifie qu'au moins deux choix ont été cochés puis affiche
la liste (<ul>) ou un message d'erreur en fonction.
Vous devez créer 2 fichiers :
    • Fichier 1 : enjoy.html 
    • Fichier 2 : enjoy.php -->

     <form action="enjoy.php" method="post">
            <label>
               
                <input type="checkbox" name="loisir[]" value="musique"> Musique
            </label>
            
            <label>
                <input type="checkbox" name="loisir[]" value="gastronomie"> Gastronomie
            </label>
           
            <label>
                <input type="checkbox" name="loisir[]" value="sport"> Sport
            </label>
           
            <label>
                <input type="checkbox" name="loisir[]" value="lecture"> Lecture
            </label>
           
            <label>
                <input type="checkbox" name="loisir[]" value="manga"> Manga
            </label>
          
            <label>
                <input type="checkbox" name="loisir[]" value="littérature"> Littérature
            </label>
           
            <label>
                <input type="checkbox" name="loisir[]" value="code"> Code
            </label>
           
            <button type="submit">Envoyer</button>
        </form>


    <hr>

     <h3><?php echo "Exercice 5" . "<br>";?><h3>

     <!-- Demande à l’utilisateur un mot de passe et une confirmation du mot de passe. 
Avec PHP, vérifie que les deux correspondent et que le mot de passe à a une longueur
d’au moins 6 caractères.
Affiche un message d’erreur en fonction : 
    • Mot de passe trop court
    • Les deux mots de passe ne sont pas identiques.
Ou affiche le mot de passe chiffré (voir la fonction password_hash()) si tout est bon. -->


<form action="password.php" method="post">
            <label> Mot de passe :
                <input type="password" name="motpasse">
            </label>
            

            <label> Confirmez le mot de passe :
                <input type="password" name="motpasse_confirm">
            </label>
            

            <button type="submit">Valider</button>
        </form>


<hr>

     <h3><?php echo "Exercice 6" . "<br>";?><h3>

     <!-- Vous devez créer un fichier login.html avec un formulaire de connexion 
(identifiant/mdp) puis compléter le fichier php afin de valider,
la connexion si le bon couple identifiant/mdp (c’est à dire admin/secret123),
est saisi ou la refuser si il y a une erreur.
Pour valider le mot de passe, regarder la fonction password_verify() : 
   https://www.php.net/manual/en/function.password-verify.php -->

 <form action="login.php" method="post">
            <label for="id">Identifiant :</label>
                <input type="text" name="id" required>
            
            <label for="motpasse">Mot de passe :</label>
                <input type="password" name="motpasse" required>
           
            <button type="submit">Se connecter</button>
        </form>

<hr>






   
</body>

</html>