<?php
/**
 * BIBLIOTECH - Configuración de conexión a base de datos
 * @author Edwin Juárez
 * @version 1.0
 * @php 7.4.33
 */

// Configuración de base de datos
define('DB_HOST', $_ENV['DB_HOST'] ?? '127.0.0.1');
define('DB_PORT', $_ENV['DB_PORT'] ?? '3306');
define('DB_NAME', $_ENV['DB_DATABASE'] ?? 'bibliotech');
define('DB_USER', $_ENV['DB_USERNAME'] ?? 'root');
define('DB_PASS', $_ENV['DB_PASSWORD'] ?? 'root');
define('DB_CHARSET', 'utf8mb4');

/**
 * Clase para manejar la conexión a la base de datos
 */
class ConexionDB 
{
    private static $instancia = null;
    private $conexion;
    
    /**
     * Constructor privado para patrón Singleton
     */
    private function __construct() 
    {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            
            $opciones = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES " . DB_CHARSET
            ];
            
            $this->conexion = new PDO($dsn, DB_USER, DB_PASS, $opciones);
            
        } catch (PDOException $e) {
            error_log("Error de conexión a la base de datos: " . $e->getMessage());
            throw new Exception("Error de conexión a la base de datos");
        }
    }
    
    /**
     * Obtener instancia única de la conexión (Singleton)
     */
    public static function obtenerInstancia(): ConexionDB 
    {
        if (self::$instancia === null) {
            self::$instancia = new self();
        }
        
        return self::$instancia;
    }
    
    /**
     * Obtener la conexión PDO
     */
    public function obtenerConexion(): PDO 
    {
        return $this->conexion;
    }
    
    /**
     * Prevenir clonación
     */
    private function __clone() {}
    
    /**
     * Prevenir deserialización
     */
    public function __wakeup() {}
}

/**
 * Función helper para obtener conexión rápidamente
 */
function obtenerDB(): PDO 
{
    return ConexionDB::obtenerInstancia()->obtenerConexion();
}

// Cargar variables de entorno si existe el archivo .env
if (file_exists(__DIR__ . '/../.env')) {
    $lineas = file(__DIR__ . '/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    
    foreach ($lineas as $linea) {
        if (strpos($linea, '=') !== false && strpos($linea, '#') !== 0) {
            list($clave, $valor) = explode('=', $linea, 2);
            $_ENV[trim($clave)] = trim($valor);
        }
    }
}