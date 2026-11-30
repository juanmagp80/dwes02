<?php
require_once __DIR__ . '/../funciones/connect-db.php';
require_once __DIR__ . '/../funciones/dao-residentes.php';
require_once __DIR__ . '/../funciones/validaciones.php';
$errorFecha = null;
$inicioValido = false;
$finValido = false;
$horasCorrectas = false;
$errores = [];
$idVisita = null;
$pdo = conectarJGP();

if ($pdo === false) {
    $errores[] = 'No se ha podido conectar con la base de datos';
}
$residente = filter_input(INPUT_POST, 'residente');

if ($residente === '' || $residente === null) {
    $errores[] = 'No se ha seleccionado ningún residente';
} else {
    $residente = filter_var($residente, FILTER_VALIDATE_INT);
    if ($residente === false) {
        $errores[] = 'El identificador no es un entero válido';
    } else {
        if ($pdo !== false) {
            $existeResidente = esResidenteExistenteJGP($pdo, $residente);
            if ($existeResidente === false) {
                $errores[] = 'El residente no existe';
            } elseif ($existeResidente === -1) {
                $errores[] = 'No se ha podido comprobar si el residente existe';
            }
        }
    }
}
$solicitante = filter_input(INPUT_POST, 'solicitante');
if ($solicitante === null) {
    $errores[] = 'El solicitante es obligatorio';
} else {
    $solicitante = trim($solicitante);
    if ($solicitante === '') {
        $errores[] = 'El campo solicitante está vacío';
    } else if (mb_strlen($solicitante) > 120) {
        $errores[] = 'El solicitante no puede superar los 120 caracteres';
    }
}
$fecha = filter_input(INPUT_POST, 'fecha');
if ($fecha === null) {
    $errores[] = 'La fecha es obligatoria';
} else {
    $fecha = trim($fecha);
    if ($fecha === '') {
        $errores[] = 'El campo de fecha está vacío';
    } else {
        $errorFecha = tieneFormatoFechaJGP($fecha);
        if ($errorFecha !== null) {
            $errores[] = $errorFecha;
        }
    }
}
$inicio = filter_input(INPUT_POST, 'inicio');
if ($inicio === null) {
    $errores[] = 'La hora de inicio es obligatoria';
} else {
    $inicio = trim($inicio);
    if ($inicio === '') {
        $errores[] = 'La hora de inicio está vacía';
    } else {
        $inicio = filter_var($inicio, FILTER_VALIDATE_REGEXP, [
            'options' => [
                'regexp' => '/^(1[0-9]|2[0-3]):[0-5][0-9]$/'
            ]
        ]);
        if ($inicio === false) {
            $errores[] = 'La hora de inicio no cumple con el formato adecuado';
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
        $errores[] = 'La hora de fin está vacía';
    } else {
        $fin = filter_var($fin, FILTER_VALIDATE_REGEXP, [
            'options' => [
                'regexp' => '/^((1[0-8]):[0-5][0-9]|19:00)$/'
            ]
        ]);
        if ($fin === false) {
            $errores[] = 'La hora de fin no cumple con el formato adecuado';
        } else {
            $finValido = true;
        }
    }
}
if ($inicioValido === true && $finValido === true) {
    $horasCorrectas = esHoraFinPosteriorJGP($inicio, $fin);
    if ($horasCorrectas === false) {
        $errores[] = 'La hora de fin no es posterior a la de inicio';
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
if ($errores === [] && $pdo !== false) {
    $datosVisita = [
        'solicitante' => $solicitante,
        'fecha' => $fecha,
        'inicio' => $inicio,
        'fin' => $fin,
        'observaciones' => $observaciones
    ];
    $resultadoInsercion = insertarVisitaJGP($pdo, $residente, $datosVisita);
    if ($resultadoInsercion === -1) {
        $errores[] = 'No se ha podido completar la inserción';
    } elseif ($resultadoInsercion === -2) {
        $errores[] = 'Ya existe una visita para ese residente y fecha';
    } else {
        $idVisita = $resultadoInsercion;
    }
}
?>
<?php if ($errores !== []) {
    require_once __DIR__ . '/mostrar-form-insertar-visita.php';
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visita registrada - Tarea unidad 2</title>
</head>

<body>
    <h1>Visita registrada</h1>

    <div id="resultado">
        <p>La visita se ha registrado correctamente y su identificador es <span id="idVisita"><?= htmlspecialchars((string)$idVisita, ENT_QUOTES, 'UTF-8') ?></span></p>
    </div>

    <a id="enlace_insertar" href="mostrar-form-insertar-visita.php">Registrar otra visita</a> |
    <a id="enlace_listado" href="../index.php">Ver las visitas</a>

    <hr>
    <footer id="autor">Juan Manuel Garrido Portillo</footer>
</body>

</html>