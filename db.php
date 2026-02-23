<?php
$host = 'localhost';
$dbname = 'formulaire';
$user = 'root';
$pass = ''; // Vide si tu es sur XAMPP/WAMP (Windows)

try {
    $dbco = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $dbco->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Échec de connexion : " . $e->getMessage());
}
