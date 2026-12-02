<?php
// config/Conexion.php
declare(strict_types=1);

namespace App\Config;

use PDO;
use PDOException;

class Conexion {
    private const HOST = '127.0.0.1';
    private const PUERTO = 3307; // MySQL de este equipo usa 3307 (en XAMPP por defecto es 3306)
    private const BASE_DATOS = 'sena_adso_db';
    private const USUARIO = 'adso_user';
    private const CLAVE = 'SeguraPass2026!';

    // Se guarda una sola conexión y se reutiliza en toda la petición
    private static ?PDO $pdo = null;

    public static function obtener(): PDO {
        if (self::$pdo === null) {
            try {
                $dsn = 'mysql:host=' . self::HOST . ';port=' . self::PUERTO . ';dbname=' . self::BASE_DATOS . ';charset=utf8mb4';
                self::$pdo = new PDO($dsn, self::USUARIO, self::CLAVE, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false, // Consultas preparadas reales
                ]);
            } catch (PDOException $e) {
                // Registro silencioso en log del servidor (sin exponer detalles a la vista)
                error_log('Error de conexión a BD: ' . $e->getMessage());
                throw new PDOException('Error interno en la capa de datos.');
            }
        }

        return self::$pdo;
    }
}
