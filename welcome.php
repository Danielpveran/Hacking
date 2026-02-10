<?php
// Iniciar la sesión
session_start();

// Verificar si el usuario ha iniciado sesión, si no, redirigir a la página de inicio de sesión
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: LogIn.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenido</title>
    <link rel="stylesheet" href="Styles/LogIn.css">
</head>
<body>
    <div class="page-header">
        <h1>Hola, <b><?php echo htmlspecialchars($_SESSION["username"]); ?></b>. Bienvenido a nuestro sitio.</h1>
    </div>
    <p>
        <a href="logout.php" class="btn btn-danger">Cerrar Sesión</a>
    </p>
</body>
</html>
