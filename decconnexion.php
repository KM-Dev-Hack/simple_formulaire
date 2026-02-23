<?php
session_start();
session_destroy(); // Détruit toutes les données de la session
header("Location: index.php"); // Redirige vers l'inscription
exit();
