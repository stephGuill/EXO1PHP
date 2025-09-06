<!-- ex10_dashboard.php -->
<?php
session_start();
// Vérification de l'utilisateur 
if (!isset($_SESSION['user'])) {
    header('Location: ex10_login.php');
    exit;
}

    $username = $_SESSION['user'];
    $role = $_SESSION['role'];
?>
<hr>
<!-- ex10_login.php -->

<?php
session_start();

// Données de chaques utilisateurs du cours.
    $users = [
// Identifiant alice  / Mot de passe : 123
    'alice' => ['password' => '$2y$10$vf68y2j7JB3sz3OmFQe3vuxsoBrQuNBD9j59uIVnJqJ5TwX1xbPi2', 'role' => 'admin'],
// Identifiant bob / Mot de passe : 456
    'bob'   => ['password' => '$2y$10$J/oJemQ34Non4rB3Gf6OeOSuFablci7XfXOXc3u1kS9c99u70.E2y', 'role' => 'editor'],
// Identifiant caroline / Mot de passe : 789
    'caroline' => ['password' => '$2y$10$S/YwX4j2U62ekgqpqOgZHOekkAqshyTnxS8gz3aejYe4OM35P4d2y', 'role' => 'user'],
];

//  formulaire  soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['id'] ?? '';
    $password = $_POST['motpasse'] ?? '';

// Vérification utilisateur existant
if (isset($users[$username])) {
    $hashedPassword = $users[$username]['password'];

// Vérification mot de passe
if (password_verify($password, $hashedPassword)) {
    $_SESSION['user'] = $username;
    $_SESSION['role'] = $users[$username]['role'];
    header('Location: ex10_dashboard.php');
    exit;
        }
    }
// Redirection vers la page d'erreur.
    header('Location: ex10_failed.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/ex10_dashboard.css">
    <link rel="stylesheet" href="./css/ex10_failed.css">
    <link rel="stylesheet" href="./css/ex10_ex10_login.css">
    
    
    <title>Exercice_PHP10</title>
</head>
<body>
    <h1>Les sessions en PHP</h1>
 <hr>
  <h3><?php echo "Les sessions Exercice 1" . "<br>";?><h3>

<!--• Créer une page de connexion (qui redirige vers la page dashboard.php
      en cas de connexion réussie ou vers la page failed.php en cas d'échec) 
      pour permettre aux utilisateurs ci-dessus de se connecter.

    • Créer la page failed.php qui indique l'échec de connexion et qui propose un lien sous forme 
    de bouton qui pointe vers la page de login.
    • Créer une page dashboard qui ne soit accessible que si l’utilisateur est connecté
     (si il n’est pas connecté il doit être redirigé vers la page de login). Cette page affiche
      un message de bienvenue s’adaptant au rôle de l’utilisateur : 

 	=> “Bienvenue XXXXX, vous avez le rôle XXXXX”

Cette page doit aussi avoir un bouton de “Déconnexion” pour permettre à l’utilisateur de sortir de sa session.

Bonus = Faire le CSS (pas de framework) ! -->
<hr>
<!-- ex10_dashboard.php -->

<div class="bloc">
        <h1>Bienvenue <?= htmlspecialchars($username) ?>, vous avez le rôle <?= htmlspecialchars($role) ?>.</h1>
        <form method="post" action="ex10_logout.php">
            <button type="submit">Déconnexion</button>
        </form>
<hr>

<!-- ex10_failed.php -->

<div class="section">
        <h2>La connexion fut un échec.</h2>
        <p>Identifiant ou mot de passe incorrect.</p>
        <button type="button"><a href="ex10_login.php">Retour</a></button>
</div>
       

<!-- ex10_login.php -->

        <form method="post">
            <h2>Connexion :</h2>
            <label for="id">
            <input type="text" name="id" placeholder="Identifiant" required>
            </label>
            <label for="motpasse">
            <input type="password" name="motpasse" placeholder="Mot de passe" required>
            </label>
            <button type="submit">Connexion</button>
        </form>




</body>
</html>