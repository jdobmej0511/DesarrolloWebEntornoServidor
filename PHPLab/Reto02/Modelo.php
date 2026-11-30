<?php

declare(strict_types=1);

class Modelo{
    public readonly int $idModelo;
    public string $nombre;
    public string $fabricante;

    public function __construct(int $idModelo, string $nombre, string $fabricante){
        $this->idModelo = $idModelo;
        $this->nombre = $nombre;
        $this->fabricante = $fabricante;
    }
}
