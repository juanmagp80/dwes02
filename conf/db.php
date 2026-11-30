<?php
/*
 * Script de configuración de la conexión a la base de datos usando PDO
 * 
 * En este archivo SOLO se definen constantes. No añadas funciones ni ningún
 * otro código PHP.
 */

// Parámetros de conexión

define('DB_HOSTNAME', 'localhost');
define('DB_PORT', 3306);
define('DB_USER', 'root');
define('DB_PASSWORD', '');
define('DB_SCHEMA', 'residencia');

// Construcción del DSN (Data Source Name)
define('DB_DSN', 'mysql:host=' . DB_HOSTNAME . ';port=' . DB_PORT . ';dbname=' . DB_SCHEMA . ';charset=utf8mb4');
