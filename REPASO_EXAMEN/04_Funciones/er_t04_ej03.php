<?php

function areaRectangulo(float $base, float $altura = 1): float{
    $area = $base * $altura;

    return $area;
}

echo areaRectangulo(3,4);
?>