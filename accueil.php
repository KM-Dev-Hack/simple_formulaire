<?php
session_start();

// Sécurité : si l'utilisateur n'est pas passé par le formulaire, on le renvoie à l'inscription
if (!isset($_SESSION['prenom'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Espace Membre</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f6;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .welcome-card {
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        h1 {
            color: #28a745;
        }

        .logout-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #dc3545;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .logout-btn:hover {
            background-color: #c82333;
        }
    </style>
</head>

<body>

    <div class="welcome-card">
        <h1>Bienvenue, <?php echo htmlspecialchars($_SESSION['prenom']); ?> ! 👋</h1>
        <p>Tu es maintenant connecté en toute sécurité. <strong>formulaire</strong>.</p>

        <a href="deconnexion.php" class="logout-btn">Se déconnecter</a>
    </div>

</body>

</html>