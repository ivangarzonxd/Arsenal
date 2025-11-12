<?php
// Verifica si existe un mensaje flash en la sesión
if (isset($_SESSION['mensaje_flash'])) {
    
    $mensaje = $_SESSION['mensaje_flash'];
    $tipo = $mensaje['tipo'] ?? 'info'; // Por defecto: info
    $texto = htmlspecialchars($mensaje['texto']);
    
    // Muestra el alert de Bootstrap
    echo '<div class="alert alert-' . $tipo . ' alert-dismissible fade show" role="alert">';
    echo $texto;
    echo '  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
    echo '</div>';
    
    // CRÍTICO: Eliminar el mensaje de la sesión inmediatamente después de mostrarlo
    unset($_SESSION['mensaje_flash']);
}
?>