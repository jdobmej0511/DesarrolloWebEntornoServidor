<?php

function esMayordeEdad(?int $edad): ?bool{

    if ($edad === null) return null;
        return $edad >= 18;

    return $esMayor;
}

foreach ([20,15,null] as $edad) {
    $resultado = esMayordeEdad($edad);
    if ($resultado === null) {
        echo 'Edad desconocida <br>';
    } elseif ($resultado) {
        echo 'Eres mayor de edad <br>';
    } else {
        echo 'Eres menos de edad <br>';
    }
}

?>