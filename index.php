<?php
// Ouvrir la ssession avant l'utilisation
session_start();
// Initialisation des variables pour stocker les messages de succès et echec
$message_succès = "";
$message_erreur = "";
// Message de succès après création 
if (isset($_SESSION['flash'])) {
    $message_succès = $_SESSION['flash'];
    unset($_SESSION['flash']);
}
// Initialisation des variables après creation
$nom = $prenom = $email = $age = "";

// Nettoyer les valeurs et les recupérer 

if (isset($_POST['submit'])) {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $age = trim($_POST['age']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];

    // Verifier aucun champs n'est vide 

    if (empty($nom) || empty($prenom) || empty($age) || empty($email) || empty($password) || empty($password_confirm)) {
        $message_erreur = "Tous les champs sont obligatoires";
        // Verifier les formats de saisir 
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message_erreur = "L'email n'est pas valide";
    } elseif (!is_numeric($age) || $age < 0) {
        $message_erreur = "L'âge doit être un nombre positif";
    } elseif (strlen($password) < 8 || !preg_match('/[^A-Za-z0-9]/', $password)) {
        $message_erreur = "Mot de passe faible";
    } elseif ($password !== $password_confirm) {
        $message_erreur = "Correspond pas";
    } elseif (
        !preg_match('/^[A-Z][a-zà-ÿ]+$/', $nom)
        || !preg_match('/^[A-Z][a-zà-ÿ]+$/', $prenom)
    ) {
        $message_erreur = "Invalide";
    } else {
        // 1. On hache le mot de passe
        $passwordhash = password_hash($password, PASSWORD_DEFAULT);

        // 2. On appelle la connexion à la base
        require 'db.php';

        try {
            // 3. On prépare l'insertion
            $sql = "INSERT INTO utilisateurs (nom, prenom, age, email, password) VALUES (?, ?, ?, ?, ?)";
            $stmt = $dbco->prepare($sql);

            // 4. On envoie les données
            $stmt->execute([$nom, $prenom, $age, $email, $passwordhash]);

            // 5. On prépare la session et on redirige
            $_SESSION['prenom'] = $prenom;
            $_SESSION['flash'] = "Compte créé avec succès !";
            header("Location: accueil.php");
            exit();
        } catch (PDOException $e) {
            // Si l'email existe déjà (à cause du UNIQUE), PDO lancera une erreur
            $message_erreur = "Cet email est déjà enregistré.";
        }
    }
}
?>



















<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<style>
    body {

        font-family: Arial, sans-serif;
        background-color: #f0f0f0;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    form {
        background-color: #fff;
        padding: 40px;
        border-radius: 5px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        width: 300px;
    }

    label {
        display: block;
        margin-bottom: 5px;
    }

    input {
        width: 100%;
        padding: 8px;
        margin-bottom: 10px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }

    button {
        width: 100%;
        padding: 10px;
        background-color: #28a745;
        color: white;
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }

    button:hover {
        background-color: #218838;
    }
</style>

<body>
    <form action="" method="post" autocomplete="off">
        <?php if ($message_succès): ?>
            <p style="color: green;"><?php echo $message_succès; ?></p>
        <?php endif; ?>
        <?php if ($message_erreur): ?>
            <p style="color: red;"><?php echo $message_erreur; ?></p>
        <?php endif; ?>
        <label for="nom">NOM</label>
        <input type="text" name="nom" placeholder="Ex : Bamba" value="<?php echo htmlspecialchars($nom); ?>">
        <label for="prenom">PRENOM</label>
        <input type="text" name="prenom" placeholder="Ex : Alassane" value="<?php echo htmlspecialchars($prenom); ?>">
        <label for="age">AGE</label>
        <input type="number" name="age" placeholder="Ex : 15" value="<?php echo htmlspecialchars($age); ?>">
        <label for="email">EMAIL</label>
        <input type="email" name="email" placeholder="Ex : nameexample@gmail.com" value="<?php echo htmlspecialchars($email); ?>">
        <label for="password">MOT DE PASSE</label>
        <input type="password" name="password" autocomplete="new-password">
        <label for="password">CONFIRMER MOT DE PASSE</label>
        <input type="password" name="password_confirm" autocomplete="new-password">
        <button type="submit" name="submit">S'INSCRIRE</button>






    </form>

</body>

</html>