<?php
$hostname = "localhost"; // Adresse du serveur Mysql
$username = "root"; // Nom d'utilisateur
$password = ""; //Mot de passe Mysql
$database = "bd_epp_2024"; // Nom de la base de données

//connexion de la base de données
$connexion = mysqli_connect($hostname, $username, $password, $database);

// verification de la connexion
if (!$connexion) {
    die("Erreur de connexion : " . mysqli_connect_error());
}

// Définir le charset UTF-8
mysqli_set_charset($connexion, "utf8");
?>