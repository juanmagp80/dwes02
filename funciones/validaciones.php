
<?php

function tieneFormatoFechaJGP(string  $fecha): ?string
{
    $coincide = preg_match('/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/D', $fecha, $partes);
    if ($coincide !== 1) {
        return 'Debe tener el formato aaaa-mm-dd';
    } else {
        $anio = (int) $partes[1];
        $mes  = (int) $partes[2];
        $dia  = (int) $partes[3];
        $fechaExiste = checkdate($mes, $dia, $anio);
        if ($fechaExiste === false) {
            return 'La fecha no existe en el calendario';
        }
        return null;
    }
}
function esHoraFinPosteriorJGP(string $inicio, string $fin): bool
{
    return $fin > $inicio;
}
