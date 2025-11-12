<?php
session_start();
include 'config/conexion.php'; 

// CRÍTICO: Obtener el carrito de la sesión
$carrito = $_SESSION['carrito'] ?? [];
$productos_carrito = [];
$total_compra = 0;

// Si el carrito no está vacío, necesitamos obtener los detalles de los productos de la BD
if (!empty($carrito)) {
    
    // 1. Obtener los IDs de los productos en el carrito
    $ids_productos = array_keys($carrito);
    $ids_string = implode(',', $ids_productos); // Crear string: '1,5,10'
    
    // 2. Conectar a la BD y obtener los datos
    $conn = conectarDB();
    
    // Consulta para obtener todos los productos que están en el carrito
    $sql = "SELECT id_producto, nombre, precio FROM producto WHERE id_producto IN ($ids_string)";
    $resultado = $conn->query($sql);
    
    // 3. Procesar resultados y calcular el total
    if ($resultado && $resultado->num_rows > 0) {
        while ($producto_db = $resultado->fetch_assoc()) {
            $id_producto = $producto_db['id_producto'];
            $cantidad = $carrito[$id_producto]['cantidad'];
            
            // Calcular subtotal
            $subtotal = $producto_db['precio'] * $cantidad;
            $total_compra += $subtotal;
            
            // Guardar en el array final
            $productos_carrito[$id_producto] = [
                'nombre' => $producto_db['nombre'],
                'precio' => $producto_db['precio'],
                'cantidad' => $cantidad,
                'subtotal' => $subtotal
            ];
        }
    }
    $conn->close();
}
?>

<?php include 'partials/header.php'; ?>

<div class="container-fluid my-5 px-5 flex-grow-1"> 
    <h2 class="text-center mb-4">🛒 Tu Arsenal en el Carrito 🛒</h2>
    
    <?php if (empty($productos_carrito)): ?>
        <div class="alert alert-info text-center mt-5">
            ¡Tu carrito está vacío, Agente! <a href="index.php">Explora nuestros gadgets aquí.</a>
        </div>
    <?php else: ?>
        
        <div class="row">
            <div class="col-lg-8">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Producto</th>
                            <th>Precio Unitario</th>
                            <th>Cantidad</th>
                            <th>Subtotal</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($productos_carrito as $id => $item): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['nombre']); ?></td>
                                <td>$<?php echo number_format($item['precio'], 2); ?></td>
                                <td>
                                    <div class="d-flex align-items-center justify-content-center">
                                        <a href="logica/carrito_logica.php?accion=restar&id=<?php echo $id; ?>" 
                                           class="btn btn-outline-danger btn-sm me-2">
                                            <i class="bi bi-dash"></i>
                                        </a>
                                        
                                        <span class="px-2 fw-bold"><?php echo $item['cantidad']; ?></span>
                                        
                                        <a href="logica/carrito_logica.php?accion=sumar&id=<?php echo $id; ?>" 
                                           class="btn btn-outline-success btn-sm ms-2">
                                            <i class="bi bi-plus"></i>
                                        </a>
                                    </div>
                                    </td>
                                <td>$<?php echo number_format($item['subtotal'], 2); ?></td>
                                <td>
                                    <a href="logica/carrito_logica.php?accion=eliminar&id=<?php echo $id; ?>" 
                                       class="btn btn-danger btn-sm" title="Eliminar completamente">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="col-lg-4">
                <div class="card shadow-lg border-primary">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Resumen de la Orden</h4>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Subtotal de Gadgets:
                                <span>$<?php echo number_format($total_compra, 2); ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center fw-bold text-success fs-5">
                                Total a Pagar:
                                <span>$<?php echo number_format($total_compra, 2); ?></span>
                            </li>
                        </ul>
                    </div>
                    <div class="card-footer text-center">
                        <a href="#" class="btn btn-success btn-lg w-100 disabled">
                            <i class="bi bi-check-circle"></i> Finalizar Compra (Próximamente)
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
    <?php endif; ?>
    
    <div class="text-center mt-5">
        <a href="index.php" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Seguir Comprando
        </a>
    </div>
</div>

<?php include 'partials/footer.php'; ?>