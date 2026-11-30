<?php

declare(strict_types=1);

// TODO: casos O, A y R, y el método descripcion()
enum EstadoRobot: string
{
    case OPERATIVO = 'O';
    case AVERIADO = 'A';
    case REPARACION = 'R';

    public function descripcion(): string
    {
        return match ($this) {
            self::OPERATIVO => 'Operativo',
            self::AVERIADO => 'Averiado',
            self::REPARACION => 'En reparación',
        };
    }
}
