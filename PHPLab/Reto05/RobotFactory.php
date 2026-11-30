<?php

declare(strict_types=1);

// TODO: método crear(array $fila): Robot
class RobotFactory {

    public static function crear(array $fila): Robot{

        $idRobot = isset($fila['idRobot']) ? (int) $fila['idRobot'] : null;

        $estado = EstadoRobot::from((string) $fila['estado']);


        $modelo = new Modelo(
            (int) $fila['idModelo'],
            (string) $fila['modelo_nombre'],
            (string) $fila['modelo_fabricante']
        );

        return new Robot(
            (string) $fila['codigo'],
            (string) $fila['nombre'],
            $modelo,
            $estado,
            $idRobot
        );
    }
}
