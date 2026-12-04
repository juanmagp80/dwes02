<?php
/*
 * Incluimos los archivos necesarios para conectarnos a la base de datos,
 * utilizar las funciones del DAO y realizar las validaciones.
 */
require_once __DIR__ . '/../funciones/connect-db.php';
require_once __DIR__ . '/../funciones/dao-residentes.php';
require_once __DIR__ . '/../funciones/validaciones.php';
// Comprobamos si tenemos las horas guardadas y, si no, las inicializamos vacías
if (!isset($inicio)) {
    $inicio = '';
}
if (!isset($fin)) {
    $fin = '';
}
// Inicializamos una variable para saber si la conexión se realiza desde este formulario.
$conexionDesdeFormulario = false;
// Si todavía no tenemos una conexión, nos conectamos a la base de datos.
if (!isset($pdo)) {
    $pdo = conectarJGP();
    $conexionDesdeFormulario = true;
}
// Inicializamos las variables que utilizamos para controlar los posibles errores.
$errorConexion = false;
$errorResidentes = false;
// Si todavía no tenemos un array de errores, lo creamos vacío.
if (!isset($errores)) {
    $errores = [];
}
/*
 * Comprobamos si tenemos conexión con la base de datos.
 * Si la conexión falla, guardamos el error cuando nos conectamos desde este formulario.
 */
if ($pdo === false) {
    $errorConexion = true;
    if ($conexionDesdeFormulario === true) {
        $errores[] = 'No se ha podido conectar a la base de datos';
    }
} else {
    // Si tenemos conexión, recuperamos el listado de residentes.
    $residentes = obtenerResidentesJGP($pdo);
    // Comprobamos si se ha producido algún error al recuperar los residentes.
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
    <!-- Añadimos un enlace para volver al listado de visitas. -->
    <a id="enlace_listado" href="../index.php">Ver las visitas</a>
    <?php if (isset($errores) && $errores !== []) : ?>
        <!-- Mostramos los errores que se hayan producido. -->
        <h2>No se ha podido registrar la visita</h2>

        <ul id="errores">
            <?php foreach ($errores as $error) : ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>

        </ul>
    <?php endif; ?>
    <?php if ($errorConexion === false && $errorResidentes === false) : ?>
        <!-- Creamos el formulario para introducir los datos de la nueva visita. -->
        <form id="form_insertar" action="accion-nueva-visita.php" method="post">
            <p>
                <label for="residente">Residente al que se visita:</label><br>
                <!-- Mostramos los residentes que hemos recuperado de la base de datos. -->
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
                    <!-- Incluimos el residente de pruebas que viene en el ejercicio. -->
                    <option id="residente_no_valido" value="9999">Residente de pruebas (no existente)</option>



                </select>
            </p>

            <p>
                <label for="solicitante">Quién solicita la visita:</label><br>
                <!-- Conservamos el solicitante introducido si cumple las condiciones. -->
                <input type="text" id="solicitante" name="solicitante" size="40" value="<?php if (isset($solicitante) && $solicitante !== '' && mb_strlen($solicitante) <= 120): ?><?= htmlspecialchars($solicitante, ENT_QUOTES, 'UTF-8') ?><?php endif; ?>">


            </p>

            <p>
                <label for="fecha">Día de la visita (aaaa-mm-dd):</label><br>
                <!-- Conservamos la fecha si tiene un formato correcto. -->
                <input type="text" id="fecha" name="fecha" size="12" value="<?php if (isset($fecha) && $fecha !== '' && tieneFormatoFechaJGP($fecha) === null): ?><?= htmlspecialchars($fecha, ENT_QUOTES, 'UTF-8') ?><?php endif; ?>">


            </p>

            <p>
                <label for="inicio">Hora de entrada (hh:mm):</label><br>
                <!-- Mostramos la hora de inicio si la hemos validado correctamente. -->
                <input type="text" id="inicio" name="inicio" size="6" value="<?php if (isset($inicioValido) && $inicioValido === true): ?><?= htmlspecialchars($inicio, ENT_QUOTES, 'UTF-8') ?><?php endif; ?>">

            </p>

            <p>
                <label for="fin">Hora de salida (hh:mm):</label><br>
                <!-- Mostramos la hora de fin si la hemos validado correctamente. -->
                <input type="text" id="fin" name="fin" size="6" value="<?php if (isset($finValido) && $finValido === true): ?><?= htmlspecialchars($fin, ENT_QUOTES, 'UTF-8') ?><?php endif; ?>">

            </p>

            <p>
                <label for="observaciones">Observaciones (opcional):</label><br>
                <!-- Conservamos las observaciones si no superan los 200 caracteres. -->
                <textarea id="observaciones" name="observaciones" rows="3" cols="60"><?php if (isset($observaciones) && mb_strlen($observaciones) <= 200) : ?><?= htmlspecialchars($observaciones, ENT_QUOTES, 'UTF-8') ?><?php endif; ?></textarea>
            </p>

            <p><button type="submit" id="boton_insertar">Registrar la visita</button></p>
        </form>
    <?php endif; ?>
    <hr>
    <footer id="autor">Juan Manuel Garrido Portillo</footer>
</body>

</html>