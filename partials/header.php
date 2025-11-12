<?php
// CRÍTICO: Inicia la sesión en la primera línea
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Variables de estado de usuario
$is_logged_in = isset($_SESSION['id_cliente']);
$nombre_agente = $_SESSION['nombre_cliente'] ?? 'Agente'; 

// ------------------------------------------------------------------
// CRÍTICO: Cálculo de ítems en el carrito (Para el badge)
// ------------------------------------------------------------------
$cantidad_carrito = 0;
if (isset($_SESSION['carrito']) && is_array($_SESSION['carrito'])) {
    // Sumamos la cantidad de cada producto almacenado en el array del carrito
    foreach ($_SESSION['carrito'] as $item) {
        // Asegúrate de que el índice 'cantidad' existe en $item, si no, usa 0
        $cantidad_carrito += $item['cantidad'] ?? 0;
    }
}
// ------------------------------------------------------------------
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El Arsenal del Héroe | Tienda de Gadgets</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Lato:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/styles.css">
    <style>
        /* MANTENEMOS LOS ESTILOS DEL HERO AQUÍ POR CONVENIENCIA, aunque idealmente irían en styles.css */
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('images/hero2.png'); 
            background-size: cover; 
            background-position: center; 
            color: white; 
            padding: 5rem 0;
            margin-bottom: 3rem; 
            text-shadow: 2px 2px 4px #000000;
        }
        .card-img-top { height: 200px; object-fit: contain; background-color: #f8f9fa; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

<header>
    <nav class="navbar shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fs-3 fw-bold" href="index.php">
                <span class="text-danger me-2">💥</span> El Arsenal del Héroe
            </a>
            
            <div class="d-flex align-items-center">
                <?php if ($is_logged_in): ?>
                    <span class="navbar-text me-3 fw-bold text-dark fs-6 d-none d-md-inline">
                        Agente: <?php echo htmlspecialchars($nombre_agente); ?>
                    </span>
                    
                    <a href="logout.php" class="btn btn-sm btn-secondary me-2">
                        <i class="bi bi-box-arrow-right"></i> Salir
                    </a>
                    
                    <a href="carrito.php" class="btn btn-outline-dark position-relative">
                        <i class="bi bi-bag-fill"></i> Carrito
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <?php echo $cantidad_carrito; ?>
                        </span>
                    </a>
                    
                <?php else: ?>
                    <a href="login.php" class="btn btn-dark me-2">
                        <i class="bi bi-person-circle"></i> Login
                    </a>
                    
                    <a href="registro.php" class="btn btn-secondary me-2 d-none d-md-inline">
                         <i class="bi bi-person-plus"></i> Registrar
                    </a>

                    <a href="carrito.php" class="btn btn-outline-dark position-relative">
                        <i class="bi bi-bag-fill"></i> Carrito
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <?php echo $cantidad_carrito; ?>
                        </span>
                    </a>
                    
                <?php endif; ?>
            </div>
        </div>
    </nav>
</header>
    
<main class="flex-grow-1">
    <!-- ... resto del header ... -->