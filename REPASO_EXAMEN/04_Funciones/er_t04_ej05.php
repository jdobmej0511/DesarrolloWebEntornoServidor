<?php

function sumarTodos(int ...$numeros):int {
    $suma = 0;

    foreach ($numeros as $numero) {
        $suma = $suma + $numero;
    }

    return $suma;
}

echo 'Suma: ' . sumarTodos(2,3,4,5)

?>