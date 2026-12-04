<?php
require_once __DIR__ . '/../funciones/dao-residentes.php';
require_once __DIR__ . '/../funciones/connect-db.php';
require_once __DIR__ . '/../funciones/validaciones.php';
$pdo = conectarJGP();
$errores = [];

if ($pdo === false) {
    $errores[] = 'No se ha podido conectar con la base de datos';
} else {
    $id = filter_input(INPUT_POST, 'id');
    if ($id === null || $id === '') {
        $errores[] = 'No se ha recibido ningun identificador';
    } else {
        $id = filter_var($id, FILTER_VALIDATE_INT);
        if ($id === false) {
            $errores[] = 'El identificador no es un entero válido';
        } else {
            $visitaExiste = esVisitaExistenteJGP($pdo, $id);
            if ($visitaExiste  === false) {
                $errores[] = 'La visita no existe';
            } elseif ($visitaExiste === -1) {
                $errores[] = 'No se ha podido comprobar la visita';
            } else {
                $visita = obtenerVisitaJGP($pdo, $id);
                if ($visita === -1) {
                    $errores[] = 'No se han podido recuperar los datos de la visita';
                } elseif ($visita === 0) {
                    $errores[] = 'No existe ninguna visita con ese identificador';
                } else {
                    $solicitante = $visita['solicitante'];
                    $fecha = $visita['fecha'];
                    $inicio = $visita['inicio'];
                    $residente = $visita['apellidos'] . ', ' . $visita['nombre'];
                    $fin = $visita['fin'];
                    $observaciones = $visita['observaciones'];
                }
            }
        }
    }
}
?>





<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modificar una visita - Tarea unidad 2</title>
</head>

<body>
    <h1>Modificar una visita</h1>

    <a id="enlace_listado" href="../index.php">Ver las visitas</a>
    <?php if ($errores !== []): ?>
        <h2>No se puede modificar la visita</h2>
        <ul id="errores">
            <?php foreach ($errores as $error) : ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <?php if ($errores === []) : ?>
        <div id="datos_visita">
            <p><strong>Residente:</strong> <span id="dato_residente"><?= htmlspecialchars($residente) ?></span></p>
            <p><strong>Solicitante:</strong> <span id="dato_solicitante"><?= htmlspecialchars($solicitante) ?></span></p>
            <p><strong>Fecha:</strong> <span id="dato_fecha"><?= htmlspecialchars($fecha) ?></span></p>
        </div>

        <form id="form_modificar" action="accion-modificar-visita.php" method="post">
            <input type="hidden" id="id_visita" name="id" value="<?= htmlspecialchars($id) ?>">

            <p>
                <label for="inicio">Hora de entrada (hh:mm):</label><br>
                <input type="text" id="inicio" name="inicio" size="6" value="<?= htmlspecialchars($inicio) ?>">
            </p>

            <p>
                <label for="fin">Hora de salida (hh:mm):</label><br>
                <input type="text" id="fin" name="fin" size="6" value="<?= htmlspecialchars($fin) ?>">
            </p>

            <p>
                <label for="observaciones">Observaciones (opcional):</label><br>
                <textarea id="observaciones" name="observaciones" rows="3" cols="60"><?= htmlspecialchars($observaciones) ?></textarea>
            </p>

            <p><button type="submit" id="boton_modificar">Guardar los cambios</button></p>
        </form>
    <?php endif; ?>

    <hr>
    <footer id="autor">Juan Manuel Garrido Portillo</footer>
</body>

</html>