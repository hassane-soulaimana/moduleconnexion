<?php
// Informations de connexion
$host = 'localhost';
$username = 'root';
$password =  '';
$database = 'moduleconnexion';

// Connexion à MySQLi
$mysqli = new mysqli($host, $username, $password, $database);

// Vérification de la connexion
if ($mysqli->connect_error) {
    die('Erreur de connexion à la base de données : ' . $mysqli->connect_error);
}

// Optionnel : définir le charset pour éviter les problèmes d'encodage
$mysqli->set_charset("utf8mb4");

