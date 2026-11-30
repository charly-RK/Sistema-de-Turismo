<?php
/**
 * Database Connection Configuration
 * Handles environment-based connection to MySQL with UTF-8 support.
 */

if (!function_exists('cargarVariablesEntorno')) {
    function cargarVariablesEntorno($rutaArchivo) {
        if (!file_exists($rutaArchivo)) {
            return;
        }

        $lineas = file($rutaArchivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lineas as $linea) {
            $linea = trim($linea);
            if (empty($linea) || strpos($linea, '#') === 0) {
                continue;
            }
            if (strpos($linea, '=') !== false) {
                list($clave, $valor) = explode('=', $linea, 2);
                $clave = trim($clave);
                $valor = trim($valor, " \t\n\r\0\x0B\"'");
                if (!array_key_exists($clave, $_SERVER) && !array_key_exists($clave, $_ENV)) {
                    putenv("{$clave}={$valor}");
                    $_ENV[$clave] = $valor;
                    $_SERVER[$clave] = $valor;
                }
            }
        }
    }
}

$rutaEnv = dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env';
cargarVariablesEntorno($rutaEnv);

$dbHost = getenv('DB_HOST') ?: 'localhost';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
$dbName = getenv('DB_NAME') ?: 'turismo';
$dbPort = (int)(getenv('DB_PORT') ?: 3306);

$conn = @mysqli_connect($dbHost, $dbUser, $dbPass, $dbName, $dbPort);

if (!$conn) {
    error_log("Database connection failed: " . mysqli_connect_error());
    die("Error de conexion a la base de datos. Por favor verifique la configuracion.");
}

mysqli_set_charset($conn, "utf8mb4");

if (!function_exists('obtenerConexion')) {
    function obtenerConexion() {
        global $conn;
        return $conn;
    }
}
?>