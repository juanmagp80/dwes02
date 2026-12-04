<?php
require_once __DIR__ . '/../conf/db.php';
/**
 * Establece una conexión con la base de datos.
 *
 * @return PDO|false Devuelve el objeto PDO si la conexión se realiza correctamente o false si se produce un error.
 */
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
