<?php
// CRÍTICO: Iniciar sesión para manejar la autenticación del usuario
session_start();

// Incluir la conexión a la base de datos
include 'config/conexion.php'; 

// Variable para almacenar mensajes de éxito o error
$mensaje_login = '';

// Verificar si el usuario ya está logueado, para redirigir
if (isset($_SESSION['id_cliente'])) {
    header("Location: index.php"); // Redirigir a la página principal
    exit;
}

// Verificar si se envió el formulario (método POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Recoger y Sanitizar los datos del formulario
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // CRÍTICO: Establecer la conexión usando tu función
    $conn = conectarDB(); 
    
    // 2. Validaciones básicas
    if (empty($email) || empty($password)) {
        $mensaje_login = '<div class="alert alert-warning">Introduce tu ID secreta (email) y contraseña.</div>';
    } else {
        
        // 3. Buscar el usuario por email en la tabla 'cliente'
        $stmt = $conn->prepare("SELECT id_cliente, nombre, password FROM cliente WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        if ($resultado->num_rows === 1) {
            $cliente = $resultado->fetch_assoc();
            $hashed_password = $cliente['password'];
            
            // 4. Verificar la contraseña usando password_verify
            if (password_verify($password, $hashed_password)) {
                
                // Contraseña correcta: Iniciar sesión
                $_SESSION['id_cliente'] = $cliente['id_cliente'];
                $_SESSION['nombre_cliente'] = $cliente['nombre'];
                
                // Redirigir al usuario
                header("Location: index.php"); 
                exit;
                
            } else {
                // Contraseña incorrecta
                $mensaje_login = '<div class="alert alert-danger">Contraseña incorrecta. Inténtalo de nuevo.</div>';
            }
            
        } else {
            // Usuario no encontrado
            $mensaje_login = '<div class="alert alert-danger">ID Secreta no encontrada. ¿Necesitas <a href="registro.php">registrarte</a>?</div>';
        }
        
        $stmt->close();
    }
    $conn->close();
}
?>
<?php include 'partials/header.php'; ?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <h2 class="text-center mb-4">🔑 Acceso de Agentes 🔑</h2>
            
            <?php echo $mensaje_login; ?>

            <div class="card shadow-lg">
                <div class="card-body p-4">
                    <form action="login.php" method="POST">
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Correo Electrónico (ID Secreta)</label>
                            <input type="email" class="form-control" id="email" name="email" required 
                                   value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                        </div>
                        
                        <div class="mb-4">
                            <label for="password" class="form-label">Contraseña</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        
                        <button type="submit" class="btn btn-dark w-100 btn-lg">
                            <i class="bi bi-box-arrow-in-right"></i> Entrar al Arsenal
                        </button>
                        
                        <p class="mt-3 text-center">
                            ¿Aún no tienes cuenta? <a href="registro.php">Regístrate aquí</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'partials/footer.php'; ?>