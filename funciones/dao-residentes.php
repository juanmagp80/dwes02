<?php
/**
 * Obtiene todas las visitas, pudiendo filtrarlas por fecha de inicio y fecha de fin.
 *
 * @param PDO $pdo Conexión con la base de datos.
 * @param string|null $fecha_inicio Fecha inicial para filtrar las visitas.
 * @param string|null $fecha_fin Fecha final para filtrar las visitas.
 * @return array|int Devuelve un array con las visitas o -1 si se produce un error.
 */
function obtenerVisitasJGP(PDO $pdo, ?string $fecha_inicio = null, ?string $fecha_fin = null): array|int
{
    try {
        $sql = 'SELECT v.id as id, r.id as rid, r.nombre as nombre, r.apellidos as apellidos, solicitante, fecha,
    TIME_FORMAT(inicio, "%H:%i") as inicio, TIME_FORMAT(fin, "%H:%i") fin, observaciones
FROM visitas as v left join residentes as r on v.residente_id=r.id
WHERE (:fecha_inicio is NULL OR fecha>=:fecha_inicio)
    AND (:fecha_fin is NULL OR fecha<=:fecha_fin)';
        $sentencia = $pdo->prepare($sql);
        $sentencia->execute([':fecha_inicio' => $fecha_inicio, ':fecha_fin' => $fecha_fin]);
        $visitas = $sentencia->fetchAll(PDO::FETCH_ASSOC);
        return $visitas;
    } catch (PDOException $e) {
        return -1;
    }
}
/**
 * Obtiene todos los residentes de la base de datos.
 *
 * @param PDO $pdo Conexión con la base de datos.
 * @return array|int Devuelve un array con los residentes o -1 si se produce un error.
 */
function obtenerResidentesJGP(PDO $pdo): array|int
{
    try {
        $sql = 'SELECT id, nombre, apellidos FROM residentes';
        $sentencia = $pdo->prepare($sql);
        $sentencia->execute();
        $residentes = $sentencia->fetchAll(PDO::FETCH_ASSOC);
        return $residentes;
    } catch (PDOException $e) {
        return -1;
    }
}
/**
 * Comprueba si existe un residente en la base de datos.
 *
 * @param PDO $pdo Conexión con la base de datos.
 * @param int $residente Identificador del residente.
 * @return bool|int Devuelve true si existe, false si no existe o -1 si se produce un error.
 */
function esResidenteExistenteJGP(PDO $pdo, int $residente): bool|int
{
    try {
        $sql = 'SELECT id FROM residentes WHERE id = ?';
        $sentencia = $pdo->prepare($sql);
        $sentencia->execute([$residente]);
        $resultado = $sentencia->fetch();
        if ($resultado !== false) {
            return true;
        } else {
            return false;
        }
    } catch (PDOException $e) {
        return -1;
    }
}
/**
 * Inserta una nueva visita en la base de datos.
 *
 * @param PDO $pdo Conexión con la base de datos.
 * @param int $residente Identificador del residente.
 * @param array $datosVisita Datos correspondientes a la visita.
 * @return int Devuelve el identificador de la visita insertada, -1 si ocurre un error o -2 si existe un registro duplicado.
 */
function insertarVisitaJGP(PDO $pdo, int $residente, array $datosVisita): int
{
    try {
        $sql = 'INSERT INTO visitas (residente_id, solicitante, fecha, inicio, fin, observaciones) VALUES (?, ?, ?, ?, ?, ?)';
        $sentencia = $pdo->prepare($sql);
        $sentencia->execute([
            $residente,
            $datosVisita['solicitante'],
            $datosVisita['fecha'],
            $datosVisita['inicio'],
            $datosVisita['fin'],
            $datosVisita['observaciones']
        ]);
        return (int) $pdo->lastInsertId();
    } catch (PDOException $e) {
        if (isset($e->errorInfo[1]) && (int) $e->errorInfo[1] === 1062) {
            return -2;
        } else {
            return -1;
        }
    }
}
/**
 * Obtiene los datos de una visita concreta de la base de datos.
 *
 * @param PDO $pdo Conexión con la base de datos.
 * @param int $id_visita Identificador de la visita que se desea recuperar.
 * @return array|int Devuelve un array con los datos de la visita, 0 si no existe o -1 si se produce un error.
 */
function obtenerVisitaJGP(PDO $pdo, int $id_visita): array|int
{
    try {
        $sql = 'SELECT v.id as id, r.id as rid, r.nombre as nombre, r.apellidos as apellidos, solicitante, fecha,
    TIME_FORMAT(inicio, "%H:%i") as inicio, TIME_FORMAT(fin, "%H:%i") fin, observaciones
FROM visitas as v left join residentes as r on v.residente_id=r.id
WHERE (v.id = :id_visita)';

        $sentencia = $pdo->prepare($sql);
        $sentencia->execute([':id_visita' => $id_visita]);
        $visita = $sentencia->fetch(PDO::FETCH_ASSOC);
        if ($visita === false) {
            return 0;
        } else {
            return $visita;
        }
    } catch (PDOException $e) {
        return -1;
    }
}
/**
 * Comprueba si existe una visita en la base de datos.
 *
 * @param PDO $pdo Conexión con la base de datos.
 * @param int $visita Identificador de la visita.
 * @return bool|int Devuelve true si existe, false si no existe o -1 si se produce un error.
 */
function esVisitaExistenteJGP(PDO $pdo, int $visita): bool|int
{
    try {
        $sql = 'SELECT id FROM visitas WHERE id = ?';
        $sentencia = $pdo->prepare($sql);
        $sentencia->execute([$visita]);
        $resultado = $sentencia->fetch();
        if ($resultado !== false) {
            return true;
        } else {
            return false;
        }
    } catch (PDOException $e) {
        return -1;
    }
}
/**
 * Modifica la hora de inicio, la hora de fin y las observaciones de una visita.
 *
 * @param PDO $pdo Conexión con la base de datos.
 * @param int $idVisita Identificador de la visita que se desea modificar.
 * @param string $inicio Nueva hora de inicio.
 * @param string $fin Nueva hora de fin.
 * @param string $observaciones Nuevas observaciones de la visita.
 * @return int Número de registros modificados o -1 si se produce un error.
 */
function modificarVisitaJGP(PDO $pdo, int $idVisita, string $inicio, string $fin, string $observaciones): int
{
    try {
        $sql = 'UPDATE visitas
        SET inicio = ?, fin = ?, observaciones = ?
        WHERE id = ?';
        $sentencia = $pdo->prepare($sql);
        $sentencia->execute([$inicio, $fin, $observaciones, $idVisita]);
        return $sentencia->rowCount();
    } catch (PDOException $e) {
        return -1;
    }
}
/**
 * Elimina una visita de la base de datos.
 *
 * @param PDO $pdo Conexión con la base de datos.
 * @param int $idVisita Identificador de la visita que se desea eliminar.
 * @return int Número de registros eliminados o -1 si se produce un error.
 */
function eliminarVisitaJGP(PDO $pdo, int $idVisita): int
{
    try {
        $sql = 'DELETE FROM visitas WHERE id = ?';
        $sentencia = $pdo->prepare($sql);
        $sentencia->execute([$idVisita]);
        return $sentencia->rowCount();
    } catch (PDOException $e) {
        return -1;
    }
}