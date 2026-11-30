<?php
require_once __DIR__ . '/../funciones/connect-db.php';
require_once __DIR__ . '/../funciones/dao-residentes.php';
require_once __DIR__ . '/../funciones/validaciones.php';
if (!isset($inicio)) {
    $inicio = '';
}
if (!isset($fin)) {
    $fin = '';
}
$conexionDesdeFormulario = false;

if (!isset($pdo)) {
    $pdo = conectarJGP();
    $conexionDesdeFormulario = true;
}
$errorConexion = false;
$errorResidentes = false;
if (!isset($errores)) {
    $errores = [];
}
if ($pdo === false) {
    $errorConexion = true;
    if ($conexionDesdeFormulario === true) {
        $errores[] = 'No se ha podido conectar a la base de datos';
    }
} else {
    $residentes = obtenerResidentesJGP($pdo);
    if ($residentes === -1) {
        $errorResidentes = true;
        $errores[] = 'No se han podido recuperar los residentes';
    }
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar una visita - Tarea unidad 2</title>
</head>

<body>
    <h1>Registrar una nueva visita</h1>

    <a id="enlace_listado" href="../index.php">Ver las visitas</a>
    <?php if (isset($errores) && $errores !== []) : ?>
        <h2>No se ha podido registrar la visita</h2>

        <ul id="errores">
            <?php foreach ($errores as $error) : ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>

        </ul>
    <?php endif; ?>
    <?php if ($errorConexion === false && $errorResidentes === false) : ?>

        <form id="form_insertar" action="accion-nueva-visita.php" method="post">
            <p>
                <label for="residente">Residente al que se visita:</label><br>

                <select id="residente" name="residente">
                    <option value="">-- Selecciona un residente --</option>

                    <?php

                    foreach ($residentes as $filaResidente) {
                    ?>

                        <option value="<?php echo $filaResidente['id'] ?>"
                            <?php if (isset($residente) && $residente === (int)$filaResidente['id']) : ?>
                            selected
                            <?php endif; ?>>
                            <?php echo htmlspecialchars($filaResidente['apellidos'] . ", " . $filaResidente['nombre'], ENT_QUOTES, 'UTF-8') ?>
                        </option>


                    <?php

                    }


                    ?>
                    <option id="residente_no_valido" value="9999">Residente de pruebas (no existente)</option>



                </select>
            </p>

            <p>
                <label for="solicitante">Quién solicita la visita:</label><br>

                <input type="text" id="solicitante" name="solicitante" size="40" value="<?php if (isset($solicitante) && $solicitante !== '' && mb_strlen($solicitante) <= 120): ?><?= htmlspecialchars($solicitante, ENT_QUOTES, 'UTF-8') ?><?php endif; ?>">


            </p>

            <p>
                <label for="fecha">Día de la visita (aaaa-mm-dd):</label><br>
                <input type="text" id="fecha" name="fecha" size="12" value="<?php if (isset($fecha) && $fecha !== '' && tieneFormatoFechaJGP($fecha) === null): ?><?= htmlspecialchars($fecha, ENT_QUOTES, 'UTF-8') ?><?php endif; ?>">


            </p>

            <p>
                <label for="inicio">Hora de entrada (hh:mm):</label><br>
                <input type="text" id="inicio" name="inicio" size="6" value="<?php if (isset($inicioValido) && $inicioValido === true): ?><?= htmlspecialchars($inicio, ENT_QUOTES, 'UTF-8') ?><?php endif; ?>">

            </p>

            <p>
                <label for="fin">Hora de salida (hh:mm):</label><br>
                <input type="text" id="fin" name="fin" size="6" value="<?php if (isset($finValido) && $finValido === true): ?><?= htmlspecialchars($fin, ENT_QUOTES, 'UTF-8') ?><?php endif; ?>">

            </p>

            <p>
                <label for="observaciones">Observaciones (opcional):</label><br>
                <textarea id="observaciones" name="observaciones" rows="3" cols="60"><?php if (isset($observaciones) && mb_strlen($observaciones) <= 200) : ?><?= htmlspecialchars($observaciones, ENT_QUOTES, 'UTF-8') ?><?php endif; ?></textarea>
            </p>

            <p><button type="submit" id="boton_insertar">Registrar la visita</button></p>
        </form>
    <?php endif; ?>
    <hr>
    <footer id="autor">Juan Manuel Garrido Portillo</footer>
</body>

</html>