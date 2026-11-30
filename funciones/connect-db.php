<?php
require_once __DIR__ . '/../conf/db.php';

function conectarJGP(): PDO|false
{
    try {
        $conexion = new PDO(DB_DSN, DB_USER, DB_PASSWORD);
        $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conexion;
    } catch (PDOException $e) {
        return false;
    }
}
