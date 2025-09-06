<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login.php</title>
</head>
<body>
    <?php
session_start();

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifiant = $_POST['identifiant'] ?? '';
    $motdepasse = $_POST['motdepasse'] ?? '';

    // Mot de passe simulé (en vrai, on utiliserait un hash)
    $identifiant_valide = 'admin';
    $motdepasse_valide = '1234';

    if ($identifiant === $identifiant_valide && $motdepasse === $motdepasse_valide) {
        $_SESSION['utilisateur'] = $identifiant;
        header('Location: accueil.php');
        exit;
    } else {
        $erreur = "Identifiants incorrects.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion</title>
</head>
<body>
  <h1>Connexion</h1>
  <?php if ($erreur): ?>
    <p style="color: red;"><?= $erreur ?></p>
  <?php endif; ?>
  <form method="post">
    <label for="identifiant">Identifiant :</label>
    <input type="text" id="identifiant" name="identifiant" required><br><br>

    <label for="motdepasse">Mot de passe :</label>
    <input type="password" id="motdepasse" name="motdepasse" required><br><br>

    <button type="submit">Se connecter</button>
  </form>
</body>
</html>