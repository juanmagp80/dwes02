<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar una visita - Tarea unidad 2</title>
</head>

<body>
    <h1>Eliminar una visita</h1>

    <a id="enlace_listado" href="../index.php">Ver las visitas</a>

    <h2>No se puede eliminar la visita</h2>
    <ul id="errores">
        <li></li>
    </ul>

    <div id="datos_visita">
        <p><strong>Residente:</strong> <span id="dato_residente"></span></p>
        <p><strong>Solicitante:</strong> <span id="dato_solicitante"></span></p>
        <p><strong>Fecha:</strong> <span id="dato_fecha"></span></p>
        <p><strong>Hora de entrada:</strong> <span id="dato_inicio"></span></p>
        <p><strong>Hora de salida:</strong> <span id="dato_fin"></span></p>
        <p><strong>Observaciones:</strong> <span id="dato_observaciones"></span></p>
    </div>

    <form id="form_eliminar" action="eliminar-visita.php" method="post">
        <input type="hidden" id="id_visita" name="id" value="">
        <p>
            <label for="confirmar">Confirmo que quiero eliminar esta visita</label>
            <input type="checkbox" id="confirmar" name="confirmar" value="1">
        </p>
        <p><button type="submit" id="boton_eliminar">Eliminar la visita</button></p>
    </form>

    <hr>
    <footer id="autor"></footer>
</body>

</html>
