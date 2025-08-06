<?php
session_start();
require_once 'serveur.php';

if (isset($_POST['login']) && isset($_POST['password'])) {
    $login = $_POST['login'];
    $password = $_POST['password'];

    $result = $mysqli->query("SELECT * FROM utilisateurs WHERE login = '$login'");

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();

        // Vérifier le mot de passe
        if (password_verify($password, $user['password'])) {

            $_SESSION['id'] = $user['id'];
            $_SESSION['login'] = $user['login'];

            if ($user['role'] === 'admin') {
                header('Location: admin.php');
            } else {
                header('Location: profil.php');
            }
            exit();
        }
    }

    $error = "Login ou mot de passe incorrect";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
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

    <h1>Se connecter</h1>

    <?php if (isset($error)): ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="post">
        <p>
            <label>Login:</label>
            <input type="text" name="login" required>
        </p>
        <p>
            <label>Mot de passe:</label>
            <input type="password" name="password" required>
        </p>
        <button type="submit">Se connecter</button>
    </form>

     <!-- Footer-->
        <footer>
            <p>&copy; Foot2Foot. Tous droits réservés.</p>
        </footer>
</body>

</html>