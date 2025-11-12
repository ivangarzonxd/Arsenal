<?php
// config/conexion.php

// --- Parámetros de Conexión a la Base de Datos ---
// ¡IMPORTANTE! Reemplaza estos valores con tus credenciales reales de MySQL/MariaDB.

define('DB_SERVIDOR', 'localhost'); // Usualmente 'localhost'
define('DB_USUARIO', 'root');       // Tu nombre de usuario de MySQL
define('DB_PASSWORD', '');         // Tu contraseña de MySQL
define('DB_NOMBRE', 'arsenal_db');   // El nombre de la base de datos que creaste

/**
 * Función que establece y devuelve la conexión a la base de datos.
 * Utiliza mysqli y valida si la conexión fue exitosa.
 * @return mysqli El objeto de conexión.
 */
function conectarDB() {
    
    // Crear una nueva conexión
    $conn = new mysqli(DB_SERVIDOR, DB_USUARIO, DB_PASSWORD, DB_NOMBRE);
    
    // Verificar si hubo un error en la conexión
    if ($conn->connect_error) {
        // En caso de error, mostramos un mensaje detallado y detenemos la ejecución
        die("❌ Falló la conexión con la base de datos: " . $conn->connect_error);
    }
    
    // Establecer el juego de caracteres a UTF-8 para evitar problemas con tildes y eñes
    $conn->set_charset("utf8mb4");
    
    return $conn;
}

// Nota: Puedes iniciar la sesión aquí o en el header, pero lo haremos en el header para más control.
?>