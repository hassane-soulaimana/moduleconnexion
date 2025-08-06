<?php
session_start();
require_once 'serveur.php';

if (!isset($_SESSION['id'])) {
    header('Location: connexion.php');
    exit();
}

$id = $_SESSION['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération des données
    $login = $mysqli->real_escape_string($_POST['login']);
    $prenom = $mysqli->real_escape_string($_POST['prenom']);
    $nom = $mysqli->real_escape_string($_POST['nom']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Mot de passe
    $password_update = '';
    if (!empty($password)) {
        if ($password !== $confirm_password) {
            $error = "Les mots de passe ne correspondent pas";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $password_update = ", password = '$hashed_password'";
        }
    }

    if (empty($error)) {
        $query = "UPDATE utilisateurs SET 
                 login = '$login', 
                 prenom = '$prenom', 
                 nom = '$nom'
                 $password_update
                 WHERE id = $id";

        if ($mysqli->query($query)) {
            $_SESSION['login'] = $login;
            $_SESSION['prenom'] = $prenom;
            $_SESSION['nom'] = $nom;
            $message = "Profil mis à jour avec succès !";
        } else {
            $error = "Erreur lors de la mise à jour : " . $mysqli->error;
        }
    }
}

// Requete
$result = $mysqli->query("SELECT * FROM utilisateurs WHERE id = $id");
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil</title>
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


    <h1>Modifier mon profil</h1>

    <?php if (!empty($message)): ?>
        <p class="success"><?= $message ?></p>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Login:</label>
            <input type="text" name="login" value="<?= htmlspecialchars($user['login']) ?>" required>
        </div>
        <div class="form-group">
            <label>Prénom:</label>
            <input type="text" name="prenom" value="<?= htmlspecialchars($user['prenom']) ?>" required>
        </div>
        <div class="form-group">
            <label>Nom:</label>
            <input type="text" name="nom" value="<?= htmlspecialchars($user['nom']) ?>" required>
        </div>
        <div class="form-group">
            <label>Nouveau mot de passe (laisser vide pour ne pas changer):</label>
            <input type="text" name="password">
        </div>
        <div class="form-group">
            <label>Confirmer le nouveau mot de passe:</label>
            <input type="text" name="confirm_password">
        </div>
        <button type="submit">Enregistrer</button>
    </form>
<br>
<br>
     <!-- Footer-->
        <footer>
            <p>&copy; Foot2Foot. Tous droits réservés.</p>
        </footer>
</body>

</html>