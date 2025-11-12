<?php
// CRÍTICO: Aseguramos que la lógica de la base de datos se cargue primero.
include 'logica/productos_logica.php'; 

// Manejo de error si no hay productos: incluye header/footer y sale.
if (isset($no_productos) && $no_productos) {
    include 'partials/header.php';
    echo '<div class="col-12"><div class="alert alert-info mt-5" role="alert">¡El Arsenal está vacío! No hay ítems disponibles.</div></div>';
    include 'partials/footer.php';
    // Cerramos la conexión a la base de datos (aunque ya debería estar cerrada en logica/productos_logica.php)
    $conn->close(); 
    exit;
}
?>

<?php include 'partials/header.php'; ?>

<section class="hero-section text-center position-relative" 
         style="background-image: url('images/hero2.png'); 
                background-size: cover; 
                background-position: center center;
                min-height: 600px; 
                display: flex; flex-direction: column; justify-content: space-between;
                color: white; 
                text-shadow: 2px 2px 4px rgba(0,0,0,0.8);">
    
    <div class="container py-5">
        <h1 class="display-4 fw-bolder">EL ARSENAL DEL HÉROE</h1>

        
        <a href="#productos" class="btn btn-light btn-lg text-dark mt-3"><i class="bi bi-arrow-down-circle"></i> Ver Equipos</a>
    </div>

    <div class="p-3 bg-secondary bg-opacity-50 w-100">
        <div class="container">
            <p class="fs-5 mb-0 fst-italic">
                ¡Bienvenido al punto de encuentro del Arsenal del Héroe! Aquí solo vendemos equipo de élite que ha sobrevivido a nuestras 
                pruebas de control de calidad más... creativas. Si buscas el Suero que da sed, la Máscara perfecta para videollamadas o las 
                Gemas que no hacen nada, estás en el lugar correcto.
                <br> 
                <span class="fw-bold">¡Elige tu leyenda... y reza para que funcione!</span>
            </p>
        </div>
</section>
<div class="container mt-5"> 
    
    <h2 class="text-center mb-4 border-bottom pb-2" id="productos">Productos Destacados</h2>

    <div class="row row-cols-1 row-cols-md-3 g-4">
        </div>
    
</div>

    <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php 
        $hero_index = 0; // Contador para asociar productos con héroes

        // Bucle 1: Mostrar las TARJETAS DE PRODUCTO (el contenido visible)
        while($producto = $resultado->fetch_assoc()) {
            $heroe_asociado = $heroes[$hero_index] ?? 'General';
            
            // Incluye el HTML de la tarjeta para el producto actual
            include 'partials/producto_card.php'; 
            
            $hero_index++;
        }
        ?>
    </div>
    
</div>
<?php
// CRÍTICO: Rebobinamos el puntero de $resultado para poder volver a iterar sobre los datos.
$resultado->data_seek(0); 

$hero_index = 0; // Reiniciamos el contador

// Bucle 2: Definir los MODALES (Ventanas emergentes)
while($producto = $resultado->fetch_assoc()) {
    $heroe_asociado = $heroes[$hero_index] ?? 'General';
    
    // Incluye el HTML del modal para cada producto (se mantiene oculto hasta que se llama)
    include 'partials/producto_modal.php'; 
    
    $hero_index++;
}

// Cerramos la conexión a la base de datos
$conn->close();
?>
<?php include 'partials/footer.php'; ?>