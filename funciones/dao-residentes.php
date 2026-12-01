<?php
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
