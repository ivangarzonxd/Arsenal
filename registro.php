<?php
// CRÍTICO: Incluir tu archivo de conexión.
include 'config/conexion.php'; 

// Variable para almacenar mensajes de éxito o error
$mensaje_registro = '';

// Verificar si se envió el formulario (método POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // --- 1. Recoger y Sanitizar los datos del formulario ---
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // CRÍTICO: Establecer la conexión usando tu función
    $conn = conectarDB(); 
    
    // --- 2. Validaciones básicas ---
    if (empty($nombre) || empty($email) || empty($password) || empty($confirm_password)) {
        $mensaje_registro = '<div class="alert alert-warning">Todos los campos son obligatorios.</div>';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensaje_registro = '<div class="alert alert-warning">El formato del correo electrónico no es válido.</div>';
    } elseif ($password !== $confirm_password) {
        $mensaje_registro = '<div class="alert alert-warning">Las contraseñas no coinciden.</div>';
    } elseif (strlen($password) < 6) {
        $mensaje_registro = '<div class="alert alert-warning">La contraseña debe tener al menos 6 caracteres.</div>';
    } else {
        
        // --- 3. Verificar si el email ya existe ---
        // Usamos la tabla 'cliente' y la columna 'email'
        $stmt_check = $conn->prepare("SELECT id_cliente FROM cliente WHERE email = ?");
        $stmt_check->bind_param("s", $email);
        $stmt_check->execute();
        $stmt_check->store_result();
        
        if ($stmt_check->num_rows > 0) {
            $mensaje_registro = '<div class="alert alert-danger">Este correo electrónico ya está registrado en el Arsenal.</div>';
        } else {
            // --- 4. Procesamiento e Inserción ---
            $password_hashed = password_hash($password, PASSWORD_DEFAULT);
            
            // Usamos la tabla 'cliente' y las columnas 'nombre', 'email', 'password'
            // NOTA: No incluimos 'direccion' en el INSERT ya que no la pedimos en el formulario.
            $stmt_insert = $conn->prepare("INSERT INTO cliente (nombre, email, password) VALUES (?, ?, ?)");
            $stmt_insert->bind_param("sss", $nombre, $email, $password_hashed);
            
            if ($stmt_insert->execute()) {
                $mensaje_registro = '<div class="alert alert-success">¡Registro exitoso! Tu agente ha sido creado. Ya puedes <a href="login.php">iniciar sesión</a>.</div>';
                
            } else {
                $mensaje_registro = '<div class="alert alert-danger">Error al registrar: ' . $conn->error . '</div>';
            }
            $stmt_insert->close();
        }
        $stmt_check->close();
    }
    // CRÍTICO: Cerramos la conexión después de usarla
    $conn->close(); 
}
?>

<?php include 'partials/header.php'; ?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h2 class="text-center mb-4">🚀 Registro de Nuevo Héroe 🚀</h2>
            
            <?php echo $mensaje_registro; ?>

            <div class="card shadow-lg">
                <div class="card-body p-4">
                    <form action="registro.php" method="POST">
                        
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre de Agente/Héroe</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required 
                                   value="<?php echo htmlspecialchars($_POST['nombre'] ?? ''); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Correo Electrónico (Tu ID Secreta)</label>
                            <input type="email" class="form-control" id="email" name="email" required 
                                   value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña (Mínimo 6 caracteres)</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        
                        <div class="mb-4">
                            <label for="confirm_password" class="form-label">Confirmar Contraseña</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                        </div>
                        
                        <button type="submit" class="btn btn-dark w-100 btn-lg">
                            <i class="bi bi-person-plus-fill"></i> Crear Cuenta
                        </button>
                        
                        <p class="mt-3 text-center">
                            ¿Ya tienes cuenta? <a href="login.php">Inicia Sesión aquí</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'partials/footer.php'; ?>