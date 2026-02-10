<?php
// Incluir archivo de configuración
require_once 'config.php';

// Iniciar sesión
session_start();

// Verificar si el formulario fue enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);
    
    // Validar credenciales
    if (!empty($username) && !empty($password)) {
        // Consulta SQL para verificar las credenciales
        $sql = "SELECT id, username, password FROM usuarios WHERE username = ?";
        
        if ($stmt = $conn->prepare($sql)) {
            // Vincular variables a la declaración preparada
            $stmt->bind_param("s", $param_username);
            
            // Establecer parámetros
            $param_username = $username;
            
            // Ejecutar la declaración preparada
            if ($stmt->execute()) {
                // Almacenar el resultado
                $stmt->store_result();
                
                // Verificar si el usuario existe
                if ($stmt->num_rows == 1) {
                    // Vincectar variables de resultado
                    $stmt->bind_result($id, $username, $hashed_password);
                    if ($stmt->fetch()) {
                        if (password_verify($password, $hashed_password)) {
                            // La contraseña es correcta, iniciar sesión
                            session_start();
                            
                            // Almacenar datos en variables de sesión
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $id;
                            $_SESSION["username"] = $username;                            
                            
                            // Redirigir al usuario a la página de bienvenida
                            header("location: welcome.php");
                        } else {
                            // Contraseña incorrecta
                            $error = "La contraseña que has introducido no es válida.";
                        }
                    }
                } else {
                    // El usuario no existe
                    $error = "No existe una cuenta con ese nombre de usuario.";
                }
            } else {
                echo "¡Ups! Algo salió mal. Por favor, inténtalo de nuevo más tarde.";
            }
            // Cerrar declaración
            $stmt->close();
        }
    }
    
    // Cerrar conexión
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="Styles/LogIn.css">
</head>
<body>
    <div class="wrapper">
        <h2>Iniciar Sesión</h2>
        <p>Por favor, completa tus credenciales para iniciar sesión.</p>
        
        <?php 
        if (!empty($error)) {
            echo '<div class="alert alert-danger">' . $error . '</div>';
        }        
        ?>
        
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group">
                <label>Usuario</label>
                <input type="text" name="username" class="form-control" value="<?php echo isset($username) ? $username : ''; ?>">
            </div>    
            <div class="form-group">
                <label>Contraseña</label>
                <input type="password" name="password" class="form-control">
            </div>
            <div class="form-group">
                <input type="submit" class="btn btn-primary" value="Iniciar Sesión">
            </div>
            <p>¿No tienes una cuenta? <a href="register.php">Regístrate ahora</a>.</p>
        </form>
    </div>    
</body>
</html>