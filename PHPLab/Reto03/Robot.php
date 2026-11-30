<?php

declare(strict_types=1);

// TODO: propiedades, hook de nombre y constructor
final class Robot {

    public private(set) ?int $idRobot;
    public readonly string $codigo;
    public string $nombre {
        set{
            if (trim($value) === '') {
                throw new InvalidArgumentException("El nombre teien que contenr algo.");
            }

            $this->nombre = $value;
        }
    }

    public Modelo $modelo;
    public EstadoRobot $estado;

    public function __construct(string $codigo, string $nombre, Modelo $modelo, EstadoRobot $estado = EstadoRobot::OPERATIVO, ?int $id = null){
        $this->codigo = $codigo;
        $this->nombre = $nombre;
        $this->modelo = $modelo;
        $this->estado = $estado;
        $this->idRobot = $id;
    }

}
