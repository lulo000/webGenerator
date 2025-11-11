<?php
session_start();
include("conexion.php");

if (!isset($_SESSION['idUsuario'])) {
    header("Location: login.php");
    exit;
}

$idUsuario = $_SESSION['idUsuario'];
$email = $_SESSION['email'];
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nombreweb'])) {
    $nombre = preg_replace('/[^a-zA-Z0-9_-]/', '', $_POST['nombreweb']);
    $dominio = $nombre . $idUsuario;

    $check = $conn->prepare("SELECT * FROM webs WHERE dominio=?");
    $check->bind_param("s", $dominio);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
        $mensaje = "Ya existe una web con ese nombre.";
    } else {
        $insert = $conn->prepare("INSERT INTO webs (idUsuario, dominio) VALUES (?, ?)");
        $insert->bind_param("is", $idUsuario, $dominio);
        $insert->execute();

        $ruta_clase = "/var/www/html/alumno/9969/ACTIVIDADES/CLASE_11";
        $ruta_webgenerator = $ruta_clase . "/webgenerator";
        $ruta_web = $ruta_webgenerator . "/" . $dominio;

        $cmd = "/bin/bash " . escapeshellarg($ruta_clase . "/wix.sh") . " " . escapeshellarg($ruta_web);
        shell_exec($cmd . " >/dev/null 2>&1 &");


        if (!is_dir($ruta_web)) {
            mkdir($ruta_web, 0777, true);
        }

        $index_path = $ruta_web . "/index.php";
        $contenido = "<!DOCTYPE html>\n<html lang='es'>\n<head>\n<meta charset='UTF-8'>\n<title>$dominio</title>\n</head>\n<body>\n<h1>Bienvenido a tu web $dominio</h1>\n</body>\n</html>";
        file_put_contents($index_path, $contenido);
        chmod($index_path, 0777);

        $mensaje = "Web '$dominio' creada correctamente.";
    }
}

if (isset($_GET['delete'])) {
    $dominio = $_GET['delete'];
    shell_exec("rm -rf " . escapeshellarg("/var/www/html/alumno/9969/ACTIVIDADES/CLASE_11/webgenerator/" . $dominio));
    $conn->query("DELETE FROM webs WHERE dominio='$dominio'");
    $mensaje = "Web eliminada.";
}

if (isset($_GET['download'])) {
    $dominio = $_GET['download'];
    $ruta_zip = "/var/www/html/alumno/9969/ACTIVIDADES/CLASE_11/webgenerator/";
    shell_exec("cd $ruta_zip && zip -r " . escapeshellarg($dominio . '.zip') . " " . escapeshellarg($dominio));
    header("Location: " . $dominio . ".zip");
    exit;
}

if ($email == "admin@server.com") {
    $query = "SELECT * FROM webs";
} else {
    $query = "SELECT * FROM webs WHERE idUsuario=$idUsuario";
}
$resultado = $conn->query($query);

?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Panel del Generador Web</title>
</head>
<body>
    <center>
  <h2>Bienvenido a tu panel</h2>
  <a href="logout.php">Cerrar sesión de <?php echo htmlspecialchars($email); ?></a><br><br>

  <form method="POST">
    <label>Generar Web de:</label>
    <input type="text" name="nombreweb" required>
    <input type="submit" value="Crear Web">
  </form>

  <p style="color:green;"><?php echo $mensaje; ?></p>

  <h3>Tus webs:</h3>
  <?php while($fila = $resultado->fetch_assoc()): ?>
    <a href="<?php echo 'http://mattprofe.com.ar:81/alumno/9969/ACTIVIDADES/CLASE_11/webgenerator/' . $fila['dominio'] . '/index.php'; ?>" target="_blank">
      <?php echo $fila['dominio']; ?>
    </a>
    | <a href="?download=<?php echo $fila['dominio']; ?>">Descargar</a>
    | <a href="?delete=<?php echo $fila['dominio']; ?>">Eliminar</a><br>
  <?php endwhile; ?>
</center>
</body>
</html>
