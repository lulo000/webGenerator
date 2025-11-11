<?php
session_start();
$con = mysqli_connect("mattprofe.com.ar", "9969", "mono.serbal.pesa", "9969");
if (isset($_SESSION['idUsuario'])) {
    header("Location: panel.php");
    exit();
}

$mensaje = "";

if (isset($_POST['registrar'])) {
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $contraseña = $_POST['contraseña'];
    $contraseña2 = $_POST['contraseña2'];

    if ($contraseña !== $contraseña2) {
        $mensaje = "Las contraseñas no coinciden";
    } else {
        // Verificar si el email ya existe
        $sql_verificar = "SELECT * FROM usuarios WHERE email = '$email'";
        $verificar = mysqli_query($con, $sql_verificar);

        if (mysqli_num_rows($verificar) > 0) {
            $mensaje = "El email ya está registrado";
        } else {
            $hash = password_hash($contraseña, PASSWORD_DEFAULT);
            $sql_insertar = "INSERT INTO usuarios (email, password, fechaRegistro) VALUES ('$email', '$hash', NOW())";
            $insertar = mysqli_query($con, $sql_insertar);

            if ($insertar) {
                header("Location: login.php");
                exit();
            } else {
                $mensaje = "Error al registrar el usuario";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
	<center>
<h1>Registrarse es simple</h1>
<?php if ($mensaje != "") { echo "<p style='color:red;'>$mensaje</p>"; } ?>

<form method="POST">
	<input type="email" name="email" placeholder="email" required>
	<input type="password" name="contraseña" placeholder="contraseña" required>
	<input type="password" name="contraseña2" placeholder="repetir contraseña" required>
	<button name="registrar">Registrate</button><br>
	<a href="login.php">Ya tenes una cuenta?</a>
</form>
</center>
</body>
</html>
