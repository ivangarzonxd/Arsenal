<?php
// Este archivo contiene toda la lógica de conexión y consulta de productos.

// Asegúrate de que esta ruta sea correcta para tu proyecto
include 'config/conexion.php'; 

// 1. Conexión y Consulta a la BBDD
$conn = conectarDB();
$sql = "SELECT id_producto, nombre, descripcion, precio, stock, url_imagen FROM producto";
$resultado = $conn->query($sql);

// Array de héroes para las imágenes (solo como referencia para las tarjetas)
$heroes = [
    'Murciélago Oscuro', 'Supersoldado Patriótico', 'Policía Espacial', 'Dios del Trueno', 'Araña Amigable',
    'Titán Loco', 'Hombre de Acero', 'Corredor Escarlata', 'Científico Desquiciado', 'Rey de Atlantis'
];

// Verificamos si hay resultados. Si no hay, gestionamos el error aquí y terminamos la ejecución.
if (!$resultado || $resultado->num_rows === 0) {
    // Definimos el estado para que index.php sepa que no hay datos
    $no_productos = true;
} else {
    $no_productos = false;
}

// Nota: No cerramos la conexión aquí ($conn->close()) porque la necesitamos más adelante
// para el segundo bucle del modal. La cerraremos al final del index.
?>