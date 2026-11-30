<?php
require_once __DIR__ . '/../funciones/dao-residentes.php';
require_once __DIR__ . '/../funciones/connect-db.php';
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

    <h2>No se puede modificar la visita</h2>
    <ul id="errores">
        <li></li>
    </ul>

    <div id="datos_visita">
        <p><strong>Residente:</strong> <span id="dato_residente"></span></p>
        <p><strong>Solicitante:</strong> <span id="dato_solicitante"></span></p>
        <p><strong>Fecha:</strong> <span id="dato_fecha"></span></p>
    </div>

    <form id="form_modificar" action="accion-modificar-visita.php" method="post">
        <input type="hidden" id="id_visita" name="id" value="">

        <p>
            <label for="inicio">Hora de entrada (hh:mm):</label><br>
            <input type="text" id="inicio" name="inicio" size="6" value="">
        </p>

        <p>
            <label for="fin">Hora de salida (hh:mm):</label><br>
            <input type="text" id="fin" name="fin" size="6" value="">
        </p>

        <p>
            <label for="observaciones">Observaciones (opcional):</label><br>
            <textarea id="observaciones" name="observaciones" rows="3" cols="60"></textarea>
        </p>

        <p><button type="submit" id="boton_modificar">Guardar los cambios</button></p>
    </form>

    <hr>
    <footer id="autor"></footer>
</body>

</html>