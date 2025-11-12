<?php 
// Este archivo contiene la plantilla para el MODAL de un producto.
// Usa la variable $producto (array) y $heroe_asociado, definidas en index.php.
// CRÍTICO: Asume que $is_logged_in y $cantidad_en_carrito están disponibles desde index.php
?>

<div class="modal fade" id="modalProducto<?php echo $producto['id_producto']; ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">Detalles: <?php echo htmlspecialchars($producto['nombre']); ?></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 text-center border-end">
                        
                        <div class="mb-3 p-1"> 
                            <img src="<?php echo htmlspecialchars($producto['url_imagen']); ?>" 
                                 class="img-fluid rounded-3 w-100 h-100 object-fit-contain" 
                                 alt="<?php echo htmlspecialchars($producto['nombre']); ?>"> 
                        </div>
                        
                        <p class="fs-4 fw-bold text-danger mb-0">Stock: <?php echo $producto['stock']; ?></p>
                        <p class="text-muted small">Cantidad disponible en el Arsenal.</p>
                    </div>
                    
                    <div class="col-md-6">
                        <h5 class="fw-bolder fs-3 mb-3"><?php echo htmlspecialchars($producto['nombre']); ?></h5>
                        <p class="lead border-bottom pb-3"><?php echo nl2br(htmlspecialchars($producto['descripcion'])); ?></p> 
                        
                        <div class="d-flex justify-content-between align-items-center pt-3 mt-3">
                            <p class="fs-1 fw-bolder text-success mb-0">$ <?php echo number_format($producto['precio'], 2); ?></p>
                        </div>
                        <hr>
                        
                        <?php if ($producto['stock'] > 0): ?>
                            
                            <?php if ($is_logged_in): ?>
                                <div class="mt-3">
                                    <a href="logica/carrito_logica.php?accion=agregar&id=<?php echo $producto['id_producto']; ?>" 
                                       class="btn btn-warning btn-lg w-100">
                                        <i class="bi bi-cart-plus"></i> Añadir al Carrito
                                    </a>
                                </div>
                            <?php else: ?>
                                <form action="login.php" method="GET" class="mt-3">
                                    <div class="alert alert-warning text-center">Debes iniciar sesión para añadir ítems al carrito.</div>
                                    <button type="submit" class="btn btn-dark btn-lg w-100">
                                        Ir a Login 🔑
                                    </button>
                                </form>
                            <?php endif; ?>
                            
                        <?php else: ?>
                            <div class="alert alert-danger text-center mt-3">
                                <i class="bi bi-x-octagon-fill"></i> ¡Temporalmente Agotado!
                            </div>
                            <button type="button" class="btn btn-outline-secondary btn-lg w-100 disabled">
                                Sin Stock
                            </button>
                        <?php endif; ?>
                        
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>