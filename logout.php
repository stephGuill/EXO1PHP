<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout.php</title>
</head>
<body>
    <?php
session_start();

// Supprime toutes les variables de session
session_unset();

// Détruit la session côté serveur
session_destroy();

// Redirige vers la page de login
header('Location: login.php');
exit;
?>

<hr>
</body>
</html>