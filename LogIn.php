<?php
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hackeable";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // Prepare and execute query
    $stmt = $conn->prepare("SELECT * FROM usuario WHERE nombre_usuario = ? AND contrasena = ?");
    $stmt->bind_param("ss", $user, $pass);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $message = "Login successful!";
        // You can redirect here, e.g., header("Location: dashboard.php");
    } else {
        $message = "Invalid username or password.";
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>LogIn</title>
    <link rel="stylesheet" href="Styles/Styles.css">
</head>
<body>
    <div>
        <img src="Candado.jfif" alt="Candado" style="width: 100px; height: 100px; display: block; margin: 0 auto 20px;">
        <form method="post" action="">
            <table>
                <tr>
                    <td colspan="2" style="text-align: center;"><h2>Iniciar Sesión</h2></td>
                </tr>
                <tr>
                    <td>Usuario:</td>
                    <td><input type="text" name="username" required></td>
                </tr>
                <tr>
                    <td>Contraseña:</td>
                    <td><input type="password" name="password" required></td>
                </tr>
                <tr>
                    <td colspan="2" style="text-align: center;"><input type="submit" value="Iniciar Sesión"></td>
                </tr>
            </table>
        </form>
        <?php if ($message): ?>
            <p style="text-align: center; color: red;"><?php echo $message; ?></p>
        <?php endif; ?>
    </div>
</body>
</html>
