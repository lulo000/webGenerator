<?php
session_start();
$con = mysqli_connect("mattprofe.com.ar", "9969", "mono.serbal.pesa", "9969");


if (isset($_SESSION['idUsuario'])) {
	header("location:panel.php");
	exit();
}
$mensaje="";
if (isset($_POST['ingresar'])) {
	$email= $_POST['email'];
	$contraseña= $_POST['contraseña'];
	 $sql = "SELECT * FROM usuarios WHERE email = '$email'";
    $resultado = mysqli_query($con, $sql);

    if (mysqli_num_rows($resultado) > 0) {
        $usuario = mysqli_fetch_assoc($resultado);
        if (password_verify($contraseña, $usuario['password'])) {
            $_SESSION['idUsuario'] = $usuario['idUsuario'];
            $_SESSION['email'] = $usuario['email'];
			$_SESSION['contraseña'] = $contraseña;
            header("Location:panel.php");
            exit();
        } else {
            $mensaje = "Contraseña incorrecta";
        }
    } else {
        $mensaje = "El usuario no existe";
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
<h1>Web Generator Carneiro Lucrecia</h1>
<form method="post">
	<input type="email" name="email" placeholder="email" required>
	<input type="password" name="contraseña" placeholder="contraseña" required>
	<button name="ingresar">ingresar</button><br>
	<a href="register.php">Registrate</a>
</form>
</center>
</body>
</html>