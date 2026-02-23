<?php
session_start();
require 'db.php'; // Ta connexion $dbco

$message = "";

if (isset($_POST['valider'])) {
    $email = htmlspecialchars($_POST['email']);
    $password = $_POST['password'];

    // 1. On cherche l'utilisateur par son email
    $requete = $dbco->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $requete->execute([$email]);
    $user = $requete->fetch(); // On récupère une seule ligne

    // 2. On vérifie si l'utilisateur existe ET si le mot de passe est bon
    if ($user && password_verify($password, $user['password'])) {
        // Succès ! On stocke ses infos en session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['prenom'] = $user['prenom'];

        // On le redirige vers l'accueil
        header("Location: accueil.php");
        exit();
    } else {
        $message = "Email ou mot de passe incorrect.";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Connexion</title>
    <style>
        body {
            font-family: sans-serif;
            display: flex;
            justify-content: center;
            padding-top: 50px;
            background: #f4f4f4;
        }

        form {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 300px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #28a745;
            color: white;
            border: none;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <form method="POST">
        <h2>Connexion</h2>
        <?php if ($message) echo "<p style='color:red'>$message</p>"; ?>

        <input type="email" name="email" placeholder="Votre Email" required>
        <input type="password" name="password" placeholder="Mot de passe" required>
        <button type="submit" name="valider">Se connecter</button>
        <p><a href="index.php">Créer un compte</a></p>
    </form>
</body>

</html>