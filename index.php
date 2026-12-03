<?php
require_once __DIR__ . '/funciones/connect-db.php';
require_once __DIR__ . '/funciones/dao-residentes.php';
require_once __DIR__ . '/funciones/validaciones.php';
$pdo = conectarJGP();
if ($pdo === false) {
    echo ('No se ha podido conectar con la base de datos');
    exit;
}
$inicioRecibido = filter_input(INPUT_POST, 'fecha_inicio');
$finRecibido = filter_input(INPUT_POST, 'fecha_fin');
$errores = [];
$inicioAplicado = null;

if (is_string($inicioRecibido) && $inicioRecibido !== '') {
    $errorInicio = tieneFormatoFechaJGP($inicioRecibido);
    if ($errorInicio === null) {
        $inicioAplicado = $inicioRecibido;
    } else {
        $errores[] = 'Fecha de inicio: ' . $errorInicio;
    }
}
$finAplicado = null;
if (is_string($finRecibido) && $finRecibido !== '') {
    $errorFin = tieneFormatoFechaJGP($finRecibido);
    if ($errorFin === null) {
        $finAplicado = $finRecibido;
    } else {
        $errores[] = 'Fecha de fin: ' . $errorFin;
    }
}
$avisos = [];
if ($inicioAplicado !== null && $finAplicado !== null && $finAplicado < $inicioAplicado) {
    $avisos[] = 'Se ignora la fecha de fin porque es anterior a la fecha de inicio';
    $finAplicado = null;
}
$visitas = obtenerVisitasJGP($pdo, $inicioAplicado, $finAplicado);
?>



<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visitas de la residencia - Tarea unidad 2</title>
</head>

<body>
    <h1>Visitas de la residencia</h1>

    <a id="enlace_quitar_filtro" href="index.php">Quitar el filtro</a> |
    <a id="enlace_insertar" href="insertar/mostrar-form-insertar-visita.php">Registrar una nueva visita</a> |
    <a id="enlace_ejercicio5" href="ejercicio5.html">Respuestas del ejercicio 5</a>

    <h2>Filtrar las visitas por fechas</h2>
    <form id="form_filtro" action="index.php" method="post">
        <p>
            <label for="fecha_inicio">Desde el día (aaaa-mm-dd):</label>
            <input type="text" id="fecha_inicio" name="fecha_inicio" size="12" value="<?= htmlspecialchars($inicioAplicado ?? '') ?>">
            <label for="fecha_fin">Hasta el día (aaaa-mm-dd):</label>
            <input type="text" id="fecha_fin" name="fecha_fin" size="12" value="<?= htmlspecialchars($finAplicado ?? '') ?>">
            <button type="submit" id="boton_filtrar">Filtrar</button>
        </p>
    </form>
    <?php if ($errores !== []): ?>
        <h3>No se ha podido aplicar el filtro</h3>

        <ul id="errores">
            <?php foreach ($errores as $error): ?>

                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>

        </ul>

    <?php endif; ?>

    <?php if ($avisos !== []): ?>
        <h3>¡Atención!</h3>

        <ul id="avisos">
            <?php foreach ($avisos as $aviso): ?>

                <li><?= htmlspecialchars($aviso) ?></li>
            <?php endforeach; ?>

        </ul>

    <?php endif; ?>
    <?php if ($errores === []): ?>
        <h2 id="rango">Se muestran las visitas desde <span id="rango_desde"><?= htmlspecialchars($inicioAplicado ?? 'cualquier día') ?></span> hasta <span id="rango_hasta"><?= htmlspecialchars($finAplicado ?? 'cualquier día') ?></span></h2>
    <?php endif; ?>

    <?php
    if ($visitas === -1): ?>
        <p id="error_visitas">No se han podido cargar las visitas</p>
    <?php endif; ?>
    <?php
    if ($visitas === []): ?>
        <p id="sin_visitas">No existen visitas</p>
    <?php endif; ?>
    <?php
    if ($visitas !== -1 && $visitas !== []): ?>

        <table id="tabla_visitas" border="1">
            <thead>
                <tr>
                    <th id="th_residente">Residente</th>
                    <th id="th_solicitante">Solicitante</th>
                    <th id="th_fecha">Fecha</th>
                    <th id="th_inicio">Inicio</th>
                    <th id="th_fin">Fin</th>
                    <th id="th_observaciones">Observaciones</th>
                    <th id="th_acciones">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($visitas as $visita): ?>
                    <tr>
                        <td><?= htmlspecialchars($visita['nombre']) ?> <?= htmlspecialchars($visita['apellidos']) ?> </td>
                        <td><?= htmlspecialchars($visita['solicitante']) ?></td>

                        <td><?= htmlspecialchars($visita['fecha']) ?></td>
                        <td><?= htmlspecialchars($visita['inicio']) ?></td>
                        <td><?= htmlspecialchars($visita['fin']) ?></td>
                        <?php
                        if ($visita['observaciones'] === ''): ?>
                            <td><?= htmlspecialchars('Sin Observaciones') ?></td>
                        <?php else : ?>

                            <td><?= htmlspecialchars($visita['observaciones']) ?></td>
                        <?php endif; ?>


                        <td>
                            <form class="form_modificar" action="modificar/mostrar-form-modificar-visita.php" method="post">
                                <input type="hidden" name="id" value="<?= htmlspecialchars($visita['id']) ?>">
                                <button type="submit">Modificar</button>
                            </form>
                            <form class="form_eliminar" action="eliminar/confirma-eliminar-visita.php" method="post">
                                <input type="hidden" name="id" value="<?= htmlspecialchars($visita['id']) ?>">
                                <button type="submit">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php endif; ?>

    <hr>
    <footer id="autor">Juan Manuel Garrido Portillo</footer>
</body>

</html>