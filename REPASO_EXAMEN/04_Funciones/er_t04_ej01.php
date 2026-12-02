<?php

$nom = 'juanita';

function saludar(string $nombre): void{
    echo 'Hola ' . $nombre;
}

    saludar($nom);
    saludar('paco');
    saludar('juan')
?>