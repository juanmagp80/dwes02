<?php
/*
 * Incluimos los archivos necesarios para conectarnos a la base de datos,
 * utilizar las funciones del DAO y realizar las validaciones.
 */
require_once __DIR__ . '/funciones/connect-db.php';
require_once __DIR__ . '/funciones/dao-residentes.php';
require_once __DIR__ . '/funciones/validaciones.php';
// Nos conectamos a la base de datos.
$pdo = conectarJGP();
// Comprobamos si hemos podido establecer la conexión.
if ($pdo === false) {
    echo ('No se ha podido conectar con la base de datos');
    exit;
}
// Recogemos las fechas de inicio y fin enviadas mediante POST.
$inicioRecibido = filter_input(INPUT_POST, 'fecha_inicio');
$finRecibido = filter_input(INPUT_POST, 'fecha_fin');
// Inicializamos las variables que vamos a utilizar para guardar los errores y las fechas.
$errores = [];
$inicioAplicado = null;
/*
 * Comprobamos si hemos recibido una fecha de inicio.
 * Si tiene un formato correcto, la utilizamos como filtro.
 * Si no es válida, guardamos el error correspondiente.
 */
if (is_string($inicioRecibido) && $inicioRecibido !== '') {
    $errorInicio = tieneFormatoFechaJGP($inicioRecibido);
    if ($errorInicio === null) {
        $inicioAplicado = $inicioRecibido;
    } else {
        $errores[] = 'Fecha de inicio: ' . $errorInicio;
    }
}
// Inicializamos la fecha de fin.
$finAplicado = null;
/*
 * Comprobamos si hemos recibido una fecha de fin.
 * Si tiene un formato correcto, la utilizamos como filtro.
 * En caso contrario, guardamos el error correspondiente.
 */
if (is_string($finRecibido) && $finRecibido !== '') {
    $errorFin = tieneFormatoFechaJGP($finRecibido);
    if ($errorFin === null) {
        $finAplicado = $finRecibido;
    } else {
        $errores[] = 'Fecha de fin: ' . $errorFin;
    }
}
// Inicializamos el array donde guardamos los avisos.
$avisos = [];
/*
 * Comprobamos que la fecha de fin no sea anterior a la fecha de inicio.
 * Si ocurre, mostramos un aviso y dejamos de aplicar el filtro de fecha de fin.
 */
if ($inicioAplicado !== null && $finAplicado !== null && $finAplicado < $inicioAplicado) {
    $avisos[] = 'Se ignora la fecha de fin porque es anterior a la fecha de inicio';
    $finAplicado = null;
}
// Recuperamos las visitas de la base de datos aplicando los filtros de fechas.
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
    <!-- Añadimos los enlaces para quitar el filtro, registrar visitas y consultar el ejercicio 5. -->
    <a id="enlace_quitar_filtro" href="index.php">Quitar el filtro</a> |
    <a id="enlace_insertar" href="insertar/mostrar-form-insertar-visita.php">Registrar una nueva visita</a> |
    <a id="enlace_ejercicio5" href="ejercicio5.html">Respuestas del ejercicio 5</a>

    <h2>Filtrar las visitas por fechas</h2>
    <!-- Creamos el formulario para filtrar las visitas por fecha. -->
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
        <!-- Mostramos los errores que se hayan producido al aplicar el filtro. -->
        <h3>No se ha podido aplicar el filtro</h3>

        <ul id="errores">
            <?php foreach ($errores as $error): ?>

                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>

        </ul>

    <?php endif; ?>

    <?php if ($avisos !== []): ?>
        <!-- Mostramos los avisos relacionados con las fechas introducidas. -->
        <h3>¡Atención!</h3>

        <ul id="avisos">
            <?php foreach ($avisos as $aviso): ?>

                <li><?= htmlspecialchars($aviso) ?></li>
            <?php endforeach; ?>

        </ul>

    <?php endif; ?>
    <?php if ($errores === []): ?>
        <!-- Mostramos el rango de fechas que estamos utilizando para consultar las visitas. -->
        <h2 id="rango">Se muestran las visitas desde <span id="rango_desde"><?= htmlspecialchars($inicioAplicado ?? 'cualquier día') ?></span> hasta <span id="rango_hasta"><?= htmlspecialchars($finAplicado ?? 'cualquier día') ?></span></h2>
    <?php endif; ?>

    <?php
    // Comprobamos si se ha producido un error al recuperar las visitas.
    if ($visitas === -1): ?>
        <p id="error_visitas">No se han podido cargar las visitas</p>
    <?php endif; ?>
    <?php
    if ($visitas === []): ?>
        // Comprobamos si la consulta no ha devuelto ninguna visita.
        <p id="sin_visitas">No existen visitas</p>
    <?php endif; ?>
    <?php
    /*
     * Si hemos recuperado visitas correctamente y el resultado no está vacío,
     * mostramos los datos en una tabla.
     */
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
                        <!-- Mostramos los datos de cada visita recuperada. -->
                        <td><?= htmlspecialchars($visita['nombre']) ?> <?= htmlspecialchars($visita['apellidos']) ?> </td>
                        <td><?= htmlspecialchars($visita['solicitante']) ?></td>

                        <td><?= htmlspecialchars($visita['fecha']) ?></td>
                        <td><?= htmlspecialchars($visita['inicio']) ?></td>
                        <td><?= htmlspecialchars($visita['fin']) ?></td>
                        <?php
                        // Si no hay observaciones, mostramos un texto indicando que están vacías.
                        if ($visita['observaciones'] === ''): ?>
                            <td><?= htmlspecialchars('Sin Observaciones') ?></td>
                        <?php else : ?>

                            <td><?= htmlspecialchars($visita['observaciones']) ?></td>
                        <?php endif; ?>


                        <td>
                            <!-- Creamos un formulario para modificar la visita seleccionada. -->
                            <form class="form_modificar" action="modificar/mostrar-form-modificar-visita.php" method="post">
                                <input type="hidden" name="id" value="<?= htmlspecialchars($visita['id']) ?>">
                                <button type="submit">Modificar</button>
                            </form>
                            <!-- Creamos otro formulario para iniciar el proceso de eliminación. -->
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