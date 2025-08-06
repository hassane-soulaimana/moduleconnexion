<?php
session_start();
require_once 'serveur.php';

// Connexion
if ($mysqli->connect_error) {
    die("Erreur de connexion : " . $mysqli->connect_error);
}

// Si Admin
if (!isset($_SESSION['login']) || $_SESSION['login'] !== 'admin') {
    echo "Accès refusé. Seul l'administrateur peut accéder à cette page.";
    exit();
}

// Utilisateurs
$result = $mysqli->query("SELECT * FROM utilisateurs");
if (!$result) {
    die("Erreur dans la requête : " . $mysqli->error);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>administrateur</title>
    <link href="style.css" rel="stylesheet" />
</head>

         <!--Navbar-->
       <nav>
            <a href="index.php">Accueil</a>
            <a href="profil.php">Profil</a>
            <a href="admin.php">Admin</a>
            <a href="inscirption.php">Inscription</a>
            <a href="connexion.php">Connexion</a>

        </nav>

<body>
    <h1 style="text-align: center;">Liste des utilisateurs</h1>
    <table>
        <tr>
            <th>ID</th>
            <th>Login</th>
            <th>Prénom</th>
            <th>Nom</th>
            <th> Mot-de-passe</th>
        </tr>
        <?php while ($user = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $user['id'] ?></td>
                <td><?= htmlspecialchars($user['login']) ?></td>
                <td><?= htmlspecialchars($user['prenom']) ?></td>
                <td><?= htmlspecialchars($user['nom']) ?></td>
                <td><?= htmlspecialchars($user['password']) ?></td>

            </tr>
        <?php endwhile; ?>
    </table>

     <!-- Footer-->
        <footer>
            <p>&copy; Foot2Foot. Tous droits réservés.</p>
        </footer>
</body>

</html>

<?php

$mysqli->close();
?>