<?php
session_start();
require 'db.php';
// On récupère notre connexion $dbco

// Si le badge 'prenom' n'existe pas, on dégage !
if (!isset($_SESSION['prenom'])) {
    header("Location: login.php");
    exit();
}

// 1. On prépare la requête pour récupérer tout le monde
$requete = $dbco->prepare("SELECT nom, prenom, email, age, date_creation FROM utilisateurs");
$requete->execute();

// 2. On récupère tous les résultats dans un tableau
$utilisateurs = $requete->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html>

<head>
    <title>Liste des inscrits</title>
    <style>
        table {
            border-collapse: collapse;
            width: 80%;
            margin: 20px auto;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #28a745;
            color: white;
        }
    </style>
</head>

<body>
    <h1 style="text-align:center;">Membres inscrits</h1>

    <table>
        <tr>
            <th>Prénom</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Âge</th>
            <th>Inscrit le</th>
        </tr>

        <?php foreach ($utilisateurs as $user): ?>
            <tr>
                <td><?php echo htmlspecialchars($user['prenom']); ?></td>
                <td><?php echo htmlspecialchars($user['nom']); ?></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
                <td><?php echo $user['age']; ?></td>
                <td><?php echo $user['date_creation']; ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>

</html>