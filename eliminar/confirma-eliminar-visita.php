<?php
// Incluimos los archivos necesarios para trabajar con la base de datos.
require_once __DIR__ . '/../funciones/dao-residentes.php';
require_once __DIR__ . '/../funciones/connect-db.php';

// Si no tenemos un array de errores, lo inicializamos vacío.
if (!isset($errores)) {
    $errores = [];
}

// Si todavía no tenemos conexión, intentamos conectarnos a la base de datos.
if (!isset($pdo)) {
    $pdo = conectarJGP();
}

// Inicializamos las variables para controlar si el ID y la visita son válidos.
$idValido = false;
$visitaValida = false;

// Comprobamos si se ha podido conectar con la base de datos.
if ($pdo === false) {
    $errores[] = 'No se ha podido conectar con la base de datos';
}

// Si no tenemos el ID, lo recogemos del formulario mediante POST.
if (!isset($id)) {
    $id = filter_input(INPUT_POST, 'id');
}

// Comprobamos que se haya recibido un identificador.
if ($id === '' || $id === null) {
    $errores[] = 'No se ha seleccionado ningún id de visita';
} else {
    // Comprobamos que el identificador sea un número entero válido.
    $id = filter_var($id, FILTER_VALIDATE_INT);

    if ($id === false) {
        $errores[] = 'El identificador no es un entero válido';
    } else {
        $idValido = true;
    }
}

// Si la conexión y el identificador son correctos, buscamos la visita.
if ($pdo !== false && $idValido === true) {
    $visita = obtenerVisitaJGP($pdo, $id);
    // Comprobamos si ha ocurrido algún error al recuperar la visita.
    if ($visita === -1) {
        $errores[] = 'No se han podido recuperar los datos de la visita';
    } elseif ($visita === 0) {
        $errores[] = 'La visita no existe';
    } else {
        // Guardamos los datos de la visita para mostrarlos en pantalla.
        $residente = $visita['apellidos'] . ', ' . $visita['nombre'];
        $solicitante = $visita['solicitante'];
        $fecha = $visita['fecha'];
        $inicio = $visita['inicio'];
        $fin = $visita['fin'];
        $observaciones = $visita['observaciones'];
        // Indicamos que hemos encontrado correctamente la visita.
        $visitaValida = true;
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar una visita - Tarea unidad 2</title>
</head>

<body>
    <h1>Eliminar una visita</h1>
    <!-- Enlace para volver al listado de visitas. -->
    <a id="enlace_listado" href="../index.php">Ver las visitas</a>
    <?php if ($errores !== []): ?>
        <!-- Mostramos los errores que hayan ocurrido. -->
        <h2>No se puede eliminar la visita</h2>
        <ul id="errores">
            <?php foreach ($errores as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <?php if ($visitaValida === true): ?>
        <!-- Mostramos los datos de la visita antes de eliminarla. -->
        <div id="datos_visita">
            <p><strong>Residente:</strong> <span id="dato_residente"><?= htmlspecialchars($residente) ?></span></p>
            <p><strong>Solicitante:</strong> <span id="dato_solicitante"><?= htmlspecialchars($solicitante) ?></span></p>
            <p><strong>Fecha:</strong> <span id="dato_fecha"><?= htmlspecialchars($fecha) ?></span></p>
            <p><strong>Hora de entrada:</strong> <span id="dato_inicio"><?= htmlspecialchars($inicio) ?></span></p>
            <p><strong>Hora de salida:</strong> <span id="dato_fin"><?= htmlspecialchars($fin) ?></span></p>
            <p><strong>Observaciones:</strong> <span id="dato_observaciones"><?= htmlspecialchars($observaciones) ?></span></p>
        </div>
        <!-- Formulario para confirmar la eliminación de la visita. -->
        <form id="form_eliminar" action="eliminar-visita.php" method="post">
            <!-- Enviamos el identificador de la visita de forma oculta. -->
            <input type="hidden" id="id_visita" name="id" value="<?= htmlspecialchars($id) ?>">
            <p>
                <label for="confirmar">Confirmo que quiero eliminar esta visita</label>
                <input type="checkbox" id="confirmar" name="confirmar" value="1">
            </p>
            <p><button type="submit" id="boton_eliminar">Eliminar la visita</button></p>
        </form>
    <?php endif; ?>
    <hr>
    <footer id="autor">Juan Manuel Garrido Portillo</footer>
</body>

</html>