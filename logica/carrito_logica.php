<?php
session_start();

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Asegurarse de que la solicitud tiene una acción e ID válidos
if (isset($_GET['accion']) && isset($_GET['id'])) {
    
    $id_producto = (int)$_GET['id'];
    $accion = $_GET['accion'];
    
    // Si el producto no existe en el carrito, salimos o redirigimos
    if (!array_key_exists($id_producto, $_SESSION['carrito']) && $accion != 'agregar') {
        header('Location: ../carrito.php');
        exit;
    }

    $cantidad_actual = $_SESSION['carrito'][$id_producto]['cantidad'] ?? 0;

    // ----------------------------------------------------
    // ACCIÓN: AGREGAR PRODUCTO (Desde index.php)
    // ----------------------------------------------------
    if ($accion == 'agregar') {
        if ($cantidad_actual > 0) {
            $_SESSION['carrito'][$id_producto]['cantidad']++;
        } else {
            $_SESSION['carrito'][$id_producto] = ['id' => $id_producto, 'cantidad' => 1];
        }
        $_SESSION['mensaje_flash'] = ['tipo' => 'success', 'texto' => 'Ítem añadido al Arsenal.'];
        header('Location: ../index.php');
        exit;
    } 
    
    // ----------------------------------------------------
    // ACCIÓN: SUMAR CANTIDAD (Desde carrito.php)
    // ----------------------------------------------------
    elseif ($accion == 'sumar') {
        $_SESSION['carrito'][$id_producto]['cantidad']++;
        $_SESSION['mensaje_flash'] = ['tipo' => 'info', 'texto' => 'Cantidad aumentada.'];
        // Redirigir siempre de vuelta al carrito
        header('Location: ../carrito.php');
        exit;
    }
    
    // ----------------------------------------------------
    // ACCIÓN: RESTAR CANTIDAD (Desde carrito.php)
    // ----------------------------------------------------
    elseif ($accion == 'restar') {
        if ($cantidad_actual > 1) {
            // Si la cantidad es mayor a 1, solo restamos
            $_SESSION['carrito'][$id_producto]['cantidad']--;
            $_SESSION['mensaje_flash'] = ['tipo' => 'info', 'texto' => 'Cantidad disminuida.'];
        } else {
            // Si la cantidad es 1, eliminar completamente el producto
            unset($_SESSION['carrito'][$id_producto]);
            $_SESSION['mensaje_flash'] = ['tipo' => 'warning', 'texto' => 'Ítem eliminado del carrito.'];
        }
        // Redirigir siempre de vuelta al carrito
        header('Location: ../carrito.php');
        exit;
    }
    
    // ----------------------------------------------------
    // ACCIÓN: ELIMINAR COMPLETAMENTE (Desde carrito.php - Botón de basura)
    // ----------------------------------------------------
    elseif ($accion == 'eliminar') {
        if (array_key_exists($id_producto, $_SESSION['carrito'])) {
            unset($_SESSION['carrito'][$id_producto]);
            $_SESSION['mensaje_flash'] = ['tipo' => 'warning', 'texto' => 'Ítem retirado completamente del carrito.'];
        }
        header('Location: ../carrito.php');
        exit;
    }
}

// Redirigir a la página de inicio si no hay acción válida
header('Location: ../index.php');
exit;
?>