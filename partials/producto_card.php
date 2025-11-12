<?php 
// Este archivo usa la variable $producto (que es un array) y $heroe_asociado, definidas en index.php
?>

<div class="col">
    <div class="card h-100 shadow w-75 mx-auto">
        
        <div class="ratio ratio-1x1 bg-body-tertiary">
            <img src="<?php echo htmlspecialchars($producto['url_imagen']); ?>" 
                 class="card-img-top w-100 h-100 object-fit-contain p-3" 
                 alt="<?php echo htmlspecialchars($producto['nombre']); ?>">
        </div>
        
        <div class="card-body d-flex flex-column">
            <h5 class="card-title fw-bold"><?php echo htmlspecialchars($producto['nombre']); ?></h5>
            <p class="card-text text-muted mb-2">Asociado: <?php echo $heroe_asociado; ?></p>
            
            <p class="fs-4 fw-bold text-success mt-auto">$ <?php echo number_format($producto['precio'], 2); ?></p>
            
            <button type="button" class="btn-primary btn-sm rounded-pill" 
                    data-bs-toggle="modal" 
                    data-bs-target="#modalProducto<?php echo $producto['id_producto']; ?>">
                Ver Detalles y Añadir 🛒
            </button>
        </div>
    </div>
</div>