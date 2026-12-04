<?php
require_once __DIR__ . '/../funciones/dao-residentes.php';
require_once __DIR__ . '/../funciones/connect-db.php';
$errores = [];
$registrosEliminados = 0;
$mensaje = '';
$pdo = conectarJGP();
$id = filter_input(INPUT_POST, 'id');
if ($id === null || $id === '') {
    $errores[] = 'No se ha recibido el identificador de la visita';
} else {
    $id = filter_var($id, FILTER_VALIDATE_INT);
    if ($id === false) {
        $errores[] = 'El identificador de la visita no es un entero válido';
    }
}
$confirmar = filter_input(INPUT_POST, 'confirmar');
if ($confirmar === 1 || $confirmar === '1') {
    $confirmar = true;
} else {
    $confirmar = false;
    $errores[] = 'Es obligatorio confirmar la eliminación de la visita';
}
if ($errores !== []) {
    require __DIR__ . '/confirma-eliminar-visita.php';
    exit;
}
if ($pdo === false) {
    $errores[] = 'No se ha podido conectar con la base de datos';
}
if ($pdo !== false && $errores === [] && $confirmar === true) {
    $registrosEliminados = eliminarVisitaJGP($pdo, $id);
    if ($registrosEliminados === -1) {
        $errores[] = 'No se ha podido eliminar la visita';
    } elseif ($registrosEliminados === 0) {
        $mensaje = 'La visita no existe';
    } elseif ($registrosEliminados === 1) {
        $mensaje = 'Se ha eliminado la visita correctamente';
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado de la eliminación - Tarea unidad 2</title>
</head>

<body>
    <h1>Resultado de la eliminación</h1>
    <?php if ($errores !== []): ?>
        <h2>No se ha podido eliminar la visita</h2>
        <ul id="errores">
            <?php foreach ($errores as $error) : ?>

                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>

        </ul>
    <?php endif; ?>
    <?php if ($errores === []): ?>
        <div id="resultado">

            <p>Registros eliminados: <span id="registros_eliminados"> <?= htmlspecialchars($registrosEliminados, ENT_QUOTES, 'UTF-8') ?> </span></p>
            <p><?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?></p>
        </div>

        <a id="enlace_listado" href="../index.php">Ver las visitas</a>
    <?php endif; ?>

    <hr>
    <footer id="autor">Juan Manuel Garrido Portillo</footer>
</body>

</html>