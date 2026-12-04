<?php
/*
 * Incluimos los archivos necesarios para conectarnos a la base de datos,
 * utilizar las funciones del DAO y realizar las validaciones.
 */
require_once __DIR__ . '/../funciones/connect-db.php';
require_once __DIR__ . '/../funciones/dao-residentes.php';
require_once __DIR__ . '/../funciones/validaciones.php';
/*
 * Inicializamos las variables que vamos a utilizar para controlar
 * los errores, validar las horas y guardar el resultado de la modificación.
 */
$errores = [];
$inicioValido = false;
$finValido = false;
$horasCorrectas = false;
$registrosModificados = 0;
// Nos conectamos a la base de datos.
$pdo = conectarJGP();
// Comprobamos si hemos podido establecer la conexión.
if ($pdo === false) {
    $errores[] = 'No se ha podido conectar con la base de datos';
}
// Recogemos el identificador de la visita enviado mediante POST.
$idVisita = filter_input(INPUT_POST, 'id');
/*
 * Comprobamos que hemos recibido el identificador,
 * que sea un número entero válido y que la visita exista.
 */
if ($idVisita === null || $idVisita === '') {
    $errores[] = 'No se ha recibido el identificador de la visita';
} else {
    $idVisita = filter_var($idVisita, FILTER_VALIDATE_INT);
    if ($idVisita === false) {
        $errores[] = 'El identificador de la visita no es un entero válido';
    } else {
        if ($pdo !== false) {
            $visitaExiste = esVisitaExistenteJGP($pdo, $idVisita);

            if ($visitaExiste === false) {
                $errores[] = 'La visita no existe';
            } elseif ($visitaExiste === -1) {
                $errores[] = 'No se ha podido comprobar si la visita existe';
            }
        }
    }
}
// Recogemos la hora de inicio introducida en el formulario.
$inicio = filter_input(INPUT_POST, 'inicio');
/*
 * Comprobamos que la hora de inicio no esté vacía
 * y que tenga el formato y el horario establecidos.
 */
if ($inicio === null) {
    $errores[] = 'La hora de inicio es obligatoria';
} else {
    $inicio = trim($inicio);
    if ($inicio === '') {
        $errores[] = 'El campo de hora de inicio está vacío';
    } else {
        $errorInicio = filter_var($inicio, FILTER_VALIDATE_REGEXP, [
            'options' => [
                'regexp' => '/^(1[0-9]|2[0-3]):[0-5][0-9]$/'
            ]
        ]) === false ? 'La hora de inicio no tiene el formato hh:mm' : null;
        if ($errorInicio !== null) {
            $errores[] = $errorInicio;
        } else {
            $inicioValido = true;
        }
    }
}
// Recogemos la hora de fin introducida en el formulario.
$fin = filter_input(INPUT_POST, 'fin');
/*
 * Comprobamos que la hora de fin no esté vacía
 * y que tenga el formato y el horario establecidos.
 */
if ($fin === null) {
    $errores[] = 'La hora de fin es obligatoria';
} else {
    $fin = trim($fin);
    if ($fin === '') {
        $errores[] = 'El campo de hora de fin está vacío';
    } else {
        $errorFin = filter_var($fin, FILTER_VALIDATE_REGEXP, [
            'options' => [
                'regexp' => '/^((1[0-8]):[0-5][0-9]|19:00)$/'
            ]
        ]) === false ? 'La hora de fin no tiene el formato hh:mm' : null;
        if ($errorFin !== null) {
            $errores[] = $errorFin;
        } else {
            $finValido = true;
        }
    }
}
/*
 * Si las dos horas son válidas, comprobamos que la hora de fin
 * sea posterior a la hora de inicio.
 */
if ($inicioValido === true && $finValido === true) {
    $horasCorrectas = esHoraFinPosteriorJGP($inicio, $fin);
    if ($horasCorrectas === false) {
        $errores[] = 'La hora de fin debe ser posterior a la hora de inicio';
    }
}
// Recogemos las observaciones y eliminamos los espacios sobrantes.
$observaciones = filter_input(INPUT_POST, 'observaciones');
if ($observaciones === null) {
    $observaciones = '';
} else {
    $observaciones = trim($observaciones);
}
// Comprobamos que las observaciones no superen los 200 caracteres.
if (mb_strlen($observaciones) > 200) {
    $errores[] = 'Las observaciones no pueden superar los 200 caracteres';
}
/*
 * Si no hemos encontrado errores y tenemos conexión,
 * llamamos a la función que modifica los datos de la visita.
 */
if ($pdo !== false && $errores === []) {
    $registrosModificados = modificarVisitaJGP($pdo, $idVisita, $inicio, $fin, $observaciones);
    // Comprobamos el resultado que nos devuelve la función de modificación.
    if ($registrosModificados === -1) {
        $errores[] = 'No se ha podido modificar la visita';
    } elseif ($registrosModificados === 1) {
        $mensaje = 'La visita se ha modificado correctamente';
    } elseif ($registrosModificados === 0) {
        $mensaje = 'No se ha cambiado nada porque los datos eran los mismos';
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado de la modificación - Tarea unidad 2</title>
</head>

<body>
    <h1>Resultado de la modificación</h1>
    <?php if ($errores !== []): ?>
        <!-- Mostramos los errores que se hayan producido durante la modificación. -->
        <h2>No se ha podido modificar la visita</h2>
        <ul id="errores">
            <?php foreach ($errores as $error) : ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>


    <?php if ($errores === []): ?>
        <!-- Mostramos el número de registros modificados y el mensaje del resultado. -->
        <div id="resultado">
            <p>Registros modificados: <span id="registros_modificados"><?= htmlspecialchars($registrosModificados, ENT_QUOTES, 'UTF-8') ?></span></p>
            <p><?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?></p>
        </div>
    <?php endif; ?>
    <!-- Añadimos un enlace para volver al listado de visitas. -->
    <a id="enlace_listado" href="../index.php">Ver las visitas</a>

    <hr>
    <footer id="autor">Juan Manuel Garrido Portillo</footer>
</body>

</html>