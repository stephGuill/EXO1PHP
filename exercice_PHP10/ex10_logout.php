<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ex10_logout.php</title>
</head>
<body>
    <!-- Destruction de la session de l'utilisateur et sera hors connexion -->
<?php
    session_start();
    session_unset();
    session_destroy();
    header('Location: ex10_login.php');
    exit;
?>
</body>
</html>