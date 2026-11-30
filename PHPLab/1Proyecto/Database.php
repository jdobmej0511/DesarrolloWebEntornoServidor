<?php

declare(strict_types=1);

// TODO: Singleton con conexión PDO
final class Database
{
    private static ?Database $instancia = null;
    private PDO $conexion;

    private function __construct(){
        $dsn = (string) getenv('CODEBREAK_DSN');
        $user = (string) getenv('CODEBREAK_DB_USER');
        $password = (string) getenv('CODEBREAK_DB_PASSWORD');

        $this->conexion = new PDO($dsn, $user, $password);
    }

    private function __clone(){
    }

    public static function obtenerInstancia(): Database{
        if (self::$instancia === null) {
            self::$instancia = new self();
        }

        return self::$instancia;
    }

    public function obtenerConexion(): PDO{
        return $this->conexion;
    }
}
