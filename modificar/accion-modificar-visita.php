<?php
require_once __DIR__ . '/../funciones/connect-db.php';
require_once __DIR__ . '/../funciones/dao-residentes.php';
require_once __DIR__ . '/../funciones/validaciones.php';
$errores = [];
$inicioValido = false;
$finValido = false;
$horasCorrectas = false;
$registrosModificados = 0;
$pdo = conectarJGP();
if ($pdo === false) {
    $errores[] = 'No se ha podido conectar con la base de datos';
}
$idVisita = filter_input(INPUT_POST, 'id');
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
$inicio = filter_input(INPUT_POST, 'inicio');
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
$fin = filter_input(INPUT_POST, 'fin');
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
if ($inicioValido === true && $finValido === true) {
    $horasCorrectas = esHoraFinPosteriorJGP($inicio, $fin);
    if ($horasCorrectas === false) {
        $errores[] = 'La hora de fin debe ser posterior a la hora de inicio';
    }
}
$observaciones = filter_input(INPUT_POST, 'observaciones');
if ($observaciones === null) {
    $observaciones = '';
} else {
    $observaciones = trim($observaciones);
}
if (mb_strlen($observaciones) > 200) {
    $errores[] = 'Las observaciones no pueden superar los 200 caracteres';
}
if ($pdo !== false && $errores === []) {
    $registrosModificados = modificarVisitaJGP($pdo, $idVisita, $inicio, $fin, $observaciones);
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
        <h2>No se ha podido modificar la visita</h2>
        <ul id="errores">
            <?php foreach ($errores as $error) : ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>


    <?php if ($errores === []): ?>
        <div id="resultado">
            <p>Registros modificados: <span id="registros_modificados"><?= htmlspecialchars($registrosModificados, ENT_QUOTES, 'UTF-8') ?></span></p>
            <p><?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?></p>
        </div>
    <?php endif; ?>
    <a id="enlace_listado" href="../index.php">Ver las visitas</a>

    <hr>
    <footer id="autor">Juan Manuel Garrido Portillo</footer>
</body>

</html>