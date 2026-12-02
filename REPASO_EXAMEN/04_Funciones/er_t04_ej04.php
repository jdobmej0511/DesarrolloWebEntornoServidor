<?php

function mensaje(string $msg, string $tipo = 'info', string $destino = 'pantalla' ): void{

    echo "[$tipo] $msg -> destino: $destino<br/>";
}

mensaje('hola');

mensaje('hola', 'papu');

mensaje('hola', 'papu', 'aqui');
?>