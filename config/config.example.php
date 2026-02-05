<?php

/**
 * Configuration Database - EXAMPLE
 * 
 * Copiez ce fichier vers config.php et modifiez les valeurs
 * selon votre environnement de développement.
 * 
 * COMMANDE: cp config.example.php config.php
 */

// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'votre_base_de_donnees');
define('DB_USER', 'votre_utilisateur');
define('DB_PASS', 'votre_mot_de_passe');

// Configuration du fuseau horaire
date_default_timezone_set('Africa/Casablanca');

// Configuration de l'environnement
define('ENV', 'development'); // development ou production
define('DEBUG', true); // true pour afficher les erreurs

// Configuration de l'application
define('APP_NAME', 'LabApp');
define('APP_URL', 'http://localhost');
