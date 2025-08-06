<?php
require_once 'serveur.php';

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $mysqli->real_escape_string($_POST['login']);
    $prenom = $mysqli->real_escape_string($_POST['prenom']);
    $nom = $mysqli->real_escape_string($_POST['nom']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];


    if ($password !== $confirm) {
        $error = "Les mots de passe ne correspondent pas";
    } else {
        // Hachache
        $hash = password_hash($password, PASSWORD_DEFAULT);

        //  Requete
        $stmt = $mysqli->prepare("INSERT INTO utilisateurs (login, prenom, nom, password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $login, $prenom, $nom, $hash);

        if ($stmt->execute()) {
            header('Location: connexion.php');
            exit();
        } else {
            $error = "Erreur lors de l'inscription : " . $mysqli->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link href="style.css" rel="stylesheet" />
</head>

<body>
            <!--Navbar-->
       <nav>
            <a href="index.php">Accueil</a>
            <a href="profil.php">Profil</a>
            <a href="admin.php">Admin</a>
            <a href="inscirption.php">Inscription</a>
            <a href="connexion.php">Connexion</a>

        </nav>


                <!-- Formulaire d'inscription-->

    <form method="POST">
        <h2>Inscription</h2>

        <?php if ($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>

        <input type="text" name="login" placeholder="Login" required>
        <input type="text" name="prenom" placeholder="Prénom" required>
        <input type="text" name="nom" placeholder="Nom" required>
        <input type="password" name="password" placeholder="Mot de passe" required>
        <input type="password" name="confirm" placeholder="Confirmer le mot de passe" required>
        <button type="submit">S'inscrire</button>
    </form>

     <!-- Footer-->
        <footer>
            <p>&copy; Foot2Foot. Tous droits réservés.</p>
        </footer>
</body>

</html>